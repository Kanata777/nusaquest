<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Battle extends Model
{
    use HasFactory;

    // Izinkan semua kolom diisi (Mass Assignment)
    protected $guarded = ['id']; 

    // Relasi ke User (Pemain)
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Hero (Karakter yang dipakai)
    public function hero() {
        return $this->belongsTo(Hero::class);
    }

    // Relasi ke Monster (Lawan)
    public function monster() {
        return $this->belongsTo(Monster::class);
    }

    // Relasi ke Quiz (Soal yang sedang dimainkan)
    public function quiz() {
        return $this->belongsTo(Quiz::class);
    }
}