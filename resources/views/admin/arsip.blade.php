
@extends('layouts.admin')

@section('title', 'Manajemen Arsip')
@section('page-heading', 'Manajemen Arsip')

@section('content')

    <!-- Judul halaman -->
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-bold">
            Manajemen Arsip
        </h1>

        <p class="mt-2 text-sm text-[#4F6F8F]">
            Periksa dan kelola dokumen pembelajaran yang tersimpan di SIAR.
        </p>
    </div>

    <!-- Ringkasan arsip -->
    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Arsip</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">85</h2>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Arsip Ditampilkan</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">78</h2>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Arsip Disembunyikan</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">7</h2>
        </div>

    </div>

    <!-- Pencarian dan filter -->
    <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm md:flex-row">

        <input
            type="text"
            placeholder="Cari judul arsip atau mata kuliah..."
            class="w-full rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
        >

        <select class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm">
            <option value="">Semua Kategori</option>
            <option value="materi">Materi</option>
            <option value="modul">Modul</option>
            <option value="uts">UTS</option>
            <option value="uas">UAS</option>
        </select>

        <select class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm">
            <option value="">Semua Status</option>
            <option value="ditampilkan">Ditampilkan</option>
            <option value="disembunyikan">Disembunyikan</option>
        </select>

        <button type="button"
                class="rounded-xl bg-[#1E3F63] px-5 py-3 text-sm font-medium text-white hover:bg-[#0F2740]">
            Cari
        </button>

    </div>

    <!-- Tabel arsip -->
    <div class="overflow-hidden rounded-2xl border border-[#A9BBCB]/30 bg-white shadow-sm">

        <div class="border-b border-[#A9BBCB]/30 px-6 py-5">
            <h2 class="font-serif text-lg font-bold">
                Daftar Arsip
            </h2>

            <p class="mt-1 text-xs text-[#4F6F8F]">
                Data contoh untuk rancangan tampilan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F2DFC9]/40 text-[#0F2740]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Judul Arsip</th>
                        <th class="px-5 py-4 font-semibold">Mata Kuliah</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Pengunggah</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tr class="border-t border-[#A9BBCB]/20">
                        <td class="px-5 py-4 font-medium">Materi Basis Data Bab 1</td>
                        <td class="px-5 py-4">Basis Data</td>
                        <td class="px-5 py-4">Materi</td>
                        <td class="px-5 py-4">Dosen</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                Ditampilkan
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <button type="button" class="font-medium text-[#1E3F63]">
                                Periksa
                            </button>
                            <button type="button" class="ml-3 font-medium text-red-600">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr class="border-t border-[#A9BBCB]/20">
                        <td class="px-5 py-4 font-medium">Soal UTS Pemrograman Dasar</td>
                        <td class="px-5 py-4">Pemrograman Dasar</td>
                        <td class="px-5 py-4">UTS</td>
                        <td class="px-5 py-4">Mahasiswa</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                Ditampilkan
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <button type="button" class="font-medium text-[#1E3F63]">
                                Periksa
                            </button>
                            <button type="button" class="ml-3 font-medium text-red-600">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr class="border-t border-[#A9BBCB]/20">
                        <td class="px-5 py-4 font-medium">Modul Praktikum Jaringan</td>
                        <td class="px-5 py-4">Jaringan Komputer</td>
                        <td class="px-5 py-4">Modul</td>
                        <td class="px-5 py-4">Dosen</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                                Disembunyikan
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <button type="button" class="font-medium text-[#1E3F63]">
                                Periksa
                            </button>
                            <button type="button" class="ml-3 font-medium text-red-600">
                                Hapus
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

    </div>

@endsection
