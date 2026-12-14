@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
    <div class="space-y-6">
        {{-- Header & Breadcrumb --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                    <ol class="flex items-center gap-2">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                        <li aria-hidden="true">/</li>
                        <li class="text-[#1E2433] font-semibold" aria-current="page">Kelas</li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-[#1E2433]">Kelola Kelas</h1>
            </div>

            <a href="{{ route('kelas.create') }}"
                class="min-h-11 inline-flex items-center justify-center gap-2 px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path
                        d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                <span>Tambah Kelas</span>
            </a>
        </div>

        {{-- Tabel Daftar Kelas --}}
        <div class="rounded-2xl bg-white border border-[#E6EAF2] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E6EAF2] flex items-center justify-between gap-4">
                <h2 class="text-base font-bold text-[#1E2433]">Daftar Kelas</h2>
                @if (request('keyword'))
                    <a href="{{ route('kelas.index') }}" class="text-xs font-semibold text-[#56689E] hover:underline">
                        Atur Ulang Pencarian
                    </a>
                @endif
            </div>

            @if ($kelass->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E6EAF2] bg-[#F8FAFC] text-xs font-semibold text-[#5B6478] uppercase">
                                <th class="py-3.5 px-6 w-20">ID</th>
                                <th class="py-3.5 px-6">Nama Kelas</th>
                                <th class="py-3.5 px-6 w-40">Jumlah Materi</th>
                                <th class="py-3.5 px-6 w-44 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6EAF2] text-sm">
                            @foreach ($kelass as $kelas)
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="py-4 px-6 font-semibold text-[#5B6478] tabular-nums">
                                        #{{ $kelas->id }}
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-[#1E2433]">
                                        {{ $kelas->nama_kelas }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full bg-[#EEF1F8] text-xs font-semibold text-[#445C99] tabular-nums">
                                            {{ $kelas->materis_count }} Materi
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('kelas.edit', $kelas->id) }}"
                                                aria-label="Edit kelas {{ $kelas->nama_kelas }}"
                                                class="min-h-10 px-3.5 rounded-xl border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#1E2433] inline-flex items-center gap-1.5 transition-colors">
                                                Edit
                                            </a>
                                            <button type="button" data-delete-trigger
                                                data-delete-form="delete-kelas-{{ $kelas->id }}"
                                                data-delete-title="Hapus Kelas"
                                                data-delete-message="Apakah Anda yakin ingin menghapus kelas {{ $kelas->nama_kelas }}?"
                                                aria-label="Hapus kelas {{ $kelas->nama_kelas }}"
                                                class="min-h-10 px-3.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-xs font-semibold text-[#BE123C] inline-flex items-center gap-1.5 transition-colors">
                                                Hapus
                                            </button>
                                            <form id="delete-kelas-{{ $kelas->id }}"
                                                action="{{ route('kelas.destroy', $kelas->id) }}" method="POST"
                                                class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($kelass->hasPages())
                    <div
                        class="px-6 py-4 border-t border-[#E6EAF2] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <p class="text-xs text-[#5B6478] tabular-nums">
                            Menampilkan <span class="font-semibold text-[#1E2433]">{{ $kelass->firstItem() }}</span>
                            sampai <span class="font-semibold text-[#1E2433]">{{ $kelass->lastItem() }}</span>
                            dari <span class="font-semibold text-[#1E2433]">{{ $kelass->total() }}</span> kelas
                        </p>
                        <div>
                            {{ $kelass->links() }}
                        </div>
                    </div>
                @endif
            @else
                <div class="p-10 text-center">
                    <p class="text-sm font-semibold text-[#1E2433]">
                        {{ request('keyword') ? 'Kelas tidak ditemukan' : 'Belum ada data kelas' }}
                    </p>
                    <p class="mt-1 text-sm text-[#5B6478]">
                        {{ request('keyword') ? 'Coba gunakan kata kunci pencarian lain.' : 'Tambahkan kelas baru untuk mulai mengelola data kelas.' }}
                    </p>
                    <div class="mt-5">
                        @if (request('keyword'))
                            <a href="{{ route('kelas.index') }}"
                                class="min-h-11 inline-flex items-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                                Tampilkan Semua Kelas
                            </a>
                        @else
                            <a href="{{ route('kelas.create') }}"
                                class="min-h-11 inline-flex items-center px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                                Tambah Kelas
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
