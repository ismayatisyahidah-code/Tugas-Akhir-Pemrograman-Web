<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAR — Sistem Informasi Arsip</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,500;1,700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#E4EBF1] text-[#0F2740]">
    <nav class="sticky top-0 z-50 bg-[#0F2740] border-b border-[#1E3F63]">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="leading-tight">
                <span class="block font-serif font-bold text-xl text-[#F7F3EC]">SIAR</span>
                <span class="block text-xs text-[#A9BBCB]">Sistem Informasi Arsip</span>
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="rounded-full border border-[#F2DFC9]/60 text-[#F2DFC9] text-sm font-medium px-5 py-2 transition hover:bg-[#F2DFC9]/10 hover:border-[#F2DFC9]">
                {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
            </a>
        </div>
    </nav>

    <header class="relative overflow-hidden bg-[#0F2740] text-[#F7F3EC]">
        <img src="{{ asset('images/hero.webp') }}" alt="Mahasiswa belajar bersama dengan laptop"
             class="absolute inset-0 w-full h-full object-cover object-center md:object-right">
        <div class="absolute inset-0 bg-[#0F2740]/80 md:bg-transparent md:bg-gradient-to-r md:from-[#0F2740]/95 md:via-[#0F2740]/75 md:to-[#0F2740]/20"></div>

        <div class="relative max-w-6xl mx-auto px-4 py-20 md:py-32 text-center md:text-left">
            <div class="max-w-xl mx-auto md:mx-0">
                <p class="text-xs uppercase tracking-widest text-[#F2DFC9] mb-4">Program Studi Informatika</p>
                <h1 class="font-serif font-bold text-4xl md:text-5xl leading-tight">
                    Semua arsip kuliah, <em class="text-[#F2DFC9]">mudah dicari.</em>
                </h1>
                <p class="mt-5 text-[#E4EBF1]">Materi, modul praktikum, serta soal UTS dan UAS dalam satu tempat.</p>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="inline-block mt-8 rounded-full bg-[#F2DFC9] text-[#0F2740] font-semibold px-8 py-3 transition hover:bg-[#F7F3EC]">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Masuk ke SIAR' }}
                </a>
                @guest
                    <p class="mt-3 text-xs text-[#A9BBCB]">Khusus email @mhs.itenas.ac.id / @itenas.ac.id</p>
                @endguest
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="font-serif font-bold text-3xl text-center mb-10">Yang bisa kamu lakukan</h2>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Cari dan filter', 'Temukan arsip berdasarkan kata kunci, mata kuliah, kategori, semester, dan tahun.', 'M21 21l-5-5M17 10a7 7 0 11-14 0 7 7 0 0114 0z', false],
                ['Pratinjau dan unduh', 'Lihat pratinjau PDF sebelum mengunduh. Dokumen Word bisa langsung diunduh.', 'M12 4v11m0 0l-4-4m4 4l4-4M5 20h14', false],
                ['Favorit dan riwayat', 'Simpan arsip pilihan dan lihat kembali riwayat unduhanmu.', 'M6 4h12v16l-6-4-6 4V4z', false],
                ['Ajukan soal ujian', 'Kirim soal ujian lama. Admin memeriksanya sebelum dipublikasikan.', 'M12 16V5m0 0L8 9m4-4l4 4M5 20h14', false],
                ['Rating dan laporan', 'Beri bintang dan komentar, atau laporkan dokumen yang bermasalah.', 'M12 4l2.5 5 5.5.8-4 3.9 1 5.5-5-2.6-5 2.6 1-5.5-4-3.9 5.5-.8L12 4z', false],
                ['AI Peringkas Materi', 'Ringkasan otomatis untuk membantumu memahami materi.', 'M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6z', true],
            ] as [$judul, $isi, $ikon, $segera])
                <article class="rounded-2xl p-6 {{ $segera ? 'bg-white/50 border border-dashed border-[#A9BBCB]' : 'bg-white shadow-sm' }}">
                    <div class="flex items-start justify-between mb-4">
                        <svg class="w-8 h-8 {{ $segera ? 'text-[#4F6F8F]' : 'text-[#0F2740]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $ikon }}" />
                        </svg>
                        @if ($segera)
                            <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] text-xs font-medium px-3 py-1">Segera Hadir</span>
                        @endif
                    </div>
                    <h3 class="font-serif font-semibold text-xl mb-2">{{ $judul }}</h3>
                    <p class="text-sm text-[#1E3F63]">{{ $isi }}</p>
                </article>
            @endforeach
        </div>
    </main>

    <section class="bg-[#F7F3EC] py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="font-serif font-bold text-3xl text-center">Contoh Koleksi Arsip</h2>
            <p class="text-sm text-[#4F6F8F] text-center mt-2 mb-10">Login dengan akun Itenas untuk melihat pratinjau PDF atau mengunduh dokumen.</p>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['Modul Praktikum', 'Modul Praktikum Basis Data 01', 'Basis Data • Semester Ganjil • 2026'],
                    ['Soal UTS', 'Soal UTS Pemrograman Web', 'Pemrograman Web • Semester Genap • 2025'],
                    ['Materi Perkuliahan', 'Materi Algoritma Dasar', 'Algoritma • Semester Ganjil • 2026'],
                ] as [$kategori, $judul, $meta])
                    <article class="flex flex-col bg-white border border-[#A9BBCB]/60 rounded-xl p-6 transition hover:-translate-y-1 hover:shadow-md">
                        <span class="self-start rounded-full bg-[#F2DFC9] text-[#6B5848] text-xs font-medium px-3 py-1">{{ $kategori }}</span>
                        <h3 class="font-serif font-semibold text-lg mt-4">{{ $judul }}</h3>
                        <p class="text-xs text-[#4F6F8F] mt-2 mb-6">{{ $meta }}</p>
                        <a href="{{ route('login') }}" class="mt-auto inline-flex items-center justify-center gap-2 rounded-full border border-[#0F2740]/30 text-sm font-medium py-2 transition hover:bg-[#0F2740] hover:text-[#F7F3EC]">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                <rect x="5" y="11" width="14" height="10" rx="2" />
                                <path d="M8 11V7a4 4 0 018 0v4" />
                            </svg>
                            Masuk untuk melihat
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="bg-[#0F2740] text-[#A9BBCB] text-center text-xs px-4 py-8 space-y-2">
        <p>SIAR — Sistem Informasi Arsip | Program Studi Informatika • Itenas</p>
        <p>© {{ date('Y') }} Tim SIAR</p>
    </footer>
</body>
</html>