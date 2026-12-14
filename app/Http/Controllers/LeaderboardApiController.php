<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leaderboard;

class LeaderboardApiController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|string|max:10',
            'skor_game_level1' => 'nullable|integer|min:0',
            'skor_game_level2' => 'nullable|integer|min:0',
            'skor_game_level3' => 'nullable|integer|min:0',
            'skor_kuis_level1' => 'nullable|integer|min:0',
            'skor_kuis_level2' => 'nullable|integer|min:0',
            'skor_kuis_level3' => 'nullable|integer|min:0',
            'waktu_pengerjaan_level1' => 'nullable|integer|min:0',
            'waktu_pengerjaan_level2' => 'nullable|integer|min:0',
            'waktu_pengerjaan_level3' => 'nullable|integer|min:0',
        ]);

        // Update jika sudah ada, insert jika belum ada
        $leaderboard = Leaderboard::updateOrCreate(
            [
                'nama_siswa' => $data['nama_siswa'],
                'kelas'      => $data['kelas'],
            ],
            $data
        );

        return response()->json(['success' => true, 'data' => $leaderboard]);
    }
}
