<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\PlatformNotification;
use Illuminate\Support\Facades\Log;

/**
 * Sends notifications without ever breaking the action that triggered them
 * (e.g. an unreachable mail server must not fail a checkout).
 */
class Notifier
{
    public const STATUS_BN = [
        'pending' => 'অপেক্ষমাণ',
        'confirmed' => 'নিশ্চিত',
        'shipped' => 'পাঠানো হয়েছে',
        'delivered' => 'ডেলিভারি সম্পন্ন',
        'cancelled' => 'বাতিল',
    ];

    public static function send(iterable|User|null $users, PlatformNotification $notification): void
    {
        $users = $users instanceof User ? [$users] : ($users ?? []);

        foreach ($users as $user) {
            try {
                $user->notify($notification);
            } catch (\Throwable $e) {
                Log::warning('Notification failed: ' . $e->getMessage());
            }
        }
    }

    public static function admins(PlatformNotification $notification): void
    {
        self::send(User::where('role', 'admin')->get(), $notification);
    }

    public static function orderPlaced(Order $order): void
    {
        $order->loadMissing(['buyer', 'items.farmer']);
        $track = route('order.tracking', $order->id, false);

        self::send($order->buyer, new PlatformNotification(
            'অর্ডার গ্রহণ করা হয়েছে', 'Order placed',
            "আপনার অর্ডার {$order->order_number} জমা হয়েছে। সর্বমোট ৳{$order->grand_total}।",
            "Your order {$order->order_number} has been placed. Total: BDT {$order->grand_total}.",
            $track, 'fa-receipt', true,
        ));

        foreach ($order->items->whereNotNull('farmer_id')->groupBy('farmer_id') as $items) {
            $names = $items->pluck('item_name')->join(', ');
            self::send($items->first()->farmer, new PlatformNotification(
                'নতুন অর্ডার এসেছে', 'New order received',
                "অর্ডার {$order->order_number}: {$names}",
                "Order {$order->order_number}: {$names}",
                route('farmer.orders', [], false), 'fa-box', true,
            ));
        }

        if ($order->items->contains('item_type', 'supply')) {
            self::admins(new PlatformNotification(
                'নতুন উপকরণ অর্ডার', 'New supply order',
                "অর্ডার {$order->order_number} এ কৃষি উপকরণ আছে।",
                "Order {$order->order_number} contains farming supplies.",
                route('admin.orders', [], false), 'fa-boxes-stacked',
            ));
        }
    }

    public static function itemStatusChanged(OrderItem $item): void
    {
        $order = $item->order;
        if (!$order) {
            return;
        }

        $bn = self::STATUS_BN[$item->item_status] ?? $item->item_status;

        self::send($order->buyer, new PlatformNotification(
            "অর্ডার আপডেট: {$bn}", 'Order update: ' . ucfirst($item->item_status),
            "{$order->order_number} এর '{$item->item_name}' এখন: {$bn}।",
            "'{$item->item_name}' in order {$order->order_number} is now {$item->item_status}.",
            route('order.tracking', $order->id, false), 'fa-truck-fast', true,
        ));
    }

    public static function orderCancelled(Order $order): void
    {
        $order->loadMissing('items.farmer');

        foreach ($order->items->whereNotNull('farmer_id')->groupBy('farmer_id') as $items) {
            self::send($items->first()->farmer, new PlatformNotification(
                'অর্ডার বাতিল হয়েছে', 'Order cancelled',
                "অর্ডার {$order->order_number} বাতিল হয়েছে, আপনার মজুদ ফেরত দেওয়া হয়েছে।",
                "Order {$order->order_number} was cancelled and your stock was restored.",
                route('farmer.orders', [], false), 'fa-ban', true,
            ));
        }
    }
}
