<?php

namespace Database\Seeders;

use App\Models\MarketPrice;
use Illuminate\Database\Seeder;

/**
 * DEMO DATA: 13 earlier days of made-up prices for each crop and market, so the trend chart
 * has something to draw. Real prices are entered from Admin > Market prices.
 * Safe to run more than once: days that already have a price are skipped.
 */
class MarketPriceHistorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (MarketPrice::latestPerMarket()->get() as $latest) {
            $direction = ['up' => -1, 'down' => 1][$latest->trend] ?? 0;

            for ($ago = 1; $ago <= 13; $ago++) {
                $date = $latest->price_date->copy()->subDays($ago);
                $exists = MarketPrice::where('crop_name_en', $latest->crop_name_en)
                    ->where('market_name_en', $latest->market_name_en)
                    ->whereDate('price_date', $date)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $factor = 1 + $direction * $ago * 0.008 + sin($latest->id + $ago * 1.3) * 0.015;

                MarketPrice::create([
                    ...$latest->only(['crop_name_bn', 'crop_name_en', 'market_name_bn', 'market_name_en', 'district', 'unit', 'trend']),
                    'wholesale_price' => round($latest->wholesale_price * $factor, 2),
                    'retail_price' => round($latest->retail_price * $factor, 2),
                    'price_date' => $date,
                ]);
            }
        }
    }
}
