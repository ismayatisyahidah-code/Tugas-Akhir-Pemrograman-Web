@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('page-heading', 'Log Aktivitas')

@section('content')

    <div class="mb-6">
        <p class="text-sm text-[#4F6F8F]">
            Riwayat aktivitas yang tercatat dalam sistem informasi arsip SIAR.
        </p>
    </div>

    {{-- Ringkasan aktivitas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Aktivitas</p>
            <h3 class="text-3xl font-bold text-[#0F2740] mt-2">
                {{ $totalAktivitas }}
            </h3>
            <p class="text-xs text-[#A9BBCB] mt-2">
                Seluruh aktivitas yang tercatat
            </p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Aktivitas Hari Ini</p>
            <h3 class="text-3xl font-bold text-[#0F2740] mt-2">
                {{ $aktivitasHariIni }}
            </h3>
            <p class="text-xs text-[#A9BBCB] mt-2">
                Aktivitas yang tercatat hari ini
            </p>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Jenis Aktivitas</p>
            <h3 class="text-3xl font-bold text-[#0F2740] mt-2">
                {{ $jenisAktivitas }}
            </h3>
            <p class="text-xs text-[#A9BBCB] mt-2">
                Jenis aktivitas yang tercatat
            </p>
        </div>

    </div>

    {{-- Daftar aktivitas --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-[#0F2740]">
                Riwayat Aktivitas
            </h3>
            <p class="text-sm text-[#4F6F8F] mt-1">
                Daftar aktivitas pengguna yang tersimpan dalam database.
            </p>
        </div>

        {{-- Pencarian dan filter --}}
        <form method="GET"
            action="{{ route('admin.log-aktivitas') }}"
            class="flex flex-col md:flex-row gap-3 mb-6">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari pengguna, dokumen, atau keterangan..."
                class="w-full md:flex-1 rounded-lg border border-[#A9BBCB]/50 px-4 py-2 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
            >

            <select
                name="aksi"
                class="rounded-lg border border-[#A9BBCB]/50 px-4 py-2 pr-10 w-60 min-w-[240px] shrink-0 text-sm">

                <option value="">Semua Jenis Aktivitas</option>
                <option value="unggah" {{ request('aksi') == 'unggah' ? 'selected' : '' }}>
                    Unggah
                </option>
                <option value="ubah" {{ request('aksi') == 'ubah' ? 'selected' : '' }}>
                    Ubah
                </option>
                <option value="ubah_status" {{ request('aksi') == 'ubah_status' ? 'selected' : '' }}>
                    Ubah Status
                </option>
                <option value="verifikasi" {{ request('aksi') == 'verifikasi' ? 'selected' : '' }}>
                    Verifikasi
                </option>
                <option value="hapus" {{ request('aksi') == 'hapus' ? 'selected' : '' }}>
                    Hapus
                </option>

            </select>

            <button
                type="submit"
                class="rounded-full bg-[#F2DFC9] px-6 py-3 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]">
                Cari
            </button>

            <a
                href="{{ route('admin.log-aktivitas') }}"
                class="rounded-full border border-[#A9BBCB] px-6 py-3 text-sm text-center font-medium text-[#0F2740] hover:bg-[#F2DFC9]">
                Reset
            </a>

        </form>

        {{-- Tabel aktivitas --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead>
                    <tr class="border-b border-[#A9BBCB]/40 text-[#4F6F8F]">
                        <th class="py-4 px-3 font-semibold">No.</th>
                        <th class="py-4 px-3 font-semibold">Pengguna</th>
                        <th class="py-4 px-3 font-semibold">Aktivitas</th>
                        <th class="py-4 px-3 font-semibold">Dokumen</th>
                        <th class="py-4 px-3 font-semibold">Keterangan</th>
                        <th class="py-4 px-3 font-semibold">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#A9BBCB]/30">

                    @forelse ($aktivitas as $item)

                        <tr class="hover:bg-[#F7F3EC]/50">

                            <td class="py-4 px-3">
                                {{ $aktivitas->firstItem() + $loop->index }}
                            </td>

                            <td class="py-4 px-3 font-medium text-[#0F2740]">
                                {{ $item->nama_pengguna ?? 'Pengguna tidak tersedia' }}
                            </td>

                            <td class="py-4 px-3">
                                @php
                                    $labelAksi = [
                                        'unggah' => 'Unggah',
                                        'ubah' => 'Ubah',
                                        'ubah_status' => 'Ubah Status',
                                        'verifikasi' => 'Verifikasi',
                                        'hapus' => 'Hapus',
                                    ];
                                @endphp

                                <span class="inline-block rounded-full bg-[#E4EBF1] px-3 py-1 text-xs font-semibold text-[#0F2740]">
                                    {{ $labelAksi[$item->aksi] ?? ucfirst($item->aksi) }}
                                </span>
                            </td>

                            <td class="py-4 px-3">
                                {{ $item->judul_arsip ?? ($item->arsip_id ? 'Dokumen tidak tersedia' : '-') }}
                            </td>

                            <td class="py-4 px-3">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                            <td class="py-4 px-3 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#4F6F8F]">
                                Belum ada aktivitas yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($aktivitas->hasPages())
            <div class="mt-6">
                {{ $aktivitas->links() }}
            </div>
        @endif

    </div>

@endsection
