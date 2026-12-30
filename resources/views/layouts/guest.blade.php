<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIAR — Masuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-siar-latar text-siar-navy">
    <main class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-xl bg-white">
            <section class="bg-siar-navy text-siar-putih p-8 md:p-10 flex flex-col justify-between gap-8">
                <a href="{{ url('/') }}" class="font-serif font-bold text-2xl">SIAR</a>
                <div>
                    <h1 class="font-serif text-3xl md:text-4xl font-bold leading-tight">
                        Semua arsip kuliah, <em class="text-siar-krem">mudah dicari.</em>
                    </h1>
                    <p class="mt-4 text-sm text-siar-abubiru">Materi, modul, serta soal UTS dan UAS dalam satu tempat.</p>
                </div>
                <p class="text-xs text-siar-abubiru">Sistem Informasi Arsip</p>
            </section>
            <section class="p-8 md:p-10">
                {{ $slot }}
            </section>
        </div>
    </main>
</body>
</html>