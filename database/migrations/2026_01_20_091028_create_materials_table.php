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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // sejarah, kuliner, adat, dll
            $table->enum('region', ['jateng', 'jabar', 'jatim']);
            $table->text('content'); // Isi materi panjang
            $table->string('image')->nullable(); // Path gambar
            $table->string('benefit_text')->nullable(); // Teks "Battle Insight"
            $table->integer('xp_reward')->default(50);
            $table->timestamps();
        });
        
        // Tabel Pivot untuk mencatat User yang sudah membaca Materi
        Schema::create('user_read_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_read_materials');
        Schema::dropIfExists('materials');
    }
};
