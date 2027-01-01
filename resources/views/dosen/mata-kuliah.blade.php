<x-siar-layout>
    <h1 class="font-serif font-bold text-3xl">Mata Kuliah Saya</h1>
    <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Mata kuliah yang Anda ampu.</p>
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ([[1, 'IF-201', 'Basis Data', 5], [2, 'IF-203', 'Pemrograman Web', 4]] as [$id, $kode, $nama, $jumlah])
            <article class="rounded-xl bg-white border border-[#A9BBCB]/60 p-5 transition hover:border-[#4F6F8F]">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] text-xs font-medium px-3 py-1">{{ $kode }}</span>
                    <svg class="w-6 h-6 text-[#4F6F8F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h6l2 2h10v11H3V6z" /></svg>
                </div>
                <h2 class="font-serif font-semibold text-lg mt-3">{{ $nama }}</h2>
                <p class="text-sm text-[#4F6F8F] mt-1 mb-4">Semester 3 (Ganjil) • {{ $jumlah }} materi</p>
                <a href="{{ route('dosen.materi', ['mata_kuliah_id' => $id]) }}" class="text-sm font-medium hover:underline">Kelola materi →</a>
            </article>
        @endforeach
    </div>
</x-siar-layout>
