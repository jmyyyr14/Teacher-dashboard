@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    @php
        $hasActiveFilter =
            request('keyword') ||
            request('kelas') ||
            request('semester') ||
            request('tahun_ajaran') ||
            (request('sortBy') && request('sortBy') !== 'total_score');
    @endphp

    <div class="space-y-6">
        {{-- Header & Ringkasan --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#5B6478] mb-1.5">
                    <ol class="flex items-center gap-2">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-[#56689E]">Dashboard</a></li>
                        <li aria-hidden="true">/</li>
                        <li class="text-[#1E2433] font-semibold" aria-current="page">Leaderboard</li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-[#1E2433]">Leaderboard Siswa</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div
                    class="min-h-11 px-4 rounded-full bg-white border border-[#E6EAF2] inline-flex items-center gap-2 text-sm font-semibold text-[#1E2433] tabular-nums">
                    <span class="text-[#5B6478] font-medium">Total Siswa:</span>
                    <span>{{ $leaderboard->total() }}</span>
                </div>

                <button type="button" id="toggleLeaderboardView" aria-pressed="false"
                    class="min-h-11 px-4 rounded-full bg-white border border-[#E6EAF2] hover:bg-[#EEF1F8] text-sm font-semibold text-[#1E2433] inline-flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4 text-[#56689E]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"
                            clip-rule="evenodd" />
                    </svg>
                    <span id="toggleLeaderboardLabel">Tampilan Kartu</span>
                </button>
            </div>
        </div>

        {{-- Filter & Ekspor --}}
        <form id="filterForm" method="GET" action="{{ route('leaderboard.index') }}"
            class="rounded-2xl bg-white border border-[#E6EAF2] p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label for="filterKeyword" class="sr-only">Cari nama siswa</label>
                    <input id="filterKeyword" type="search" name="keyword" value="{{ request('keyword') }}"
                        placeholder="Cari nama siswa..."
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-4 text-sm text-[#1E2433] placeholder-[#5B6478] focus:bg-white">
                </div>

                <div>
                    <label for="classFilter" class="sr-only">Filter Kelas</label>
                    <select id="classFilter" name="kelas" onchange="this.form.submit()"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-3 text-sm text-[#1E2433] focus:bg-white">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelass as $kelas)
                            <option value="{{ $kelas }}" {{ $filterKelas == $kelas ? 'selected' : '' }}>
                                Kelas {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="semesterFilter" class="sr-only">Filter Semester</label>
                    <select id="semesterFilter" name="semester" onchange="this.form.submit()"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-3 text-sm text-[#1E2433] focus:bg-white">
                        <option value="">Semua Semester</option>
                        <option value="Ganjil" {{ $filterSemester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $filterSemester == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div>
                    <label for="yearFilter" class="sr-only">Filter Tahun Ajaran</label>
                    <select id="yearFilter" name="tahun_ajaran" onchange="this.form.submit()"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-3 text-sm text-[#1E2433] focus:bg-white">
                        <option value="">Semua Tahun</option>
                        @for ($year = 2023; $year <= now()->year + 1; $year++)
                            <option value="{{ $year }}" {{ $filterTahunAjaran == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="sortBy" class="sr-only">Urutkan</label>
                    <select id="sortBy" name="sortBy" onchange="this.form.submit()"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-3 text-sm text-[#1E2433] focus:bg-white">
                        <option value="total_score" {{ $sortBy == 'total_score' ? 'selected' : '' }}>Total Skor</option>
                        <option value="game_score" {{ $sortBy == 'game_score' ? 'selected' : '' }}>Skor Game</option>
                        <option value="quiz_score" {{ $sortBy == 'quiz_score' ? 'selected' : '' }}>Skor Kuis</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-[#E6EAF2] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="min-h-10 px-4 rounded-xl bg-[#EEF1F8] hover:bg-[#DDE3F4] text-xs font-semibold text-[#445C99] transition-colors">
                        Terapkan Filter
                    </button>
                    @if ($hasActiveFilter)
                        <a href="{{ route('leaderboard.index') }}"
                            class="min-h-10 px-4 rounded-xl border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-xs font-semibold text-[#5B6478] inline-flex items-center transition-colors">
                            Atur Ulang
                        </a>
                    @endif
                </div>

                <button type="submit" formaction="{{ route('leaderboard.export') }}"
                    class="min-h-10 px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-xs font-semibold text-white inline-flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path
                            d="M10.75 2.75a.75.75 0 00-1.5 0v8.614L6.295 8.235a.75.75 0 10-1.09 1.03l4.25 4.5a.75.75 0 001.09 0l4.25-4.5a.75.75 0 00-1.09-1.03l-2.955 3.129V2.75z" />
                        <path
                            d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z" />
                    </svg>
                    <span>Ekspor Excel</span>
                </button>
            </div>
        </form>

        {{-- Tampilan Tabel --}}
        <div id="leaderboardTableView" class="rounded-2xl bg-white border border-[#E6EAF2] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E6EAF2] flex items-center justify-between">
                <h2 class="text-base font-bold text-[#1E2433]">Peringkat Siswa</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-[#E6EAF2] bg-[#F8FAFC] text-[11px] font-semibold text-[#5B6478] uppercase whitespace-nowrap">
                            <th class="py-3.5 px-4 text-center">Peringkat</th>
                            <th class="py-3.5 px-4 min-w-44">Siswa</th>
                            <th class="py-3.5 px-4 text-center">Kelas</th>
                            <th class="py-3.5 px-4 text-center">Thn Ajaran</th>
                            <th class="py-3.5 px-4 text-center">Semester</th>
                            <th class="py-3.5 px-3 text-center">Game Lv1</th>
                            <th class="py-3.5 px-3 text-center">Waktu Lv1</th>
                            <th class="py-3.5 px-3 text-center">Game Lv2</th>
                            <th class="py-3.5 px-3 text-center">Waktu Lv2</th>
                            <th class="py-3.5 px-3 text-center">Game Lv3</th>
                            <th class="py-3.5 px-3 text-center">Waktu Lv3</th>
                            <th class="py-3.5 px-3 text-center">Kuis Lv1</th>
                            <th class="py-3.5 px-3 text-center">Kuis Lv2</th>
                            <th class="py-3.5 px-3 text-center">Kuis Lv3</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6EAF2] text-sm">
                        @forelse ($leaderboard as $rank => $student)
                            @php
                                $globalRank = ($leaderboard->firstItem() ?? 1) + $rank;
                                $waktu1 =
                                    $student->waktu_pengerjaan_level1 !== null
                                        ? gmdate('i:s', $student->waktu_pengerjaan_level1)
                                        : '-';
                                $waktu2 =
                                    $student->waktu_pengerjaan_level2 !== null
                                        ? gmdate('i:s', $student->waktu_pengerjaan_level2)
                                        : '-';
                                $waktu3 =
                                    $student->waktu_pengerjaan_level3 !== null
                                        ? gmdate('i:s', $student->waktu_pengerjaan_level3)
                                        : '-';
                            @endphp
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="py-3.5 px-4 text-center tabular-nums">
                                    <span
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full text-xs font-bold {{ $globalRank === 1 ? 'bg-[#FDF0F2] text-[#D45566]' : ($globalRank <= 3 ? 'bg-[#EEF1F8] text-[#445C99]' : 'bg-[#F2F4F8] text-[#5B6478]') }}">
                                        #{{ $globalRank }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-[#1E2433]">{{ $student->nama_siswa }}</p>
                                    <p class="text-xs text-[#5B6478] tabular-nums">
                                        ID #{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#EEF1F8] text-xs font-semibold text-[#445C99]">
                                        {{ $student->kelas }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center text-xs text-[#5B6478] tabular-nums whitespace-nowrap">
                                    {{ $student->tahun_ajaran ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-xs text-[#5B6478] whitespace-nowrap">
                                    {{ $student->semester ?? '-' }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#15803D] tabular-nums">
                                    {{ $student->skor_game_level1 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-3 text-center text-xs text-[#5B6478] tabular-nums">
                                    {{ $waktu1 }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#15803D] tabular-nums">
                                    {{ $student->skor_game_level2 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-3 text-center text-xs text-[#5B6478] tabular-nums">
                                    {{ $waktu2 }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#15803D] tabular-nums">
                                    {{ $student->skor_game_level3 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-3 text-center text-xs text-[#5B6478] tabular-nums">
                                    {{ $waktu3 }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#445C99] tabular-nums">
                                    {{ $student->skor_kuis_level1 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#445C99] tabular-nums">
                                    {{ $student->skor_kuis_level2 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-semibold text-[#445C99] tabular-nums">
                                    {{ $student->skor_kuis_level3 ?? 0 }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" data-student-detail
                                            data-nama="{{ $student->nama_siswa }}" data-kelas="{{ $student->kelas }}"
                                            data-tahun="{{ $student->tahun_ajaran ?? '-' }}"
                                            data-semester="{{ $student->semester ?? '-' }}"
                                            data-g1="{{ $student->skor_game_level1 ?? 0 }}"
                                            data-g2="{{ $student->skor_game_level2 ?? 0 }}"
                                            data-g3="{{ $student->skor_game_level3 ?? 0 }}"
                                            data-w1="{{ $waktu1 }}" data-w2="{{ $waktu2 }}"
                                            data-w3="{{ $waktu3 }}"
                                            data-k1="{{ $student->skor_kuis_level1 ?? 0 }}"
                                            data-k2="{{ $student->skor_kuis_level2 ?? 0 }}"
                                            data-k3="{{ $student->skor_kuis_level3 ?? 0 }}"
                                            aria-label="Lihat detail skor {{ $student->nama_siswa }}"
                                            class="min-h-9 px-3 rounded-lg border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#56689E] transition-colors">
                                            Detail
                                        </button>
                                        <a href="{{ route('leaderboard.edit', $student->id) }}"
                                            aria-label="Edit data {{ $student->nama_siswa }}"
                                            class="min-h-9 px-3 rounded-lg border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#1E2433] inline-flex items-center transition-colors">
                                            Edit
                                        </a>
                                        <button type="button" data-delete-trigger
                                            data-delete-form="delete-student-{{ $student->id }}"
                                            data-delete-title="Hapus Data Siswa"
                                            data-delete-message="Apakah Anda yakin ingin menghapus data leaderboard {{ $student->nama_siswa }}?"
                                            aria-label="Hapus data {{ $student->nama_siswa }}"
                                            class="min-h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-xs font-semibold text-[#BE123C] transition-colors">
                                            Hapus
                                        </button>
                                        <form id="delete-student-{{ $student->id }}"
                                            action="{{ route('leaderboard.destroy', $student->id) }}" method="POST"
                                            class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="py-12 px-6 text-center">
                                    <p class="text-sm font-semibold text-[#1E2433]">Belum ada data siswa</p>
                                    <p class="mt-1 text-sm text-[#5B6478]">
                                        Data leaderboard akan muncul setelah siswa menyelesaikan permainan atau kuis.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tampilan Kartu --}}
        <div id="leaderboardCardView" class="hidden grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse ($leaderboard as $rank => $student)
                @php
                    $globalRank = ($leaderboard->firstItem() ?? 1) + $rank;
                @endphp
                <div class="rounded-2xl bg-white border border-[#E6EAF2] p-5 flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-[#1E2433]">{{ $student->nama_siswa }}</h3>
                            <p class="text-xs text-[#5B6478] mt-0.5">
                                Kelas {{ $student->kelas }} | {{ $student->tahun_ajaran ?? '-' }} |
                                {{ $student->semester ?? '-' }}
                            </p>
                        </div>
                        <span
                            class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold tabular-nums shrink-0 {{ $globalRank === 1 ? 'bg-[#FDF0F2] text-[#D45566]' : 'bg-[#EEF1F8] text-[#445C99]' }}">
                            #{{ $globalRank }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-xl bg-[#F2F4F8] p-3">
                            <p class="text-[11px] font-semibold text-[#5B6478] uppercase">Skor Game (1-3)</p>
                            <p class="mt-1 text-sm font-bold text-[#15803D] tabular-nums">
                                {{ $student->skor_game_level1 ?? 0 }} / {{ $student->skor_game_level2 ?? 0 }} /
                                {{ $student->skor_game_level3 ?? 0 }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-[#F2F4F8] p-3">
                            <p class="text-[11px] font-semibold text-[#5B6478] uppercase">Skor Kuis (1-3)</p>
                            <p class="mt-1 text-sm font-bold text-[#445C99] tabular-nums">
                                {{ $student->skor_kuis_level1 ?? 0 }} / {{ $student->skor_kuis_level2 ?? 0 }} /
                                {{ $student->skor_kuis_level3 ?? 0 }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#E6EAF2]">
                        <a href="{{ route('leaderboard.edit', $student->id) }}"
                            class="min-h-10 px-4 rounded-xl border border-[#E6EAF2] bg-white hover:bg-[#EEF1F8] text-xs font-semibold text-[#1E2433] inline-flex items-center">
                            Edit
                        </a>
                        <button type="button" data-delete-trigger
                            data-delete-form="delete-student-{{ $student->id }}"
                            data-delete-title="Hapus Data Siswa"
                            data-delete-message="Apakah Anda yakin ingin menghapus data leaderboard {{ $student->nama_siswa }}?"
                            class="min-h-10 px-4 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-xs font-semibold text-[#BE123C]">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white border border-[#E6EAF2] p-10 text-center">
                    <p class="text-sm font-semibold text-[#1E2433]">Belum ada data siswa</p>
                    <p class="mt-1 text-sm text-[#5B6478]">Data leaderboard akan muncul setelah siswa berpartisipasi.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($leaderboard->hasPages())
            <div
                class="rounded-2xl bg-white border border-[#E6EAF2] px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-xs text-[#5B6478] tabular-nums">
                    Menampilkan <span class="font-semibold text-[#1E2433]">{{ $leaderboard->firstItem() }}</span>
                    sampai <span class="font-semibold text-[#1E2433]">{{ $leaderboard->lastItem() }}</span>
                    dari <span class="font-semibold text-[#1E2433]">{{ $leaderboard->total() }}</span> siswa
                </p>
                <div>
                    {{ $leaderboard->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Detail Skor Siswa --}}
    <div id="studentDetailModal" role="dialog" aria-modal="true" aria-hidden="true"
        aria-labelledby="detailModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1E2433]/40 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white border border-[#E6EAF2] p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#E6EAF2]">
                <div>
                    <h2 id="detailModalTitle" data-detail-nama class="text-lg font-bold text-[#1E2433]">Detail Siswa</h2>
                    <p data-detail-meta class="text-xs text-[#5B6478] mt-0.5"></p>
                </div>
                <button type="button" data-detail-close aria-label="Tutup detail siswa"
                    class="min-h-9 min-w-9 rounded-lg flex items-center justify-center text-[#5B6478] hover:bg-[#F2F4F8]">
                    <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path
                            d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </div>

            <div class="mt-4 space-y-3 text-sm tabular-nums">
                <div class="grid grid-cols-3 gap-2 text-center font-semibold text-xs text-[#5B6478]">
                    <div>Level</div>
                    <div>Skor Game (Waktu)</div>
                    <div>Skor Kuis</div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center rounded-xl bg-[#F2F4F8] p-3">
                    <div class="font-semibold text-[#1E2433]">Level 1</div>
                    <div class="text-[#15803D] font-bold" data-detail-l1-game></div>
                    <div class="text-[#445C99] font-bold" data-detail-l1-quiz></div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center rounded-xl bg-[#F2F4F8] p-3">
                    <div class="font-semibold text-[#1E2433]">Level 2</div>
                    <div class="text-[#15803D] font-bold" data-detail-l2-game></div>
                    <div class="text-[#445C99] font-bold" data-detail-l2-quiz></div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center rounded-xl bg-[#F2F4F8] p-3">
                    <div class="font-semibold text-[#1E2433]">Level 3</div>
                    <div class="text-[#15803D] font-bold" data-detail-l3-game></div>
                    <div class="text-[#445C99] font-bold" data-detail-l3-quiz></div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" data-detail-close
                    class="min-h-10 px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-xs font-semibold text-white">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggleLeaderboardView');
            const toggleLabel = document.getElementById('toggleLeaderboardLabel');
            const tableView = document.getElementById('leaderboardTableView');
            const cardView = document.getElementById('leaderboardCardView');

            if (toggleBtn && tableView && cardView) {
                toggleBtn.addEventListener('click', () => {
                    const showingTable = !tableView.classList.contains('hidden');
                    tableView.classList.toggle('hidden', showingTable);
                    cardView.classList.toggle('hidden', !showingTable);
                    cardView.classList.toggle('grid', showingTable);
                    toggleBtn.setAttribute('aria-pressed', showingTable ? 'true' : 'false');
                    if (toggleLabel) {
                        toggleLabel.textContent = showingTable ? 'Tampilan Tabel' : 'Tampilan Kartu';
                    }
                });
            }

            const detailModal = document.getElementById('studentDetailModal');
            if (detailModal) {
                let lastTrigger = null;
                const closeModal = () => {
                    detailModal.classList.add('hidden');
                    detailModal.classList.remove('flex');
                    detailModal.setAttribute('aria-hidden', 'true');
                    if (lastTrigger) {
                        lastTrigger.focus();
                        lastTrigger = null;
                    }
                };

                document.querySelectorAll('[data-student-detail]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        lastTrigger = btn;
                        detailModal.querySelector('[data-detail-nama]').textContent = btn.dataset.nama;
                        detailModal.querySelector('[data-detail-meta]').textContent =
                            `Kelas ${btn.dataset.kelas} | Tahun Ajaran ${btn.dataset.tahun} | Semester ${btn.dataset.semester}`;
                        detailModal.querySelector('[data-detail-l1-game]').textContent =
                            `${btn.dataset.g1} (${btn.dataset.w1})`;
                        detailModal.querySelector('[data-detail-l2-game]').textContent =
                            `${btn.dataset.g2} (${btn.dataset.w2})`;
                        detailModal.querySelector('[data-detail-l3-game]').textContent =
                            `${btn.dataset.g3} (${btn.dataset.w3})`;
                        detailModal.querySelector('[data-detail-l1-quiz]').textContent = btn.dataset.k1;
                        detailModal.querySelector('[data-detail-l2-quiz]').textContent = btn.dataset.k2;
                        detailModal.querySelector('[data-detail-l3-quiz]').textContent = btn.dataset.k3;

                        detailModal.classList.remove('hidden');
                        detailModal.classList.add('flex');
                        detailModal.setAttribute('aria-hidden', 'false');
                    });
                });

                detailModal.querySelectorAll('[data-detail-close]').forEach((btn) => {
                    btn.addEventListener('click', closeModal);
                });

                detailModal.addEventListener('click', (e) => {
                    if (e.target === detailModal) closeModal();
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && detailModal.getAttribute('aria-hidden') === 'false') {
                        closeModal();
                    }
                });
            }
        });
    </script>
@endpush
