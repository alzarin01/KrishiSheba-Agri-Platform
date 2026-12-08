<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('crop_type');
            $table->string('disease_name_en');
            $table->string('disease_name_bn');
            $table->integer('confidence')->default(90);
            $table->string('image_path')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('treatment_organic')->nullable();
            $table->text('treatment_chemical')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_diagnoses');
    }
};
