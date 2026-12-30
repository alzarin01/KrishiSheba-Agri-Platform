<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    // Tests run on an in-memory database (see phpunit.xml), never on the real one.
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(['api.open-meteo.com/*' => Http::response($this->weatherPayload())]);
    }

    protected function weatherPayload(array $daily = []): array
    {
        $days = collect(range(0, 6))->map(fn ($i) => now()->addDays($i)->toDateString())->all();

        return [
            'current' => ['temperature_2m' => 24.4, 'relative_humidity_2m' => 61, 'weather_code' => 1, 'wind_speed_10m' => 7.2],
            'daily' => $daily + [
                'time' => $days,
                'weather_code' => array_fill(0, 7, 1),
                'temperature_2m_max' => array_fill(0, 7, 27.0),
                'temperature_2m_min' => array_fill(0, 7, 15.0),
                'precipitation_probability_max' => array_fill(0, 7, 5),
                'precipitation_sum' => array_fill(0, 7, 0.0),
                'wind_speed_10m_max' => array_fill(0, 7, 12.0),
            ],
        ];
    }
}
