@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')

    {{-- Sambutan --}}
    <div class="mb-8">
        <h1 class="font-serif text-2xl font-bold text-[#0F2740]">
            Selamat Datang, {{ auth()->user()->nama ?? 'Admin' }}!
        </h1>

        <p class="mt-2 text-sm text-[#4F6F8F]">
            Kelola pengguna, arsip pembelajaran, dan aktivitas SIAR melalui halaman administrator.
        </p>
    </div>

    {{-- Ringkasan Data --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Pengguna --}}
        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Pengguna</p>

            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalPengguna }}
            </h2>

            <p class="mt-2 text-xs text-[#4F6F8F]">
                Seluruh akun SIAR
            </p>
        </div>

        {{-- Total Arsip --}}
        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Arsip</p>

            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalArsip }}
            </h2>

            <p class="mt-2 text-xs text-[#4F6F8F]">
                Materi, modul, UTS, dan UAS
            </p>
        </div>

        {{-- Laporan Dokumen --}}
        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Laporan Dokumen</p>

            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalLaporan }}
            </h2>

            <p class="mt-2 text-xs text-[#4F6F8F]">
                Laporan dari pengguna
            </p>
        </div>

        {{-- Total Dosen --}}
        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Dosen</p>

            <h2 class="mt-3 font-serif text-3xl font-bold text-[#0F2740]">
                {{ $totalDosen }}
            </h2>

            <p class="mt-2 text-xs text-[#4F6F8F]">
                Akun dosen terdaftar
            </p>
        </div>

    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="mt-8 rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">

        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-serif text-xl font-bold text-[#0F2740]">
                    Aktivitas Terbaru
                </h2>

                <p class="mt-1 text-sm text-[#4F6F8F]">
                    Ringkasan aktivitas pada sistem SIAR.
                </p>
            </div>

            <a href="{{ route('admin.log-aktivitas') }}"
                class="inline-block rounded-full bg-[#F2DFC9] px-5 py-2 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]">
                Lihat Semua Aktivitas
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead>
                    <tr class="border-b border-[#A9BBCB]/40 text-[#4F6F8F]">
                        <th class="px-4 py-3 font-medium">Pengguna</th>
                        <th class="px-4 py-3 font-medium">Aktivitas</th>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#A9BBCB]/30">

                    @forelse ($aktivitasTerbaru as $item)

                        @php
                            $labelAksi = [
                                'unggah' => 'Unggah',
                                'ubah' => 'Ubah',
                                'ubah_status' => 'Ubah Status',
                                'verifikasi' => 'Verifikasi',
                                'hapus' => 'Hapus',
                            ];
                        @endphp

                        <tr class="hover:bg-[#F7F3EC]/50">

                            <td class="px-4 py-4 font-medium text-[#0F2740]">
                                {{ $item->nama_pengguna ?? 'Pengguna tidak tersedia' }}
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-[#0F2740]">
                                    {{ $labelAksi[$item->aksi] ?? ucfirst($item->aksi) }}
                                </p>

                                <p class="mt-1 text-xs text-[#4F6F8F]">
                                    {{ $item->keterangan ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap text-[#4F6F8F]">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="px-4 py-10 text-center text-[#4F6F8F]">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection
