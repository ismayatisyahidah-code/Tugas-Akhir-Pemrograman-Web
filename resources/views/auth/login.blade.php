<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAR — Masuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,500;1,700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#E4EBF1] text-[#0F2740]">
    <main class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-xl bg-white">
            <section class="bg-[#0F2740] text-[#F7F3EC] p-8 md:p-10 flex flex-col justify-between gap-8">
                <div class="space-y-6">
                    <a href="{{ url('/') }}" class="inline-block text-xs text-[#A9BBCB] hover:text-[#F2DFC9] hover:underline">← Kembali ke Beranda</a>
                    <p class="font-serif font-bold text-2xl">SIAR</p>
                </div>
                <div>
                    <h1 class="font-serif font-bold text-3xl md:text-4xl leading-tight">
                        Semua arsip kuliah, <em class="text-[#F2DFC9]">mudah dicari.</em>
                    </h1>
                    <p class="mt-4 text-sm text-[#A9BBCB]">Materi, modul, serta soal UTS dan UAS dalam satu tempat.</p>
                </div>
                <p class="text-xs text-[#A9BBCB]">Sistem Informasi Arsip</p>
            </section>

            <section class="p-8 md:p-10">
                <h2 class="font-serif font-bold text-2xl">Masuk</h2>
                <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Gunakan akun Itenas kamu.</p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full rounded-xl border-[#A9BBCB] focus:border-[#4F6F8F] focus:ring-[#4F6F8F]">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="text-sm font-medium">Kata sandi</label>
                            <a href="#" class="text-xs text-[#4F6F8F] hover:underline">Lupa kata sandi?</a>
                        </div>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full rounded-xl pr-12 border-[#A9BBCB] focus:border-[#4F6F8F] focus:ring-[#4F6F8F]">
                            <button type="button" id="toggle" aria-label="Tampilkan kata sandi" aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 text-[#4F6F8F] hover:text-[#0F2740]">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                    <path id="slash" class="hidden" d="M4 4l16 16" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="remember" class="rounded border-[#A9BBCB] text-[#1E3F63] focus:ring-[#4F6F8F]">
                        Ingat saya
                    </label>
                    <button type="submit" class="w-full rounded-full bg-[#F2DFC9] text-[#0F2740] font-semibold py-3 transition hover:bg-[#0F2740] hover:text-[#F7F3EC]">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-xs text-[#4F6F8F]">
                    Belum punya akun? Hubungi Admin Prodi di
                    <a href="mailto:admin.siar@itenas.ac.id" class="font-medium text-[#0F2740] hover:underline break-all">admin.siar@itenas.ac.id</a>
                </p>
            </section>
        </div>
    </main>

    <script>
        const tombol = document.getElementById('toggle');
        tombol.addEventListener('click', () => {
            const input = document.getElementById('password');
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            document.getElementById('slash').classList.toggle('hidden', !tampil);
            tombol.setAttribute('aria-pressed', tampil);
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>