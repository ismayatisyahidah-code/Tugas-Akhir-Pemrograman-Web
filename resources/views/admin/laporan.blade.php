
@extends('layouts.admin')

@section('title', 'Laporan Dokumen')
@section('page-heading', 'Laporan Dokumen')

@section('content')

    {{-- Ringkasan laporan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Laporan</p>
            <h3 class="text-3xl font-bold mt-2">15</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Seluruh laporan dokumen</p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Laporan Hari Ini</p>
            <h3 class="text-3xl font-bold mt-2">3</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Laporan yang masuk hari ini</p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Jenis Masalah</p>
            <h3 class="text-3xl font-bold mt-2">4</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Kategori alasan pelaporan</p>
        </div>

    </div>

    {{-- Daftar laporan --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>
                <h3 class="text-lg font-semibold">Daftar Laporan Dokumen</h3>
                <p class="text-sm text-[#4F6F8F] mt-1">
                    Laporan dari mahasiswa terkait arsip yang bermasalah.
                </p>
            </div>

            <input
                type="text"
                placeholder="Cari laporan..."
                class="w-full md:w-64 rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
            >

        </div>

        {{-- Filter --}}
        <div class="flex flex-wrap gap-3 mb-6">

            <select class="rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm">
                <option>Semua Jenis Masalah</option>
                <option>File rusak</option>
                <option>Dokumen duplikat</option>
                <option>Tidak sesuai</option>
                <option>Lainnya</option>
            </select>

        </div>

        {{-- Tabel laporan --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead>
                    <tr class="border-b border-[#A9BBCB]/40 text-[#4F6F8F]">
                        <th class="py-4 px-3 font-semibold">No.</th>
                        <th class="py-4 px-3 font-semibold">Nama Pelapor</th>
                        <th class="py-4 px-3 font-semibold">Dokumen</th>
                        <th class="py-4 px-3 font-semibold">Jenis Masalah</th>
                        <th class="py-4 px-3 font-semibold">Keterangan</th>
                        <th class="py-4 px-3 font-semibold">Tanggal</th>
                        <th class="py-4 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#A9BBCB]/30">

                    <tr>
                        <td class="py-4 px-3">1</td>
                        <td class="py-4 px-3 font-medium">Andi Pratama</td>
                        <td class="py-4 px-3">Materi Basis Data Bab 1</td>
                        <td class="py-4 px-3">File rusak</td>
                        <td class="py-4 px-3">File tidak dapat dibuka.</td>
                        <td class="py-4 px-3">01 Jan 2027</td>
                        <td class="py-4 px-3">
                            <a href="#"
                                class="text-[#4F6F8F] font-semibold hover:underline">
                                Lihat Arsip
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 px-3">2</td>
                        <td class="py-4 px-3 font-medium">Citra Lestari</td>
                        <td class="py-4 px-3">Soal UTS Pemrograman Dasar</td>
                        <td class="py-4 px-3">Dokumen duplikat</td>
                        <td class="py-4 px-3">Dokumen yang sama sudah tersedia.</td>
                        <td class="py-4 px-3">31 Des 2026</td>
                        <td class="py-4 px-3">
                            <a href="#"
                                class="text-[#4F6F8F] font-semibold hover:underline">
                                Lihat Arsip
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 px-3">3</td>
                        <td class="py-4 px-3 font-medium">Budi Santoso</td>
                        <td class="py-4 px-3">Modul Praktikum Jaringan</td>
                        <td class="py-4 px-3">Tidak sesuai</td>
                        <td class="py-4 px-3">Isi dokumen tidak sesuai mata kuliah.</td>
                        <td class="py-4 px-3">30 Des 2026</td>
                        <td class="py-4 px-3">
                            <a href="#"
                                class="text-[#4F6F8F] font-semibold hover:underline">
                                Lihat Arsip
                            </a>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
