@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
    <div class="space-y-6">
        {{-- Header & Breadcrumb --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                    <ol class="flex items-center gap-2">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                        <li aria-hidden="true">/</li>
                        <li class="text-[#1E2433] font-semibold" aria-current="page">Materi</li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-[#1E2433]">Kelola Materi</h1>
            </div>

            <a href="{{ route('materi.create') }}"
                class="min-h-11 inline-flex items-center justify-center gap-2 px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors self-start sm:self-auto">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path
                        d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                <span>Tambah Materi</span>
            </a>
        </div>

        {{-- Ringkasan Real --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-white border border-[#E6EAF2] p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#5B6478]">Total Materi</p>
                    <p class="mt-1 text-2xl font-bold text-[#1E2433] tabular-nums">{{ $totalMateri }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#EEF1F8] text-[#56689E] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#E6EAF2] p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#5B6478]">Materi dengan Berkas</p>
                    <p class="mt-1 text-2xl font-bold text-[#1E2433] tabular-nums">{{ $materiDenganFile }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FDF0F2] text-[#D45566] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Materi --}}
        <div class="rounded-2xl bg-white border border-[#E6EAF2] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E6EAF2] flex items-center justify-between gap-4">
                <h2 class="text-base font-bold text-[#1E2433]">Daftar Materi</h2>
                @if (request('keyword'))
                    <a href="{{ route('materi.index') }}" class="text-xs font-semibold text-[#56689E] hover:underline">
                        Atur Ulang Pencarian
                    </a>
                @endif
            </div>

            @if ($materis->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E6EAF2] bg-[#F8FAFC] text-xs font-semibold text-[#5B6478] uppercase">
                                <th class="py-3.5 px-5 w-16">ID</th>
                                <th class="py-3.5 px-5 min-w-52">Judul Materi</th>
                                <th class="py-3.5 px-5 w-32">Kelas</th>
                                <th class="py-3.5 px-5 min-w-56">Deskripsi</th>
                                <th class="py-3.5 px-5 w-44">Berkas</th>
                                <th class="py-3.5 px-5 w-40 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6EAF2] text-sm">
                            @foreach ($materis as $materi)
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="py-4 px-5 font-semibold text-[#5B6478] tabular-nums align-top">
                                        #{{ $materi->id }}
                                    </td>
                                    <td class="py-4 px-5 align-top">
                                        <p class="font-semibold text-[#1E2433]">{{ $materi->judul }}</p>
                                        <p class="mt-0.5 text-xs text-[#5B6478] tabular-nums">
                                            Dibuat: {{ $materi->created_at ? $materi->created_at->format('d M Y') : '-' }}
                                        </p>
                                    </td>
                                    <td class="py-4 px-5 align-top whitespace-nowrap">
                                        @if ($materi->kelas)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full bg-[#EEF1F8] text-xs font-semibold text-[#445C99]">
                                                {{ $materi->kelas->nama_kelas }}
                                            </span>
                                        @else
                                            <span class="text-xs text-[#5B6478]">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 align-top">
                                        <p class="text-sm text-[#5B6478] line-clamp-2 max-w-xs"
                                            title="{{ $materi->deskripsi }}">
                                            {{ $materi->deskripsi ?: '-' }}
                                        </p>
                                    </td>
                                    <td class="py-4 px-5 align-top whitespace-nowrap">
                                        @if ($materi->file_path)
                                            <div class="flex items-center gap-2">
                                                <a href="{{ Storage::url($materi->file_path) }}" target="_blank"
                                                    class="min-h-9 px-3 rounded-lg border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#56689E] inline-flex items-center transition-colors">
                                                    Lihat
                                                </a>
                                                <a href="{{ Storage::url($materi->file_path) }}" download
                                                    class="min-h-9 px-3 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-xs font-semibold text-[#15803D] inline-flex items-center transition-colors">
                                                    Unduh
                                                </a>
                                            </div>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#5B6478]">
                                                <span class="w-2 h-2 rounded-full bg-[#D45566]" aria-hidden="true"></span>
                                                Tanpa Berkas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 align-top">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('materi.edit', $materi->id) }}"
                                                aria-label="Edit materi {{ $materi->judul }}"
                                                class="min-h-10 px-3.5 rounded-xl border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#1E2433] inline-flex items-center transition-colors">
                                                Edit
                                            </a>
                                            <button type="button" data-delete-trigger
                                                data-delete-form="delete-materi-{{ $materi->id }}"
                                                data-delete-title="Hapus Materi"
                                                data-delete-message="Apakah Anda yakin ingin menghapus materi {{ $materi->judul }}?"
                                                aria-label="Hapus materi {{ $materi->judul }}"
                                                class="min-h-10 px-3.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-xs font-semibold text-[#BE123C] inline-flex items-center transition-colors">
                                                Hapus
                                            </button>
                                            <form id="delete-materi-{{ $materi->id }}"
                                                action="{{ route('materi.destroy', $materi->id) }}" method="POST"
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

                @if ($materis->hasPages())
                    <div
                        class="px-6 py-4 border-t border-[#E6EAF2] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <p class="text-xs text-[#5B6478] tabular-nums">
                            Menampilkan <span class="font-semibold text-[#1E2433]">{{ $materis->firstItem() }}</span>
                            sampai <span class="font-semibold text-[#1E2433]">{{ $materis->lastItem() }}</span>
                            dari <span class="font-semibold text-[#1E2433]">{{ $materis->total() }}</span> materi
                        </p>
                        <div>
                            {{ $materis->links() }}
                        </div>
                    </div>
                @endif
            @else
                <div class="p-10 text-center">
                    <p class="text-sm font-semibold text-[#1E2433]">
                        {{ request('keyword') ? 'Materi tidak ditemukan' : 'Belum ada data materi' }}
                    </p>
                    <p class="mt-1 text-sm text-[#5B6478]">
                        {{ request('keyword') ? 'Coba gunakan kata kunci pencarian lain.' : 'Tambahkan materi pembelajaran pertama untuk siswa.' }}
                    </p>
                    <div class="mt-5">
                        @if (request('keyword'))
                            <a href="{{ route('materi.index') }}"
                                class="min-h-11 inline-flex items-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                                Tampilkan Semua Materi
                            </a>
                        @else
                            <a href="{{ route('materi.create') }}"
                                class="min-h-11 inline-flex items-center px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                                Tambah Materi
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
