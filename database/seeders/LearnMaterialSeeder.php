<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LearnMaterial;

class LearnMaterialSeeder extends Seeder
{
    public function run(): void
    {
        // DATA JAWA TENGAH
        $jateng = [
            [
                'title' => 'Gudeg Jogja',
                'slug' => 'gudeg-jogja',
                'region' => 'jateng',
                'category' => 'kuliner',
                'image_url' => 'https://placehold.co/600x400/orange/white?text=Gudeg',
                'summary' => 'Sejarah manisnya kuliner Jawa dan nangka muda.',
                'content' => 'Gudeg adalah makanan khas Yogyakarta dan Jawa Tengah yang terbuat dari nangka muda yang dimasak dengan santan...',
                'battle_insight' => 'Wajib dipelajari untuk Kuis Kuliner Level 2',
                'xp_reward' => 15
            ],
            [
                'title' => 'Keris Pusaka',
                'slug' => 'keris-pusaka',
                'region' => 'jateng',
                'category' => 'sejarah',
                'image_url' => 'https://placehold.co/600x400/grey/white?text=Keris',
                'summary' => 'Filosofi pamor dan lekukan senjata tradisional.',
                'content' => 'Keris adalah senjata tikam golongan belati (berujung runcing dan tajam pada kedua sisinya)...',
                'battle_insight' => 'Efektif melawan Boss Penjaga Museum',
                'xp_reward' => 20
            ],
            [
                'title' => 'Aksara Jawa',
                'slug' => 'aksara-jawa',
                'region' => 'jateng',
                'category' => 'bahasa',
                'image_url' => 'https://placehold.co/600x400/brown/white?text=Aksara',
                'summary' => 'Kisah Aji Saka di balik huruf Jawa.',
                'content' => 'Hanacaraka atau Aksara Jawa adalah salah satu peninggalan budaya tulis yang memiliki legenda Aji Saka...',
                'battle_insight' => 'Membuka kunci sandi rahasia di Level 5',
                'xp_reward' => 25
            ],
            [
                'title' => 'Rumah Joglo',
                'slug' => 'rumah-joglo',
                'region' => 'jateng',
                'category' => 'adat',
                'image_url' => 'https://placehold.co/600x400/8B4513/white?text=Joglo',
                'summary' => 'Struktur tumpang sari dan filosofi atap.',
                'content' => 'Joglo adalah rumah tradisional masyarakat Jawa yang terdiri dari 4 tiang utama (soko guru)...',
                'battle_insight' => 'Pengetahuan dasar arsitektur Jawa',
                'xp_reward' => 10
            ],
        ];

        foreach ($jateng as $item) {
            LearnMaterial::create($item);
        }

        // Silakan tambahkan data Jabar atau Jatim dengan pola yang sama di sini
    }
}
