<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAR — Sistem Informasi Arsip Akademik</title>

    <!-- Google Fonts: Lora (Serif) & Poppins (Sans-serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#E4EBF1] text-[#0F2740]">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-[#0F2740]/95 backdrop-blur border-b border-[#1E3F63]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand Logo -->
                <a href="#" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#F2DFC9] flex items-center justify-center text-[#0F2740] font-serif font-bold text-lg shadow-sm">
                        S
                    </div>
                    <div class="leading-tight">
                        <span class="font-serif font-bold text-xl tracking-wide text-[#F7F3EC] block">SIAR</span>
                        <span class="text-[10px] uppercase tracking-widest text-[#A9BBCB] block">Arsip Akademik</span>
                    </div>
                </a>

                <!-- Menu Links (Desktop) -->
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-[#E4EBF1]">
                    <a href="#beranda" class="hover:text-[#F2DFC9] transition">Beranda</a>
                    <a href="#fitur" class="hover:text-[#F2DFC9] transition">Keunggulan</a>
                    <a href="#katalog" class="hover:text-[#F2DFC9] transition">Katalog Arsip</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    <a href="#" class="text-sm font-medium text-[#F7F3EC] hover:text-[#F2DFC9] px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="#" class="text-sm font-semibold bg-[#F2DFC9] text-[#0F2740] hover:bg-[#F7F3EC] px-4 py-2 rounded-lg shadow-sm transition">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="beranda" class="bg-[#0F2740] text-[#F7F3EC] relative overflow-hidden">
        <!-- Dekorasi halus background -->
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#1E3F63]/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-[#4F6F8F]/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-[#1E3F63] border border-[#4F6F8F]/50 text-[#F2DFC9] text-xs font-medium tracking-wider uppercase mb-6">
                    Repositori Akademik Mahasiswa
                </span>
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Pusat Arsip & Referensi <span class="text-[#F2DFC9]">Akademik</span> dalam Satu Tempat
                </h1>
                <p class="text-[#A9BBCB] text-base sm:text-lg leading-relaxed mb-10 max-w-2xl mx-auto">
                    Temukan modul praktikum, laporan tugas akhir, materi kuliah, dan bank soal terverifikasi untuk menunjang perjalanan studimu lebih terarah dan efisien.
                </p>

                <!-- Search Bar Dummy -->
                <form action="#" class="max-w-2xl mx-auto flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <input
                            type="text"
                            placeholder="Cari judul arsip, mata kuliah, atau tahun..."
                            class="w-full pl-5 pr-4 py-3.5 rounded-xl bg-[#F7F3EC] text-[#0F2740] placeholder-[#6B5848] border border-transparent focus:border-[#F2DFC9] focus:ring-2 focus:ring-[#F2DFC9]/50 outline-none text-sm shadow-lg"
                        >
                    </div>
                    <button
                        type="submit"
                        class="px-7 py-3.5 rounded-xl bg-[#F2DFC9] hover:bg-[#F7F3EC] text-[#0F2740] font-semibold text-sm shadow-lg transition cursor-pointer"
                    >
                        Cari Arsip
                    </button>
                </form>

                <!-- Quick Stats -->
                <div class="mt-14 pt-10 border-t border-[#1E3F63] grid grid-cols-3 gap-6 max-w-xl mx-auto">
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#F2DFC9]">240+</div>
                        <div class="text-xs sm:text-sm text-[#A9BBCB] mt-1">Dokumen Arsip</div>
                    </div>
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#F2DFC9]">35</div>
                        <div class="text-xs sm:text-sm text-[#A9BBCB] mt-1">Mata Kuliah</div>
                    </div>
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#F2DFC9]">120+</div>
                        <div class="text-xs sm:text-sm text-[#A9BBCB] mt-1">Kontributor</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN / FITUR SECTION -->
    <section id="fitur" class="py-16 md:py-24 bg-[#E4EBF1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#0F2740] mb-4">
                    Mengapa Menggunakan SIAR?
                </h2>
                <p class="text-[#4F6F8F] text-sm sm:text-base">
                    Dirancang khusus agar mahasiswa dapat menyimpan, mengelompokkan, dan menemukan kembali referensi kuliah tanpa tercecer di grup chat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-[#F7F3EC] p-8 rounded-2xl border border-[#A9BBCB]/50 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#0F2740] text-[#F2DFC9] flex items-center justify-center mb-6 font-serif text-xl font-bold">
                        01
                    </div>
                    <h3 class="font-serif text-xl font-semibold text-[#0F2740] mb-3">
                        Terstruktur per Mata Kuliah
                    </h3>
                    <p class="text-[#6B5848] text-sm leading-relaxed">
                        Setiap dokumen dikelompokkan berdasarkan mata kuliah, kategori (modul, laporan, soal), dan tahun ajaran.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-[#F7F3EC] p-8 rounded-2xl border border-[#A9BBCB]/50 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#1E3F63] text-[#F2DFC9] flex items-center justify-center mb-6 font-serif text-xl font-bold">
                        02
                    </div>
                    <h3 class="font-serif text-xl font-semibold text-[#0F2740] mb-3">
                        Pencarian Cepat & Akurat
                    </h3>
                    <p class="text-[#6B5848] text-sm leading-relaxed">
                        Temukan file yang kamu butuhkan dalam hitungan detik menggunakan kata kunci judul maupun filter kategori.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-[#F7F3EC] p-8 rounded-2xl border border-[#A9BBCB]/50 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#4F6F8F] text-[#F7F3EC] flex items-center justify-center mb-6 font-serif text-xl font-bold">
                        03
                    </div>
                    <h3 class="font-serif text-xl font-semibold text-[#0F2740] mb-3">
                        Akses Kolaboratif Aman
                    </h3>
                    <p class="text-[#6B5848] text-sm leading-relaxed">
                        Mahasiswa dapat berkontribusi mengunggah arsip bermanfaat dengan sistem akun terkelola dan terverifikasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG ARSIP TERBARU (DATA DUMMY) -->
    <section id="katalog" class="py-16 md:py-24 bg-[#F7F3EC] border-t border-[#A9BBCB]/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#0F2740] mb-2">
                        Arsip Terbaru
                    </h2>
                    <p class="text-[#6B5848] text-sm sm:text-base">
                        Beberapa dokumen akademik yang baru saja diunggah oleh mahasiswa.
                    </p>
                </div>
                <a href="#" class="text-sm font-semibold text-[#1E3F63] hover:text-[#0F2740] inline-flex items-center gap-1">
                    Lihat Semua Arsip →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Item Dummy 1 -->
                <div class="bg-[#E4EBF1]/60 rounded-2xl p-6 border border-[#A9BBCB]/60 flex flex-col justify-between hover:border-[#1E3F63] transition">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-full bg-[#F2DF