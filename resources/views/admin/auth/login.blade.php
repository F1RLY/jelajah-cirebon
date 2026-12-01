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
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-2 min-h-12 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20"
                            placeholder="••••••••"
                        >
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
    </body>
</html>
