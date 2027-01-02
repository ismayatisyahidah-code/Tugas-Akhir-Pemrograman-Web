@php
    $pilihMatkul = request()->integer('mata_kuliah_id') === 2 ? '2' : '1';
    $inp = 'mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal';
    $wajib = '<span class="text-red-600" aria-hidden="true">*</span>';
@endphp
<x-siar-layout>
    <div x-data="kelolaMateri('{{ $pilihMatkul }}')" @keydown.escape.window="hapus = null">
        <h1 class="font-serif font-bold text-3xl mb-6">Kelola Materi</h1>

        <form x-ref="form" @submit.prevent="simpan()" class="rounded-2xl bg-white border border-[#A9BBCB]/60 p-6 grid gap-4 sm:grid-cols-2 text-sm font-medium">
            <h2 class="sm:col-span-2 font-serif font-bold text-xl" x-text="edit === null ? 'Unggah materi' : 'Edit materi'"></h2>
            <label class="sm:col-span-2">Judul {!! $wajib !!}
                <input name="judul" x-model="isi.judul" required class="{{ $inp }}">
            </label>
            <label>Kategori {!! $wajib !!}
                <select name="kategori_id" x-model="isi.kategori_id" required class="{{ $inp }}">
                    <option value="1">Materi Perkuliahan</option><option value="2">Modul Praktikum</option><option value="3">Soal UTS</option><option value="4">Soal UAS</option>
                </select>
            </label>
            <label>Mata Kuliah {!! $wajib !!}
                <select name="mata_kuliah_id" x-model="isi.mata_kuliah_id" required class="{{ $inp }}">
                    <option value="1">Basis Data</option><option value="2">Pemrograman Web</option>
                </select>
            </label>
            <label>Semester {!! $wajib !!}
                <select name="semester" x-model="isi.semester" required class="{{ $inp }}">
                    <option value="ganjil">Ganjil</option><option value="genap">Genap</option>
                </select>
            </label>
            <label>Tahun {!! $wajib !!}
                <input name="tahun" type="number" x-model="isi.tahun" required min="2000" max="{{ date('Y') }}" class="{{ $inp }}">
            </label>
            <label class="sm:col-span-2">Deskripsi (opsional)
                <textarea name="deskripsi" x-model="isi.deskripsi" rows="2" class="{{ $inp }}"></textarea>
            </label>
            <div class="sm:col-span-2">
                <p class="mb-1">File <span class="text-red-600" x-show="edit === null">*</span></p>
                <div class="relative rounded-xl border-2 border-dashed border-[#A9BBCB] bg-[#F7F3EC] p-6 text-center focus-within:border-[#0F2740]">
                    <input name="file" type="file" accept=".pdf,.doc,.docx" :required="edit === null" @change="cek($event)" aria-label="File materi" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <svg class="mx-auto w-8 h-8 text-[#4F6F8F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M12 16V5m0 0L8 9m4-4l4 4M5 20h14" /></svg>
                    <p class="mt-2" x-text="file || 'Klik untuk memilih file atau seret file ke sini'"></p>
                    <p class="text-xs font-normal text-[#4F6F8F] mt-1">Format: PDF, DOC, DOCX • Maks. 10 MB</p>
                </div>
                <p x-show="galat" x-text="galat" role="alert" class="text-red-700 mt-1"></p>
            </div>
            <div class="sm:col-span-2 flex gap-3">
                <button type="submit" class="rounded-full bg-[#0F2740] text-[#F7F3EC] px-6 py-2">Simpan</button>
                <button type="button" x-show="edit !== null" @click="batal()" class="px-4 py-2">Batal</button>
            </div>
            <p x-text="pesan" role="status" class="sm:col-span-2 text-green-700"></p>
        </form>

        <h2 class="font-serif font-bold text-xl mt-8 mb-3">Materi saya</h2>
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <input type="search" x-model="q" aria-label="Cari materi" placeholder="Cari judul materi..." class="flex-1 rounded-xl border-[#A9BBCB] text-sm">
            <select x-model="filter" aria-label="Filter mata kuliah" class="rounded-xl border-[#A9BBCB] text-sm">
                <option value="">Semua Mata Kuliah</option><option value="1">Basis Data</option><option value="2">Pemrograman Web</option>
            </select>
        </div>
        <div class="space-y-3">
            <template x-for="m in hasil" :key="m.id">
                <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl bg-white border border-[#A9BBCB]/60 p-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-medium" x-text="m.judul"></h3>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium" :class="m.tampil ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'" x-text="m.tampil ? 'Ditampilkan' : 'Disembunyikan'"></span>
                        </div>
                        <p class="text-xs text-[#4F6F8F] mt-1" x-text="namaMatkul[m.mata_kuliah_id] + ' • ' + m.format + ' • ' + m.tahun"></p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-sm">
                        <button type="button" @click="ubah(m)" class="rounded-full border border-[#A9BBCB] px-4 py-1.5 hover:bg-[#E4EBF1]">Edit</button>
                        <button type="button" @click="m.tampil = !m.tampil" class="rounded-full border border-[#A9BBCB] px-4 py-1.5 hover:bg-[#E4EBF1]" x-text="m.tampil ? 'Sembunyikan' : 'Tampilkan'"></button>
                        <button type="button" @click="hapus = m" class="sm:ml-3 rounded-full bg-red-50 text-red-700 px-4 py-1.5 hover:bg-red-100">Hapus</button>
                    </div>
                </article>
            </template>
            <p x-show="hasil.length === 0" class="text-center text-sm text-[#4F6F8F] p-6">Tidak ada materi yang cocok.</p>
        </div>

        <div x-show="hapus" style="display: none" class="fixed inset-0 z-[60] flex items-center justify-center bg-[#0F2740]/60 p-4" @click.self="hapus = null">
            <div role="dialog" aria-modal="true" class="w-full max-w-sm rounded-2xl bg-white p-6">
                <p class="font-medium">Yakin ingin menghapus materi ini secara permanen?</p>
                <p class="text-sm text-[#4F6F8F] mt-1" x-text="hapus && hapus.judul"></p>
                <div class="mt-5 flex justify-end gap-3 text-sm">
                    <button type="button" @click="hapus = null" class="rounded-full border border-[#A9BBCB] px-5 py-2">Batal</button>
                    <button type="button" @click="buang()" class="rounded-full bg-red-700 text-white px-5 py-2">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function kelolaMateri(matkul) {
            const kosong = () => ({ judul: '', kategori_id: '1', mata_kuliah_id: matkul, semester: 'ganjil', tahun: new Date().getFullYear(), deskripsi: '' });
            return {
                isi: kosong(), edit: null, file: '', galat: '', pesan: '', q: '', filter: '', hapus: null,
                namaMatkul: { 1: 'Basis Data', 2: 'Pemrograman Web' },
                items: [
                    { id: 1, judul: 'Modul Praktikum Basis Data 01', kategori_id: '2', mata_kuliah_id: '1', semester: 'ganjil', tahun: 2026, deskripsi: '', format: 'PDF', tampil: true },
                    { id: 2, judul: 'Materi Pengantar HTML', kategori_id: '1', mata_kuliah_id: '2', semester: 'ganjil', tahun: 2026, deskripsi: '', format: 'DOCX', tampil: true },
                    { id: 3, judul: 'Materi Normalisasi', kategori_id: '1', mata_kuliah_id: '1', semester: 'ganjil', tahun: 2025, deskripsi: '', format: 'PDF', tampil: false }
                ],
                get hasil() {
                    return this.items.filter(m => m.judul.toLowerCase().includes(this.q.toLowerCase()) && (!this.filter || m.mata_kuliah_id === this.filter));
                },
                cek(e) {
                    const f = e.target.files[0];
                    this.file = ''; this.galat = '';
                    if (!f) return;
                    if (!/\.(pdf|doc|docx)$/i.test(f.name)) this.galat = 'File harus berformat PDF, DOC, atau DOCX.';
                    else if (f.size > 10 * 1024 * 1024) this.galat = 'Ukuran file melebihi 10 MB.';
                    else { this.file = f.name; return; }
                    e.target.value = '';
                },
                ubah(m) {
                    this.batal();
                    this.edit = m.id;
                    Object.keys(this.isi).forEach(k => this.isi[k] = m[k]);
                    this.$refs.form.scrollIntoView({ behavior: 'smooth' });
                },
                simpan() {
                    const format = this.file ? this.file.split('.').pop().toUpperCase() : null;
                    if (this.edit === null) this.items.unshift({ id: Date.now(), ...this.isi, format, tampil: true });
                    else Object.assign(this.items.find(m => m.id === this.edit), this.isi, format ? { format } : {});
                    const pesan = this.edit === null ? 'Simulasi: materi diunggah.' : 'Simulasi: perubahan disimpan.';
                    this.batal();
                    this.pesan = pesan;
                },
                batal() { this.$refs.form.reset(); this.isi = kosong(); this.edit = null; this.file = this.galat = this.pesan = ''; },
                buang() {
                    this.items = this.items.filter(m => m.id !== this.hapus.id);
                    if (this.edit === this.hapus.id) this.batal();
                    this.hapus = null;
                }
            };
        }
    </script>
</x-siar-layout>