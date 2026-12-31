<x-siar-layout>
    <div x-data="{
            galat: '', terkirim: false,
            cek(e) {
                const file = e.target.files[0];
                this.terkirim = false;
                this.galat = file && !/\.(pdf|doc|docx)$/i.test(file.name) ? 'File harus berformat PDF atau Word.' : '';
                if (this.galat) e.target.value = '';
            }
        }" class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <section class="lg:col-span-7">
            <h1 class="font-serif font-bold text-3xl">Ajukan Soal Ujian</h1>
            <p class="text-sm text-[#4F6F8F] mt-1 mb-6">Bagikan soal UTS atau UAS lama. Admin akan memeriksanya sebelum dipublikasikan.</p>

            <form @submit.prevent="terkirim = true; galat = ''; $el.reset()" class="rounded-2xl bg-white border border-[#A9BBCB]/60 p-6 grid gap-4 sm:grid-cols-2 text-sm font-medium">
                <label class="sm:col-span-2">Judul
                    <input name="judul" type="text" required placeholder="Contoh: Soal UTS Basis Data" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                </label>
                <label>Kategori
                    <select name="kategori_id" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                        <option value="">Pilih kategori</option><option value="3">Soal UTS</option><option value="4">Soal UAS</option>
                    </select>
                </label>
                <label>Mata Kuliah
                    <select name="mata_kuliah_id" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                        <option value="">Pilih mata kuliah</option><option value="1">Basis Data</option><option value="2">Pemrograman Web</option><option value="3">Algoritma dan Struktur Data</option>
                    </select>
                </label>
                <label>Semester
                    <select name="semester" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                        <option value="">Pilih semester</option><option value="ganjil">Ganjil</option><option value="genap">Genap</option>
                    </select>
                </label>
                <label>Tahun
                    <input name="tahun" type="number" required min="2000" max="{{ date('Y') }}" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                </label>
                <label class="sm:col-span-2">Deskripsi (opsional)
                    <textarea name="deskripsi" rows="3" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal"></textarea>
                </label>
                <label class="sm:col-span-2">File soal (PDF atau Word)
                    <input name="file" type="file" required accept=".pdf,.doc,.docx" @change="cek($event)" class="mt-1 block w-full rounded-xl border border-dashed border-[#A9BBCB] bg-[#F7F3EC] p-4 text-sm font-normal">
                </label>
                <p x-show="galat" x-text="galat" role="alert" style="display: none" class="sm:col-span-2 text-red-700"></p>
                <button type="submit" class="sm:col-span-2 rounded-full bg-[#0F2740] text-[#F7F3EC] font-semibold py-3 hover:bg-[#1E3F63]">Kirim Pengajuan</button>
                <p x-show="terkirim" role="status" style="display: none" class="sm:col-span-2 text-green-700">Simulasi: pengajuan terkirim dan menunggu pemeriksaan.</p>
            </form>
        </section>

        <aside class="lg:col-span-5">
            <h2 class="font-serif font-bold text-xl mb-4">Pengajuan saya</h2>
            <div class="space-y-3">
                @foreach ([
                    ['Soal UTS Basis Data', 'Menunggu', 'bg-amber-100 text-amber-800'],
                    ['Soal UAS Pemrograman Web', 'Disetujui', 'bg-green-100 text-green-800'],
                    ['Soal UTS Struktur Data', 'Ditolak', 'bg-red-100 text-red-800'],
                ] as [$judul, $status, $warna])
                    <article class="flex items-center justify-between gap-3 rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
                        <div>
                            <h3 class="text-sm font-medium">{{ $judul }}</h3>
                            @if ($status === 'Ditolak')
                                <p class="text-xs text-[#4F6F8F] mt-1">Catatan: file tidak terbaca (contoh).</p>
                            @endif
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-medium {{ $warna }}">{{ $status }}</span>
                    </article>
                @endforeach
            </div>
        </aside>
    </div>
</x-siar-layout>