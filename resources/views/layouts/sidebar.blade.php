@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'route' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />',
        ],
        [
            'label' => 'Kelola Kelas',
            'route' => route('kelas.index'),
            'active' => request()->routeIs('kelas.*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H2v-2a4 4 0 014-4h7a4 4 0 014 4v2zm-5-10a4 4 0 11-8 0 4 4 0 018 0zm8 2a3 3 0 11-6 0 3 3 0 016 0z" />',
        ],
        [
            'label' => 'Kelola Materi',
            'route' => route('materi.index'),
            'active' => request()->routeIs('materi.*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />',
        ],
        [
            'label' => 'Leaderboard',
            'route' => route('leaderboard.index'),
            'active' => request()->routeIs('leaderboard.*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm10-5h2a2 2 0 012 2v1a3 3 0 01-3 3h-1M7 7H5a2 2 0 00-2 2v1a3 3 0 003 3h1" />',
        ],
    ];
@endphp

{{-- Backdrop Mobile Drawer --}}
<div id="mobileSidebarBackdrop" class="fixed inset-0 z-40 hidden bg-[#1E2433]/40 lg:hidden"></div>

{{-- Sidebar Desktop & Mobile Drawer --}}
<aside id="mobileSidebarDrawer" aria-label="Navigasi utama" aria-hidden="true"
    class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full bg-white border-r border-[#E6EAF2] flex flex-col justify-between px-5 py-6 transition-all duration-200 lg:static lg:translate-x-0 lg:border-r-0 lg:shrink-0">
    <div>
        {{-- Brand Logo + Tombol Tutup Mobile --}}
        <div class="flex items-center justify-between mb-8" data-sidebar-brand-row>
            <a href="{{ route('dashboard') }}" title="Admin Pizza" class="flex items-center gap-3 rounded-xl py-1">
                <svg class="w-9 h-9 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <rect width="36" height="36" rx="10" fill="#EEF1F8" />
                    <path d="M10 10C15 10 18 13.5 18 18C18 22.5 15 26 10 26V10Z" fill="#56689E" />
                    <circle cx="23.5" cy="13.5" r="3.5" fill="#D45566" />
                    <rect x="20" y="19" width="7" height="7" rx="3.5" fill="#7A8EC7" />
                </svg>
                <span data-sidebar-text class="text-lg font-bold tracking-tight text-[#1E2433]">Admin Pizza</span>
            </a>
            <button type="button" data-sidebar-close aria-label="Tutup menu navigasi"
                class="lg:hidden min-h-11 min-w-11 rounded-xl flex items-center justify-center text-[#5B6478] hover:bg-[#F2F4F8] hover:text-[#1E2433]">
                <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path
                        d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                </svg>
            </button>
        </div>

        {{-- Daftar Menu --}}
        <p data-sidebar-text class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#5B6478]">Menu Utama</p>
        <nav class="space-y-1.5">
            @foreach ($navItems as $item)
                <a href="{{ $item['route'] }}" title="{{ $item['label'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="min-h-11 flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ $item['active'] ? 'bg-[#EEF1F8] text-[#1E2433] font-semibold' : 'text-[#5B6478] font-medium hover:bg-[#F6F8FC] hover:text-[#1E2433]' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-[#56689E]' : 'text-[#7B8499]' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        {!! $item['icon'] !!}
                    </svg>
                    <span data-sidebar-text>{{ $item['label'] }}</span>
                    @if ($item['active'])
                        <span data-sidebar-text class="ml-auto w-1.5 h-5 rounded-full bg-[#56689E]" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Kartu Akun & Tombol Keluar --}}
    <div class="mt-8 pt-6 border-t border-[#E6EAF2]">
        <div class="rounded-2xl bg-[#F2F4F8] p-4" data-sidebar-account-card>
            @auth
                <p data-sidebar-text class="text-xs font-semibold text-[#1E2433] truncate">{{ Auth::user()->name }}</p>
                <p data-sidebar-text class="text-xs text-[#5B6478] truncate mt-0.5">{{ Auth::user()->email }}</p>
            @endauth
            <form method="POST" action="{{ route('logout') }}" class="mt-3" data-sidebar-logout-form>
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                    class="w-full min-h-11 px-4 rounded-xl bg-white border border-[#E6EAF2] text-sm font-semibold text-[#BE123C] hover:bg-rose-50 hover:border-rose-200 flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span data-sidebar-text>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
