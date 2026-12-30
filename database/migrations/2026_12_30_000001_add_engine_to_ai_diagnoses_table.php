<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_diagnoses', function (Blueprint $table) {
            // "cnn" gives a real probability; "online" only says high, medium or low.
            $table->string('engine', 10)->default('cnn');
            $table->string('certainty', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ai_diagnoses', function (Blueprint $table) {
            $table->dropColumn(['engine', 'certainty']);
        });
    }
};
