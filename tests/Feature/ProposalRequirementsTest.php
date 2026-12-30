<?php

namespace Tests\Feature;

use App\Models\AdviceRequest;
use App\Models\Article;
use App\Models\CartItem;
use App\Models\MarketPrice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Supply;
use App\Models\User;
use App\Services\WeatherService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProposalRequirementsTest extends TestCase
{
    private function role(string $role): User
    {
        return User::where('role', $role)->firstOrFail();
    }

    private function crop(): Product
    {
        return Product::where('status', 'approved')->where('stock', '>=', 10)->firstOrFail();
    }

    private function checkout(User $user, array $extra = [])
    {
        return $this->actingAs($user)->post('/checkout', $extra + [
            'shipping_name' => 'Test', 'shipping_phone' => '01700000000',
            'shipping_address' => 'House 1', 'shipping_district' => 'Dhaka', 'payment_method' => 'cod',
        ]);
    }

    private function order(User $buyer, Product|Supply $item, array $extra = []): Order
    {
        $isCrop = $item instanceof Product;
        $this->actingAs($buyer)->post('/cart/add', [
            'item_type' => $isCrop ? 'crop' : 'supply', $isCrop ? 'product_id' : 'supply_id' => $item->id, 'quantity' => 2,
        ])->assertSessionHasNoErrors();
        $this->checkout($buyer, $extra)->assertSessionHasNoErrors();

        return Order::where('buyer_id', $buyer->id)->latest('id')->firstOrFail();
    }

    private function enableGateway(): void
    {
        config(['services.sslcommerz' => ['store_id' => 'store', 'store_password' => 'pass', 'sandbox' => true]]);
    }

    // --- Cart and checkout ---------------------------------------------------------------

    public function test_cart_respects_stock_status_and_whole_units(): void
    {
        $buyer = $this->role('buyer');
        $crop = $this->crop();
        $add = fn (array $d) => $this->actingAs($buyer)->post('/cart/add', $d);

        $add(['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => $crop->stock])->assertSessionHasNoErrors();
        $add(['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 1])->assertSessionHasErrors('quantity');

        $crop->update(['status' => 'pending']);
        $add(['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 1])->assertSessionHasErrors('quantity');

        $add(['item_type' => 'supply', 'supply_id' => Supply::first()->id, 'quantity' => 0.5])->assertSessionHasErrors('quantity');
        $this->actingAs($crop->farmer);
        $crop->update(['status' => 'approved']);
        $this->post('/cart/add', ['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 1])->assertSessionHasErrors('quantity');
    }

    public function test_guest_cart_survives_login(): void
    {
        $crop = $this->crop();
        $this->post('/cart/add', ['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 3])->assertSessionHasNoErrors();
        $item = CartItem::latest('id')->first();
        $this->assertNull($item->user_id);

        $user = User::factory()->create(['role' => 'buyer', 'password' => 'secret123']);
        $this->withCookie(config('session.cookie'), $item->session_id)->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $this->assertAuthenticatedAs($user);
        $this->assertSame($user->id, $item->fresh()->user_id);
    }

    public function test_checkout_reserves_stock_clears_cart_and_notifies(): void
    {
        $buyer = $this->role('buyer');
        $crop = $this->crop();
        $before = (float) $crop->stock;

        $order = $this->order($buyer, $crop);

        $this->assertSame($before - 2, (float) $crop->fresh()->stock);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(0, CartItem::where('user_id', $buyer->id)->count());
        $this->assertSame(1, $buyer->notifications()->count());
        $this->assertSame(1, $crop->farmer->notifications()->count());
    }

    public function test_checkout_fails_cleanly_when_stock_ran_out(): void
    {
        $buyer = $this->role('buyer');
        $crop = $this->crop();
        $this->actingAs($buyer)->post('/cart/add', ['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 5]);
        $crop->update(['stock' => 1]);
        $orders = Order::count();

        $this->checkout($buyer)->assertRedirect(route('cart.index'))->assertSessionHas('error');

        $this->assertSame($orders, Order::count());
        $this->assertSame(1.0, (float) $crop->fresh()->stock);
    }

    // --- Payments --------------------------------------------------------------------------

    public function test_manual_trxid_is_required_unique_and_verified_by_admin(): void
    {
        $buyer = $this->role('buyer');
        $crop = $this->crop();
        $this->actingAs($buyer)->post('/cart/add', ['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 1]);
        $this->checkout($buyer, ['payment_method' => 'bkash'])->assertSessionHasErrors('trx_id');
        $this->checkout($buyer, ['payment_method' => 'bkash', 'trx_id' => 'x!'])->assertSessionHasErrors('trx_id');

        $this->checkout($buyer, ['payment_method' => 'bkash', 'trx_id' => 'abcd123456'])->assertSessionHasNoErrors();
        $order = Order::latest('id')->first();
        $payment = Payment::where('order_id', $order->id)->firstOrFail();
        $this->assertSame(['pending', 'pending', 'ABCD123456'], [$order->payment_status, $payment->status, $payment->trx_id]);

        $this->actingAs($buyer)->post('/cart/add', ['item_type' => 'crop', 'product_id' => $crop->id, 'quantity' => 1]);
        $this->checkout($buyer, ['payment_method' => 'nagad', 'trx_id' => 'ABCD123456'])->assertSessionHasErrors('trx_id');

        $this->actingAs($buyer)->post("/admin/payments/{$payment->id}/verify");
        $this->assertSame('pending', $payment->fresh()->status);

        $this->actingAs($this->role('admin'))->post("/admin/payments/{$payment->id}/verify");
        $this->assertSame('verified', $payment->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);

        $this->actingAs($buyer)->post("/orders/{$order->id}/cancel");
        $this->assertSame('refund_due', $order->fresh()->payment_status);
    }

    public function test_consultation_pass_extends_and_rejection_takes_it_back(): void
    {
        $farmer = User::factory()->create(['role' => 'farmer', 'session_expires_at' => now()->addDays(3)]);
        $this->actingAs($farmer)->post('/farmer/consultation/pass', [
            'payment_method' => 'nagad', 'sender_phone' => '01700000000', 'trx_id' => 'PASS12345678',
        ])->assertRedirect(route('farmer.advice'));
        $this->assertEqualsWithDelta(10, now()->diffInDays($farmer->fresh()->session_expires_at), 0.1);

        $payment = Payment::where('trx_id', 'PASS12345678')->firstOrFail();
        $admin = $this->role('admin');
        $this->actingAs($admin)->post("/admin/payments/{$payment->id}/reject", ['reason' => 'Not found']);
        $this->actingAs($admin)->post("/admin/payments/{$payment->id}/reject", ['reason' => 'Twice']);

        $this->assertSame('rejected', $payment->fresh()->status);
        $this->assertEqualsWithDelta(3, now()->diffInDays($farmer->fresh()->session_expires_at), 0.1);
    }

    public function test_gateway_payment_counts_only_when_sslcommerz_confirms_it(): void
    {
        $this->enableGateway();
        $farmer = User::factory()->create(['role' => 'farmer']);
        $valid = ['status' => 'VALID', 'currency_type' => 'BDT', 'currency_amount' => '100.00'];
        $answer = ['status' => 'INVALID_TRANSACTION'];
        Http::fake([
            'sandbox.sslcommerz.com/gwprocess/*' => Http::response(['status' => 'SUCCESS', 'GatewayPageURL' => 'https://sandbox.sslcommerz.com/pay/1']),
            'sandbox.sslcommerz.com/validator/*' => function () use (&$answer) { return Http::response($answer); },
        ]);

        $this->actingAs($farmer)->post('/farmer/consultation/pass/online')->assertRedirect('https://sandbox.sslcommerz.com/pay/1');
        $payment = Payment::where('user_id', $farmer->id)->firstOrFail();
        $callback = fn () => $this->post('/payment/callback/success', ['tran_id' => $payment->trx_id, 'val_id' => 'v1'])
            ->assertRedirect(route('payment.result', $payment->trx_id))
            ->assertCookieMissing(config('session.cookie'));

        $callback();                                                                       // forged
        $this->assertFalse($farmer->fresh()->hasActiveConsultation());
        $answer = ['currency_amount' => '10.00', 'tran_id' => $payment->trx_id] + $valid;  // underpaid
        $callback();
        $answer = ['tran_id' => 'OTHER'] + $valid;                                         // someone else's payment
        $callback();
        $this->assertSame('initiated', $payment->fresh()->status);

        $answer = ['tran_id' => $payment->trx_id] + $valid;
        $callback();
        $callback();                                                                       // repeated: no extra days
        $this->assertSame('verified', $payment->fresh()->status);
        $this->assertEqualsWithDelta(7, now()->diffInDays($farmer->fresh()->session_expires_at), 0.1);
        $this->actingAs($farmer)->get(route('payment.result', $payment->trx_id))->assertSessionHas('success');
    }

    public function test_gateway_is_hidden_until_configured(): void
    {
        $farmer = $this->role('farmer');
        $this->actingAs($farmer)->post('/farmer/consultation/pass/online')->assertNotFound();
        $this->order($this->role('buyer'), $this->crop());
        $this->actingAs($farmer)->get('/farmer/consultation/pass')->assertOk()->assertDontSee('/pass/online');
    }

    // --- Orders ----------------------------------------------------------------------------

    public function test_admin_delivers_supplies_and_cod_becomes_paid(): void
    {
        $buyer = $this->role('farmer');
        $order = $this->order($buyer, Supply::where('is_active', true)->where('stock', '>', 5)->first());
        $item = $order->items()->first();
        $admin = $this->role('admin');

        $this->actingAs($admin)->get('/admin/orders?type=supply')->assertOk()->assertSee($order->order_number);
        foreach (['confirmed', 'shipped', 'delivered'] as $status) {
            $this->post("/admin/order-items/{$item->id}/status", ['item_status' => $status])->assertSessionHas('success');
            $this->assertSame($status, $order->fresh()->order_status);
        }

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(4, $buyer->notifications()->count());
    }

    // --- Accounts --------------------------------------------------------------------------

    public function test_password_reset_needs_the_emailed_token(): void
    {
        Notification::fake();
        $user = $this->role('buyer');

        $this->post('/forgot-password', ['email' => $user->email, 'phone' => $user->phone, 'password' => 'hacked123', 'password_confirmation' => 'hacked123'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));

        $reset = fn (string $token) => $this->post('/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'newpass123', 'password_confirmation' => 'newpass123']);
        $reset('wrong')->assertSessionHasErrors('email');

        Notification::assertSentTo($user, ResetPassword::class, function ($n) use ($reset) {
            $this->get("/reset-password/{$n->token}")->assertOk();
            $reset($n->token)->assertRedirect(route('login'));

            return true;
        });
        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_new_expert_waits_for_admin_verification(): void
    {
        $data = ['name' => 'New Expert', 'email' => 'new.expert@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123', 'role' => 'expert', 'phone' => '01700000001', 'district' => 'Dhaka'];
        $this->post('/register', $data)->assertSessionHasErrors('nid');
        $this->post('/register', $data + ['nid' => '1234567890'])->assertSessionHasNoErrors();
        $expert = User::where('email', $data['email'])->firstOrFail();

        $this->get('/expert/dashboard')->assertOk();
        $this->get('/expert/queries')->assertRedirect(route('expert.dashboard'));

        $this->actingAs($this->role('admin'))->post("/admin/users/{$expert->id}/verify");
        $this->actingAs($expert->fresh())->get('/expert/queries')->assertOk();
    }

    // --- Moderation, advice, reviews, articles ------------------------------------------------

    public function test_edited_crop_returns_to_moderation_but_price_change_does_not(): void
    {
        $crop = $this->crop();
        $edit = fn (array $d) => $this->actingAs($crop->farmer)->post("/farmer/crops/{$crop->id}", $d + [
            'category_id' => $crop->category_id, 'name_bn' => $crop->name_bn, 'name_en' => $crop->name_en, 'price' => $crop->price,
            'unit' => $crop->unit, 'stock' => $crop->stock, 'district' => $crop->district, 'location' => $crop->location, 'description' => $crop->description,
        ])->assertRedirect(route('farmer.crops'))->assertSessionHasNoErrors();

        $edit(['price' => 99]);
        $this->assertSame('approved', $crop->fresh()->status);
        $edit(['name_bn' => 'অন্য ফসল']);
        $this->assertSame('pending', $crop->fresh()->status);

        $this->actingAs($this->role('admin'))->post("/admin/crops/{$crop->id}/reject", ['admin_notes' => 'ছবি অস্পষ্ট']);
        $this->assertSame('ছবি অস্পষ্ট', $crop->fresh()->admin_notes);
        $edit(['price' => 90]);
        $this->assertSame('pending', $crop->fresh()->status);
    }

    public function test_only_real_customers_review_and_only_once(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $crop = $this->crop();
        $review = fn (int $stars) => $this->actingAs($buyer)->post("/marketplace/{$crop->id}/review", ['rating' => $stars, 'comment' => 'ok']);
        $mine = Review::where('user_id', $buyer->id);

        $review(1)->assertSessionHas('error');
        $this->assertSame(0, $mine->count());

        $order = $this->order($buyer, $crop);
        OrderItem::where('order_id', $order->id)->update(['item_status' => 'delivered']);
        $review(4);
        $review(5);
        $this->assertSame([5], $mine->pluck('rating')->all());
        $this->assertGreaterThan(0, $crop->farmer->rating()['count']);
    }

    public function test_expert_privacy_and_farmer_rating(): void
    {
        $farmer = User::factory()->create(['role' => 'farmer', 'session_expires_at' => now()->addDay()]);
        [$expert, $other] = User::where('role', 'expert')->take(2)->get();
        $advice = AdviceRequest::create(['farmer_id' => $farmer->id, 'expert_id' => $expert->id, 'crop_name' => 'আলু', 'title' => 'পচন', 'description' => 'পাতা কালো', 'status' => 'pending']);

        $this->actingAs($farmer)->post("/farmer/consultation/{$advice->id}/rate", ['rating' => 5])->assertNotFound();
        $this->actingAs($other)->get("/expert/queries/{$advice->id}")->assertNotFound();
        $this->actingAs($expert)->post("/expert/queries/{$advice->id}/reply", ['expert_reply' => 'ম্যানকোজেব স্প্রে করুন, প্রতি লিটারে ২ গ্রাম।'])->assertSessionHasNoErrors();
        $this->assertSame(1, $farmer->notifications()->count());

        $this->actingAs($farmer)->post("/farmer/consultation/{$advice->id}/rate", ['rating' => 3])->assertSessionHas('success');
        $this->post("/farmer/consultation/{$advice->id}/rate", ['rating' => 4]);
        $this->assertSame([4], Review::where('expert_id', $expert->id)->where('user_id', $farmer->id)->pluck('rating')->all());
        $this->get('/farmer/consultation')->assertOk();
    }

    public function test_articles_need_login_to_read(): void
    {
        $id = Article::first()->id;
        $this->get("/articles/{$id}")->assertRedirect(route('login'));
        $this->actingAs($this->role('buyer'))->get("/articles/{$id}")->assertOk();
    }

    // --- Weather, prices, notifications, language -----------------------------------------------

    public function test_weather_alerts_and_failure(): void
    {
        $day = ['date' => '2026-12-29', 'max' => 25, 'min' => 15, 'rain_mm' => 0.0, 'wind' => 10, 'code' => 1, 'rain_chance' => 0];
        $this->assertCount(0, WeatherService::alerts([$day]));
        $this->assertCount(1, WeatherService::alerts([['rain_mm' => 60.0] + $day]));
        $this->assertCount(1, WeatherService::alerts([['code' => 95] + $day]));
        $this->assertCount(1, WeatherService::alerts([['min' => 9] + $day]));

        $this->get('/weather?district=Bogura')->assertOk()->assertSee('24°C');
        $this->actingAs($this->role('farmer'))->get('/farmer/dashboard')->assertOk()->assertSee('24°C');
    }

    public function test_the_visitors_browser_brings_the_forecast_when_the_server_is_refused(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(['*' => Http::response('', 429)]);
        $this->get('/weather?district=Sylhet')->assertOk()->assertSee('data-weather-fetch');

        $week = fn ($v) => array_fill(0, 7, $v);
        $forecast = [
            'current' => ['temperature_2m' => 19.4, 'relative_humidity_2m' => 70, 'weather_code' => 0, 'wind_speed_10m' => 8],
            'daily' => ['time' => array_map(fn ($d) => now()->addDays($d)->toDateString(), range(0, 6)), 'weather_code' => $week(0), 'temperature_2m_max' => $week(26),
                'temperature_2m_min' => $week(14), 'precipitation_probability_max' => $week(null), 'precipitation_sum' => $week(0), 'wind_speed_10m_max' => $week(12)],
        ];
        $this->postJson('/weather', ['district' => 'Sylhet', 'forecast' => $forecast])->assertNoContent();
        $this->get('/weather?district=Sylhet')->assertOk()->assertSee('19°C')->assertDontSee('data-weather-fetch');

        $this->postJson('/weather', ['district' => 'Nowhere', 'forecast' => $forecast])->assertUnprocessable();
        $forecast['daily']['time'][0] = '<script>';
        $this->postJson('/weather', ['district' => 'Sylhet', 'forecast' => $forecast])->assertUnprocessable();

        // Another visitor must not get it
        session()->flush();
        $this->get('/weather?district=Sylhet')->assertDontSee('19°C');
    }

    public function test_weather_page_is_honest_when_the_service_is_down(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(['*' => Http::response('', 500)]);
        $this->get('/weather?district=Sylhet')->assertOk()->assertSee(__('আবহাওয়ার তথ্য এখন পাওয়া যাচ্ছে না। কিছুক্ষণ পর আবার দেখুন।'))->assertDontSee('°C');
    }

    public function test_admin_price_entry_feeds_trend_and_chart(): void
    {
        $row = ['crop_name_bn' => 'গম', 'crop_name_en' => 'Wheat', 'market_name_bn' => 'টেস্ট', 'market_name_en' => 'Test Market', 'district' => 'Bogura', 'unit' => 'kg', 'retail_price' => 60];
        $this->actingAs($this->role('admin'))->get('/admin/market-prices')->assertOk();
        $this->post('/admin/market-prices', $row + ['wholesale_price' => 45, 'price_date' => now()->toDateString()])->assertSessionHasNoErrors();
        $this->post('/admin/market-prices', $row + ['wholesale_price' => 40, 'price_date' => now()->subDay()->toDateString()]);
        $this->post('/admin/market-prices', $row + ['wholesale_price' => 50, 'price_date' => now()->toDateString()]);

        $prices = MarketPrice::where('market_name_en', 'Test Market')->orderBy('price_date')->get();
        $this->assertSame(['stable', 'up'], $prices->pluck('trend')->all());
        $this->get('/market-prices?crop=Wheat&district=Bogura')->assertOk()
            ->assertViewHas('history', fn ($h) => $h->pluck('wholesale')->all() === [40.0, 50.0])
            ->assertViewHas('averages', fn ($a) => (float) $a->firstWhere('crop_name_en', 'Wheat')->wholesale === 50.0);
    }

    public function test_notifications_belong_to_their_owner(): void
    {
        $buyer = $this->role('buyer');
        $order = $this->order($buyer, $this->crop());
        $n = $buyer->notifications()->first();

        $this->actingAs($this->role('expert'))->get("/notifications/{$n->id}")->assertNotFound();
        $this->actingAs($buyer)->get('/notifications')->assertOk()->assertSee($order->order_number);
        $this->get("/notifications/{$n->id}")->assertRedirect(route('order.tracking', $order->id));
        $this->assertNotNull($n->fresh()->read_at);
    }

    public function test_every_bangla_key_has_an_english_translation(): void
    {
        $en = json_decode(file_get_contents(lang_path('en.json')), true);
        $missing = [];
        foreach ([resource_path('views'), app_path()] as $dir) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)) as $file) {
                preg_match_all("/__\('((?:[^'\\\\]|\\\\.)*)'\)/", file_get_contents($file), $m);
                foreach ($m[1] as $key) {
                    $key = stripslashes($key);
                    if (preg_match('/\p{Bengali}/u', $key) && !isset($en[$key])) {
                        $missing[] = $key;
                    }
                }
            }
        }
        $this->assertSame([], array_values(array_unique($missing)));
    }

    public function test_payment_pages_warn_that_the_site_is_a_demo_until_there_is_a_merchant_number(): void
    {
        $warning = 'এটি ডেমো সাইট, আসল টাকা পাঠাবেন না।';
        $buyer = $this->role('buyer');
        $this->actingAs($buyer)->post('/cart/add', ['item_type' => 'crop', 'product_id' => \App\Models\Product::where('status', 'approved')->value('id'), 'quantity' => 1]);
        $this->get('/checkout')->assertOk()->assertSee($warning)->assertDontSee('01700574744');
        $this->actingAs($this->role('farmer'))->get('/farmer/consultation/pass')->assertOk()->assertSee($warning)->assertDontSee('01700574744');

        config(['services.merchant_number' => '01XXXXXXXXX']);
        $this->get('/farmer/consultation/pass')->assertSee('01XXXXXXXXX')->assertDontSee($warning);
    }
}
