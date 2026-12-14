@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('materi.index') }}" class="hover:text-[#56689E]">Materi</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-[#1E2433] font-semibold" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold text-[#1E2433]">Edit Materi</h1>
        </div>

        <form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data"
            class="rounded-2xl bg-white border border-[#E6EAF2] p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="judul" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Judul Materi
                </label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $materi->judul) }}" required
                    class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('judul') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                @error('judul')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kelas_id" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Kelas
                </label>
                <select id="kelas_id" name="kelas_id" required
                    class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('kelas_id') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelass as $kelas)
                        <option value="{{ $kelas->id }}"
                            {{ old('kelas_id', $materi->kelas_id) == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Deskripsi
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required
                    class="w-full rounded-xl border px-4 py-3 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('deskripsi') border-[#BE123C] @else border-[#E6EAF2] @enderror">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Ganti Berkas Materi (Opsional, maks 20 MB)
                </label>
                <input type="file" id="file" name="file" accept=".pdf,.mp4,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png"
                    class="w-full rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] p-2 text-sm text-[#5B6478] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EEF1F8] file:text-[#445C99] hover:file:bg-[#DDE3F4]">
                @if ($materi->file_path)
                    <p class="mt-2 text-xs text-[#5B6478]">
                        Berkas saat ini:
                        <a href="{{ Storage::url($materi->file_path) }}" target="_blank"
                            class="font-semibold text-[#56689E] hover:underline">
                            Lihat Berkas
                        </a>
                    </p>
                @endif
                @error('file')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('materi.index') }}"
                    class="min-h-11 inline-flex items-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                    Kembali
                </a>
                <button type="submit"
                    class="min-h-11 inline-flex items-center px-6 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                    Perbarui Materi
                </button>
            </div>
        </form>
    </div>
@endsection
