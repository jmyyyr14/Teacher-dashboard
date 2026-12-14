<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leaderboard extends Model
{
    use HasFactory;

    protected $table = 'leaderboards'; // nama tabel
    protected $fillable = [
        'nama_siswa',
        'kelas',
        'skor_game_level1',
        'skor_game_level2',
        'skor_game_level3',
        'skor_kuis_level1',
        'skor_kuis_level2',
        'skor_kuis_level3',
        'waktu_pengerjaan_level1',
        'waktu_pengerjaan_level2',
        'waktu_pengerjaan_level3',
        'tahun_ajaran',
        'semester',
    ];


    // Relasi ke Kelas (jika ada)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
