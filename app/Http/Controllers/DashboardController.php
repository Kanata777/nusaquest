<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Material;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Utama.
     * Mengirimkan data dinamis dari Database untuk tab Learn, Profile, dan Leaderboard.
     */
    public function index()
    {
        // 1. DATA USER SAAT INI
        $user = Auth::user();

        // 2. HITUNG RANKING USER
        // Menghitung berapa banyak user yang XP-nya lebih tinggi dari user ini
        $rank = User::where('xp', '>', $user->xp)->count() + 1;

        // 3. DATA MATERIAL & PROGRESS BELAJAR
        // Mengambil semua materi untuk ditampilkan di grid
        $materials = Material::all();
        
        // Mengambil materi yang SUDAH dibaca oleh user (Relasi di User.php)
        $userReadMaterials = $user->readMaterials;

        // --- LOGIKA PROGRESS PER WILAYAH ---
        
        // Jawa Tengah
        $jatengTotal = $materials->where('region', 'jateng')->count();
        $jatengRead  = $userReadMaterials->where('region', 'jateng')->count();
        $jatengProgress = $jatengTotal > 0 ? round(($jatengRead / $jatengTotal) * 100) : 0;

        // Jawa Barat
        $jabarTotal = $materials->where('region', 'jabar')->count();
        $jabarRead  = $userReadMaterials->where('region', 'jabar')->count();
        $jabarProgress = $jabarTotal > 0 ? round(($jabarRead / $jabarTotal) * 100) : 0;

        // Jawa Timur
        $jatimTotal = $materials->where('region', 'jatim')->count();
        $jatimRead  = $userReadMaterials->where('region', 'jatim')->count();
        $jatimProgress = $jatimTotal > 0 ? round(($jatimRead / $jatimTotal) * 100) : 0;

        // 4. DATA LEADERBOARD
        // Ambil 50 user dengan XP tertinggi
        $allLeaderboard = User::orderBy('xp', 'desc')->take(50)->get();

        // Pisahkan Top 3 untuk Podium
        $topThree = $allLeaderboard->take(3); 

        // Ambil Sisanya (Rank 4 - 50) untuk List di bawah
        $restUsers = $allLeaderboard->slice(3);

        // 5. KIRIM DATA KE VIEW
        return view('dashboard', [
            'user'           => $user,
            'materials'      => $materials,
            
            // Data Ranking
            'myRank'         => $rank,
            'topThree'       => $topThree, // Data Podium (Juara 1,2,3)
            'restUsers'      => $restUsers, // Data List Bawah
            
            // Data Progress
            'jatengProgress' => $jatengProgress,
            'jabarProgress'  => $jabarProgress,
            'jatimProgress'  => $jatimProgress,
        ]);
    }

    /**
     * Menandai materi sebagai 'Sudah Dibaca', menambah XP, dan update Streak.
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $material = LearnMaterial::findOrFail($id);

        // Cek apakah materi ini SUDAH pernah dibaca sebelumnya?
        if (!$user->readMaterials()->where('learn_material_id', $id)->exists()) {

            // 1. Simpan status 'Sudah Dibaca' ke database
            $user->readMaterials()->attach($id, ['read_at' => now()]);

            // --- LOGIKA STREAK (DAILY LOGIN) ---
            $today = now()->format('Y-m-d');
            $yesterday = now()->subDay()->format('Y-m-d');

            // Cek kapan terakhir belajar
            if ($user->last_study_date === $yesterday) {
                // Jika terakhir belajar kemarin, streak nambah +1
                $user->streak += 1;
            } elseif ($user->last_study_date < $yesterday) {
                // Jika bolos satu hari atau lebih, streak reset jadi 1
                $user->streak = 1;
            } elseif ($user->last_study_date === $today) {
                // Jika hari ini sudah nambah streak, jangan ditambah lagi
                // Kecuali jika streak masih 0 (baru main)
                if ($user->streak == 0) $user->streak = 1;
            } else {
                // User baru pertama kali main (last_study_date null)
                $user->streak = 1;
            }

            // Simpan tanggal belajar hari ini
            $user->last_study_date = $today;

            // 2. TAMBAH XP USER
            $reward = $material->xp_reward ?? 10;
            $user->xp += $reward;

            // Simpan perubahan User (Streak & XP)
            $user->save();

            // 3. HITUNG ULANG PROGRESS (Untuk update UI tanpa reload)
            $region = $material->region;
            $totalRegion = LearnMaterial::where('region', $region)->count();
            $readRegion  = $user->readMaterials()->where('region', $region)->count();
            $newProgress = $totalRegion > 0 ? round(($readRegion / $totalRegion) * 100) : 0;

            // 4. Kirim Data Terbaru ke Browser (JSON)
            return response()->json([
                'status'       => 'success',
                'new_xp'       => $user->xp,         // XP terbaru
                'new_streak'   => $user->streak,     // Streak terbaru
                'new_progress' => $newProgress,      // Progress bar terbaru
                'region'       => $region
            ]);
        }

        return response()->json(['status' => 'already_read']);
    }

    public function showLearn($id)
{
    // Ambil materi berdasarkan ID
    // Asumsi nama model Anda adalah 'Material' atau sesuaikan dengan query sebelumnya
    // Disini saya pakai query manual DB agar aman jika Anda belum buat Model khusus
    $material = \Illuminate\Support\Facades\DB::table('materials')->where('id', $id)->first();

    if (!$material) {
        return redirect()->route('dashboard')->with('error', 'Materi tidak ditemukan');
    }

    // Cek apakah user sudah membaca materi ini
    $isRead = \Illuminate\Support\Facades\DB::table('user_read_materials')
                ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('material_id', $id)
                ->exists();

    return view('dashboard.learn-show', compact('material', 'isRead'));
}
}
