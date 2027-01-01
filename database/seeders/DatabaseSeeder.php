<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Semua akun dummy: password123
        $password = Hash::make('password123');

        DB::table('program_studi')->insert([
            ['id' => 1, 'kode' => 'IF', 'nama' => 'Informatika'],
        ]);
        DB::table('users')->insert([
            ['id' => 1, 'nama' => 'Admin SIAR', 'email' => 'admin@dummy.siar.test', 'password' => $password, 'role' => 'admin', 'status_akun' => 'aktif'],
            ['id' => 2, 'nama' => 'Dosen Satu', 'email' => 'dosen1@dummy.siar.test', 'password' => $password, 'role' => 'dosen', 'status_akun' => 'aktif'],
            ['id' => 3, 'nama' => 'Dosen Dua', 'email' => 'dosen2@dummy.siar.test', 'password' => $password, 'role' => 'dosen', 'status_akun' => 'aktif'],
            ['id' => 4, 'nama' => 'Mahasiswa Satu', 'email' => 'mhs1@dummy.siar.test', 'password' => $password, 'role' => 'mahasiswa', 'status_akun' => 'aktif'],
            ['id' => 5, 'nama' => 'Mahasiswa Dua', 'email' => 'mhs2@dummy.siar.test', 'password' => $password, 'role' => 'mahasiswa', 'status_akun' => 'aktif'],
            ['id' => 6, 'nama' => 'Mahasiswa Nonaktif', 'email' => 'mhs3@dummy.siar.test', 'password' => $password, 'role' => 'mahasiswa', 'status_akun' => 'nonaktif'],
        ]);
        DB::table('mata_kuliah')->insert([
            ['id' => 1, 'program_studi_id' => 1, 'kode' => 'DUMMY-BD', 'nama' => 'Basis Data'],
            ['id' => 2, 'program_studi_id' => 1, 'kode' => 'DUMMY-PW', 'nama' => 'Pemrograman Web'],
            ['id' => 3, 'program_studi_id' => 1, 'kode' => 'DUMMY-ASD', 'nama' => 'Algoritma dan Struktur Data'],
        ]);
        DB::table('penugasan_dosen')->insert([
            ['dosen_id' => 2, 'mata_kuliah_id' => 1],
            ['dosen_id' => 2, 'mata_kuliah_id' => 3],
            ['dosen_id' => 3, 'mata_kuliah_id' => 2],
        ]);
        DB::table('kategori_arsip')->insert([
            ['id' => 1, 'nama' => 'Materi Perkuliahan', 'jenis' => 'materi'],
            ['id' => 2, 'nama' => 'Modul Praktikum', 'jenis' => 'materi'],
            ['id' => 3, 'nama' => 'Soal UTS', 'jenis' => 'soal'],
            ['id' => 4, 'nama' => 'Soal UAS', 'jenis' => 'soal'],
        ]);
        DB::table('arsip')->insert([
            ['id' => 1, 'judul' => 'Materi Normalisasi Basis Data', 'nama_file' => 'normalisasi.pdf', 'path_file' => 'arsip/normalisasi.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 1, 'mata_kuliah_id' => 1, 'semester' => 'ganjil', 'tahun' => 2025, 'pengunggah_id' => 2],
            ['id' => 2, 'judul' => 'Modul Praktikum HTML dan CSS', 'nama_file' => 'modul-html-css.docx', 'path_file' => 'arsip/modul-html-css.docx', 'tipe_file' => 'docx', 'kategori_id' => 2, 'mata_kuliah_id' => 2, 'semester' => 'genap', 'tahun' => 2025, 'pengunggah_id' => 3],
            ['id' => 3, 'judul' => 'Soal UTS Algoritma dan Struktur Data', 'nama_file' => 'uts-asd-2024.pdf', 'path_file' => 'arsip/uts-asd-2024.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 3, 'mata_kuliah_id' => 3, 'semester' => 'ganjil', 'tahun' => 2024, 'pengunggah_id' => 1],
            ['id' => 4, 'judul' => 'Soal UAS Basis Data', 'nama_file' => 'uas-bd-2025.pdf', 'path_file' => 'arsip/uas-bd-2025.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 4, 'mata_kuliah_id' => 1, 'semester' => 'ganjil', 'tahun' => 2025, 'pengunggah_id' => 2],
            ['id' => 5, 'judul' => 'Soal UTS Pemrograman Web', 'nama_file' => 'uts-web-2025.pdf', 'path_file' => 'arsip/uts-web-2025.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 3, 'mata_kuliah_id' => 2, 'semester' => 'genap', 'tahun' => 2025, 'pengunggah_id' => 1],
        ]);
        DB::table('pengajuan_arsip')->insert([
            ['pengaju_id' => 4, 'judul' => 'Soal UTS Pemrograman Web', 'nama_file' => 'uts-web-2025.pdf', 'path_file' => 'arsip/uts-web-2025.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 3, 'mata_kuliah_id' => 2, 'semester' => 'genap', 'tahun' => 2025, 'status' => 'disetujui', 'verifikator_id' => 1, 'arsip_id' => 5, 'tanggal_verifikasi' => now(), 'catatan_verifikasi' => 'Dokumen sesuai'],
            ['pengaju_id' => 5, 'judul' => 'Soal UAS Algoritma dan Struktur Data', 'nama_file' => 'uas-asd.pdf', 'path_file' => 'pengajuan/uas-asd.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 4, 'mata_kuliah_id' => 3, 'semester' => 'ganjil', 'tahun' => 2025, 'status' => 'menunggu', 'verifikator_id' => null, 'arsip_id' => null, 'tanggal_verifikasi' => null, 'catatan_verifikasi' => null],
            ['pengaju_id' => 5, 'judul' => 'Soal UTS Basis Data (buram)', 'nama_file' => 'uts-bd.pdf', 'path_file' => 'pengajuan/uts-bd.pdf', 'tipe_file' => 'pdf', 'kategori_id' => 3, 'mata_kuliah_id' => 1, 'semester' => 'ganjil', 'tahun' => 2024, 'status' => 'ditolak', 'verifikator_id' => 1, 'arsip_id' => null, 'tanggal_verifikasi' => now(), 'catatan_verifikasi' => 'File tidak terbaca'],
        ]);
        DB::table('favorit')->insert([
            ['user_id' => 4, 'arsip_id' => 1],
            ['user_id' => 4, 'arsip_id' => 3],
            ['user_id' => 5, 'arsip_id' => 4],
        ]);
        DB::table('riwayat_unduhan')->insert([
            ['user_id' => 4, 'arsip_id' => 1],
            ['user_id' => 4, 'arsip_id' => 3],
            ['user_id' => 5, 'arsip_id' => 1],
            ['user_id' => 5, 'arsip_id' => 4],
        ]);
        DB::table('rating')->insert([
            ['user_id' => 4, 'arsip_id' => 1, 'bintang' => 5, 'komentar' => 'Materinya jelas'],
            ['user_id' => 5, 'arsip_id' => 1, 'bintang' => 4, 'komentar' => 'Sangat membantu'],
            ['user_id' => 4, 'arsip_id' => 3, 'bintang' => 4, 'komentar' => null],
        ]);
        DB::table('laporan_dokumen')->insert([
            ['user_id' => 5, 'arsip_id' => 3, 'alasan' => 'rusak', 'deskripsi' => 'Halaman 2 tidak terbaca'],
        ]);
        DB::table('log_aktivitas')->insert([
            ['user_id' => 2, 'aksi' => 'unggah', 'arsip_id' => 1, 'keterangan' => 'Dosen mengunggah materi'],
            ['user_id' => 1, 'aksi' => 'verifikasi', 'arsip_id' => 5, 'keterangan' => 'Pengajuan disetujui'],
        ]);
    }
}
