<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Sesi Battle
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Link ke tabel user Anda
            $table->foreignId('hero_id')->constrained('heroes');
            $table->foreignId('monster_id')->constrained('monsters');
            $table->foreignId('quiz_id')->constrained('quizzes'); // Agar tahu lagi main quiz apa

            // Status Game Real-time
            $table->integer('hero_hp');
            $table->integer('monster_hp');
            $table->integer('score')->default(0);
            $table->enum('status', ['ongoing', 'win', 'lose'])->default('ongoing');

            // Statistik Sesi Ini
            $table->integer('total_questions')->default(0);
            $table->integer('correct_answers')->default(0);
            $table->integer('wrong_answers')->default(0);

            $table->timestamps();
        });

        // 2. Log Detail Battle (Opsional - untuk analisis jawaban per soal)
        Schema::create('battle_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_id')->constrained('battles')->onDelete('cascade');
            $table->foreignId('question_id')->nullable()->constrained('quiz_questions');
            $table->enum('answer_status', ['correct', 'wrong', 'timeout']);
            $table->integer('damage_dealt')->default(0); // Damage ke monster
            $table->integer('damage_taken')->default(0);  // Damage ke hero
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('battle_logs');
        Schema::dropIfExists('battles');
    }
};
