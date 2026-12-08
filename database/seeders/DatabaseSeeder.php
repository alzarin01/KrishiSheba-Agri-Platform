<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supply;
use App\Models\Article;
use App\Models\AdviceRequest;
use App\Models\MarketPrice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users for all 4 roles
        $admin = User::create([
            'name' => 'KrishiSheba Admin',
            'email' => 'admin@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '01711000001',
            'nid' => '1995123456789',
            'district' => 'Dhaka',
            'address' => 'Motijheel Commercial Area, Dhaka',
            'is_verified' => true,
        ]);

        $expert1 = User::create([
            'name' => 'Dr. Md. Hasan Ali',
            'email' => 'dr.hasan@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'expert',
            'phone' => '01811000002',
            'nid' => '1982123456789',
            'district' => 'Gazipur',
            'address' => 'Agronomy Division, BARI, Gazipur',
            'expert_title' => 'Senior Agronomist & Soil Scientist',
            'expert_organization' => 'Bangladesh Agricultural Research Institute (BARI)',
            'is_verified' => true,
        ]);

        $expert2 = User::create([
            'name' => 'Dr. Farhana Rahman',
            'email' => 'dr.farhana@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'expert',
            'phone' => '01911000003',
            'nid' => '1988123456789',
            'district' => 'Dhaka',
            'expert_title' => 'Associate Professor of Plant Pathology',
            'expert_organization' => 'Sher-e-Bangla Agricultural University',
            'is_verified' => true,
        ]);

        $farmer1 = User::create([
            'name' => 'Md. Rahim Uddin',
            'email' => 'farmer.rahim@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01722000004',
            'nid' => '1976123456789',
            'district' => 'Bogura',
            'address' => 'Village: Gokul, Upazila: Shibganj, Bogura',
            'session_expires_at' => now()->addDays(6), // Active 7-day consultation pass
            'is_verified' => true,
        ]);

        $farmer2 = User::create([
            'name' => 'Karim Mia',
            'email' => 'farmer.karim@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'phone' => '01733000005',
            'nid' => '1984123456789',
            'district' => 'Dinajpur',
            'address' => 'Village: Pulhat, Sadar, Dinajpur',
            'session_expires_at' => now()->addDays(5),
            'is_verified' => true,
        ]);

        $buyer1 = User::create([
            'name' => 'Sumon Ahmed',
            'email' => 'buyer.sumon@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '01644000006',
            'nid' => '1998123456789',
            'district' => 'Dhaka',
            'address' => 'House 42, Road 11, Banani, Dhaka',
            'is_verified' => true,
        ]);

        $buyer2 = User::create([
            'name' => 'Tania Sultana',
            'email' => 'buyer.tania@krishisheba.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '01555000007',
            'nid' => '2000123456789',
            'district' => 'Chattogram',
            'address' => 'GEC Circle, Nasirabad, Chattogram',
            'is_verified' => true,
        ]);

        // 2. Categories
        $catGrains = Category::create([
            'name_en' => 'Paddy & Grains',
            'name_bn' => 'ধান ও দানাদার ফসল',
            'slug' => 'paddy-grains',
            'icon' => 'fa-wheat-awn',
        ]);

        $catVegetables = Category::create([
            'name_en' => 'Fresh Vegetables',
            'name_bn' => 'তাজা শাকসবজি',
            'slug' => 'fresh-vegetables',
            'icon' => 'fa-carrot',
        ]);

        $catFruits = Category::create([
            'name_en' => 'Organic Fruits',
            'name_bn' => 'ফলমূল',
            'slug' => 'organic-fruits',
            'icon' => 'fa-apple-whole',
        ]);

        $catSpices = Category::create([
            'name_en' => 'Spices & Herbs',
            'name_bn' => 'মসলা ও ভেষজ',
            'slug' => 'spices-herbs',
            'icon' => 'fa-pepper-hot',
        ]);

        $catCash = Category::create([
            'name_en' => 'Cash Crops & Jute',
            'name_bn' => 'অর্থকরী ও পাট',
            'slug' => 'cash-crops-jute',
            'icon' => 'fa-seedling',
        ]);

        // 3. Products (Crops)
        $crop1 = Product::create([
            'farmer_id' => $farmer2->id,
            'category_id' => $catGrains->id,
            'name_en' => 'Aromatic Miniket Premium Rice',
            'name_bn' => 'সুগন্ধি মিনিকেট প্রিমিয়াম চাল',
            'description' => 'Freshly husked directly from Dinajpur paddy fields. Pure, polished, long-grain rice with delightful natural aroma and minimal broken percentage.',
            'price' => 68.00,
            'unit' => 'kg',
            'stock' => 500.00,
            'district' => 'Dinajpur',
            'location' => 'Sadar Upazila, Dinajpur',
            'harvest_date' => now()->subDays(12),
            'status' => 'approved',
        ]);

        $crop2 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catVegetables->id,
            'name_en' => 'Native Diamond White Potato',
            'name_bn' => 'বগুড়ার দেশি ডায়মন্ড গোল আলু',
            'description' => 'Directly harvested from Mahasthangarh fertile alluvial plains in Bogura. Uniform shape, firm texture, ideal for everyday cooking and crisps.',
            'price' => 28.00,
            'unit' => 'kg',
            'stock' => 1200.00,
            'district' => 'Bogura',
            'location' => 'Shibganj, Bogura',
            'harvest_date' => now()->subDays(5),
            'status' => 'approved',
        ]);

        $crop3 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catSpices->id,
            'name_en' => 'Deshi Red Spicy Onion',
            'name_bn' => 'ফরিদপুরের খাঁটি দেশি লাল পেঁয়াজ',
            'description' => 'Strong pungency, dry outer layers, excellent storage shelf life. Harvested under organic supervision without synthetic preservatives.',
            'price' => 85.00,
            'unit' => 'kg',
            'stock' => 350.00,
            'district' => 'Faridpur',
            'location' => 'Bhanga, Faridpur',
            'harvest_date' => now()->subDays(8),
            'status' => 'approved',
        ]);

        $crop4 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catSpices->id,
            'name_en' => 'Fresh Bogura Green Chili',
            'name_bn' => 'বগুড়ার তাজা ঝাল কাঁচা মরিচ',
            'description' => 'Fresh, sharp spicy green chili hand-picked daily at dawn. High vitamin C content and rich pungent aroma.',
            'price' => 120.00,
            'unit' => 'kg',
            'stock' => 80.00,
            'district' => 'Bogura',
            'location' => 'Sariakandi, Bogura',
            'harvest_date' => now()->subDays(1),
            'status' => 'approved',
        ]);

        $crop5 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catVegetables->id,
            'name_en' => 'Fresh Winter Cauliflower',
            'name_bn' => 'তাজা শীতকালীন ফুলকপি',
            'description' => 'Snow-white, compact curds without yellowing. Grown with organic vermicompost in Jashore riverbanks.',
            'price' => 35.00,
            'unit' => 'piece',
            'stock' => 200.00,
            'district' => 'Jashore',
            'location' => 'Bagherpara, Jashore',
            'harvest_date' => now()->subDays(2),
            'status' => 'approved',
        ]);

        $crop6 = Product::create([
            'farmer_id' => $farmer2->id,
            'category_id' => $catFruits->id,
            'name_en' => 'Sweet Himsagar Mango',
            'name_bn' => 'রাজশাহীর মিষ্টি হিমসাগর আম',
            'description' => 'Carbide-free and naturally tree-ripened Himsagar mangoes from Chapainawabganj and Rajshahi orchards.',
            'price' => 110.00,
            'unit' => 'kg',
            'stock' => 400.00,
            'district' => 'Rajshahi',
            'location' => 'Bagha, Rajshahi',
            'harvest_date' => now()->subDays(4),
            'status' => 'approved',
        ]);

        $crop7 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catVegetables->id,
            'name_en' => 'Organic Purple Brinjal',
            'name_bn' => 'ময়মনসিংহের গোল বেগুন',
            'description' => 'Tender, glossy purple brinjal with small seeds, perfect for traditional Beguni and roasted mashed Bhorta.',
            'price' => 45.00,
            'unit' => 'kg',
            'stock' => 150.00,
            'district' => 'Mymensingh',
            'location' => 'Trishal, Mymensingh',
            'harvest_date' => now()->subDays(3),
            'status' => 'approved',
        ]);

        // Pending crops for Admin moderation queue
        $cropPending1 = Product::create([
            'farmer_id' => $farmer1->id,
            'category_id' => $catVegetables->id,
            'name_en' => 'Hydroponic Sweet Cherry Tomato',
            'name_bn' => 'আধুনিক হাইড্রোপনিক চেরি টমেটো',
            'description' => 'Pesticide-free hydroponically grown cluster cherry tomatoes with sweet burst flavor.',
            'price' => 180.00,
            'unit' => 'kg',
            'stock' => 50.00,
            'district' => 'Dhaka',
            'location' => 'Savar, Dhaka',
            'harvest_date' => now(),
            'status' => 'pending',
        ]);

        $cropPending2 = Product::create([
            'farmer_id' => $farmer2->id,
            'category_id' => $catVegetables->id,
            'name_en' => 'Farm Fresh Green Papaya',
            'name_bn' => 'কুমিল্লার তাজা কাঁচা পেঁপে',
            'description' => 'Firm, juicy green papaya ideal for healthy vegetable cooking and salads.',
            'price' => 30.00,
            'unit' => 'kg',
            'stock' => 250.00,
            'district' => 'Cumilla',
            'location' => 'Burichang, Cumilla',
            'harvest_date' => now()->subDays(1),
            'status' => 'pending',
        ]);

        // 4. Certified Agricultural Supplies (Admin-managed)
        Supply::create([
            'name_en' => 'Certified BRRI Dhan-28 Hybrid Seeds',
            'name_bn' => 'ব্রি ধান-২৮ প্রত্যায়িত উন্নত বীজ (১০ কেজি)',
            'category' => 'seed',
            'description' => '98% germination rate certified by BADC. Disease-resistant high-yielding Boro rice variety suitable for Bangladesh agro-climatic zones.',
            'price' => 450.00,
            'stock' => 85,
            'unit' => 'bag',
            'is_active' => true,
        ]);

        Supply::create([
            'name_en' => 'Organic Pure Vermicompost',
            'name_bn' => 'খাঁটি কেঁচো সার বা ভার্মিকম্পোস্ট (২৫ কেজি)',
            'category' => 'fertilizer',
            'description' => 'Rich in nitrogen, phosphorus, potash, and natural humus. Enhances soil aeration and water retention capacity without synthetic residues.',
            'price' => 380.00,
            'stock' => 120,
            'unit' => 'bag',
            'is_active' => true,
        ]);

        Supply::create([
            'name_en' => 'Zinc Sulphate Micronutrient Heptahydrate',
            'name_bn' => 'জিংক সালফেট মাইক্রোনিউট্রিয়েন্ট সার (১ কেজি)',
            'category' => 'fertilizer',
            'description' => 'Prevents zinc deficiency in rice and maize leaves (Khaira disease). Stimulates enzymatic growth and vegetative vigor.',
            'price' => 180.00,
            'stock' => 60,
            'unit' => 'packet',
            'is_active' => true,
        ]);

        Supply::create([
            'name_en' => 'Knapsack 16L Heavy-Duty Manual Sprayer',
            'name_bn' => '১৬ লিটার ন্যাপস্যাক ফসলি স্প্রে মেশিন',
            'category' => 'tool',
            'description' => 'Ergonomic backpack chemical sprayer with dual brass nozzle, stainless steel wand, and continuous pressure cylinder.',
            'price' => 1450.00,
            'stock' => 35,
            'unit' => 'piece',
            'is_active' => true,
        ]);

        Supply::create([
            'name_en' => 'Bio-Neem 10000 PPM Organic Pest Repellent',
            'name_bn' => 'জৈব নিম নির্যাস বালাইনাশক (৫০০ মি.লি.)',
            'category' => 'pesticide',
            'description' => 'Broad-spectrum organic azadirachtin insecticide. Safe for beneficial pollinators, effective against aphids, thrips, and mites.',
            'price' => 320.00,
            'stock' => 75,
            'unit' => 'bottle',
            'is_active' => true,
        ]);

        // 5. Expert Articles (Knowledge Hub)
        Article::create([
            'author_id' => $expert1->id,
            'title_en' => 'Modern Organic Fertilizer Application and Soil Health Revival',
            'title_bn' => 'আধুনিক জৈব সার প্রয়োগ পদ্ধতি ও মাটির উর্বরতা পুনরুদ্ধার',
            'category' => 'soil',
            'summary' => 'A comprehensive scientific guide for farmers on balancing soil pH, nitrogen fixation, and vermicompost timing across Bangladesh agro-ecological zones.',
            'content' => "মাটির স্বাস্থ্য ভালো না থাকলে কাঙ্ক্ষিত ফলন পাওয়া অসম্ভব। রাসায়নিক সারের অনিয়ন্ত্রিত ব্যবহারের কারণে আমাদের দেশের আবাদি জমির জৈব পদার্থের পরিমাণ আশঙ্কাজনকভাবে কমে ১.৫ শতাংশের নিচে নেমে এসেছে, যেখানে আদর্শ পরিমাণ হওয়া উচিত কমপক্ষে ৫ শতাংশ।\n\n১. ভার্মি কম্পোস্ট বা কেঁচো সার প্রয়োগ:\nজমির শেষ চাষের সময় বিঘা প্রতি ২৫০-৩০০ কেজি ট্রাইকো-কম্পোস্ট অথবা ভার্মি কম্পোস্ট মাটির সাথে ভালোভাবে মিশিয়ে দিতে হবে।\n\n২. সবুজ সার উৎপাদন:\nবর্ষা মৌসুমের শুরুতে জমিতে ধইঞ্চা বপন করে ৫০-৫৫ দিন বয়সে গাছে ফুল আসার আগেই তা চাষ দিয়ে মাটির সাথে মিশিয়ে দিলে মাটিতে বিপুল পরিমাণ নাইট্রোজেন যুক্ত হয়।\n\n৩. সুষম সার ব্যবস্থাপনা:\nমাটি পরীক্ষা করে সঠিক অনুপাতে ইউরিয়া, টিএসপি, এমওপি এবং জিপসাম ব্যবহার করুন। অপ্রয়োজনীয় ইউরিয়া সার ব্যবহারে শুধু পোকামাকড়ের উপদ্রব বৃদ্ধি পায়।",
            'views_count' => 142,
            'is_published' => true,
        ]);

        Article::create([
            'author_id' => $expert2->id,
            'title_en' => 'Safeguarding Winter Potatoes from Devastating Late Blight Disease',
            'title_bn' => 'কুয়াশাচ্ছন্ন শীতে আলুর নাবি ধসা (লেট ব্লাইট) রোগ দমন ও সুরক্ষা',
            'category' => 'pest_control',
            'summary' => 'Critical prevention timeline and organic + chemical fungicide management during dense winter fog and cloudy days.',
            'content' => "শীতকালে যখন টানা ২-৩ দিন কুয়াশা থাকে এবং তাপমাত্রা ১২-১৮ ডিগ্রি সেলসিয়াসের মধ্যে ওঠানামা করে, তখন ফাইটোপথোরা ইনফেস্ট্যান্স নামক ছত্রাকের কারণে আলুর লেট ব্লাইট রোগ অতি দ্রুত মহামারি আকারে ছড়িয়ে পড়ে।\n\nলক্ষণ:\nপাতার আগায় ও কিনারে জলছাপ দাগ পড়ে, যা দ্রুত কালো হয়ে যায়। সকালবেলা পাতার নিচে সাদা তুলার মতো ছত্রাকের স্তর দেখা যায়।\n\nপ্রতিরোধমূলক ব্যবস্থা:\n১. কুয়াশা পড়ার পূর্বাভাস পাওয়ার সাথে সাথেই ডায়থেন এম-৪৫ (ম্যানকোজেব) প্রতি লিটার পানিতে ২ গ্রাম হারে স্প্রে করুন।\n২. রোগ ইতিমধ্যে দেখা দিলে রিডোমিল গোল্ড বা এক্রোব্যাট এমজেড প্রতি লিটার পানিতে ২ গ্রাম মিশিয়ে ৭-১০ দিন পরপর ২ বার স্প্রে করুন।\n৩. বিকেলে বা স্যাঁতসেঁতে আবহাওয়ায় সেচ দেওয়া বন্ধ রাখুন।",
            'views_count' => 218,
            'is_published' => true,
        ]);

        Article::create([
            'author_id' => $expert1->id,
            'title_en' => 'Boro Rice Seedbed Management & Water Conservation Techniques',
            'title_bn' => 'বোরো ধানের আদর্শ বীজতলা পরিচর্যা ও পানি সাশ্রয়ী সেচ ব্যবস্থাপনা',
            'category' => 'crop_cultivation',
            'summary' => 'Step-by-step nursery seedling protection from cold injury and AWD (Alternate Wetting and Drying) water management.',
            'content' => "বোরো ধানের চারা সুস্থ ও সবল না হলে ফলন আশানুরূপ হয় না। তীব্র শৈত্যপ্রবাহ ও কুয়াশা থেকে বীজতলার চারা রক্ষা করা অত্যন্ত জরুরি।\n\n১. পলিথিন ছাউনি:\nরাত থেকে সকাল ১০টা পর্যন্ত স্বচ্ছ পলিথিন দিয়ে বীজতলা ঢেকে রাখলে চারায় ঠান্ডাজনিত হলুদ ভাব ও রোগ দূর হয়।\n\n২. ছাই প্রয়োগ:\nভোরের কুয়াশার পানি ঝেড়ে দিয়ে চারার ওপর শুকনো কাঠের ছাই ছিটিয়ে দিলে উষ্ণতা বজায় থাকে।\n\n৩. অল্টারনেট ওয়েটিং অ্যান্ড ড্রাইং (AWD):\nজমি সবসময় ডুবিয়ে না রেখে এডব্লিউডি নল ব্যবহার করে পর্যায়ক্রমে ভিজিয়ে ও শুকিয়ে সেচ দিলে ২৫-৩০% জ্বালানি ও পানি সাশ্রয় হয়।",
            'views_count' => 97,
            'is_published' => true,
        ]);

        // 6. Advice Requests (Q&A)
        AdviceRequest::create([
            'farmer_id' => $farmer1->id,
            'expert_id' => $expert2->id,
            'crop_name' => 'Potato',
            'title' => 'Leaves curling and edge water-soaked lesions',
            'description' => 'Dear Expert, my 45-day-old potato plot leaves have dark brownish patches starting from the margins. It has been foggy for 2 days. What should I apply immediately?',
            'status' => 'answered',
            'expert_reply' => 'Mr. Rahim, this is the classic onset of Potato Late Blight caused by prolonged humidity. Immediately spray Mancozeb (Dithane M-45 @ 2.5g/L) across the entire field. If spots have already spread to stems, switch to Metalaxyl + Mancozeb (Ridomil Gold @ 2g/L). Do not apply fresh irrigation for the next 4 days.',
            'replied_at' => now()->subDay(),
        ]);

        AdviceRequest::create([
            'farmer_id' => $farmer2->id,
            'expert_id' => $expert1->id,
            'crop_name' => 'Boro Rice',
            'title' => 'Spindle shaped brown patches on rice leaves',
            'description' => 'I noticed spindle shaped spots with gray center in my seedbed. Seedlings are turning yellow. Please advise.',
            'status' => 'answered',
            'expert_reply' => 'This is Rice Blast (Magnaporthe oryzae). Stop applying nitrogenous urea fertilizer immediately. Spray Tricyclazole 75 WP (Trooper / Beam @ 0.75g per liter of water) in the morning when the morning dew has evaporated. Repeat after 7 days.',
            'replied_at' => now()->subHours(18),
        ]);

        AdviceRequest::create([
            'farmer_id' => $farmer1->id,
            'expert_id' => null,
            'crop_name' => 'Brinjal',
            'title' => 'Wilted shoot tips with caterpillar inside',
            'description' => 'Top shoots of my eggplants are drooping and wilting every morning. I broke one stem and found a pinkish caterpillar inside.',
            'status' => 'pending',
        ]);

        // 7. Market Prices Tracker
        $today = Carbon::today();
        $marketData = [
            ['Miniket Rice (মিলগেট)', 'Miniket Rice', 'Dinajpur Central Rice Market', 'দিনাজপুর কেন্দ্রীয় চাল বাজার', 'Dinajpur', 64.00, 68.00, 'kg', 'stable'],
            ['Diamond Potato (পাইকারি)', 'Diamond Potato', 'Mahasthangarh Arat, Bogura', 'মহাস্থানগড় আড়ত, বগুড়া', 'Bogura', 24.00, 28.00, 'kg', 'down'],
            ['Deshi Red Onion (খুচরা)', 'Deshi Red Onion', 'Shyambazar Wholesale Market', 'শ্যামবাজার পাইকারি আড়ত', 'Dhaka', 75.00, 85.00, 'kg', 'up'],
            ['Green Chili (কাঁচা মরিচ)', 'Green Chili', 'Sariakandi Krishi Market', 'সারিয়াকান্দি কৃষি বাজার', 'Bogura', 100.00, 120.00, 'kg', 'down'],
            ['Cauliflower (ফুলকপি)', 'Cauliflower', 'Barobazar, Jashore', 'বারোবাজার, যশোর', 'Jashore', 25.00, 35.00, 'piece', 'stable'],
            ['Himsagar Mango (মৌসুমি)', 'Himsagar Mango', 'Baneswar Hat, Rajshahi', 'বানেশ্বর হাট, রাজশাহী', 'Rajshahi', 90.00, 110.00, 'kg', 'up'],
            ['Native Garlic (দেশি রসুন)', 'Native Garlic', 'Natore Krishi Arat', 'নাটোর কৃষি আড়ত', 'Natore', 180.00, 210.00, 'kg', 'stable'],
            ['Mustard Seed (সরিষা)', 'Mustard Seed', 'Sirajganj Market', 'সিরাজগঞ্জ বাজার', 'Sirajganj', 85.00, 95.00, 'kg', 'up'],
        ];

        foreach ($marketData as $row) {
            MarketPrice::create([
                'crop_name_bn' => $row[0],
                'crop_name_en' => $row[1],
                'market_name_en' => $row[2],
                'market_name_bn' => $row[3],
                'district' => $row[4],
                'wholesale_price' => $row[5],
                'retail_price' => $row[6],
                'unit' => $row[7],
                'trend' => $row[8],
                'price_date' => $today,
            ]);
        }

        // 8. Sample Order & Review
        $order = Order::create([
            'buyer_id' => $buyer1->id,
            'order_number' => 'KS-20261020-DEMO1',
            'total_amount' => 560.00,
            'delivery_fee' => 60.00,
            'grand_total' => 620.00,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'trx_id' => 'BKASH-89X72Q1M04',
            'order_status' => 'confirmed',
            'shipping_name' => $buyer1->name,
            'shipping_phone' => $buyer1->phone,
            'shipping_address' => $buyer1->address,
            'shipping_district' => $buyer1->district,
            'notes' => 'Please deliver in fresh jute sacks.',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'crop',
            'product_id' => $crop2->id,
            'farmer_id' => $farmer1->id,
            'item_name' => $crop2->name_en,
            'unit_price' => $crop2->price,
            'quantity' => 20.00,
            'unit' => 'kg',
            'subtotal' => 560.00,
        ]);

        Payment::create([
            'user_id' => $buyer1->id,
            'purpose' => 'order_payment',
            'order_id' => $order->id,
            'amount' => 620.00,
            'payment_method' => 'bkash',
            'trx_id' => 'BKASH-89X72Q1M04',
            'sender_phone' => $buyer1->phone,
            'status' => 'verified',
        ]);

        // Sample 100 BDT Consultation Pass Payment
        Payment::create([
            'user_id' => $farmer1->id,
            'purpose' => 'consultation_pass',
            'amount' => 100.00,
            'payment_method' => 'bkash',
            'trx_id' => 'BKASH-PASSEX7109',
            'sender_phone' => $farmer1->phone,
            'status' => 'verified',
        ]);

        Review::create([
            'user_id' => $buyer1->id,
            'product_id' => $crop2->id,
            'rating' => 5,
            'comment' => 'Outstanding quality potatoes! Delivered straight from Bogura farm in fresh condition. Middleman markup eliminated!',
        ]);
    }
}
