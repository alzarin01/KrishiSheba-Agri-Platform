<?php

namespace Tests\Feature;

use App\Events\ChatMessageSent;
use App\Events\ChatMessagesRead;
use App\Models\AiDiagnosis;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KrishiShebaVerificationTest extends TestCase
{
    private function fakePngUpload(string $filename = 'test.png'): UploadedFile
    {
        // Valid 1x1 transparent PNG binary (works without PHP GD extension)
        $pngBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );
        return UploadedFile::fake()->createWithContent($filename, $pngBinary);
    }

    public function test_registration_login_and_role_middleware_isolation(): void
    {
        // Register a new buyer
        $resp = $this->post('/register', [
            'name' => 'Test Buyer Verify',
            'email' => 'verify.buyer@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'buyer',
            'phone' => '01799887766',
            'nid' => '1234567890',
            'district' => 'Dhaka',
        ]);
        $resp->assertRedirect(route('buyer.dashboard'));
        $this->assertAuthenticated();

        // Buyer cannot access farmer or admin dashboards
        $this->get('/farmer/dashboard')->assertRedirect(route('buyer.dashboard'));
        $this->get('/admin/dashboard')->assertRedirect(route('buyer.dashboard'));

        // Logout and log back in
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $loginResp = $this->post('/login', [
            'email' => 'verify.buyer@example.com',
            'password' => 'secret123',
        ]);
        $loginResp->assertRedirect(route('buyer.dashboard'));
    }

    public function test_storage_link_existing_product_image_and_crop_upload_replace_flow(): void
    {
        $this->assertTrue(is_dir(public_path('storage')) || is_link(public_path('storage')));

        // Existing product with image in DB must expose a valid image_url and render in marketplace
        // (the seeder adds no photos, so attach one on a fake disk)
        Storage::fake('public');
        $existingBean = Product::where('status', 'approved')->latest()->firstOrFail();
        $existingBean->update(['image' => $this->fakePngUpload()->store('crops', 'public')]);
        $this->assertNotNull($existingBean->image_url);
        $this->get('/marketplace')->assertStatus(200)->assertSee($existingBean->image_url, false);
        $this->get('/marketplace/' . $existingBean->id)->assertStatus(200)->assertSee($existingBean->image_url, false);

        $farmer = User::where('role', 'farmer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();

        $uploadedFiles = [];

        try {
            // Invalid non-image upload must fail validation cleanly
            $badFile = UploadedFile::fake()->create('not_an_image.txt', 10, 'text/plain');
            $badResp = $this->actingAs($farmer)->from('/farmer/crops/create')->post('/farmer/crops', [
                'category_id' => $category->id,
                'name_en' => 'Invalid Test Crop',
                'name_bn' => 'অবৈধ ফসল',
                'price' => 50,
                'unit' => 'kg',
                'stock' => 20,
                'district' => 'Bogura',
                'image' => $badFile,
            ]);
            $badResp->assertSessionHasErrors('image');

            // Valid crop image upload
            $image1 = $this->fakePngUpload('fresh_tomato.png');
            $createResp = $this->actingAs($farmer)->post('/farmer/crops', [
                'category_id' => $category->id,
                'name_en' => 'Verified Organic Tomato',
                'name_bn' => 'যাচাইকৃত টমেটো',
                'description' => 'Freshly harvested test crop.',
                'price' => 65,
                'unit' => 'kg',
                'stock' => 150,
                'district' => 'Bogura',
                'location' => 'Shibganj',
                'image' => $image1,
            ]);
            $createResp->assertRedirect(route('farmer.crops'));

            $crop = Product::where('name_en', 'Verified Organic Tomato')->latest('id')->firstOrFail();
            $uploadedFiles[] = $crop->image;

            $this->assertNotNull($crop->image);
            $this->assertTrue(Storage::disk('public')->exists($crop->image));
            $this->assertNotNull($crop->image_url);

            // Visible in farmer inventory
            $this->actingAs($farmer)->get('/farmer/crops')
                ->assertStatus(200)
                ->assertSee($crop->image_url, false);

            // Admin approves crop -> visible in public marketplace & details page
            $this->actingAs($admin)->post("/admin/crops/{$crop->id}/approve")->assertSessionHas('success');
            $crop->refresh();
            $this->assertEquals('approved', $crop->status);

            $this->get('/marketplace?search=Verified+Organic+Tomato')
                ->assertStatus(200)
                ->assertSee($crop->image_url, false);
            $this->get("/marketplace/{$crop->id}")
                ->assertStatus(200)
                ->assertSee($crop->image_url, false);

            // Farmer edits crop and replaces image
            $oldImage = $crop->image;
            $image2 = $this->fakePngUpload('updated_tomato.png');
            $this->actingAs($farmer)->post("/farmer/crops/{$crop->id}", [
                'category_id' => $category->id,
                'name_en' => 'Verified Organic Tomato',
                'name_bn' => 'যাচাইকৃত টমেটো',
                'price' => 70,
                'unit' => 'kg',
                'stock' => 140,
                'district' => 'Bogura',
                'image' => $image2,
            ])->assertRedirect(route('farmer.crops'));

            $crop->refresh();
            $uploadedFiles[] = $crop->image;
            $this->assertNotEquals($oldImage, $crop->image);
            $this->assertFalse(Storage::disk('public')->exists($oldImage));
            $this->assertTrue(Storage::disk('public')->exists($crop->image));
        } finally {
            foreach ($uploadedFiles as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }
    }

    public function test_multi_farmer_order_item_statuses_are_independent_and_consistent(): void
    {
        $category = Category::firstOrFail();

        // Create 3 distinct farmers + 1 buyer inside transaction
        $farmerA = User::create([
            'name' => 'Farmer Alpha',
            'email' => 'farmer.alpha@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01710000011',
            'district' => 'Bogura',
        ]);
        $farmerB = User::create([
            'name' => 'Farmer Beta',
            'email' => 'farmer.beta@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01710000012',
            'district' => 'Dinajpur',
        ]);
        $farmerC = User::create([
            'name' => 'Farmer Gamma',
            'email' => 'farmer.gamma@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01710000013',
            'district' => 'Rajshahi',
        ]);
        $buyer = User::create([
            'name' => 'Multi Order Buyer',
            'email' => 'multi.buyer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '01710000014',
            'district' => 'Dhaka',
            'address' => 'Banani, Dhaka',
        ]);

        $prodA = Product::create([
            'farmer_id' => $farmerA->id, 'category_id' => $category->id,
            'name_en' => 'Crop A', 'name_bn' => 'ফসল এ', 'price' => 50, 'unit' => 'kg',
            'stock' => 100, 'district' => 'Bogura', 'status' => 'approved',
        ]);
        $prodB = Product::create([
            'farmer_id' => $farmerB->id, 'category_id' => $category->id,
            'name_en' => 'Crop B', 'name_bn' => 'ফসল বি', 'price' => 80, 'unit' => 'kg',
            'stock' => 100, 'district' => 'Dinajpur', 'status' => 'approved',
        ]);
        $prodC = Product::create([
            'farmer_id' => $farmerC->id, 'category_id' => $category->id,
            'name_en' => 'Crop C', 'name_bn' => 'ফসল সি', 'price' => 120, 'unit' => 'kg',
            'stock' => 100, 'district' => 'Rajshahi', 'status' => 'approved',
        ]);

        // Buyer adds all 3 crops and places order
        foreach ([$prodA, $prodB, $prodC] as $p) {
            $this->actingAs($buyer)->post('/cart/add', [
                'item_type' => 'crop',
                'product_id' => $p->id,
                'quantity' => 2,
            ])->assertSessionHas('success');
        }

        $checkoutResp = $this->actingAs($buyer)->post('/checkout', [
            'shipping_name' => $buyer->name,
            'shipping_phone' => $buyer->phone,
            'shipping_address' => 'Banani, Dhaka',
            'shipping_district' => 'Dhaka',
            'payment_method' => 'bkash',
            'trx_id' => 'BKASH-MULTI3TEST',
        ]);

        $order = Order::where('buyer_id', $buyer->id)->latest('id')->firstOrFail();
        $checkoutResp->assertRedirect(route('order.tracking', $order->id));
        $this->assertEquals('pending', $order->order_status);
        $this->assertEquals(1, Payment::where('order_id', $order->id)->count());

        $itemA = OrderItem::where('order_id', $order->id)->where('farmer_id', $farmerA->id)->firstOrFail();
        $itemB = OrderItem::where('order_id', $order->id)->where('farmer_id', $farmerB->id)->firstOrFail();
        $itemC = OrderItem::where('order_id', $order->id)->where('farmer_id', $farmerC->id)->firstOrFail();

        $this->assertEquals('pending', $itemA->item_status);
        $this->assertEquals('pending', $itemB->item_status);
        $this->assertEquals('pending', $itemC->item_status);

        // Farmer A CANNOT update Farmer B's item
        $this->actingAs($farmerA)
            ->post("/farmer/order-items/{$itemB->id}/status", ['item_status' => 'confirmed'])
            ->assertStatus(403);
        $this->assertEquals('pending', $itemB->fresh()->item_status);

        // Farmer A marks their item Delivered -> B and C MUST remain Pending, order MUST be partially_delivered
        $this->actingAs($farmerA)
            ->post("/farmer/order-items/{$itemA->id}/status", ['item_status' => 'delivered'])
            ->assertSessionHas('success');

        $this->assertEquals('delivered', $itemA->fresh()->item_status);
        $this->assertEquals('pending', $itemB->fresh()->item_status);
        $this->assertEquals('pending', $itemC->fresh()->item_status);
        $this->assertEquals('partially_delivered', $order->fresh()->order_status);

        // Farmer A cannot regress delivered item back to pending
        $this->actingAs($farmerA)
            ->post("/farmer/order-items/{$itemA->id}/status", ['item_status' => 'pending'])
            ->assertSessionHas('error');
        $this->assertEquals('delivered', $itemA->fresh()->item_status);

        // Farmer B confirms and ships; Farmer C confirms -> overall order remains partially_delivered
        $this->actingAs($farmerB)->post("/farmer/order-items/{$itemB->id}/status", ['item_status' => 'confirmed']);
        $this->actingAs($farmerB)->post("/farmer/order-items/{$itemB->id}/status", ['item_status' => 'shipped']);
        $this->actingAs($farmerC)->post("/farmer/order-items/{$itemC->id}/status", ['item_status' => 'confirmed']);

        $this->assertEquals('shipped', $itemB->fresh()->item_status);
        $this->assertEquals('confirmed', $itemC->fresh()->item_status);
        $this->assertEquals('partially_delivered', $order->fresh()->order_status);

        // Buyer sees independent item statuses in order tracking
        $this->actingAs($buyer)->get("/orders/{$order->id}/tracking")
            ->assertStatus(200)
            ->assertSee(__('Delivered'))
            ->assertSee(__('Shipped'))
            ->assertSee(__('Confirmed'));

        // Once Farmer B and Farmer C also deliver, overall order becomes delivered
        $this->actingAs($farmerB)->post("/farmer/order-items/{$itemB->id}/status", ['item_status' => 'delivered']);
        $this->actingAs($farmerC)->post("/farmer/order-items/{$itemC->id}/status", ['item_status' => 'delivered']);
        $this->assertEquals('delivered', $order->fresh()->order_status);
    }

    public function test_farmer_expert_chat_persistence_authorization_and_broadcast_events(): void
    {
        Event::fake([ChatMessageSent::class, ChatMessagesRead::class]);

        $activeFarmer = User::create([
            'name' => 'Active Chat Farmer',
            'email' => 'active.chat.farmer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01720000021',
            'district' => 'Bogura',
            'session_expires_at' => now()->addDays(5),
        ]);
        $expiredFarmer = User::create([
            'name' => 'Expired Chat Farmer',
            'email' => 'expired.chat.farmer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01720000022',
            'district' => 'Bogura',
            'session_expires_at' => now()->subDay(),
        ]);
        $otherFarmer = User::create([
            'name' => 'Other Chat Farmer',
            'email' => 'other.chat.farmer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01720000023',
            'district' => 'Dinajpur',
            'session_expires_at' => now()->addDays(5),
        ]);
        $expert = User::where('role', 'expert')->firstOrFail();
        $buyer = User::where('role', 'buyer')->firstOrFail();

        // Expired farmer cannot access farmer chat page or API
        $this->actingAs($expiredFarmer)
            ->get('/farmer/chat')
            ->assertRedirect(route('farmer.consultation.pass'));

        $this->actingAs($expiredFarmer)
            ->getJson("/api/chat/messages?partner_id={$expert->id}")
            ->assertStatus(403);

        $this->actingAs($expiredFarmer)
            ->postJson('/api/chat/send', ['partner_id' => $expert->id, 'message' => 'blocked'])
            ->assertStatus(403);

        // Buyer cannot access chat API
        $this->actingAs($buyer)
            ->postJson('/api/chat/send', ['partner_id' => $expert->id, 'message' => 'buyer blocked'])
            ->assertStatus(403);

        // Active farmer sends message to expert -> persisted + ChatMessageSent broadcast
        $sendResp = $this->actingAs($activeFarmer)->postJson('/api/chat/send', [
            'partner_id' => $expert->id,
            'message' => 'My potato leaves have brown spots.',
        ]);
        $sendResp->assertStatus(200)->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $activeFarmer->id,
            'receiver_id' => $expert->id,
            'message' => 'My potato leaves have brown spots.',
            'is_read' => 0,
        ]);

        Event::assertDispatched(ChatMessageSent::class);

        // Expert sees active farmer & unread chat message on BOTH expert dashboard and expert chat
        $this->actingAs($expert)->get('/expert/dashboard')
            ->assertStatus(200)
            ->assertSee($activeFarmer->name)
            ->assertSee('My potato leaves have brown spots.')
            ->assertSee(route('expert.chat'), false);

        $this->actingAs($expert)->get('/expert/chat')
            ->assertStatus(200)
            ->assertSee($activeFarmer->name);

        $expertFetch = $this->actingAs($expert)->getJson("/api/chat/messages?partner_id={$activeFarmer->id}");
        $expertFetch->assertStatus(200)
            ->assertJsonPath('messages.0.message', 'My potato leaves have brown spots.')
            ->assertJsonPath('messages.0.is_mine', false);

        // Fetching marks incoming messages read & broadcasts ChatMessagesRead
        Event::assertDispatched(ChatMessagesRead::class);
        $this->assertDatabaseHas('messages', [
            'sender_id' => $activeFarmer->id,
            'receiver_id' => $expert->id,
            'is_read' => 1,
        ]);

        // Expert replies to farmer
        $this->actingAs($expert)->postJson('/api/chat/send', [
            'partner_id' => $activeFarmer->id,
            'message' => 'Please spray Mancozeb 2g/L in the afternoon.',
        ])->assertStatus(200);

        // Logout and login again as farmer -> full chronological history remains
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'active.chat.farmer@example.com',
            'password' => 'password123',
        ]);

        $farmerFetch = $this->getJson("/api/chat/messages?partner_id={$expert->id}");
        $farmerFetch->assertStatus(200)
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.0.message', 'My potato leaves have brown spots.')
            ->assertJsonPath('messages.1.message', 'Please spray Mancozeb 2g/L in the afternoon.');

        // Other farmer cannot fetch or send into activeFarmer <-> expert thread
        $this->actingAs($otherFarmer)
            ->getJson("/api/chat/messages?partner_id={$activeFarmer->id}")
            ->assertStatus(403);

        // Private WebSocket channel auth allows active farmer & expert, blocks buyer & expired farmer
        $this->actingAs($activeFarmer)->postJson('/broadcasting/auth', [
            'socket_id' => '1234.5678',
            'channel_name' => "private-chat.{$activeFarmer->id}.{$expert->id}",
        ])->assertStatus(200)->assertJsonStructure(['auth']);

        $this->actingAs($expert)->postJson('/broadcasting/auth', [
            'socket_id' => '1234.5678',
            'channel_name' => "private-chat.{$activeFarmer->id}.{$expert->id}",
        ])->assertStatus(200)->assertJsonStructure(['auth']);

        $this->actingAs($buyer)->postJson('/broadcasting/auth', [
            'socket_id' => '1234.5678',
            'channel_name' => "private-chat.{$activeFarmer->id}.{$expert->id}",
        ])->assertStatus(403);

        $this->actingAs($expiredFarmer)->postJson('/broadcasting/auth', [
            'socket_id' => '1234.5678',
            'channel_name' => "private-chat.{$expiredFarmer->id}.{$expert->id}",
        ])->assertStatus(403);
    }

    public function test_ai_scanner_gracefully_handles_unavailable_service_and_bad_uploads(): void
    {
        $initialCount = AiDiagnosis::count();

        // Non-image upload rejected before contacting AI service
        $badFile = UploadedFile::fake()->create('bad.pdf', 10, 'application/pdf');
        $this->from('/ai-scanner')->post('/ai-scanner', [
            'crop_type' => 'auto',
            'leaf_image' => $badFile,
        ])->assertSessionHasErrors('leaf_image');

        // Point AI service to an unused port to verify graceful failure (no fake diagnosis saved)
        config(['services.ai_service.url' => 'http://127.0.0.1:59999', 'services.ai_service.timeout' => 2]);
        $leaf = $this->fakePngUpload('leaf.png');

        $resp = $this->from('/ai-scanner')->post('/ai-scanner', [
            'crop_type' => 'auto',
            'leaf_image' => $leaf,
        ]);

        $resp->assertRedirect('/ai-scanner')->assertSessionHas('error');
        $this->assertEquals($initialCount, AiDiagnosis::count());
    }
}
