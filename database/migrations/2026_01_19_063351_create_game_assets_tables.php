<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Heroes (Karakter Pemain)
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('base_hp')->default(100);
            $table->integer('base_attack')->default(10);
            $table->string('passive_skill')->nullable(); // Deskripsi skill
            $table->string('image')->nullable(); // Path gambar sprite
            $table->timestamps();
        });

        // 2. Monsters (Lawan)
        Schema::create('monsters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('base_attack')->default(10);
            $table->string('special_skill')->nullable();
            $table->string('image')->nullable(); // Path gambar sprite
            // Relasi opsional: Monster khusus kategori tertentu
            $table->foreignId('category_id')->nullable()->constrained('quiz_categories');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monsters');
        Schema::dropIfExists('heroes');
    }
};
