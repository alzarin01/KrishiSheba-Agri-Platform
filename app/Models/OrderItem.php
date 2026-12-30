<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\StockPhoto;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    public const STATUS_RANKS = [
        'pending' => 1,
        'confirmed' => 2,
        'shipped' => 3,
        'delivered' => 4,
    ];

    protected $fillable = [
        'order_id',
        'item_type',
        'product_id',
        'supply_id',
        'farmer_id',
        'item_name',
        'unit_price',
        'quantity',
        'unit',
        'subtotal',
        'item_status',
    ];

    public function canTransitionTo(string $targetStatus): bool
    {
        $current = $this->item_status ?: 'pending';
        if ($current === 'cancelled' || $current === 'delivered') {
            return false;
        }
        if (!isset(self::STATUS_RANKS[$current], self::STATUS_RANKS[$targetStatus])) {
            return false;
        }
        return self::STATUS_RANKS[$targetStatus] >= self::STATUS_RANKS[$current];
    }

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'quantity' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    /** Photo of the bought item, also after its listing was deleted. */
    public function getPhotoUrlAttribute(): string
    {
        return $this->product?->photo_url ?? $this->supply?->photo_url
            ?? ($this->item_type === 'supply' ? StockPhoto::supply($this->item_name) : StockPhoto::crop($this->item_name));
    }
}
