<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advice_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('expert_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('crop_name');
            $table->string('title');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->string('status')->default('pending'); // pending, answered
            $table->text('expert_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advice_requests');
    }
};
