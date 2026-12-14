@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('kelas.index') }}" class="hover:text-[#56689E]">Kelas</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-[#1E2433] font-semibold" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold text-[#1E2433]">Edit Kelas</h1>
        </div>

        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST"
            class="rounded-2xl bg-white border border-[#E6EAF2] p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_kelas" class="block text-sm font-semibold text-[#1E2433] mb-2">
                    Nama Kelas
                </label>
                <input type="text" id="nama_kelas" name="nama_kelas"
                    value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required
                    class="w-full min-h-11 rounded-xl border px-4 py-2.5 text-sm text-[#1E2433] placeholder-[#5B6478] bg-[#F8FAFC] focus:bg-white transition-colors @error('nama_kelas') border-[#BE123C] @else border-[#E6EAF2] @enderror">
                @error('nama_kelas')
                    <p class="mt-1.5 text-xs font-medium text-[#BE123C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('kelas.index') }}"
                    class="min-h-11 inline-flex items-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                    Kembali
                </a>
                <button type="submit"
                    class="min-h-11 inline-flex items-center px-6 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                    Perbarui Kelas
                </button>
            </div>
        </form>
    </div>
@endsection
