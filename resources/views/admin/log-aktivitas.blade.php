
@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('page-heading', 'Log Aktivitas')

@section('content')

    {{-- Ringkasan aktivitas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Aktivitas</p>
            <h3 class="text-3xl font-bold mt-2">250</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Seluruh aktivitas pengguna</p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Aktivitas Hari Ini</p>
            <h3 class="text-3xl font-bold mt-2">18</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Aktivitas yang tercatat hari ini</p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Jenis Aktivitas</p>
            <h3 class="text-3xl font-bold mt-2">5</h3>
            <p class="text-xs text-[#A9BBCB] mt-2">Kategori aktivitas pengguna</p>
        </div>

    </div>

    {{-- Daftar aktivitas --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>
                <h3 class="text-lg font-semibold">Riwayat Aktivitas Pengguna</h3>
                <p class="text-sm text-[#4F6F8F] mt-1">
                    Catatan aktivitas yang dilakukan pengguna dalam sistem SIAR.
                </p>
            </div>

            <input
                type="text"
                placeholder="Cari aktivitas..."
                class="w-full md:w-64 rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
            >

        </div>

        {{-- Filter --}}
        <div class="flex flex-wrap gap-3 mb-6">

            <select class="rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm">
                <option>Semua Peran</option>
                <option>Admin</option>
                <option>Dosen</option>
                <option>Mahasiswa</option>
            </select>

            <select class="rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm">
                <option>Semua Aktivitas</option>
                <option>Login</option>
                <option>Menambahkan arsip</option>
                <option>Mengubah data</option>
                <option>Menghapus data</option>
                <option>Mengirim laporan</option>
            </select>

        </div>

        {{-- Tabel aktivitas --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead>
                    <tr class="border-b border-[#A9BBCB]/40 text-[#4F6F8F]">
                        <th class="py-4 px-3 font-semibold">No.</th>
                        <th class="py-4 px-3 font-semibold">Nama Pengguna</th>
                        <th class="py-4 px-3 font-semibold">Peran</th>
                        <th class="py-4 px-3 font-semibold">Aktivitas</th>
                        <th class="py-4 px-3 font-semibold">Keterangan</th>
                        <th class="py-4 px-3 font-semibold">Tanggal dan Waktu</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#A9BBCB]/30">

                    <tr>
                        <td class="py-4 px-3">1</td>
                        <td class="py-4 px-3 font-medium">Admin SIAR</td>
                        <td class="py-4 px-3">Admin</td>
                        <td class="py-4 px-3">Login</td>
                        <td class="py-4 px-3">Masuk ke sistem SIAR.</td>
                        <td class="py-4 px-3">01 Jan 2027, 08:15</td>
                    </tr>

                    <tr>
                        <td class="py-4 px-3">2</td>
                        <td class="py-4 px-3 font-medium">Andi Pratama</td>
                        <td class="py-4 px-3">Mahasiswa</td>
                        <td class="py-4 px-3">Mengirim laporan</td>
                        <td class="py-4 px-3">Melaporkan arsip Materi Basis Data Bab 1.</td>
                        <td class="py-4 px-3">01 Jan 2027, 09:20</td>
                    </tr>

                    <tr>
                        <td class="py-4 px-3">3</td>
                        <td class="py-4 px-3 font-medium">Budi Santoso</td>
                        <td class="py-4 px-3">Dosen</td>
                        <td class="py-4 px-3">Menambahkan arsip</td>
                        <td class="py-4 px-3">Menambahkan Modul Praktikum Jaringan.</td>
                        <td class="py-4 px-3">01 Jan 2027, 10:05</td>
                    </tr>

                    <tr>
                        <td class="py-4 px-3">4</td>
                        <td class="py-4 px-3 font-medium">Admin SIAR</td>
                        <td class="py-4 px-3">Admin</td>
                        <td class="py-4 px-3">Menghapus data</td>
                        <td class="py-4 px-3">Menghapus arsip yang tidak valid.</td>
                        <td class="py-4 px-3">01 Jan 2027, 11:30</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
