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

    /**
     * Move a guest cart to the account that just logged in or registered.
     */
    public static function claimGuestCart(string $sessionId, int $userId): void
    {
        foreach (self::whereNull('user_id')->where('session_id', $sessionId)->get() as $item) {
            $existing = self::where('user_id', $userId)
                ->where('product_id', $item->product_id)
                ->where('supply_id', $item->supply_id)
                ->first();

            if ($existing) {
                $existing->update(['quantity' => $existing->quantity + $item->quantity]);
                $item->delete();
            } else {
                $item->update(['user_id' => $userId]);
            }
        }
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
