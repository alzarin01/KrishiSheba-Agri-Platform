<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'order_number',
        'total_amount',
        'delivery_fee',
        'grand_total',
        'payment_method',
        'payment_status',
        'trx_id',
        'order_status',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_district',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canBeCancelled(): bool
    {
        if ($this->order_status === 'cancelled') {
            return false;
        }
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();
        if ($items->isEmpty()) {
            return $this->order_status === 'pending';
        }
        return $items->every(fn (OrderItem $item) => ($item->item_status ?: 'pending') === 'pending');
    }

    /**
     * Recompute the overall order_status accurately from all order_items.
     */
    public function syncOrderStatus(): string
    {
        $items = $this->items()->get();

        if ($items->isEmpty()) {
            return $this->order_status;
        }

        $statuses = $items->map(fn ($i) => $i->item_status ?: 'pending');

        if ($statuses->every(fn ($s) => $s === 'cancelled')) {
            $computed = 'cancelled';
        } else {
            $active = $statuses->filter(fn ($s) => $s !== 'cancelled')->values();

            if ($active->every(fn ($s) => $s === 'delivered')) {
                $computed = 'delivered';
            } elseif ($active->contains('delivered')) {
                $computed = 'partially_delivered';
            } elseif ($active->every(fn ($s) => $s === 'shipped')) {
                $computed = 'shipped';
            } elseif ($active->contains('shipped')) {
                $computed = 'partially_shipped';
            } elseif ($active->every(fn ($s) => $s === 'confirmed')) {
                $computed = 'confirmed';
            } elseif ($active->contains('confirmed')) {
                $computed = 'partially_confirmed';
            } else {
                $computed = 'pending';
            }
        }

        $this->order_status = $computed;

        // Cash on delivery is collected once everything has been delivered.
        if ($computed === 'delivered' && $this->payment_method === 'cod' && $this->payment_status === 'unpaid') {
            $this->payment_status = 'paid';
        }

        if ($this->isDirty()) {
            $this->save();
        }

        return $computed;
    }
}
