<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Quiz;
use App\Models\Battle;
use App\Models\Hero;
use App\Models\Monster;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class QuizController extends Controller
{
    // 1. Tampilkan Halaman Hero Selection
    public function showHeroSelection($id)
    {
        $quiz = Quiz::findOrFail($id);
        return view('quiz.section_hero', compact('quiz'));
    }

    // 2. Mulai Battle (Create Session)
    public function startBattle(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        // Ambil data Hero berdasarkan ID yang dipilih user
        $hero = Hero::findOrFail($request->hero_id);

        // Random Monster (Ambil 1 monster acak dari DB)
        $monster = Monster::inRandomOrder()->first();

        // Buat Battle Baru
        $battle = Battle::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,

            // Simpan Relasi ID
            'hero_id' => $hero->id,
            'monster_id' => $monster->id,

            // Set Status Awal dari Database Hero/Monster
            'hero_hp' => $hero->base_hp,
            'monster_hp' => 100, // Default HP Monster

            'total_questions' => $quiz->questions()->count()
        ]);

        return redirect()->route('battle.view', $battle->id);
    }

    // 3. Tampilan Arena Battle
    public function showBattle($id)
    {
        // PENTING: Tambahkan .answers pada with() agar jawaban ikut terload
        $battle = Battle::with(['hero', 'monster', 'quiz.questions.answers'])->findOrFail($id);

        if ($battle->status != 'ongoing') {
            return redirect()->route('battle.result', $battle->id);
        }

        // Ambil quiz dari relasi battle
        $quiz = $battle->quiz;

        return view('quiz.battle', compact('battle', 'quiz'));
    }

    // 4. Proses Jawaban (Inti Logika Game)
    public function submitAnswer(Request $request)
    {
        // Ambil data battle beserta relasinya
        $battle = Battle::with(['hero', 'monster', 'quiz', 'user'])->findOrFail($request->battle_id);
        
        // Guard Clause: Jika battle sudah selesai, jangan proses lagi
        if ($battle->status !== 'ongoing') {
            return response()->json([
                'status' => $battle->status,
                'id' => $battle->id,
                'message' => 'Game Over'
            ]);
        }

        $question = QuizQuestion::findOrFail($request->question_id);
        $userAnswer = $request->answer;

        // A. Cek Jawaban (Query DB untuk akurasi)
        $isCorrect = false;
        if ($userAnswer !== null) {
            $isCorrect = QuizAnswer::where('quiz_question_id', $question->id)
                        ->where('answer', $userAnswer)
                        ->where('is_correct', 1)
                        ->exists();
        }

        // B. Hitung Damage & Update Statistik
        if ($isCorrect) {
            // User Benar: Hero Serang Monster
            $damage = $battle->hero->base_attack; 
            
            // Logika Skill Pasif (Opsional, contoh hardcode ID 3)
            // if ($battle->hero->id == 3) $damage += 10; 

            $battle->monster_hp -= $damage;
            $battle->score += 100;
            $battle->correct_answers += 1;
        } else {
            // User Salah / Timeout: Monster Serang Hero
            $damage = $battle->monster->base_attack;
            $battle->hero_hp -= $damage;
            $battle->wrong_answers += 1;
        }

        // Cegah HP negatif (Visual tidak boleh minus)
        if ($battle->monster_hp < 0) $battle->monster_hp = 0;
        if ($battle->hero_hp < 0) $battle->hero_hp = 0;


        // C. LOGIKA PENENTUAN MENANG/KALAH (DECISION SYSTEM)
        
        // Hitung total soal yang sudah dijawab (Benar + Salah)
        $totalAnswered = $battle->correct_answers + $battle->wrong_answers;
        $totalQuestions = $battle->total_questions;

        // KONDISI 1: KO (Knockout) - Salah satu pihak HP-nya 0
        if ($battle->monster_hp == 0) {
            $battle->status = 'win';
            // Beri XP Reward
            $battle->user->increment('xp', $battle->quiz->xp_reward);
        } 
        elseif ($battle->hero_hp == 0) {
            $battle->status = 'lose';
        }
        // KONDISI 2: TIME OUT / OUT OF MOVES (Soal Habis tapi tidak ada yang mati)
        // Jika semua soal sudah dijawab, tentukan pemenang berdasarkan sisa HP
        elseif ($totalAnswered >= $totalQuestions) {
            
            if ($battle->hero_hp > $battle->monster_hp) {
                // Menang Decision (HP Hero Lebih Banyak)
                $battle->status = 'win';
                // Tetap dapat XP Reward
                $battle->user->increment('xp', $battle->quiz->xp_reward);
            } 
            else {
                // Kalah Decision (HP Monster Lebih Banyak atau Seri)
                $battle->status = 'lose';
            }
        }

        // D. SIMPAN KE DATABASE
        $battle->save();

        return response()->json([
            'id' => $battle->id,
            'hero_hp' => $battle->hero_hp,
            'monster_hp' => $battle->monster_hp,
            'status' => $battle->status, // Ini yang dibaca JS untuk redirect
            'is_correct' => $isCorrect
        ]);
    }

    // 5. Hasil Akhir
    public function showResult($id)
    {
        // Ambil data battle beserta quiz-nya untuk ditampilkan
        $battle = \App\Models\Battle::with('quiz')->findOrFail($id);
        
        return view('quiz.result', compact('battle'));
    }
}