@php
    $judul = request()->string('judul', 'Modul Praktikum Basis Data 01');
    $kategori = request()->string('kategori', 'Modul Praktikum');
    $format = (string) request()->string('format', 'PDF');
    $meta = (string) request()->string('meta');
    if (! $meta) {
        $semester = request()->integer('semester', 3);
        $meta = request()->string('matkul', 'Basis Data') . ' • Semester ' . $semester . ' (' . ($semester % 2 ? 'Ganjil' : 'Genap') . ') • ' . request()->integer('tahun', 2026);
    }
@endphp
<x-siar-layout>
    <div x-data="{ favorit: false, lapor: false, terkirim: false, bintang: 0 }">
        <a href="{{ route('katalog') }}" class="text-sm text-[#4F6F8F] hover:underline">← Kembali ke Katalog</a>

        <div class="mt-4 rounded-2xl bg-white border border-[#A9BBCB]/60 p-6">
            <div class="flex gap-2 text-xs font-medium">
                <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] px-3 py-1">{{ $kategori }}</span>
                <span class="rounded-full border border-[#A9BBCB] px-3 py-1">{{ $format }}</span>
            </div>
            <h1 class="font-serif font-bold text-2xl md:text-3xl mt-3">{{ $judul }}</h1>
            <p class="text-sm text-[#4F6F8F] mt-1">{{ $meta }}</p>
            <div class="mt-5 flex flex-wrap gap-3 text-sm font-medium">
                <button type="button" class="rounded-full bg-[#0F2740] text-[#F7F3EC] px-6 py-2">Unduh {{ $format }}</button>
                <button type="button" @click="favorit = !favorit" :aria-pressed="favorit" class="rounded-full border border-[#0F2740]/30 px-6 py-2" :class="favorit && 'bg-[#F2DFC9]'" x-text="favorit ? '★ Difavoritkan' : '☆ Favorit'"></button>
                <button type="button" @click="lapor = !lapor" class="px-2 py-2 text-red-700 hover:underline">Laporkan Dokumen</button>
            </div>

            <form x-show="lapor" style="display: none" @submit.prevent="terkirim = true; lapor = false" class="mt-4">
                <label for="alasan" class="block text-sm font-medium mb-1">Alasan</label>
                <select id="alasan" name="alasan" required class="w-full rounded-xl border-[#A9BBCB] text-sm mb-3">
                    <option value="">Pilih alasan</option><option value="salah">Isi salah</option><option value="rusak">File rusak</option><option value="tidak_sesuai">Tidak sesuai deskripsi</option><option value="lainnya">Lainnya</option>
                </select>
                <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi masalah</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required class="w-full rounded-xl border-[#A9BBCB]"></textarea>
                <button type="submit" class="mt-2 rounded-full bg-[#F2DFC9] text-sm font-semibold px-5 py-2">Kirim Laporan</button>
            </form>
            <p x-show="terkirim" style="display: none" role="status" class="mt-3 text-sm text-green-700">Simulasi: laporan terkirim.</p>
        </div>

        <section class="mt-6 rounded-2xl bg-white border border-[#A9BBCB]/60 p-6">
            <h2 class="font-serif font-bold text-xl mb-4">Pratinjau</h2>
            @if ($format === 'PDF')
                <div class="h-96 rounded-xl border border-dashed border-[#A9BBCB] bg-[#F7F3EC] flex items-center justify-center text-sm text-[#4F6F8F] text-center p-4">Area pratinjau PDF (file asli menyusul dari backend)</div>
            @else
                <p class="text-sm text-[#4F6F8F]">Pratinjau tidak tersedia untuk dokumen Word. Silakan unduh untuk membacanya.</p>
            @endif
        </section>

        <section class="mt-6 rounded-2xl bg-white border border-[#A9BBCB]/60 p-6">
            <h2 class="font-serif font-bold text-xl mb-3">Rating dan komentar</h2>
            <div class="flex gap-1 text-2xl">
                @for ($i = 1; $i <= 5; $i++)
                    <button type="button" @click="bintang = {{ $i }}" aria-label="{{ $i }} bintang" :class="bintang >= {{ $i }} ? 'text-amber-500' : 'text-[#A9BBCB]'">★</button>
                @endfor
            </div>
            <input type="hidden" name="bintang" :value="bintang">
            <label for="komentar" class="sr-only">Komentar</label>
            <textarea id="komentar" name="komentar" rows="3" placeholder="Tulis komentar..." class="mt-3 w-full rounded-xl border-[#A9BBCB]"></textarea>
            <button type="button" class="mt-2 rounded-full bg-[#F2DFC9] text-sm font-semibold px-5 py-2">Kirim</button>
        </section>
    </div>
</x-siar-layout>