<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    // Pastikan field ini sesuai dengan kolom di migration heroes
    protected $fillable = [
        'name',
        'base_hp',
        'base_attack',
        'passive_skill',
        'image'
    ];
}
