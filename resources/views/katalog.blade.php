<x-siar-layout>
    <div x-data="katalog()">
        <h1 class="font-serif font-bold text-3xl">Katalog Arsip</h1>
        <p class="text-sm text-[#4F6F8F] mt-1">Temukan materi perkuliahan, modul praktikum, serta soal UTS dan UAS.</p>

        <div class="relative mt-6">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#4F6F8F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="10" cy="10" r="7" /><path d="M21 21l-6-6" /></svg>
            <input type="search" x-model="q" aria-label="Cari arsip" placeholder="Cari judul arsip atau nama mata kuliah..." class="w-full rounded-full border-[#A9BBCB] bg-white pl-12 pr-5 py-3 focus:border-[#4F6F8F] focus:ring-[#4F6F8F]">
        </div>

        <div class="mt-4 rounded-2xl bg-white border border-[#A9BBCB]/60 p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 text-sm">
            <label class="font-medium">Jenis Semester
                <select x-model="jenis" @change="rapikan()" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                    <option value="">Semua</option><option>Ganjil</option><option>Genap</option>
                </select>
            </label>
            <label class="font-medium">Semester
                <select x-model="semester" @change="rapikan()" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                    <option value="">Semua</option>
                    <template x-for="s in daftarSemester" :key="s"><option :value="s" x-text="'Semester ' + s"></option></template>
                </select>
            </label>
            <label class="font-medium">Mata Kuliah
                <select x-model="matkul" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                    <option value="">Semua</option>
                    <template x-for="m in daftarMatkul" :key="m"><option :value="m" x-text="m"></option></template>
                </select>
            </label>
            <label class="font-medium">Kategori
                <select x-model="kategori" class="mt-1 w-full rounded-xl border-[#A9BBCB] text-sm font-normal">
                    <option value="">Semua</option><option>Materi</option><option>Modul Praktikum</option><option>Soal UTS</option><option>Soal UAS</option>
                </select>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4 text-sm">
            <p class="text-[#4F6F8F]" aria-live="polite" x-text="'Menampilkan ' + hasil.length + ' arsip'"></p>
            <button type="button" @click="reset()" class="font-medium hover:underline">Reset Filter</button>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <template x-for="a in hasil" :key="a.judul">
                <article class="flex flex-col rounded-xl bg-white border border-[#A9BBCB]/60 p-5 transition hover:shadow-md">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="rounded-full bg-[#F2DFC9] text-[#6B5848] px-3 py-1" x-text="a.kategori"></span>
                        <span class="rounded-full border border-[#A9BBCB] text-[#1E3F63] px-3 py-1" x-text="a.format"></span>
                    </div>
                    <h2 class="font-serif font-semibold text-lg mt-3" x-text="a.judul"></h2>
                    <p class="text-sm text-[#4F6F8F] mt-1 mb-4" x-text="a.matkul + ' • Semester ' + a.semester + ' (' + jenisDari(a.semester) + ') • ' + a.tahun"></p>
                    <a :href="'{{ route('detail') }}?' + new URLSearchParams(a).toString()" class="mt-auto text-sm font-medium hover:underline">Lihat detail →</a>
                </article>
            </template>
        </div>

        <div x-show="hasil.length === 0" style="display: none" class="rounded-2xl bg-white p-10 text-center">
            <p class="mb-4">Tidak ada arsip yang cocok dengan filter yang dipilih.</p>
            <button type="button" @click="reset()" class="rounded-full bg-[#0F2740] text-[#F7F3EC] text-sm px-5 py-2">Reset Filter</button>
        </div>
    </div>

    <script>
        function katalog() {
            const matkulPer = {
                1: ['Algoritma & Pemrograman', 'Kalkulus'],
                2: ['Struktur Data', 'Matematika Diskrit'],
                3: ['Basis Data', 'Pemrograman Web'],
                4: ['Rekayasa Perangkat Lunak', 'Sistem Operasi'],
                5: ['Jaringan Komputer', 'Interaksi Manusia dan Komputer'],
                6: ['Kecerdasan Buatan', 'Keamanan Informasi'],
                7: ['Manajemen Proyek', 'Data Mining'],
                8: ['Etika Profesi']
            };
            const data = [
                ['Materi', 'PDF', 'Materi Pengantar Algoritma', 'Algoritma & Pemrograman', 1, 2026],
                ['Soal UAS', 'PDF', 'Soal UAS Kalkulus', 'Kalkulus', 1, 2025],
                ['Modul Praktikum', 'DOCX', 'Modul Praktikum Struktur Data 01', 'Struktur Data', 2, 2026],
                ['Soal UTS', 'PDF', 'Soal UTS Matematika Diskrit', 'Matematika Diskrit', 2, 2025],
                ['Modul Praktikum', 'PDF', 'Modul Praktikum Basis Data 01', 'Basis Data', 3, 2026],
                ['Soal UTS', 'PDF', 'Soal UTS Pemrograman Web', 'Pemrograman Web', 3, 2025],
                ['Materi', 'DOCX', 'Materi Pemodelan UML', 'Rekayasa Perangkat Lunak', 4, 2026],
                ['Soal UAS', 'PDF', 'Soal UAS Sistem Operasi', 'Sistem Operasi', 4, 2025],
                ['Materi', 'PDF', 'Materi Model OSI', 'Jaringan Komputer', 5, 2026],
                ['Soal UTS', 'DOCX', 'Soal UTS Interaksi Manusia dan Komputer', 'Interaksi Manusia dan Komputer', 5, 2026],
                ['Materi', 'PDF', 'Materi Dasar Machine Learning', 'Kecerdasan Buatan', 6, 2025],
                ['Soal UAS', 'PDF', 'Soal UAS Data Mining', 'Data Mining', 7, 2025],
                ['Materi', 'DOCX', 'Materi Etika Profesi TI', 'Etika Profesi', 8, 2026]
            ].map(([kategori, format, judul, matkul, semester, tahun]) => ({ kategori, format, judul, matkul, semester, tahun }));
            const awal = new URLSearchParams(location.search);

            return {
                q: awal.get('q') || '', jenis: '', semester: '', matkul: '', kategori: awal.get('kategori') || '',
                jenisDari(s) { return s % 2 ? 'Ganjil' : 'Genap'; },
                get daftarSemester() {
                    return [1, 2, 3, 4, 5, 6, 7, 8].filter(s => !this.jenis || this.jenisDari(s) === this.jenis);
                },
                get daftarMatkul() {
                    const semester = this.semester ? [Number(this.semester)] : this.daftarSemester;
                    return semester.flatMap(s => matkulPer[s]);
                },
                rapikan() {
                    if (this.semester && !this.daftarSemester.includes(Number(this.semester))) this.semester = '';
                    if (this.matkul && !this.daftarMatkul.includes(this.matkul)) this.matkul = '';
                },
                get hasil() {
                    const q = this.q.trim().toLowerCase();
                    return data.filter(a =>
                        (!q || (a.judul + ' ' + a.matkul).toLowerCase().includes(q)) &&
                        (!this.jenis || this.jenisDari(a.semester) === this.jenis) &&
                        (!this.semester || a.semester === Number(this.semester)) &&
                        (!this.matkul || a.matkul === this.matkul) &&
                        (!this.kategori || a.kategori === this.kategori));
                },
                reset() { this.q = this.jenis = this.semester = this.matkul = this.kategori = ''; }
            };
        }
    </script>
</x-siar-layout>