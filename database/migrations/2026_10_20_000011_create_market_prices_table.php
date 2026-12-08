<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_prices', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name_en');
            $table->string('crop_name_bn');
            $table->string('market_name_en');
            $table->string('market_name_bn');
            $table->string('district');
            $table->decimal('wholesale_price', 10, 2);
            $table->decimal('retail_price', 10, 2);
            $table->string('unit')->default('kg');
            $table->string('trend')->default('stable'); // up, down, stable
            $table->date('price_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_prices');
    }
};
