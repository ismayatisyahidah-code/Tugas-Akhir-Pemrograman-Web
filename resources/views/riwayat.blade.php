<x-siar-layout>
    <h1 class="font-serif font-bold text-3xl">Riwayat Unduhan</h1>
    <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Dokumen yang pernah kamu unduh.</p>

    <div class="space-y-3">
        @foreach ([
            ['judul' => 'Modul Praktikum Basis Data 01', 'kategori' => 'Modul Praktikum', 'format' => 'PDF', 'meta' => 'Basis Data • Ganjil • 2026', 'waktu' => '30 Desember 2026, 20.15'],
            ['judul' => 'Materi Pemodelan UML', 'kategori' => 'Materi Perkuliahan', 'format' => 'DOCX', 'meta' => 'Rekayasa Perangkat Lunak • Genap • 2026', 'waktu' => '29 Desember 2026, 09.40'],
        ] as $a)
            <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl bg-white border border-[#A9BBCB]/60 p-5">
                <div>
                    <h2 class="font-serif font-semibold text-lg">{{ $a['judul'] }}</h2>
                    <p class="text-sm text-[#4F6F8F]">{{ $a['meta'] }} • {{ $a['format'] }}</p>
                    <p class="text-xs text-[#6B5848] mt-1">Diunduh {{ $a['waktu'] }}</p>
                </div>
                <a href="{{ route('detail', \Illuminate\Support\Arr::except($a, 'waktu')) }}" class="shrink-0 text-sm font-medium hover:underline">Lihat detail →</a>
            </article>
        @endforeach
    </div>
</x-siar-layout>