<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        // Data Dummy Materi
        $materials = [
            // JAWA TENGAH
            [
                'title' => 'Candi Borobudur: Keajaiban Dunia',
                'category' => 'sejarah',
                'region' => 'jateng',
                'content' => "Candi Borobudur adalah candi Buddha terbesar di dunia yang dibangun pada abad ke-9... \n\n(Isi materi panjang tentang sejarah Syailendra dan arsitektur stupa).",
                'image' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&q=80&w=800',
                'benefit_text' => 'Meningkatkan Defense Hero sebesar 5% saat melawan monster tipe Sejarah.',
                'xp_reward' => 100,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Keris: Senjata & Filosofi Jawa',
                'category' => 'senjata',
                'region' => 'jateng',
                'content' => "Keris bukan sekadar senjata, melainkan pusaka yang memiliki makna filosofis mendalam bagi masyarakat Jawa...",
                'image' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&q=80&w=800',
                'benefit_text' => 'Menambah Attack Power +10 untuk Hero tipe Kesatria.',
                'xp_reward' => 75,
                'created_at' => now(), 'updated_at' => now()
            ],

            // JAWA BARAT
            [
                'title' => 'Angklung: Alunan Bambu Sunda',
                'category' => 'adat',
                'region' => 'jabar',
                'content' => "Angklung adalah alat musik multitonal (bernada ganda) yang secara tradisional berkembang dalam masyarakat Sunda...",
                'image' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&q=80&w=800', // Placeholder
                'benefit_text' => 'Meningkatkan Agility (Kecepatan Jawab) dalam quiz kategori Seni.',
                'xp_reward' => 80,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Gedung Sate: Ikon Art Deco',
                'category' => 'sejarah',
                'region' => 'jabar',
                'content' => "Gedung Sate dengan ciri khas ornamen tusuk sate pada menara sentralnya, telah lama menjadi penanda Kota Bandung...",
                'image' => 'https://images.unsplash.com/photo-1572099606223-6e29045d7de3?auto=format&fit=crop&q=80&w=800', // Placeholder Bandung
                'benefit_text' => 'Membuka hint (petunjuk) gratis 1x per hari.',
                'xp_reward' => 90,
                'created_at' => now(), 'updated_at' => now()
            ],

            // JAWA TIMUR
            [
                'title' => 'Reog Ponorogo: Tarian Mistis',
                'category' => 'adat',
                'region' => 'jatim',
                'content' => "Reog adalah salah satu kesenian budaya yang berasal dari Jawa Timur bagian barat laut dan Ponorogo dianggap sebagai kota asal...",
                'image' => 'https://images.unsplash.com/photo-1628068997576-92f76373303f?auto=format&fit=crop&q=80&w=800', // Placeholder
                'benefit_text' => 'Efek Intimidasi: Mengurangi HP Monster awal sebesar 5%.',
                'xp_reward' => 120,
                'created_at' => now(), 'updated_at' => now()
            ],
        ];

        DB::table('materials')->insert($materials);
    }
}