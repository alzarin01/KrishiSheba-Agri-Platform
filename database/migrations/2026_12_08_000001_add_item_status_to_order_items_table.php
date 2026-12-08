<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('item_status')->default('pending')->after('subtotal');
        });

        // Backfill existing order_items with their parent order's current status
        $orders = DB::table('orders')->select('id', 'order_status')->get();
        foreach ($orders as $order) {
            DB::table('order_items')
                ->where('order_id', $order->id)
                ->update(['item_status' => $order->order_status ?: 'pending']);
        }
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('item_status');
        });
    }
};
