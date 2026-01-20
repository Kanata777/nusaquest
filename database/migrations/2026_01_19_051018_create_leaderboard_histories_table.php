<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leaderboard_history', function (Blueprint $table) {
            $table->id();
            $table->string('period_name'); // Contoh: "Season 1 - Januari 2026"
            $table->date('start_date');
            $table->date('end_date');

            // Menyimpan data juara dalam format JSON (Juara 1, 2, 3)
            // Contoh: [{"user_id": 1, "xp": 5000}, {"user_id": 5, "xp": 4000}]
            $table->json('winners_data');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaderboard_histories');
    }
};
