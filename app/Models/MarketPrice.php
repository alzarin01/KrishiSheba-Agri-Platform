<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'crop_name_en',
        'crop_name_bn',
        'market_name_en',
        'market_name_bn',
        'district',
        'wholesale_price',
        'retail_price',
        'unit',
        'trend',
        'price_date',
    ];

    protected function casts(): array
    {
        return [
            'wholesale_price' => 'decimal:2',
            'retail_price' => 'decimal:2',
            'price_date' => 'date',
        ];
    }
}
