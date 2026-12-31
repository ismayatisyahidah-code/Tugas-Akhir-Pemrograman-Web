<x-siar-layout>
    <section class="rounded-2xl bg-[#0F2740] text-[#F7F3EC] p-6 md:p-10">
        <h1 class="font-serif font-bold text-2xl md:text-3xl">Halo, <em class="text-[#F2DFC9]">{{ (auth()->user()->nama ?? auth()->user()->name) }}</em></h1>
        <p class="mt-2 text-sm text-[#A9BBCB]">Kelola materi untuk mata kuliah yang Anda ampu.</p>
        <a href="{{ route('dosen.materi') }}" class="inline-block mt-6 rounded-full bg-[#F2DFC9] text-[#0F2740] font-semibold text-sm px-6 py-3">Unggah Materi</a>
    </section>
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach (['Mata kuliah diampu' => 2, 'Materi terbit' => 8, 'Materi disembunyikan' => 1] as $label => $angka)
            <div class="rounded-xl bg-white border border-[#A9BBCB]/60 p-5">
                <p class="font-serif font-bold text-3xl">{{ $angka }}</p>
                <p class="text-sm text-[#4F6F8F]">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</x-siar-layout>