<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Live 7-day district forecast from Open-Meteo (free, no API key).
 */
class WeatherService
{
    private const CACHE_MINUTES = 30;

    public static function resolveDistrict(?string $district): string
    {
        return $district && array_key_exists($district, config('districts')) ? $district : 'Dhaka';
    }

    /**
     * @return array|null null when the weather service cannot be reached
     */
    public function forecast(string $district): ?array
    {
        $key = 'weather.' . md5($district);

        if ($cached = Cache::get($key)) {
            return $cached;
        }

        // A forecast this visitor's own browser fetched (see the weather-fetch component)
        $own = session($key);
        if ($own && $own['until'] > now()->timestamp) {
            return $own['forecast'];
        }

        if (Cache::has("{$key}.down")) {
            return null;
        }

        try {
            $data = Http::connectTimeout(4)->timeout(6)->acceptJson()->get(self::url($district))->throw()->json();

            $forecast = $this->normalise($data);
        } catch (\Throwable $e) {
            Log::warning('Weather service unavailable: ' . $e->getMessage());
            Cache::put("{$key}.down", true, now()->addMinute());

            return null;
        }

        Cache::put($key, $forecast, now()->addMinutes(self::CACHE_MINUTES));

        return $forecast;
    }

    public static function url(string $district): string
    {
        $place = config('districts')[$district];

        return 'https://api.open-meteo.com/v1/forecast?' . http_build_query([
            'latitude' => $place['lat'],
            'longitude' => $place['lon'],
            'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
            'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,precipitation_sum,wind_speed_10m_max',
            'timezone' => 'Asia/Dhaka',
            'forecast_days' => 7,
        ]);
    }

    /**
     * Keeps a forecast sent by the visitor's browser, in that visitor's session only:
     * it could be made up, so nobody else ever sees it.
     */
    public function keepForVisitor(string $district, array $data): void
    {
        session(['weather.' . md5($district) => [
            'until' => now()->addMinutes(self::CACHE_MINUTES)->timestamp,
            'forecast' => $this->normalise($data),
        ]]);
    }

    private function normalise(array $data): array
    {
        $current = $data['current'];
        $daily = $data['daily'];
        $days = [];

        foreach ($daily['time'] as $i => $date) {
            $days[] = [
                'date' => $date,
                'max' => (int) round($daily['temperature_2m_max'][$i]),
                'min' => (int) round($daily['temperature_2m_min'][$i]),
                'rain_chance' => (int) ($daily['precipitation_probability_max'][$i] ?? 0),
                'rain_mm' => (float) ($daily['precipitation_sum'][$i] ?? 0),
                'wind' => (int) round($daily['wind_speed_10m_max'][$i] ?? 0),
                'code' => (int) $daily['weather_code'][$i],
            ] + self::describe((int) $daily['weather_code'][$i]);
        }

        return [
            'temp' => (int) round($current['temperature_2m']),
            'humidity' => (int) $current['relative_humidity_2m'],
            'wind' => (int) round($current['wind_speed_10m']),
            'rain_chance' => $days[0]['rain_chance'],
            'updated_at' => now()->format('h:i A'),
            'days' => $days,
            'alerts' => self::alerts($days),
            'advice' => self::advice($days),
        ] + self::describe((int) $current['weather_code']);
    }

    /**
     * WMO weather code to icon and bilingual label.
     */
    public static function describe(int $code): array
    {
        [$icon, $bn, $en] = match (true) {
            $code === 0 => ['fa-sun', 'পরিষ্কার আকাশ', 'Clear sky'],
            $code <= 2 => ['fa-cloud-sun', 'আংশিক মেঘলা', 'Partly cloudy'],
            $code === 3 => ['fa-cloud', 'মেঘলা', 'Overcast'],
            $code <= 48 => ['fa-smog', 'কুয়াশা', 'Fog'],
            $code <= 57 => ['fa-cloud-rain', 'গুঁড়ি গুঁড়ি বৃষ্টি', 'Drizzle'],
            $code <= 67 => ['fa-cloud-rain', 'বৃষ্টি', 'Rain'],
            $code <= 77 => ['fa-snowflake', 'তুষার', 'Snow'],
            $code <= 82 => ['fa-cloud-showers-heavy', 'মুষলধারে বৃষ্টি', 'Rain showers'],
            default => ['fa-cloud-bolt', 'বজ্রঝড়', 'Thunderstorm'],
        };

        return ['icon' => $icon, 'condition_bn' => $bn, 'condition_en' => $en];
    }

