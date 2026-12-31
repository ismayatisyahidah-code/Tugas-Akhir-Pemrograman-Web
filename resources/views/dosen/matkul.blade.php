<x-siar-layout>
    <h1 class="font-serif font-bold text-3xl">Mata Kuliah Saya</h1>
    <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Mata kuliah yang Anda ampu.</p>
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ([['Basis Data', 'Ganjil', 5], ['Pemrograman Web', 'Ganjil', 4]] as [$nama, $semester, $jumlah])
            <article class="rounded-xl bg-white border border-[#A9BBCB]/60 p-5">
                <h2 class="font-serif font-semibold text-lg">{{ $nama }}</h2>
                <p class="text-sm text-[#4F6F8F] mt-1 mb-4">Semester {{ $semester }} • {{ $jumlah }} materi</p>
                <a href="{{ route('dosen.materi') }}" class="text-sm font-medium hover:underline">Kelola materi →</a>
            </article>
        @endforeach
    </div>
</x-siar-layout>