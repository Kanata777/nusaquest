<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Model;

class user extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
