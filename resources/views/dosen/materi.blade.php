<x-siar-layout>
    <div x-data="{
            judul: '', edit: null, pesan: '',
            items: [
                { judul: 'Modul Praktikum Basis Data 01', meta: 'Modul Praktikum • Basis Data • 2026', tampil: true },
                { judul: 'Materi Pengantar HTML', meta: 'Materi Perkuliahan • Pemrograman Web • 2026', tampil: true }
            ],
            ubah(i) { this.edit = i; this.judul = this.items[i].judul; this.pesan = ''; window.scrollTo(0, 0); },
            simpan(form) {
                if (this.edit === null) {
                    this.pesan = 'Simulasi: materi diunggah.';
                    this.items.unshift({ judul: this.judul, meta: 'Baru diunggah', tampil: true });
                } else {
                    this.pesan = 'Simulasi: perubahan disimpan.';
                    this.items[this.edit].judul = this.judul;
                }
                this.batal(form);
            },
            batal(form) { this.edit = null; this.judul = ''; form.reset(); }
        }">
        <h1 class="font-serif font-bold text-3xl mb-6">Kelola Materi</h1>

        <form @submit.prevent="simpan($el)" class="rounded-2xl bg-white border border-[#A9BBCB]/60 p-6 grid gap-4 sm:grid-cols-2 text-sm font-medium">
            <h2 class="sm:col-span-2 font-serif font-bold text-xl" x-text="edit === null ? 'Unggah materi' : 'Edit materi'"></h2>
            <label class="sm:col-span-2">Judul
                <input name="judul" x-model="judul" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm">
            </label>
            <label>Kategori
                <select name="kategori_id" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm">
                    <option value="1">Materi Perkuliahan</option><option value="2">Modul Praktikum</option><option value="3">Soal UTS</option><option value="4">Soal UAS</option>
                </select>
            </label>
            <label>Mata Kuliah
                <select name="mata_kuliah_id" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm">
                    <option value="1">Basis Data</option><option value="2">Pemrograman Web</option>
                </select>
            </label>
            <label>Semester
                <select name="semester" required class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm">
                    <option value="ganjil">Ganjil</option><option value="genap">Genap</option>
                </select>
            </label>
            <label>Tahun
                <input name="tahun" type="number" required min="2000" max="{{ date('Y') }}" value="{{ date('Y') }}" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm">
            </label>
            <label class="sm:col-span-2">Deskripsi (opsional)
                <textarea name="deskripsi" rows="2" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm"></textarea>
            </label>
            <label class="sm:col-span-2">File (PDF atau Word)
                <input name="file" type="file" accept=".pdf,.doc,.docx" :required="edit === null" class="mt-1 block w-full text-sm">
            </label>
            <div class="sm:col-span-2 flex gap-3">
                <button type="submit" class="rounded-full bg-[#0F2740] text-[#F7F3EC] px-6 py-2">Simpan</button>
                <button type="button" x-show="edit !== null" style="display: none" @click="batal($el.form)">Batal</button>
            </div>
            <p x-text="pesan" role="status" class="sm:col-span-2 text-green-700"></p>
        </form>

        <h2 class="font-serif font-bold text-xl mt-8 mb-4">Materi saya</h2>
        <div class="space-y-3">
            <template x-for="(m, i) in items" :key="m.judul + i">
                <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
                    <div>
                        <h3 class="font-medium" x-text="m.judul"></h3>
                        <p class="text-xs text-[#4F6F8F]" x-text="m.meta + ' • ' + (m.tampil ? 'Terbit' : 'Disembunyikan')"></p>
                    </div>
                    <div class="flex gap-4 text-sm">
                        <button type="button" @click="ubah(i)">Edit</button>
                        <button type="button" @click="m.tampil = !m.tampil" x-text="m.tampil ? 'Sembunyikan' : 'Tampilkan'"></button>
                        <button type="button" class="text-red-700" @click="if (confirm('Hapus materi ini?')) { items.splice(i, 1); edit = null; judul = ''; }">Hapus</button>
                    </div>
                </article>
            </template>
        </div>
    </div>
</x-siar-layout>