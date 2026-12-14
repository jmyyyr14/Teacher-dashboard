<?php

namespace App\Exports;

use App\Models\Leaderboard;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LeaderboardExport implements FromCollection, WithHeadings
{
    protected $sortBy;
    protected $kelas;
    protected $tahunAjaran;
    protected $semester;

    // Tambahkan parameter filter ke constructor
    public function __construct($sortBy = 'total_score', $kelas = null, $tahunAjaran = null, $semester = null)
    {
        $this->sortBy = $sortBy;
        $this->kelas = $kelas;
        $this->tahunAjaran = $tahunAjaran;
        $this->semester = $semester;
    }

    public function collection()
    {
        $query = Leaderboard::query();

        // FILTER
        if ($this->kelas) {
            $query->where('kelas', $this->kelas);
        }
        if ($this->tahunAjaran) {
            $query->where('tahun_ajaran', $this->tahunAjaran);
        }
        if ($this->semester) {
            $query->where('semester', $this->semester);
        }

        // Sorting sama kayak di controller
        if ($this->sortBy == 'game_score') {
            $query->orderByDesc('skor_game_level1')
                ->orderByDesc('skor_game_level2')
                ->orderByDesc('skor_game_level3');
        } elseif ($this->sortBy == 'quiz_score') {
            $query->orderByDesc('skor_kuis_level1')
                ->orderByDesc('skor_kuis_level2')
                ->orderByDesc('skor_kuis_level3');
        } else {
            $query->orderByRaw(
                '(COALESCE(skor_game_level1,0)+COALESCE(skor_game_level2,0)+COALESCE(skor_game_level3,0)+COALESCE(skor_kuis_level1,0)+COALESCE(skor_kuis_level2,0)+COALESCE(skor_kuis_level3,0)) DESC'
            );
        }

        return $query->get([
            'nama_siswa',
            'kelas',
            'tahun_ajaran',
            'semester',
            'skor_game_level1',
            'waktu_pengerjaan_level1',
            'skor_game_level2',
            'waktu_pengerjaan_level2',
            'skor_game_level3',
            'waktu_pengerjaan_level3',
            'skor_kuis_level1',
            'skor_kuis_level2',
            'skor_kuis_level3',
        ]);
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Kelas',
            'tahun_ajaran',
            'semester',
            'Skor Game Lv1',
            'Waktu Lv1 (detik)',
            'Skor Game Lv2',
            'Waktu Lv2 (detik)',
            'Skor Game Lv3',
            'Waktu Lv3 (detik)',
            'Skor Kuis Lv1',
            'Skor Kuis Lv2',
            'Skor Kuis Lv3',
        ];
    }
}
