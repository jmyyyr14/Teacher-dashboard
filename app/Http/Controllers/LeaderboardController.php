<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Exports\LeaderboardExport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class LeaderboardController extends Controller
{
    // TAMPILKAN HALAMAN LEADERBOARD
    public function index(Request $request)
    {
        $sortBy = $request->get('sortBy', 'total_score'); // Default 'total_score'
        $filterKelas = $request->get('kelas'); // Ambil filter kelas dari request
        $filterTahunAjaran = $request->get('tahun_ajaran');
        $filterSemester = $request->get('semester');
        $keyword = $request->get('keyword');

        // Daftar kelas manual, misal:
        $kelass = [
            '7A',
            '7B',
            '7C',
            '7D',
            '8A',
            '8B',
            '8C',
            '8D',
            '9A',
            '9B',
            '9C',
            '9D'
        ];

        $query = Leaderboard::query();

        if ($keyword) {
            $query->where('nama_siswa', 'like', '%' . $keyword . '%');
        }

        // Filter by nama kelas
        if ($filterKelas) {
            $query->where('kelas', $filterKelas);
        }
        // Filter tahun ajaran dan semester (optional)
        if ($filterTahunAjaran) {
            // Cek apakah input berupa satu tahun (misal: 2025)
            if (preg_match('/^\d{4}$/', $filterTahunAjaran)) {
                $query->where('tahun_ajaran', 'like', '%' . $filterTahunAjaran . '%');
            } else {
                $query->where('tahun_ajaran', $filterTahunAjaran);
            }
        }

        if ($filterSemester) {
            $query->where('semester', $filterSemester);
        }

        // Sorting logic
        if ($sortBy === 'game_score') {
            $query->orderByDesc('skor_game_level1')
                ->orderByDesc('skor_game_level2')
                ->orderByDesc('skor_game_level3');
        } elseif ($sortBy === 'quiz_score') {
            $query->orderByDesc('skor_kuis_level1')
                ->orderByDesc('skor_kuis_level2')
                ->orderByDesc('skor_kuis_level3');
        } else { // total_score atau default
            $query->orderByRaw('
                (COALESCE(skor_game_level1,0) + COALESCE(skor_game_level2,0) + COALESCE(skor_game_level3,0) +
                COALESCE(skor_kuis_level1,0) + COALESCE(skor_kuis_level2,0) + COALESCE(skor_kuis_level3,0))
                DESC
            ');
        }

        $query->orderBy('waktu_pengerjaan_level1')
            ->orderBy('waktu_pengerjaan_level2')
            ->orderBy('waktu_pengerjaan_level3')
            ->orderBy('nama_siswa');

        $leaderboard = $query->paginate(5)->appends($request->all());

        return view('leaderboard.index', compact('leaderboard', 'kelass', 'sortBy', 'filterKelas', 'filterTahunAjaran', 'filterSemester'));
    }

    // (OPSIONAL) Show detail siswa jika mau
    public function show($id)
    {
        $student = Leaderboard::findOrFail($id);
        return view('admin.leaderboard.show', compact('student'));
    }

    // (OPSIONAL) Edit & Update jika admin mau ubah skor siswa
    public function edit($id)
    {
        $student = Leaderboard::findOrFail($id);
        return view('leaderboard.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_siswa'                 => 'required|string|max:100',
            'kelas'                      => 'required|string|max:50',
            'skor_game_level1'           => 'nullable|integer|min:0',
            'skor_game_level2'           => 'nullable|integer|min:0',
            'skor_game_level3'           => 'nullable|integer|min:0',
            'skor_kuis_level1'           => 'nullable|integer|min:0',
            'skor_kuis_level2'           => 'nullable|integer|min:0',
            'skor_kuis_level3'           => 'nullable|integer|min:0',
            'waktu_pengerjaan_level1'    => 'nullable|integer|min:0',
            'waktu_pengerjaan_level2'    => 'nullable|integer|min:0',
            'waktu_pengerjaan_level3'    => 'nullable|integer|min:0',
            'tahun_ajaran'               => 'nullable|string|max:20',
            'semester'                   => 'nullable|string|max:10',
        ]);

        $student = Leaderboard::findOrFail($id);

        $fields = [
            'skor_game_level1',
            'skor_game_level2',
            'skor_game_level3',
            'skor_kuis_level1',
            'skor_kuis_level2',
            'skor_kuis_level3',
            'waktu_pengerjaan_level1',
            'waktu_pengerjaan_level2',
            'waktu_pengerjaan_level3',
        ];

        foreach ($fields as $field) {
            if ($request->has($field) && !is_null($request->$field)) {
                // Cegah update jika value 0 dan sudah ada nilai lama >0
                if (in_array($field, [
                    'skor_game_level1',
                    'skor_game_level2',
                    'skor_game_level3',
                    'skor_kuis_level1',
                    'skor_kuis_level2',
                    'skor_kuis_level3',
                    'waktu_pengerjaan_level1',
                    'waktu_pengerjaan_level2',
                    'waktu_pengerjaan_level3'
                ])) {
                    if ($request->$field === 0 && $student->$field > 0) {
                        continue;
                    }
                }
                $student->$field = $request->$field;
            }
        }

        $student->nama_siswa = $request->nama_siswa;
        $student->kelas = $request->kelas;
        $student->tahun_ajaran = $request->tahun_ajaran;
        $student->semester = $request->semester;
        $student->save();

        return redirect()->route('leaderboard.index')->with('success', 'Data leaderboard berhasil diupdate.');
    }

    // Hapus data siswa dari leaderboard
    public function destroy($id)
    {
        $student = Leaderboard::findOrFail($id);
        $student->delete();

        return redirect()->route('leaderboard.index')->with('success', 'Data leaderboard berhasil dihapus.');
    }

    // API GET leaderboard, support filter tahun_ajaran/semester (optional)
    public function apiIndex(Request $request)
    {
        $tahunAjaran = $request->get('tahun_ajaran');
        $semester = $request->get('semester');
        $kelas = $request->get('kelas');

        $query = Leaderboard::query();

        if ($keyword) {
            $query->where('nama_siswa', 'like', '%' . $keyword . '%');
        }

        if ($tahunAjaran) {
            if (preg_match('/^\d{4}$/', $tahunAjaran)) {
                $query->where('tahun_ajaran', 'like', '%' . $tahunAjaran . '%');
            } else {
                $query->where('tahun_ajaran', $tahunAjaran);
            }
        }

        if ($semester) {
            $query->where('semester', $semester);
        }
        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $leaderboard = $query
            ->orderByDesc('skor_game_level1')
            ->orderByDesc('skor_game_level2')
            ->orderByDesc('skor_game_level3')
            ->orderByDesc('skor_kuis_level1')
            ->orderByDesc('skor_kuis_level2')
            ->orderByDesc('skor_kuis_level3')
            ->orderBy('waktu_pengerjaan_level1')
            ->orderBy('waktu_pengerjaan_level2')
            ->orderBy('waktu_pengerjaan_level3')
            ->orderBy('nama_siswa')
            ->get();

        return response()->json($leaderboard, 200);
    }

    // API POST leaderboard (Flutter submit)
    public function apiStore(Request $request)
    {
        Log::info('REQ:', $request->all());
        $request->validate([
            'nama_siswa'                 => 'required|string|max:100',
            'kelas'                      => 'required|string|max:50',
            'skor_game_level1'           => 'nullable|integer|min:0',
            'skor_game_level2'           => 'nullable|integer|min:0',
            'skor_game_level3'           => 'nullable|integer|min:0',
            'skor_kuis_level1'           => 'nullable|integer|min:0',
            'skor_kuis_level2'           => 'nullable|integer|min:0',
            'skor_kuis_level3'           => 'nullable|integer|min:0',
            'waktu_pengerjaan_level1'    => 'nullable|integer|min:0',
            'waktu_pengerjaan_level2'    => 'nullable|integer|min:0',
            'waktu_pengerjaan_level3'    => 'nullable|integer|min:0',
            'tahun_ajaran'               => 'nullable|string|max:20',
            'semester'                   => 'nullable|string|max:10',
        ]);
        $leaderboard = Leaderboard::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data leaderboard berhasil ditambahkan.',
            'data' => $leaderboard
        ], 201);
    }

    // Export Excel
    public function export(Request $request)
    {
        $sortBy = $request->get('sortBy', 'total_score');
        $filterKelas = $request->get('kelas');
        $filterTahunAjaran = $request->get('tahun_ajaran');
        $filterSemester = $request->get('semester');

        // Buat kode semester singkat
        $semesterShort = null;
        if ($filterSemester) {
            // Misal mau konversi "Genap" => "GNP", "Ganjil" => "GJL"
            $semesterShort = strtoupper(substr($filterSemester, 0, 1)) === 'G'
                ? (strtolower($filterSemester) === 'genap' ? 'GNP' : 'GJL')
                : strtoupper(substr($filterSemester, 0, 3));
        }

        // Build nama file
        $filename = 'leaderboard';
        if ($filterKelas) {
            $filename .= ' ' . $filterKelas;
        }
        if ($semesterShort) {
            $filename .= '-' . $semesterShort;
        }
        if ($filterTahunAjaran) {
            $filename .= '-' . $filterTahunAjaran;
        }
        $filename .= '.xlsx';

        return Excel::download(
            new LeaderboardExport($sortBy, $filterKelas, $filterTahunAjaran, $filterSemester),
            $filename
        );
    }
}
