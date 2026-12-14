<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Leaderboard;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMateri = Materi::count();
        $totalKelas = Kelas::count();
        $totalSiswa = Leaderboard::count();

        $recentKelass = Kelas::withCount('materis')->latest()->take(3)->get();
        $recentMateris = Materi::with('kelas')->latest()->take(5)->get();

        $topStudents = Leaderboard::selectRaw('leaderboards.*, (COALESCE(skor_game_level1,0)+COALESCE(skor_game_level2,0)+COALESCE(skor_game_level3,0)+COALESCE(skor_kuis_level1,0)+COALESCE(skor_kuis_level2,0)+COALESCE(skor_kuis_level3,0)) as total_skor')
            ->orderByDesc('total_skor')
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'totalMateri',
            'totalKelas',
            'totalSiswa',
            'recentKelass',
            'recentMateris',
            'topStudents'
        ));
    }
}
