<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="{{ asset('images/icon.webp') }}" type="image/webp">
        <title>Login Admin — Jelajah Cirebon</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @endif
    </head>
    <body class="flex min-h-screen items-center justify-center bg-[#f5efe5] px-4 py-12 text-[#173d36] antialiased">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center overflow-hidden rounded-full border border-[#e8b78f]/40 bg-[#fffaf2] shadow-sm">
                        <img src="{{ asset('images/icon.webp') }}" alt="Logo Jelajah Cirebon" class="size-full object-cover">
                    </span>
                    <span class="font-serif text-2xl font-bold text-[#173d36]">Jelajah Cirebon</span>
                </a>
                <p class="mt-2 text-sm text-[#4b665f]">Masuk ke panel pengelola konten</p>
            </div>

            <div class="rounded-3xl border border-[#173d36]/10 bg-[#fffaf2] p-8 shadow-xl shadow-[#173d36]/5">
                <h1 class="font-serif text-2xl font-bold text-[#173d36]">Login Admin</h1>
                <p class="mt-1 text-sm text-[#5a7870]">Gunakan akun admin yang terdaftar.</p>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-[#173d36]/20 bg-[#173d36]/10 px-4 py-3 text-sm text-[#173d36]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-[#d76642]/30 bg-[#d76642]/10 px-4 py-3 text-sm text-[#a34b34]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="mt-2 min-h-12 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20"
                            placeholder="admin@gmail.com"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Kata Sandi</label>
                            <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-[#a34b34] hover:text-[#173d36]">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative mt-2">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="min-h-12 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] pl-4 pr-12 text-sm text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3.5 text-[#5a7870] transition hover:text-[#173d36]"
                            >
                                <svg data-eye-open class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-closed class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m2 2 20 20"/>
                                    <path d="M6.71 6.71A10.75 10.75 0 0 0 2.062 11.652a1 1 0 0 0 0 .696 10.75 10.75 0 0 0 15.228 4.94"/>
                                    <path d="M10.73 5.08A10.75 10.75 0 0 1 21.938 11.652a1 1 0 0 1 0 .696 10.75 10.75 0 0 1-2.29 3.63"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-[#4b665f]">
                        <input type="checkbox" name="remember" class="size-4 rounded border-[#173d36]/30 text-[#d76642] focus:ring-[#d76642]">
                        <span>Ingat sesi login saya</span>
                    </label>

                    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#d76642] px-6 text-sm font-bold text-white shadow-md shadow-[#d76642]/20 transition hover:bg-[#c45634] focus:outline-none focus:ring-2 focus:ring-[#173d36]">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-[#5a7870]">
                <a href="{{ route('public.home') }}" class="font-semibold text-[#a34b34] hover:text-[#173d36]">&larr; Kembali ke beranda</a>
            </p>
        </div>

        <script>
            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.togglePassword);
                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', isHidden);
                    btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !isHidden);
                });
            });
        </script>
    </body>
</html>
