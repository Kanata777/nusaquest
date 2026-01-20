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
        Schema::table('users', function (Blueprint $table) {
            // Menambah kolom XP dengan default 0
            $table->integer('xp')->default(0)->after('email');

            // (Opsional) Sekalian tambah Gems/Hearts jika mau
            $table->integer('gems')->default(0)->after('xp');
            $table->integer('hearts')->default(5)->after('gems');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['xp', 'gems', 'hearts']);
        });
    }
};
