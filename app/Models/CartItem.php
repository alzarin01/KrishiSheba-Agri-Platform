<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'item_type',
        'product_id',
        'supply_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }

    public function getSubtotal(): float
    {
        if ($this->item_type === 'supply' && $this->supply) {
            return (float) ($this->quantity * $this->supply->price);
        }
        if ($this->product) {
            return (float) ($this->quantity * $this->product->price);
        }
        return 0.0;
    }
}
