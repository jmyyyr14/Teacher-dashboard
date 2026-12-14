<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin Pizza</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-white text-[#1E2433] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar Kiri (Desktop + Drawer Mobile) --}}
        @include('layouts.sidebar')

        {{-- Area Konten Tengah + Panel Kanan --}}
        <div class="flex-1 min-w-0 flex flex-col xl:flex-row bg-[#F2F4F8] lg:rounded-l-[28px] overflow-x-hidden">
            <div class="flex-1 min-w-0 flex flex-col">
                @include('layouts.topbar')

                <div class="px-4 sm:px-6 lg:px-8 pt-2">
                    @if (session('success'))
                        <div role="alert" data-auto-dismiss="true"
                            class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-5 h-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span><strong class="font-semibold">Berhasil:</strong> {{ session('success') }}</span>
                            </div>
                            <button type="button" data-alert-close aria-label="Tutup pemberitahuan"
                                class="min-h-8 min-w-8 rounded-lg flex items-center justify-center text-emerald-700 hover:bg-emerald-100">
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div role="alert"
                            class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-5 h-5 shrink-0 text-rose-600" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span><strong class="font-semibold">Gagal:</strong> {{ session('error') }}</span>
                            </div>
                            <button type="button" data-alert-close aria-label="Tutup pemberitahuan"
                                class="min-h-8 min-w-8 rounded-lg flex items-center justify-center text-rose-700 hover:bg-rose-100">
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                <main id="main-content" class="flex-1 px-4 sm:px-6 lg:px-8 pb-8">
                    @yield('content')
                </main>
            </div>

            @hasSection('right_panel')
                <aside aria-label="Panel informasi samping"
                    class="w-full xl:w-80 shrink-0 bg-white border-t xl:border-t-0 xl:border-l border-[#E6EAF2] p-6">
                    @yield('right_panel')
                </aside>
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteConfirmModal" role="dialog" aria-modal="true" aria-hidden="true"
        aria-labelledby="deleteModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1E2433]/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6EAF2]">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-[#BE123C] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 id="deleteModalTitle" data-delete-modal-title class="text-base font-bold text-[#1E2433]">
                        Konfirmasi Hapus
                    </h2>
                    <p data-delete-modal-message class="mt-1.5 text-sm text-[#5B6478]">
                        Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" data-delete-cancel
                    class="min-h-11 px-4 rounded-xl border border-[#E6EAF2] bg-white text-sm font-semibold text-[#1E2433] hover:bg-[#F2F4F8] transition-colors">
                    Batal
                </button>
                <button type="button" data-delete-confirm
                    class="min-h-11 px-4 rounded-xl bg-[#BE123C] text-sm font-semibold text-white hover:bg-[#9F1239] transition-colors">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
