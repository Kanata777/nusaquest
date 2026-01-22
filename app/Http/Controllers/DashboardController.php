<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Material;

class DashboardController extends Controller
{
    /**
     * ==========================================================
     * DASHBOARD UTAMA
     * ==========================================================
     * - Menampilkan:
     *   • Data user
     *   • Progress belajar per wilayah
     *   • Leaderboard (Top 50)
     */
    public function index()
    {
        /* ======================================================
         * 1. DATA USER LOGIN
         * ====================================================== */
        $user = Auth::user();

        /* ======================================================
         * 2. DATA MATERIAL & PROGRESS BELAJAR
         * ====================================================== */
        $materials = Material::all();
        $userReadMaterials = $user->readMaterials;

        /**
         * Helper untuk hitung progress wilayah
         */
        $calculateProgress = function ($region) use ($materials, $userReadMaterials) {
            $total = $materials->where('region', $region)->count();
            $read  = $userReadMaterials->where('region', $region)->count();

            return $total > 0 ? round(($read / $total) * 100) : 0;
        };

        $jatengProgress = $calculateProgress('jateng');
        $jabarProgress  = $calculateProgress('jabar');
        $jatimProgress  = $calculateProgress('jatim');

        /* ======================================================
         * 3. DATA LEADERBOARD (TOP 50)
         * ====================================================== */
        $allLeaderboard = User::orderByDesc('xp')
            ->orderByDesc('updated_at') // tie-break jika XP sama
            ->take(50)
            ->get();

        /**
         * Tambahkan RANK GLOBAL ke setiap user
         */
        $allLeaderboard->transform(function ($leader, $index) {
            $leader->rank = $index + 1;
            return $leader;
        });

        // Top 3 untuk podium
        $topThree = $allLeaderboard->take(3);

        // Rank 4 – 50 untuk list
        $restUsers = $allLeaderboard->slice(3);

        // Rank user login (sticky "Peringkat Saya")
        $myRank = optional(
            $allLeaderboard->firstWhere('id', $user->id)
        )->rank;

        /* ======================================================
         * 4. KIRIM DATA KE VIEW
         * ====================================================== */
        return view('dashboard', compact(
            'user',
            'materials',
            'topThree',
            'restUsers',
            'myRank',
            'jatengProgress',
            'jabarProgress',
            'jatimProgress'
        ));
    }

    /**
     * ==========================================================
     * MENANDAI MATERI SEBAGAI SUDAH DIBACA
     * ==========================================================
     * - Tambah XP
     * - Update streak
     * - Update progress wilayah (AJAX)
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $material = Material::findOrFail($id);

        // Cegah double read
        if ($user->readMaterials()->where('material_id', $id)->exists()) {
            return response()->json(['status' => 'already_read']);
        }

        /* ===============================
         * 1. SIMPAN STATUS BACA
         * =============================== */
        $user->readMaterials()->attach($id, ['read_at' => now()]);

        /* ===============================
         * 2. LOGIKA STREAK HARIAN
         * =============================== */
        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        if ($user->last_study_date === $yesterday) {
            $user->streak++;
        } elseif ($user->last_study_date !== $today) {
            $user->streak = 1;
        }

        $user->last_study_date = $today;

        /* ===============================
         * 3. TAMBAH XP
         * =============================== */
        $user->xp += $material->xp_reward ?? 10;
        $user->save();

        /* ===============================
         * 4. HITUNG ULANG PROGRESS
         * =============================== */
        $region = $material->region;

        $totalRegion = Material::where('region', $region)->count();
        $readRegion  = $user->readMaterials()->where('region', $region)->count();

        $newProgress = $totalRegion > 0
            ? round(($readRegion / $totalRegion) * 100)
            : 0;

        /* ===============================
         * 5. RESPONSE AJAX
         * =============================== */
        return response()->json([
            'status'       => 'success',
            'new_xp'       => $user->xp,
            'new_streak'   => $user->streak,
            'new_progress' => $newProgress,
            'region'       => $region,
        ]);
    }

    /**
     * ==========================================================
     * HALAMAN DETAIL MATERI BELAJAR
     * ==========================================================
     */
    public function showLearn($id)
    {
        $material = Material::find($id);

        if (!$material) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Materi tidak ditemukan');
        }

        $isRead = DB::table('user_read_materials')
            ->where('user_id', Auth::id())
            ->where('material_id', $id)
            ->exists();

        return view('dashboard.learn-show', compact('material', 'isRead'));
    }
}
