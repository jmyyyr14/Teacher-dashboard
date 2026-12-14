@php
    $searchAction = route('materi.index');
    $searchPlaceholder = 'Cari materi pembelajaran...';

    if (request()->routeIs('kelas.*')) {
        $searchAction = route('kelas.index');
        $searchPlaceholder = 'Cari nama kelas...';
    } elseif (request()->routeIs('leaderboard.*')) {
        $searchAction = route('leaderboard.index');
        $searchPlaceholder = 'Cari nama siswa...';
    }

    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y, l');
@endphp

<header class="px-4 sm:px-6 lg:px-8 py-5 flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3 flex-1 min-w-0 max-w-md">
        <button type="button" data-sidebar-toggle aria-label="Buka atau tutup sidebar" aria-expanded="true"
            aria-controls="mobileSidebarDrawer"
            class="min-h-11 min-w-11 rounded-xl bg-white border border-[#E6EAF2] flex items-center justify-center text-[#1E2433] hover:bg-[#EEF1F8] shrink-0 transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <form action="{{ $searchAction }}" method="GET" class="flex-1 min-w-0">
            <label for="topbarSearch" class="sr-only">{{ $searchPlaceholder }}</label>
            <div class="relative flex items-center bg-white rounded-full border border-[#E6EAF2] shadow-xs">
                <span
                    class="ml-1.5 w-9 h-9 rounded-full bg-[#EEF1F8] text-[#56689E] flex items-center justify-center shrink-0"
                    aria-hidden="true">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd" />
                    </svg>
                </span>
                <input id="topbarSearch" type="search" name="keyword" value="{{ request('keyword') }}"
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full min-h-11 bg-transparent px-3 pr-4 text-sm text-[#1E2433] placeholder-[#5B6478] focus:outline-none">
            </div>
        </form>
    </div>

    <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-[#5B6478]">
        <svg class="w-4 h-4 text-[#56689E]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z"
                clip-rule="evenodd" />
        </svg>
        <span class="tabular-nums">{{ $tanggalHariIni }}</span>
    </div>
</header>
