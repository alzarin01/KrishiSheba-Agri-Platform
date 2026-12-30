<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Thirteen more demo crops, each from a district that grows it. Safe to run again: a crop that exists is left alone.
 * php artisan db:seed --class=MoreCropsSeeder
 */
class MoreCropsSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = User::where('role', 'farmer')->orderBy('id')->take(2)->pluck('id');
        $categories = Category::pluck('id', 'slug');
        if ($farmers->isEmpty() || $categories->isEmpty()) {
            return;
        }

        // The last one is the newest, so it takes the large place on the homepage
        $crops = [
            // farmer, category, English, Bangla, price, unit, stock, district, upazila, days since harvest, description
            [1, 'paddy-grains', 'Thakurgaon Wheat', 'ঠাকুরগাঁওয়ের গম', 45, 'kg', 900, 'Thakurgaon', 'Pirganj', 20, 'Sun-dried wheat, cleaned and packed in 50 kg sacks. Good for atta.'],
            [1, 'paddy-grains', 'Dinajpur Maize', 'দিনাজপুরের ভুট্টা', 34, 'kg', 1500, 'Dinajpur', 'Birganj', 15, 'Dry shelled maize for flour or poultry feed.'],
            [0, 'paddy-grains', 'Red Lentils', 'ফরিদপুরের মসুর ডাল', 135, 'kg', 220, 'Faridpur', 'Madhukhali', 25, 'Small-grain deshi lentils, split and hulled. They cook fast and need no soaking.'],
            [1, 'cash-crops-jute', 'Faridpur Tossa Jute', 'ফরিদপুরের তোষা পাট', 78, 'kg', 2000, 'Faridpur', 'Nagarkanda', 40, 'Retted in clean water, washed and dried. Long golden fibre, sold by the kilo.'],
            [0, 'cash-crops-jute', 'Ullapara Mustard Seed', 'উল্লাপাড়ার সরিষা', 95, 'kg', 600, 'Sirajganj', 'Ullapara', 18, 'This season\'s mustard seed, dry enough to press for oil.'],
            [0, 'spices-herbs', 'Chalan Beel Garlic', 'চলন বিলের দেশি রসুন', 205, 'kg', 180, 'Natore', 'Baraigram', 22, 'Deshi garlic grown under straw in Chalan Beel. Small cloves, strong smell.'],
            [1, 'spices-herbs', 'Hill Ginger', 'রাঙামাটির পাহাড়ি আদা', 190, 'kg', 160, 'Rangamati', 'Naniarchar', 10, 'Hill-grown ginger with thin skin. Washed and air-dried after digging.'],
            [1, 'fresh-vegetables', 'Narsingdi Bitter Gourd', 'নরসিংদীর করলা', 60, 'kg', 140, 'Narsingdi', 'Raipura', 1, 'Picked young in the morning, before the seeds turn hard.'],
            [0, 'fresh-vegetables', 'Singair Carrots', 'সিঙ্গাইরের গাজর', 40, 'kg', 700, 'Manikganj', 'Singair', 3, 'Winter carrots from Singair, washed and sorted by size.'],
            [0, 'fresh-vegetables', 'Jashore Cabbage', 'যশোরের বাঁধাকপি', 25, 'piece', 400, 'Jashore', 'Jashore Sadar', 2, 'Tight heads of about one and a half kilos each.'],
            [1, 'fresh-vegetables', 'Cumilla Cucumber', 'কুমিল্লার কচি শসা', 45, 'kg', 260, 'Cumilla', 'Chandina', 1, 'Crisp cucumbers for salad, picked the day before they are sent.'],
            [0, 'organic-fruits', 'Narsingdi Sagar Banana', 'নরসিংদীর সাগর কলা', 10, 'piece', 1500, 'Narsingdi', 'Monohardi', 2, 'Sagar bananas cut just before ripening, so they last a few days at home.'],
            [1, 'fresh-vegetables', 'Godagari Tomatoes', 'গোদাগাড়ীর পাকা টমেটো', 50, 'kg', 550, 'Rajshahi', 'Godagari', 1, 'Field-ripened tomatoes, firm enough to travel. Sorted into 25 kg crates.'],
        ];

        foreach ($crops as $i => [$farmer, $category, $en, $bn, $price, $unit, $stock, $district, $upazila, $days, $text]) {
            $crop = Product::firstOrNew(['name_en' => $en, 'district' => $district]);
            if ($crop->exists) {
                continue;
            }
            $crop->fill([
                'farmer_id' => $farmers[$farmer] ?? $farmers[0], 'category_id' => $categories[$category], 'name_bn' => $bn, 'description' => $text,
                'price' => $price, 'unit' => $unit, 'stock' => $stock, 'location' => "{$upazila}, {$district}",
                'harvest_date' => now()->subDays($days), 'status' => 'approved',
            ]);
            $crop->created_at = now()->subMinutes(count($crops) - $i);
            $crop->save();
        }
    }
}
