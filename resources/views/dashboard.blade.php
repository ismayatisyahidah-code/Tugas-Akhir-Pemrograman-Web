<x-siar-layout>
    <section class="rounded-2xl bg-[#0F2740] text-[#F7F3EC] p-6 md:p-10">
        <h1 class="font-serif font-bold text-2xl md:text-3xl">Halo, <em class="text-[#F2DFC9]">{{ (auth()->user()->nama ?? auth()->user()->name) }}</em></h1>
        <p class="mt-2 text-sm text-[#A9BBCB]">Mau belajar apa hari ini?</p>
        <form action="{{ route('katalog') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#4F6F8F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="10" cy="10" r="7" /><path d="M21 21l-6-6" /></svg>
                <label for="q" class="sr-only">Cari arsip</label>
                <input id="q" name="q" type="search" placeholder="Cari judul arsip atau mata kuliah..." class="w-full rounded-full border-0 bg-[#F7F3EC] text-[#0F2740] pl-12 pr-5 py-3">
            </div>
            <button type="submit" class="rounded-full bg-[#F2DFC9] text-[#0F2740] font-semibold px-6 py-3 hover:bg-[#F7F3EC]">Cari</button>
        </form>
    </section>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <section class="lg:col-span-8">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-serif font-bold text-xl">Arsip terbaru</h2>
                <a href="{{ route('katalog') }}" class="text-sm text-[#4F6F8F] hover:underline">Lihat semua di Katalog →</a>
            </div>
            <div class="space-y-4">
                @foreach ([
                    ['Modul Praktikum', 'PDF', 'Modul Praktikum Basis Data 01', 'Basis Data • Semester Ganjil • 2026'],
                    ['Soal UTS', 'PDF', 'Soal UTS Pemrograman Web', 'Pemrograman Web • Semester Genap • 2025'],
                    ['Materi Perkuliahan', 'DOCX', 'Materi Algoritma & Struktur Data', 'Algoritma • Semester Ganjil • 2026'],
                ] as [$kategori, $format, $judul, $meta])
                    <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl bg-white border border-[#A9BBCB]/60 p-5 transition hover:shadow-md">
                        <div>
                            <div class="flex gap-2 text-xs font-medium">
                                <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] px-3 py-1">{{ $kategori }}</span>
                                <span class="rounded-full border border-[#A9BBCB] text-[#1E3F63] px-3 py-1">{{ $format }}</span>
                            </div>
                            <h3 class="font-serif font-semibold text-lg mt-3">{{ $judul }}</h3>
                            <p class="text-sm text-[#4F6F8F] mt-1">{{ $meta }}</p>
                        </div>
                        <a href="{{ route('detail', compact('judul', 'kategori', 'format', 'meta')) }}" class="shrink-0 text-sm font-medium hover:underline">Lihat detail →</a>
                    </article>
                @endforeach
            </div>
        </section>

        <aside class="lg:col-span-4 space-y-4">
            <div class="rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
                <h2 class="font-serif font-bold text-xl mb-3">Kategori</h2>
                @foreach ([
                    ['Materi Perkuliahan', 12, 'M4 5h6a2 2 0 012 2v12a2 2 0 00-2-2H4V5zm16 0h-6a2 2 0 00-2 2v12a2 2 0 012-2h6V5z'],
                    ['Modul Praktikum', 8, 'M9 3h6M10 3v6l-5 10a1 1 0 001 2h12a1 1 0 001-2L14 9V3'],
                    ['Soal UTS', 6, 'M7 3h7l5 5v13H7V3zm3 10h6m-6 4h6'],
                    ['Soal UAS', 5, 'M9 4h6v3H9V4zM6 6h3m6 0h3v15H6V6zm3 8l2 2 4-4'],
                ] as [$nama, $jumlah, $ikon])
                    <a href="{{ route('katalog', ['kategori' => $nama]) }}" class="flex items-center gap-3 rounded-lg p-2 transition hover:bg-[#E4EBF1]">
                        <span class="w-9 h-9 rounded-lg bg-[#E4EBF1] flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}" /></svg>
                        </span>
                        <span class="flex-1 text-sm font-medium">{{ $nama }}</span>
                        <span class="rounded-full bg-[#F7F3EC] text-[#6B5848] text-xs font-semibold px-2.5 py-1">{{ $jumlah }}</span>
                    </a>
                @endforeach
            </div>
            <div class="rounded-xl bg-[#F2DFC9] p-5">
                <h3 class="font-serif font-semibold text-lg">Punya soal ujian lama?</h3>
                <p class="text-sm text-[#6B5848] mt-1 mb-4">Bagikan ke teman-teman. Admin akan memeriksanya sebelum dipublikasikan.</p>
                <a href="{{ route('pengajuan') }}" class="inline-block rounded-full bg-[#0F2740] text-[#F7F3EC] text-sm font-medium px-5 py-2 hover:bg-[#1E3F63]">Ajukan Soal Ujian</a>
            </div>
        </aside>
    </div>
</x-siar-layout>