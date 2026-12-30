<?php

namespace App\Support;

/**
 * Picks a representative photo (public/images) when a crop or supply has no uploaded picture.
 * First keyword match wins, so put the more specific names first.
 */
class StockPhoto
{
    private const CROPS = [
        'cherry-tomato' => ['cherry tomato', 'চেরি টমেটো'],
        'tomato' => ['tomato', 'টমেটো'],
        'mustard' => ['mustard', 'সরিষা'],
        'jute' => ['jute', 'পাট'],
        'cauliflower' => ['cauliflower', 'ফুলকপি'],
        'cabbage' => ['cabbage', 'বাঁধাকপি'],
        'bottle-gourd' => ['bottle gourd', 'bottle_gourd', 'লাউ'],
        'cucumber' => ['cucumber', 'শসা'],
        'bitter-gourd' => ['bitter gourd', 'bitter_gourd', 'করলা', 'উচ্ছে'],
        'brinjal' => ['brinjal', 'eggplant', 'aubergine', 'বেগুন'],
        'papaya' => ['papaya', 'পেঁপে'],
        'jackfruit' => ['jackfruit', 'কাঁঠাল'],
        'banana' => ['banana', 'কলা'],
        'mango' => ['mango', 'himsagar', 'langra', 'হিমসাগর', 'আম্রপালি', 'ল্যাংড়া', ' আম'],
        'carrot' => ['carrot', 'গাজর'],
        'lentil' => ['lentil', 'মসুর', 'ডাল'],
        'turmeric' => ['turmeric', 'হলুদ'],
        'ginger' => ['ginger', 'আদা'],
        'garlic' => ['garlic', 'রসুন'],
        'onion' => ['onion', 'পেঁয়াজ'],
        'chili' => ['chili', 'chilli', 'pepper', 'মরিচ'],
        'potato' => ['potato', 'আলু'],
        'maize' => ['maize', 'corn', 'ভুট্টা'],
        'wheat' => ['wheat', 'গম'],
        'paddy' => ['paddy', 'dhan', 'ধান'],
        'rice' => ['rice', 'miniket', 'চাল'],
    ];

    private const CATEGORIES = [
        'paddy-grains' => 'paddy',
        'fresh-vegetables' => 'vegetables',
        'organic-fruits' => 'fruits',
        'spices-herbs' => 'turmeric',
        'cash-crops-jute' => 'jute',
    ];

    private const SUPPLIES = [
        'vermicompost' => ['compost', 'কম্পোস্ট', 'কেঁচো'],
        'neem' => ['neem', 'নিম'],
        'sprayer' => ['spray', 'স্প্রে'],
    ];

    private const SUPPLY_TYPES = [
        'seed' => 'seed',
        'fertilizer' => 'fertilizer',
        'pesticide' => 'neem',
        'tool' => 'sprayer',
    ];

    private const ARTICLES = [
        'soil' => 'compost',
        'pest_control' => 'blight',
        'crop_cultivation' => 'transplanting',
    ];

    public static function crop(?string $name, ?string $categorySlug = null): string
    {
        $file = self::match(self::CROPS, $name) ?? self::CATEGORIES[$categorySlug] ?? 'vegetables';

        return asset("images/crops/{$file}.webp");
    }

    public static function supply(?string $name, ?string $type = null): string
    {
        $file = self::match(self::SUPPLIES, $name) ?? self::SUPPLY_TYPES[$type] ?? 'seed';

        return asset("images/supplies/{$file}.webp");
    }

    public static function article(?string $category): string
    {
        return self::scene(self::ARTICLES[$category] ?? 'farmers');
    }

    public static function scene(string $name): string
    {
        return asset("images/scenes/{$name}.webp");
    }

    private static function match(array $map, ?string $name): ?string
    {
        // Leading space lets " আম" match a whole word start without catching "বাদাম".
        $name = ' ' . self::normalize(mb_strtolower((string) $name));
        foreach ($map as $file => $words) {
            foreach ($words as $word) {
                if (str_contains($name, self::normalize($word))) {
                    return $file;
                }
            }
        }

        return null;
    }

    /** য়, ড় and ঢ় can be typed as one character or two; compare them in one form. */
    private static function normalize(string $text): string
    {
        return strtr($text, ["\u{09DF}" => "\u{09AF}\u{09BC}", "\u{09DC}" => "\u{09A1}\u{09BC}", "\u{09DD}" => "\u{09A2}\u{09BC}"]);
    }
}
