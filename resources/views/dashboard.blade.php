@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Hero Welcome Banner --}}
        <section aria-labelledby="welcomeHeading"
            class="rounded-2xl bg-white border border-[#E6EAF2] p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="max-w-xl">
                <h1 id="welcomeHeading" class="text-2xl sm:text-3xl font-bold text-[#1E2433] tracking-tight">
                    Selamat datang kembali, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-2.5 text-sm sm:text-base text-[#5B6478] leading-relaxed">
                    Saat ini terdapat
                    <span class="font-semibold text-[#1E2433] tabular-nums">{{ $totalMateri }}</span> materi,
                    <span class="font-semibold text-[#1E2433] tabular-nums">{{ $totalKelas }}</span> kelas, dan
                    <span class="font-semibold text-[#1E2433] tabular-nums">{{ $totalSiswa }}</span> siswa terdaftar di
                    leaderboard.
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('materi.create') }}"
                        class="min-h-11 inline-flex items-center justify-center px-6 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                        Tambah Materi Baru
                    </a>
                    <a href="{{ route('kelas.create') }}"
                        class="min-h-11 inline-flex items-center justify-center px-5 rounded-full border border-[#E6EAF2] bg-white hover:bg-[#F2F4F8] text-sm font-semibold text-[#1E2433] transition-colors">
                        Tambah Kelas
                    </a>
                </div>
            </div>

            {{-- Ilustrasi Tumpukan Buku Edukasi --}}
            <div class="shrink-0 hidden sm:block">
                <svg width="190" height="145" viewBox="0 0 190 145" fill="none" aria-hidden="true">
                    <ellipse cx="95" cy="130" rx="72" ry="10" fill="#EEF1F8" />
                    {{-- Buku Bawah --}}
                    <path d="M35 92L95 62L155 92L95 122L35 92Z" fill="#445C99" />
                    <path d="M35 92V106L95 136V122L35 92Z" fill="#354A82" />
                    <path d="M155 92V106L95 136V122L155 92Z" fill="#E6EAF2" />
                    {{-- Buku Tengah --}}
                    <path d="M45 64L102 36L158 64L102 92L45 64Z" fill="#D45566" />
                    <path d="M45 64V78L102 106V92L45 64Z" fill="#B84253" />
                    <path d="M158 64V78L102 106V92L158 64Z" fill="#F8FAFC" />
                    {{-- Tablet / Catatan Atas --}}
                    <path d="M62 36L114 12L152 31L100 55L62 36Z" fill="#FFFFFF" stroke="#56689E" stroke-width="2.5" />
                    <path d="M84 35L114 21M92 41L124 26M100 47L120 38" stroke="#7A8EC7" stroke-width="2.5"
                        stroke-linecap="round" />
                </svg>
            </div>
        </section>

        {{-- Section Kelas --}}
        <section aria-labelledby="kelasSectionHeading">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 id="kelasSectionHeading" class="text-lg font-bold text-[#1E2433]">Kelas</h2>
                <a href="{{ route('kelas.index') }}"
                    class="min-h-9 inline-flex items-center gap-1.5 px-3.5 rounded-full bg-white border border-[#E6EAF2] text-xs font-semibold text-[#1E2433] hover:bg-[#EEF1F8] transition-colors">
                    <span>Lihat Semua</span>
                    <svg class="w-3.5 h-3.5 text-[#5B6478]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            @php
                $cardGradients = [
                    'bg-gradient-to-br from-[#3E5591] to-[#5F77B2]',
                    'bg-gradient-to-br from-[#52659E] to-[#7488C0]',
                    'bg-gradient-to-br from-[#9E567B] to-[#C85364]',
                ];
            @endphp

            @if ($recentKelass->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($recentKelass as $index => $kelas)
                        @php
                            $gradient = $cardGradients[$index % count($cardGradients)];
                        @endphp
                        <div class="rounded-2xl p-5 text-white {{ $gradient }} flex flex-col justify-between min-h-36">
                            <div>
                                <p class="text-xs font-medium text-white/85 uppercase tracking-wide">Kelas</p>
                                <h3 class="mt-1 text-lg font-bold leading-snug truncate">{{ $kelas->nama_kelas }}</h3>
                            </div>
                            <div class="mt-5 pt-3 border-t border-white/20 flex items-center justify-between gap-2 text-xs">
                                <span class="font-medium text-white/95 tabular-nums">
                                    {{ $kelas->materis_count }} Materi
                                </span>
                                <a href="{{ route('kelas.edit', $kelas->id) }}"
                                    class="font-semibold text-white underline underline-offset-2 hover:text-white/85">
                                    Kelola
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-white border border-[#E6EAF2] p-8 text-center">
                    <p class="text-sm font-semibold text-[#1E2433]">Belum ada kelas yang dibuat</p>
                    <p class="mt-1 text-sm text-[#5B6478]">Tambahkan kelas pertama agar materi dapat dikelompokkan.</p>
                    <a href="{{ route('kelas.create') }}"
                        class="mt-4 min-h-11 inline-flex items-center px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                        Tambah Kelas Pertama
                    </a>
                </div>
            @endif
        </section>

        {{-- Section Materi Terbaru --}}
        <section aria-labelledby="materiSectionHeading">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 id="materiSectionHeading" class="text-lg font-bold text-[#1E2433]">Materi Terbaru</h2>
                <a href="{{ route('materi.index') }}"
                    class="min-h-9 inline-flex items-center gap-1.5 px-3.5 rounded-full bg-white border border-[#E6EAF2] text-xs font-semibold text-[#1E2433] hover:bg-[#EEF1F8] transition-colors">
                    <span>Lihat Semua</span>
                    <svg class="w-3.5 h-3.5 text-[#5B6478]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <div class="rounded-2xl bg-white border border-[#E6EAF2] overflow-hidden">
                @if ($recentMateris->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#E6EAF2] text-xs font-semibold text-[#5B6478]">
                                    <th class="py-3.5 px-5">Kelas</th>
                                    <th class="py-3.5 px-5">Judul Materi</th>
                                    <th class="py-3.5 px-5">Tanggal Dibuat</th>
                                    <th class="py-3.5 px-5">Berkas</th>
                                    <th class="py-3.5 px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E6EAF2] text-sm">
                                @foreach ($recentMateris as $materi)
                                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                                        <td class="py-3.5 px-5 font-semibold text-[#1E2433] whitespace-nowrap">
                                            {{ $materi->kelas ? $materi->kelas->nama_kelas : '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-[#1E2433]">
                                            <a href="{{ route('materi.edit', $materi->id) }}"
                                                class="font-medium hover:text-[#56689E] hover:underline">
                                                {{ $materi->judul }}
                                            </a>
                                        </td>
                                        <td class="py-3.5 px-5 text-[#5B6478] whitespace-nowrap tabular-nums">
                                            {{ $materi->created_at ? $materi->created_at->format('d.m.Y') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            @if ($materi->file_path)
                                                <a href="{{ Storage::url($materi->file_path) }}" target="_blank"
                                                    class="text-sm font-medium text-[#56689E] hover:underline">
                                                    Unduh / Lihat
                                                </a>
                                            @else
                                                <span class="text-sm text-[#5B6478]">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            @if ($materi->file_path)
                                                <span class="inline-flex items-center gap-2 text-xs font-medium text-[#1E2433]">
                                                    <span class="w-2 h-2 rounded-full bg-[#15803D]" aria-hidden="true"></span>
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-2 text-xs font-medium text-[#5B6478]">
                                                    <span class="w-2 h-2 rounded-full bg-[#D45566]" aria-hidden="true"></span>
                                                    Tanpa Berkas
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center">
                        <p class="text-sm font-semibold text-[#1E2433]">Belum ada materi pembelajaran</p>
                        <p class="mt-1 text-sm text-[#5B6478]">Mulai unggah materi pembelajaran pertama Anda.</p>
                        <a href="{{ route('materi.create') }}"
                            class="mt-4 min-h-11 inline-flex items-center px-5 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                            Tambah Materi
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection

@section('right_panel')
    @php
        $userName = Auth::user()->name ?? 'Admin';
        $initials = strtoupper(mb_substr($userName, 0, 2));
    @endphp

    <div class="space-y-7">
        {{-- Profil Admin --}}
        <div class="text-center pb-6 border-b border-[#E6EAF2]">
            <div
                class="w-20 h-20 mx-auto rounded-full bg-[#DDE3F4] text-[#445C99] flex items-center justify-center text-xl font-bold tracking-wide">
                {{ $initials }}
            </div>
            <h2 class="mt-3 text-base font-bold text-[#1E2433]">{{ $userName }}</h2>
            <p class="text-xs font-medium text-[#5B6478]">Administrator</p>
            @auth
                <p class="mt-1 text-xs text-[#5B6478] truncate">{{ Auth::user()->email }}</p>
            @endauth
        </div>

        {{-- Mini Kalender Interaktif --}}
        <div class="pb-6 border-b border-[#E6EAF2]">
            <div data-mini-calendar></div>
        </div>

        {{-- Peringkat Teratas --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-[#1E2433]">Peringkat Teratas</h2>
                <a href="{{ route('leaderboard.index') }}"
                    class="text-xs font-semibold text-[#56689E] hover:underline">
                    Semua
                </a>
            </div>

            @if ($topStudents->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($topStudents as $idx => $student)
                        <li class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold tabular-nums shrink-0 {{ $idx === 0 ? 'bg-[#FDF0F2] text-[#D45566]' : 'bg-[#EEF1F8] text-[#56689E]' }}">
                                #{{ $idx + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-[#1E2433] truncate">{{ $student->nama_siswa }}</p>
                                <p class="text-xs text-[#5B6478] truncate">Kelas {{ $student->kelas }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-[#1E2433] tabular-nums">{{ $student->total_skor }}</p>
                                <p class="text-[11px] text-[#5B6478]">Poin</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="rounded-xl bg-[#F2F4F8] p-4 text-center">
                    <p class="text-xs font-medium text-[#5B6478]">Belum ada data siswa di leaderboard.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
