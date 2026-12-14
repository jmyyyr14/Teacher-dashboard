@extends('layouts.app')

@section('title', 'Edit Data Leaderboard')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('leaderboard.index') }}" class="hover:text-[#56689E]">Leaderboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-[#1E2433] font-semibold" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold text-[#1E2433]">Edit Data Siswa</h1>
        </div>

        <form action="{{ route('leaderboard.update', $student->id) }}" method="POST"
            class="rounded-2xl bg-white border border-[#E6EAF2] p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold mb-1">Periksa kembali data berikut:</p>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="nama_siswa" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Nama Siswa
                </label>
                <input type="text" id="nama_siswa" name="nama_siswa"
                    value="{{ old('nama_siswa', $student->nama_siswa) }}" required
                    class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('nama_siswa') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                @error('nama_siswa')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kelas" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Kelas
                </label>
                <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $student->kelas) }}" required
                    class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('kelas') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                @error('kelas')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tahun_ajaran" class="block text-sm font-semibold text-[#1E2433] mb-2">
                        Tahun Ajaran
                    </label>
                    <input type="text" id="tahun_ajaran" name="tahun_ajaran"
                        value="{{ old('tahun_ajaran', $student->tahun_ajaran) }}" placeholder="Contoh: 2025/2026"
                        class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('tahun_ajaran') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                    @error('tahun_ajaran')
                        <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="semester" class="block text-sm font-semibold text-[#1E2433] mb-2">
                        Semester
                    </label>
                    <select id="semester" name="semester"
                        class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] bg-[#F8FAFC] focus:bg-white transition-colors @error('semester') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil" {{ old('semester', $student->semester) == 'Ganjil' ? 'selected' : '' }}>
                            Ganjil
                        </option>
                        <option value="Genap" {{ old('semester', $student->semester) == 'Genap' ? 'selected' : '' }}>
                            Genap
                        </option>
                    </select>
                    @error('semester')
                        <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('leaderboard.index') }}"
                    class="min-h-11 inline-flex items-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                    Kembali
                </a>
                <button type="submit"
                    class="min-h-11 inline-flex items-center px-6 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
@endsection
