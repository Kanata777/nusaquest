<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\LearnMaterial;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'xp',     // <--- TAMBAHKAN INI
        'streak',
        'last_study_date',
        'gems',   // <--- OPSIONAL
        'hearts', // <--- OPSIONAL
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Tambahkan di dalam class User extends Authenticatable { ... }

   // Relasi Many-to-Many ke Materi yang sudah dibaca
    public function readMaterials()
    {
        return $this->belongsToMany(Material::class, 'user_read_materials', 'user_id', 'material_id')
                    ->withTimestamps();
    }
}
