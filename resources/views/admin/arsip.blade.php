@extends('layouts.admin')

@section('title', 'Manajemen Arsip')
@section('page-heading', 'Manajemen Arsip')

@section('content')

    <!-- Judul halaman -->
    <div class="mb-8">
        <p class="mt-2 text-sm text-[#4F6F8F]">
            Periksa dan kelola dokumen pembelajaran yang tersimpan di SIAR.
        </p>
    </div>

    <!-- Ringkasan arsip -->
    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Total Arsip</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">
                {{ $totalArsip }}
            </h2>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Arsip Ditampilkan</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">
                {{ $arsipDitampilkan }}
            </h2>
        </div>

        <div class="rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm">
            <p class="text-sm text-[#4F6F8F]">Arsip Disembunyikan</p>
            <h2 class="mt-2 font-serif text-3xl font-bold">
                {{ $arsipDisembunyikan }}
            </h2>
        </div>

    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <!-- Pencarian dan filter -->
    <form action="{{ route('admin.arsip') }}" method="GET"
        class="mb-6 flex flex-col gap-3 rounded-2xl border border-[#A9BBCB]/30 bg-white p-5 shadow-sm md:flex-row">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul arsip atau mata kuliah..."
            class="w-full rounded-xl border border-[#A9BBCB]/50 px-4 py-3 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]"
        >

        <!-- Filter kategori -->
        <select
            name="kategori"
            class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 pr-10 w-60 min-w-[240px] shrink-0 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]">

            <option value="">Semua Kategori</option>

            @foreach ($kategori as $item)
                <option
                    value="{{ $item->id }}"
                    {{ request('kategori') == $item->id ? 'selected' : '' }}>
                    {{ match ($item->nama) {
                        'Materi Perkuliahan' => 'Materi',
                        'Modul Praktikum' => 'Modul Praktikum',
                        'Soal UTS' => 'UTS',
                        'Soal UAS' => 'UAS',
                        default => $item->nama
                    } }}
                </option>
            @endforeach

        </select>

        <!-- Filter status -->
        <select
            name="status"
            class="rounded-xl border border-[#A9BBCB]/50 px-4 py-3 pr-10 w-60 min-w-[240px] shrink-0 text-sm focus:border-[#4F6F8F] focus:ring-[#4F6F8F]">

            <option value="">Semua Status</option>

            <option value="dipublikasikan"
                {{ request('status') == 'dipublikasikan' ? 'selected' : '' }}>
                Ditampilkan
            </option>

            <option value="disembunyikan"
                {{ request('status') == 'disembunyikan' ? 'selected' : '' }}>
                Disembunyikan
            </option>

        </select>

        <button
            type="submit"
            class="rounded-full bg-[#F2DFC9] px-6 py-3 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]">
            Cari
        </button>

        <a
            href="{{ route('admin.arsip') }}"
            class="rounded-full border border-[#A9BBCB]/50 px-6 py-3 text-center text-sm font-medium text-[#0F2740] transition hover:bg-[#F2DFC9]">
            Reset
        </a>

    </form>

    <!-- Tabel arsip -->
    <div class="overflow-hidden rounded-2xl border border-[#A9BBCB]/30 bg-white shadow-sm">

        <div class="border-b border-[#A9BBCB]/30 px-6 py-5">
            <h2 class="font-serif text-lg font-bold">
                Daftar Arsip
            </h2>

            <p class="mt-1 text-xs text-[#4F6F8F]">
                Data arsip yang tersimpan dalam database SIAR.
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
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($arsip as $item)

                        <tr class="border-t border-[#A9BBCB]/20">

                            <!-- Judul -->
                            <td class="px-5 py-4 font-medium">
                                {{ $item->judul }}
                            </td>

                            <!-- Mata kuliah -->
                            <td class="px-5 py-4">
                                {{ $item->nama_mata_kuliah }}
                            </td>

                            <!-- Kategori -->
                            <td class="px-5 py-4">
                                {{ match ($item->nama_kategori) {
                                    'Materi Perkuliahan' => 'Materi',
                                    'Modul Praktikum' => 'Modul Praktikum',
                                    'Soal UTS' => 'UTS',
                                    'Soal UAS' => 'UAS',
                                    default => $item->nama_kategori
                                } }}
                            </td>

                            <!-- Pengunggah -->
                            <td class="px-5 py-4">
                                {{ $item->nama_pengunggah }}
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4">

                                @if ($item->status_publikasi === 'dipublikasikan')

                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                        Ditampilkan
                                    </span>

                                @else

                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                                        Disembunyikan
                                    </span>

                                @endif

                            </td>

                            <!--Aksi-->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <!-- Sembunyikan / Tampilkan Kembali -->
                                    <form
                                        action="{{ route('admin.arsip.toggle-status', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin mengubah status arsip ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($item->status_publikasi === 'dipublikasikan')
                                            <button
                                                type="submit"
                                                class="whitespace-nowrap rounded-lg bg-yellow-100 px-3 py-2 text-xs font-semibold text-yellow-800 hover:bg-yellow-200"
                                            >
                                                Sembunyikan
                                            </button>
                                        @else
                                            <button
                                                type="submit"
                                                class="whitespace-nowrap rounded-lg bg-green-100 px-3 py-2 text-xs font-semibold text-green-800 hover:bg-green-200"
                                            >
                                                Tampilkan Kembali
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Hapus -->
                                    <form
                                        action="{{ route('admin.arsip.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus arsip ini secara permanen? Data terkait juga dapat terhapus. Tindakan ini tidak dapat dibatalkan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="whitespace-nowrap rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>


                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-[#4F6F8F]">
                                Tidak ada arsip yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        @if ($arsip->hasPages())
            <div class="border-t border-[#A9BBCB]/30 px-6 py-4">
                {{ $arsip->links() }}
            </div>
        @endif

    </div>

@endsection
