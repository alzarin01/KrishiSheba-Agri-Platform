<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kept_uploads', function (Blueprint $table) {
            $table->string('path')->primary();
            $table->longText('content');   // base64, so every database stores it the same way
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kept_uploads');
    }
};
