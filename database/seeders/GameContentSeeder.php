<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GameContentSeeder extends Seeder
{
    public function run(): void
    {
        // 0. RESET DATABASE (Bersihkan data lama agar tidak duplikat)
        Schema::disableForeignKeyConstraints();
        DB::table('quiz_answers')->truncate();
        DB::table('quiz_questions')->truncate();
        DB::table('quizzes')->truncate();
        DB::table('monsters')->truncate();
        DB::table('heroes')->truncate();
        DB::table('quiz_categories')->truncate();
        Schema::enableForeignKeyConstraints();

        // ==========================================
        // 1. KATEGORI QUIZ (Mata Pelajaran)
        // ==========================================
        DB::table('quiz_categories')->insert([
            ['id' => 1, 'name' => 'Matematika', 'slug' => 'matematika', 'icon' => '🧮', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Sains & Teknologi', 'slug' => 'sains-tekno', 'icon' => '🚀', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Sejarah Nusantara', 'slug' => 'sejarah', 'icon' => '🏛️', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Logika & Kode', 'slug' => 'logika-kode', 'icon' => '💻', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ==========================================
        // 2. HEROES (Pahlawan)
        // ==========================================
        // Catatan: Image menggunakan path 'sprites' untuk kebutuhan Battle
        DB::table('heroes')->insert([
            [
                'id' => 1, 
                'name' => 'Kesatria Bhayangkara', 
                'base_hp' => 120, 
                'base_attack' => 15, 
                'passive_skill' => 'Pelindung Rakyat: Heal 15 HP setiap jawaban benar.',
                'image' => 'images/heroes/sprites/bhayangkara_sprite.png',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'id' => 2, 
                'name' => 'Empu Cendekia', 
                'base_hp' => 90, 
                'base_attack' => 25, 
                'passive_skill' => 'Wawasan Luas: Critical damage (2x lipat) jika menjawab < 5 detik.',
                'image' => 'images/heroes/sprites/empu_sprite.png',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'id' => 3, 
                'name' => 'Pendekar Bayangan', 
                'base_hp' => 100, 
                'base_attack' => 20, 
                'passive_skill' => 'Serangan Kilat: Damage bertambah +5 setiap streak benar.',
                'image' => 'images/heroes/sprites/pendekar_sprite.png',
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 3. MONSTERS (Musuh per Kategori)
        // ==========================================
        DB::table('monsters')->insert([
            // Musuh Matematika: Golem Batu (Keras & Logis)
            [
                'id' => 1, 
                'name' => 'Golem Angka Purba', 
                'base_attack' => 15, 
                'special_skill' => 'Lemparan Dadu Berduri', 
                'image' => 'images/monsters/batu_sprite.png', 
                'category_id' => 1,
                'created_at' => now(), 'updated_at' => now()
            ],
            // Musuh Sains: Raja Tikus (Wabah/Biologi)
            [
                'id' => 2, 
                'name' => 'Profesor Tikus Mutan', 
                'base_attack' => 12, 
                'special_skill' => 'Cairan Kimia Beracun', 
                'image' => 'images/monsters/tikus_sprite.png',
                'category_id' => 2,
                'created_at' => now(), 'updated_at' => now()
            ],
            // Musuh Sejarah: Dewa Jerami (Mistik/Masa Lalu)
            [
                'id' => 3, 
                'name' => 'Roh Jerami Kutukan', 
                'base_attack' => 18, 
                'special_skill' => 'Sabit Masa Lalu', 
                'image' => 'images/monsters/jerami_sprite.png',
                'category_id' => 3,
                'created_at' => now(), 'updated_at' => now()
            ],
            // Musuh Logika: Naga Air (Flow/Aliran Data)
            [
                'id' => 4, 
                'name' => 'Glitch Serpent', 
                'base_attack' => 20, 
                'special_skill' => 'Semburan Syntax Error', 
                'image' => 'images/monsters/air_sprite.png',
                'category_id' => 4,
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 4. QUIZZES (Judul Materi Ujian)
        // ==========================================
        $quizzes = [
            // MATEMATIKA (ID Kategori: 1)
            ['id' => 1, 'quiz_category_id' => 1, 'title' => 'Aritmatika Dasar', 'xp_reward' => 50],
            ['id' => 2, 'quiz_category_id' => 1, 'title' => 'Geometri Bangun Datar', 'xp_reward' => 75],
            
            // SAINS (ID Kategori: 2)
            ['id' => 3, 'quiz_category_id' => 2, 'title' => 'Tata Surya & Satelit', 'xp_reward' => 100], // Relevan dengan minat satelit
            ['id' => 4, 'quiz_category_id' => 2, 'title' => 'Ekosistem & Rantai Makanan', 'xp_reward' => 60],

            // SEJARAH (ID Kategori: 3)
            ['id' => 5, 'quiz_category_id' => 3, 'title' => 'Kerajaan Hindu-Budha', 'xp_reward' => 80],
            ['id' => 6, 'quiz_category_id' => 3, 'title' => 'Perjuangan Kemerdekaan', 'xp_reward' => 90],

            // LOGIKA (ID Kategori: 4)
            ['id' => 7, 'quiz_category_id' => 4, 'title' => 'Dasar Pemrograman Web', 'xp_reward' => 120], // Relevan dengan minat Coding
            ['id' => 8, 'quiz_category_id' => 4, 'title' => 'Logika Algoritma', 'xp_reward' => 110],
        ];
        DB::table('quizzes')->insert($quizzes);

        // ==========================================
        // 5. QUESTIONS & ANSWERS
        // ==========================================
        
        // --- QUIZ 1: ARITMATIKA DASAR ---
        $this->addQ(1, 1, '5 x (4 + 6) = ...', [['50', 1], ['26', 0], ['30', 0], ['15', 0]]);
        $this->addQ(2, 1, 'Berapakah akar kuadrat dari 144?', [['12', 1], ['14', 0], ['11', 0], ['16', 0]]);
        $this->addQ(3, 1, 'Jika 3x = 27, berapakah nilai x?', [['9', 1], ['3', 0], ['7', 0], ['8', 0]]);
        $this->addQ(4, 1, 'Hasil dari 15% dari 200 adalah...', [['30', 1], ['20', 0], ['15', 0], ['25', 0]]);
        $this->addQ(5, 1, 'Bilangan prima terkecil adalah...', [['2', 1], ['1', 0], ['3', 0], ['0', 0]]);

        // --- QUIZ 3: TATA SURYA (Minat Satelit) ---
        $this->addQ(6, 3, 'Planet terbesar di tata surya kita adalah...', [['Jupiter', 1], ['Saturnus', 0], ['Bumi', 0], ['Mars', 0]]);
        $this->addQ(7, 3, 'Satelit alami bumi bernama...', [['Bulan', 1], ['Titan', 0], ['Europa', 0], ['Phobos', 0]]);
        $this->addQ(8, 3, 'Satelit Palapa A1 milik Indonesia diluncurkan pada tahun...', [['1976', 1], ['1980', 0], ['1990', 0], ['1945', 0]]);
        $this->addQ(9, 3, 'Benda langit yang terbakar saat menembus atmosfer bumi disebut...', [['Meteor', 1], ['Asteroid', 0], ['Komet', 0], ['Meteorit', 0]]);
        $this->addQ(10, 3, 'Planet yang memiliki cincin paling terlihat jelas adalah...', [['Saturnus', 1], ['Uranus', 0], ['Neptunus', 0], ['Jupiter', 0]]);

        // --- QUIZ 5: KERAJAAN HINDU-BUDHA ---
        $this->addQ(11, 5, 'Kerajaan Hindu tertua di Indonesia adalah...', [['Kutai', 1], ['Majapahit', 0], ['Singasari', 0], ['Tarumanegara', 0]]);
        $this->addQ(12, 5, 'Raja terkenal dari Kerajaan Majapahit yang didampingi Gajah Mada adalah...', [['Hayam Wuruk', 1], ['Raden Wijaya', 0], ['Kertanegara', 0], ['Mulawarman', 0]]);
        $this->addQ(13, 5, 'Candi Borobudur adalah peninggalan kerajaan bercorak...', [['Budha', 1], ['Hindu', 0], ['Islam', 0], ['Animisme', 0]]);
        $this->addQ(14, 5, 'Sumpah Palapa diucapkan oleh...', [['Gajah Mada', 1], ['Ken Arok', 0], ['Airlangga', 0], ['Jayabaya', 0]]);

        // --- QUIZ 7: DASAR PEMROGRAMAN (Minat Coding) ---
        $this->addQ(15, 7, 'Bahasa pemrograman yang berjalan di sisi server (Backend) adalah...', [['PHP', 1], ['HTML', 0], ['CSS', 0], ['Photoshop', 0]]);
        $this->addQ(16, 7, 'Framework PHP yang populer dan elegan adalah...', [['Laravel', 1], ['Bootstrap', 0], ['React', 0], ['Vue', 0]]);
        $this->addQ(17, 7, 'Dalam database, perintah untuk mengambil data adalah...', [['SELECT', 1], ['INSERT', 0], ['DELETE', 0], ['UPDATE', 0]]);
        $this->addQ(18, 7, 'CSS digunakan untuk...', [['Mengatur tampilan/gaya', 1], ['Membuat logika', 0], ['Menyimpan data', 0], ['Membuat struktur', 0]]);
        $this->addQ(19, 7, 'Singkatan dari HTML adalah...', [['HyperText Markup Language', 1], ['HyperTech Made Language', 0], ['High Text Main Link', 0], ['Hyper Tool Markup Link', 0]]);
    }

    // Helper function untuk insert pertanyaan lebih rapi
    private function addQ($id, $quizId, $text, $answers)
    {
        // Insert Pertanyaan
        DB::table('quiz_questions')->insert([
            'id' => $id, 
            'quiz_id' => $quizId, 
            'question' => $text, 
            'created_at' => now(), 
            'updated_at' => now()
        ]);

        // Insert Jawaban
        foreach ($answers as $ans) {
            DB::table('quiz_answers')->insert([
                'quiz_question_id' => $id, 
                'answer' => $ans[0], 
                'is_correct' => $ans[1], 
                'created_at' => now(), 
                'updated_at' => now()
            ]);
        }
    }
}