    /**
     * Warnings for the next 3 days.
     */
    public static function alerts(array $days): array
    {
        $alerts = [];

        foreach (array_slice($days, 0, 3) as $d) {
            $on = \Carbon\Carbon::parse($d['date'])->format('d M');

            if ($d['rain_mm'] >= 44) {
                $alerts['rain'] ??= ['icon' => 'fa-cloud-showers-heavy',
                    'bn' => "ভারী বৃষ্টির সতর্কতা ({$on}): প্রায় {$d['rain_mm']} মিমি। জমির পানি নিষ্কাশনের নালা পরিষ্কার রাখুন, স্প্রে ও সার প্রয়োগ বন্ধ রাখুন।",
                    'en' => "Heavy rain warning ({$on}): about {$d['rain_mm']} mm. Clear drainage channels and hold off spraying and fertilizer."];
            }
            if ($d['code'] >= 95 || $d['wind'] >= 60) {
                $alerts['storm'] ??= ['icon' => 'fa-cloud-bolt',
                    'bn' => "ঝড়/বজ্রপাতের সতর্কতা ({$on}): বাতাস ঘণ্টায় {$d['wind']} কিমি পর্যন্ত। খোলা মাঠে কাজ এড়িয়ে চলুন, পাকা ফসল দ্রুত ঘরে তুলুন।",
                    'en' => "Storm warning ({$on}): wind up to {$d['wind']} km/h. Avoid open fields and bring in ripe crops."];
            }
            if ($d['min'] <= 10) {
                $alerts['cold'] ??= ['icon' => 'fa-temperature-arrow-down',
                    'bn' => "শৈত্যপ্রবাহের সতর্কতা ({$on}): সর্বনিম্ন {$d['min']}°সে। বোরো বীজতলা রাতে স্বচ্ছ পলিথিনে ঢেকে রাখুন।",
                    'en' => "Cold wave warning ({$on}): low of {$d['min']}°C. Cover Boro seedbeds with clear polythene at night."];
            }
            if ($d['max'] >= 38) {
                $alerts['heat'] ??= ['icon' => 'fa-temperature-arrow-up',
                    'bn' => "তাপপ্রবাহের সতর্কতা ({$on}): সর্বোচ্চ {$d['max']}°সে। সকালে বা বিকেলে সেচ দিন।",
                    'en' => "Heat wave warning ({$on}): high of {$d['max']}°C. Irrigate early morning or late afternoon."];
            }
        }

        return array_values($alerts);
    }

    private static function advice(array $days): array
    {
        $next = collect($days)->take(3);

        if ($next->max('rain_chance') >= 60) {
            return ['bn' => 'আগামী ৩ দিনে বৃষ্টির সম্ভাবনা বেশি। বালাইনাশক স্প্রে ও সেচ পিছিয়ে দিন।',
                'en' => 'Rain is likely in the next 3 days. Delay pesticide spraying and irrigation.'];
        }
        if ($next->contains(fn ($d) => in_array($d['code'], [45, 48], true))) {
            return ['bn' => 'কুয়াশার সম্ভাবনা আছে। আলু ও টমেটোতে নাবি ধসার লক্ষণ নিয়মিত পরীক্ষা করুন।',
                'en' => 'Fog is expected. Check potato and tomato regularly for late blight.'];
        }
        if ($next->sum('rain_mm') < 1) {
            return ['bn' => 'আগামী ৩ দিন আবহাওয়া শুষ্ক থাকবে। ফসল কাটা, শুকানো ও স্প্রে করার উপযুক্ত সময়; প্রয়োজনে সেচ দিন।',
                'en' => 'Dry weather for the next 3 days. Good time to harvest, dry and spray; irrigate if needed.'];
        }

        return ['bn' => 'হালকা বৃষ্টি হতে পারে। কাটা ফসল ঢেকে রাখুন এবং স্প্রে করার আগে পূর্বাভাস দেখে নিন।',
            'en' => 'Light rain is possible. Keep harvested crops covered and check the forecast before spraying.'];
    }
}
