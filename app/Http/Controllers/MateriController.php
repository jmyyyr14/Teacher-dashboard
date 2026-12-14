<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Kelas; // <-- Import model Kelas
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // Tampilkan semua materi
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');

        $materis = Materi::with('kelas')
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $totalMateri = Materi::count();
        $materiDenganFile = Materi::whereNotNull('file_path')->count();

        return view('materi.index', compact('materis', 'totalMateri', 'materiDenganFile'));
    }

    // Tampilkan form tambah materi
    public function create()
    {
        $kelass = Kelas::all(); // Ambil semua kelas untuk select option
        return view('materi.create', compact('kelass'));
    }

    // Simpan data materi baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'file' => 'nullable|file|mimes:pdf,mp4,ppt,pptx,doc,docx,jpg,jpeg,png|max:20480'
        ]);

        // Jika ada file, simpan file
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materi_files', 'public');
        }

        // Simpan data materi ke database
        Materi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil ditambahkan!');
    }

    // Tampilkan form edit materi
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        $kelass = Kelas::all(); // Ambil semua kelas untuk select option
        return view('materi.edit', compact('materi', 'kelass'));
    }

    // Update materi
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'file' => 'nullable|file|mimes:pdf,mp4,ppt,pptx,doc,docx,jpg,jpeg,png|max:20480'
        ]);

        if ($request->hasFile('file')) {
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }
            $filePath = $request->file('file')->store('materi_files', 'public');
            $materi->file_path = $filePath;
        }

        $materi->judul = $request->judul;
        $materi->deskripsi = $request->deskripsi;
        $materi->kelas_id = $request->kelas_id;
        $materi->save();

        return redirect()->route('materi.index')->with('success', 'Materi berhasil diperbarui!');
    }

    // Hapus materi
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();

        return redirect()->route('materi.index')->with('success', 'Materi berhasil dihapus!');
    }

    // Detail materi (jika dibutuhkan)
    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        return view('materi.show', compact('materi'));
    }

    // Endpoint API untuk Flutter
    public function apiIndex(Request $request)
    {
        $kelas_id = $request->get('kelas_id');
        $materis = Materi::query();

        if ($kelas_id) {
            $materis->where('kelas_id', $kelas_id);
        }

        $result = $materis->latest()->get();

        $result->transform(function ($materi) {
            $materi->file_url = $materi->file_path ? asset('storage/' . $materi->file_path) : null;
            return $materi;
        });

        return response()->json($result);
    }
}
