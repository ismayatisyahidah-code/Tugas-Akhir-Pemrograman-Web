<x-siar-layout>
    <div x-data="{ items: [
            { judul: 'Modul Praktikum Basis Data 01', kategori: 'Modul Praktikum', format: 'PDF', matkul: 'Basis Data', semester: 3, tahun: 2026 },
            { judul: 'Soal UTS Pemrograman Web', kategori: 'Soal UTS', format: 'PDF', matkul: 'Pemrograman Web', semester: 3, tahun: 2025 }
        ] }">
        <h1 class="font-serif font-bold text-3xl">Favorit</h1>
        <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Arsip yang kamu simpan untuk dipelajari lagi.</p>

        <div class="grid gap-4 md:grid-cols-2">
            <template x-for="(a, i) in items" :key="a.judul">
                <article class="rounded-xl bg-white border border-[#A9BBCB]/60 p-5">
                    <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] text-xs font-medium px-3 py-1" x-text="a.kategori"></span>
                    <h2 class="font-serif font-semibold text-lg mt-3" x-text="a.judul"></h2>
                    <p class="text-sm text-[#4F6F8F] mt-1 mb-4" x-text="a.matkul + ' • ' + a.tahun + ' • ' + a.format"></p>
                    <div class="flex justify-between text-sm font-medium">
                        <a :href="'{{ route('detail') }}?' + new URLSearchParams(a).toString()" class="hover:underline">Lihat detail →</a>
                        <button type="button" @click="items.splice(i, 1)" class="text-red-700 hover:underline">Hapus dari favorit</button>
                    </div>
                </article>
            </template>
        </div>

        <div x-show="items.length === 0" style="display: none" class="rounded-2xl bg-white p-10 text-center">
            <p class="mb-4">Belum ada arsip favorit.</p>
            <a href="{{ route('katalog') }}" class="rounded-full bg-[#0F2740] text-[#F7F3EC] text-sm px-5 py-2">Buka Katalog</a>
        </div>
    </div>
</x-siar-layout>