
@extends('layouts.admin')

@section('title', 'Laporan Dokumen')
@section('page-heading', 'Laporan Dokumen')

@section('content')

    <!-- Judul halaman -->
    <div class="mb-6">
        <p class="text-sm text-[#4F6F8F]">
            Periksa laporan dari pengguna terkait dokumen pembelajaran yang bermasalah.
        </p>
    </div>

    <!-- Ringkasan laporan -->
    <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">
                Total Laporan
            </p>

            <h3 class="mt-2 font-serif text-3xl font-bold">
                {{ $totalLaporan }}
            </h3>

            <p class="mt-2 text-xs text-[#A9BBCB]">
                Seluruh laporan dokumen
            </p>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">
                Laporan Hari Ini
            </p>

            <h3 class="mt-2 font-serif text-3xl font-bold">
                {{ $laporanHariIni }}
            </h3>

            <p class="mt-2 text-xs text-[#A9BBCB]">
                Laporan yang masuk hari ini
            </p>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">
                Jenis Masalah
            </p>

            <h3 class="mt-2 font-serif text-3xl font-bold">
                {{ $jenisMasalah }}
            </h3>

            <p class="mt-2 text-xs text-[#A9BBCB]">
                Jenis masalah yang dilaporkan
            </p>
        </div>

    </div>

    <!-- Daftar laporan -->
    <div class="overflow-hidden rounded-2xl border border-[#A9BBCB]/30 bg-white shadow-sm">

        <div class="border-b border-[#A9BBCB]/30 px-6 py-5">

            <h2 class="font-serif text-lg font-bold">
                Daftar Laporan Dokumen
            </h2>

            <p class="mt-1 text-xs text-[#4F6F8F]">
                Data laporan yang tersimpan dalam database SIAR.
            </p>

        </div>

        <!-- Pencarian dan filter -->
        <form
            action="{{ route('admin.laporan') }}"
            method="GET"
            class="flex flex-col gap-3 border-b border-[#A9BBCB]/20 p-5 md:flex-row"
        >

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama pelapor, dokumen, atau keterangan..."
                class="w-full rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
            >

            <select
                name="alasan"
                class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 pr-10 w-60 min-w-[240px] shrink-0 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
            >
                <option value="">Semua Jenis Masalah</option>

                <option value="salah"
                    {{ request('alasan') == 'salah' ? 'selected' : '' }}>
                    Informasi Salah
                </option>

                <option value="rusak"
                    {{ request('alasan') == 'rusak' ? 'selected' : '' }}>
                    File Rusak
                </option>

                <option value="tidak_sesuai"
                    {{ request('alasan') == 'tidak_sesuai' ? 'selected' : '' }}>
                    Tidak Sesuai
                </option>

                <option value="lainnya"
                    {{ request('alasan') == 'lainnya' ? 'selected' : '' }}>
                    Lainnya
                </option>
            </select>

            <button
                type="submit"
                class="rounded-full bg-[#F2DFC9] px-6 py-3 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]"
            >
                Cari
            </button>

            <a
                href="{{ route('admin.laporan') }}"
                class="rounded-full border border-[#A9BBCB]/50 px-6 py-3 text-center text-sm font-medium text-[#0F2740] transition hover:bg-[#F2DFC9]"
            >
                Reset
            </a>

        </form>

        <!-- Tabel laporan -->
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F2DFC9]/40 text-[#0F2740]">

                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Pelapor</th>
                        <th class="px-5 py-4 font-semibold">Dokumen</th>
                        <th class="px-5 py-4 font-semibold">Jenis Masalah</th>
                        <th class="px-5 py-4 font-semibold">Keterangan</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        <tr class="border-t border-[#A9BBCB]/20">

                            <!-- Nomor -->
                            <td class="px-5 py-4">
                                {{ $laporan->firstItem() + $loop->index }}
                            </td>

                            <!-- Nama pelapor -->
                            <td class="px-5 py-4 font-medium">
                                {{ $item->nama_pelapor }}
                            </td>

                            <!-- Dokumen -->
                            <td class="px-5 py-4">
                                {{ $item->judul_arsip }}
                            </td>

                            <!-- Jenis masalah -->
                            <td class="px-5 py-4">

                                @if ($item->alasan === 'salah')
                                    Informasi Salah
                                @elseif ($item->alasan === 'rusak')
                                    File Rusak
                                @elseif ($item->alasan === 'tidak_sesuai')
                                    Tidak Sesuai
                                @else
                                    Lainnya
                                @endif

                            </td>

                            <!-- Keterangan -->
                            <td class="max-w-xs px-5 py-4 text-[#4F6F8F]">
                                {{ $item->deskripsi ?: '-' }}
                            </td>

                            <!-- Tanggal -->
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4 text-center">

                                <a
                                    href="{{ route('admin.arsip', ['search' => $item->judul_arsip]) }}"
                                    class="inline-block whitespace-nowrap rounded-full bg-[#F2DFC9] px-4 py-2 text-xs font-semibold text-[#0F2740] hover:bg-[#F7F3EC]"
                                >
                                    Lihat Arsip
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="7"
                                class="px-5 py-12 text-center text-sm text-[#4F6F8F]"
                            >
                                <div class="flex flex-col items-center gap-2">

                                    <span class="text-3xl">📄</span>

                                    <p class="font-medium">
                                        Tidak ada laporan ditemukan.
                                    </p>

                                    <p class="text-xs text-[#A9BBCB]">
                                        Data laporan akan ditampilkan di sini.
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        @if ($laporan->hasPages())

            <div class="border-t border-[#A9BBCB]/30 px-6 py-4">
                {{ $laporan->links() }}
            </div>

        @endif

    </div>

@endsection
