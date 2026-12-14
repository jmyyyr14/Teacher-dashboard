<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Admin Pizza</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F2F4F8] text-[#1E2433] antialiased flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-4xl rounded-3xl bg-white border border-[#E6EAF2] shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2">
        {{-- Panel Branding Kiri --}}
        <div class="hidden md:flex flex-col justify-between p-10 bg-gradient-to-br from-[#3E5591] to-[#5F77B2] text-white">
            <div class="flex items-center gap-3">
                <svg class="w-10 h-10 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <rect width="36" height="36" rx="10" fill="rgba(255,255,255,0.18)" />
                    <path d="M10 10C15 10 18 13.5 18 18C18 22.5 15 26 10 26V10Z" fill="#FFFFFF" />
                    <circle cx="23.5" cy="13.5" r="3.5" fill="#F296A3" />
                    <rect x="20" y="19" width="7" height="7" rx="3.5" fill="#CBD5F0" />
                </svg>
                <span class="text-xl font-bold tracking-tight">Admin Pizza</span>
            </div>

            <div>
                <h2 class="text-2xl font-bold leading-snug">
                    Buat akun admin baru untuk mulai mengelola pembelajaran.
                </h2>
                <p class="mt-3 text-sm text-white/85 leading-relaxed">
                    Setelah mendaftar, Anda dapat masuk ke dashboard untuk menambahkan kelas dan materi siswa.
                </p>
            </div>

            <p class="text-xs text-white/75">Panel Pengelola Pembelajaran</p>
        </div>

        {{-- Form Daftar --}}
        <div class="p-6 sm:p-10 flex flex-col justify-center">
            <div class="md:hidden flex items-center gap-2.5 mb-6">
                <svg class="w-8 h-8 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <rect width="36" height="36" rx="10" fill="#EEF1F8" />
                    <path d="M10 10C15 10 18 13.5 18 18C18 22.5 15 26 10 26V10Z" fill="#56689E" />
                    <circle cx="23.5" cy="13.5" r="3.5" fill="#D45566" />
                    <rect x="20" y="19" width="7" height="7" rx="3.5" fill="#7A8EC7" />
                </svg>
                <span class="text-lg font-bold text-[#1E2433]">Admin Pizza</span>
            </div>

            <h1 class="text-2xl font-bold text-[#1E2433]">Buat Akun Admin</h1>
            <p class="mt-1 text-sm text-[#5B6478]">Lengkapi data di bawah ini untuk mendaftar.</p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#1E2433] mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        autocomplete="name" placeholder="Nama lengkap Anda"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-4 py-2.5 text-sm text-[#1E2433] placeholder-[#5B6478] focus:bg-white">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#1E2433] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        autocomplete="email" placeholder="nama@email.com"
                        class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-4 py-2.5 text-sm text-[#1E2433] placeholder-[#5B6478] focus:bg-white">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#1E2433] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
                            class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-4 py-2.5 pr-12 text-sm text-[#1E2433] placeholder-[#5B6478] focus:bg-white">
                        <button type="button" data-toggle-password="password" aria-label="Lihat kata sandi"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-[#5B6478] hover:text-[#1E2433]">
                            <svg data-eye-open class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p id="passwordStrengthText" class="mt-1 text-xs font-medium text-[#5B6478] hidden"></p>
                </div>

                <div>
                    <label for="password_confirmation"
                        class="block text-sm font-semibold text-[#1E2433] mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password" placeholder="Ulangi kata sandi"
                            class="w-full min-h-11 rounded-xl border border-[#E6EAF2] bg-[#F8FAFC] px-4 py-2.5 pr-12 text-sm text-[#1E2433] placeholder-[#5B6478] focus:bg-white">
                        <button type="button" data-toggle-password="password_confirmation"
                            aria-label="Lihat konfirmasi kata sandi"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-[#5B6478] hover:text-[#1E2433]">
                            <svg data-eye-open class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p id="passwordMatchText" class="mt-1 text-xs font-medium hidden"></p>
                </div>

                <button type="submit"
                    class="w-full min-h-11 rounded-full bg-[#56689E] hover:bg-[#46578A] text-sm font-semibold text-white transition-colors">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#5B6478]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#56689E] hover:underline">
                    Masuk di sini
                </a>
            </p>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const strengthText = document.getElementById('passwordStrengthText');
            const matchText = document.getElementById('passwordMatchText');
            const form = document.getElementById('registerForm');

            if (passwordInput && strengthText) {
                passwordInput.addEventListener('input', () => {
                    const val = passwordInput.value;
                    if (!val) {
                        strengthText.classList.add('hidden');
                        return;
                    }
                    strengthText.classList.remove('hidden');
                    let score = 0;
                    if (val.length >= 6) score++;
                    if (val.length >= 8) score++;
                    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;

                    if (score <= 1) {
                        strengthText.textContent = 'Kekuatan kata sandi: Lemah';
                        strengthText.className = 'mt-1 text-xs font-medium text-[#BE123C]';
                    } else if (score === 2) {
                        strengthText.textContent = 'Kekuatan kata sandi: Cukup';
                        strengthText.className = 'mt-1 text-xs font-medium text-[#56689E]';
                    } else {
                        strengthText.textContent = 'Kekuatan kata sandi: Kuat';
                        strengthText.className = 'mt-1 text-xs font-medium text-[#15803D]';
                    }
                });
            }

            const checkMatch = () => {
                if (!confirmInput.value) {
                    matchText.classList.add('hidden');
                    return true;
                }
                matchText.classList.remove('hidden');
                if (passwordInput.value === confirmInput.value) {
                    matchText.textContent = 'Kata sandi cocok.';
                    matchText.className = 'mt-1 text-xs font-medium text-[#15803D]';
                    return true;
                }
                matchText.textContent = 'Konfirmasi kata sandi tidak cocok.';
                matchText.className = 'mt-1 text-xs font-medium text-[#BE123C]';
                return false;
            };

            if (confirmInput && passwordInput && matchText) {
                confirmInput.addEventListener('input', checkMatch);
                passwordInput.addEventListener('input', checkMatch);
            }

            if (form) {
                form.addEventListener('submit', (e) => {
                    if (!checkMatch()) {
                        e.preventDefault();
                        confirmInput.focus();
                    }
                });
            }
        });
    </script>
</body>

</html>
