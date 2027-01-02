<x-siar-layout>
    <section class="rounded-2xl bg-[#0F2740] text-[#F7F3EC] p-6 md:p-10">
        <h1 class="font-serif font-bold text-2xl md:text-3xl">Halo, <em class="text-[#F2DFC9]">{{ auth()->user()->nama ?? auth()->user()->name }}</em></h1>
        <p class="mt-2 text-sm text-[#A9BBCB]">Kelola materi untuk mata kuliah yang Anda ampu.</p>
        <a href="{{ route('dosen.materi') }}" class="inline-block mt-6 rounded-full bg-[#F2DFC9] text-[#0F2740] font-semibold text-sm px-6 py-3">Unggah Materi</a>
    </section>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        @foreach ([
            [2, 'Mata kuliah diampu', 'dosen.matkul', 'M4 5h6a2 2 0 012 2v12a2 2 0 00-2-2H4V5zm16 0h-6a2 2 0 00-2 2v12a2 2 0 012-2h6V5z'],
            [8, 'Materi ditampilkan', 'dosen.materi', 'M5 13l4 4L19 7'],
            [1, 'Materi disembunyikan', 'dosen.materi', 'M3 3l18 18M4 12s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z'],
        ] as [$angka, $label, $rute, $ikon])
            <a href="{{ route($rute) }}" class="relative rounded-xl bg-white border border-[#A9BBCB]/60 p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                <svg class="absolute top-4 right-4 w-6 h-6 text-[#4F6F8F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}" /></svg>
                <p class="font-serif font-bold text-3xl">{{ $angka }}</p>
                <p class="text-sm text-[#4F6F8F]">{{ $label }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-8">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h2 class="font-serif font-bold text-xl">Materi Terakhir Diunggah</h2>
                <a href="{{ route('dosen.materi') }}" class="text-sm text-[#4F6F8F] hover:underline">Kelola semua →</a>
            </div>
            <div class="space-y-3">
                @foreach ([
                    ['Modul Praktikum Basis Data 01', 'Basis Data', 'PDF', 'Ditampilkan'],
                    ['Materi Pengantar HTML', 'Pemrograman Web', 'DOCX', 'Ditampilkan'],
                    ['Materi Normalisasi', 'Basis Data', 'PDF', 'Disembunyikan'],
                ] as [$judul, $matkul, $format, $status])
                    <article class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
                        <div>
                            <h3 class="font-medium">{{ $judul }}</h3>
                            <p class="text-xs text-[#4F6F8F]">{{ $matkul }} • {{ $format }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $status === 'Ditampilkan' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $status }}</span>
                    </article>
                @endforeach
            </div>
        </section>

        <aside class="lg:col-span-4 self-start rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
            <h2 class="font-serif font-bold text-xl mb-3">Akses Cepat Mata Kuliah</h2>
            @foreach ([1 => 'Basis Data', 2 => 'Pemrograman Web'] as $id => $nama)
                <div class="flex items-center justify-between gap-2 py-2">
                    <span class="text-sm font-medium">{{ $nama }}</span>
                    <a href="{{ route('dosen.materi', ['mata_kuliah_id' => $id]) }}" class="shrink-0 rounded-full bg-[#F2DFC9] text-xs font-semibold px-3 py-2">+ Unggah</a>
                </div>
            @endforeach
        </aside>
    </div>
</x-siar-layout>