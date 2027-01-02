
@extends('layouts.admin')

@section('title', 'Detail Arsip')
@section('page-heading', 'Detail Arsip')

@section('content')

@php
    $judul = request('judul', 'Materi Basis Data Bab 1');
    $matkul = request('matkul', 'Basis Data');
    $kategori = request('kategori', 'Materi');
    $pengunggah = request('pengunggah', 'Dosen');
    $tahun = request('tahun', 2026);
    $semester = request('semester', 3);
    $format = request('format', 'PDF');
    $status = request('status', 'Ditampilkan');
    $namaFile = request('file', 'materi-basis-data-bab-1.pdf');
@endphp

    {{-- Tombol kembali --}}
    <a href="{{ url('/admin/arsip') }}"
        class="inline-block rounded-full bg-[#F2DFC9] px-5 py-2 text-sm font-semibold text-[#0F2740] transition hover:bg-[#F7F3EC]">
        ← Kembali ke Manajemen Arsip
    </a>

    {{-- Informasi arsip --}}
    <div class="mt-5 rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">

            <div>
                <span class="rounded-full bg-[#F2DFC9] px-3 py-1 text-xs font-semibold text-[#6B5848]">
                    {{ $kategori }}
                </span>

                <h1 class="mt-4 font-serif text-2xl font-bold">
                    {{ $judul }}
                </h1>

                <p class="mt-2 text-sm text-[#4F6F8F]">
                    Informasi lengkap dokumen yang tersimpan di SIAR.
                </p>
            </div>

            <span class="w-fit rounded-full px-3 py-2 text-xs font-semibold
                {{ $status === 'Ditampilkan'
                    ? 'bg-green-100 text-green-800'
                    : 'bg-yellow-100 text-yellow-800' }}">
                {{ $status }}
            </span>

        </div>

        {{-- Metadata arsip --}}
        <div class="mt-6 grid grid-cols-1 gap-5 border-t border-[#A9BBCB]/30 pt-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs text-[#4F6F8F]">Mata Kuliah</p>
                <p class="mt-1 text-sm font-semibold">{{ $matkul }}</p>
            </div>

            <div>
                <p class="text-xs text-[#4F6F8F]">Kategori</p>
                <p class="mt-1 text-sm font-semibold">{{ $kategori }}</p>
            </div>

            <div>
                <p class="text-xs text-[#4F6F8F]">Pengunggah</p>
                <p class="mt-1 text-sm font-semibold">{{ $pengunggah }}</p>
            </div>

            <div>
                <p class="text-xs text-[#4F6F8F]">Tahun</p>
                <p class="mt-1 text-sm font-semibold">{{ $tahun }}</p>
            </div>

            <div>
                <p class="text-xs text-[#4F6F8F]">Semester</p>
                <p class="mt-1 text-sm font-semibold">
                    {{ $semester }} ({{ $semester % 2 ? 'Ganjil' : 'Genap' }})
                </p>
            </div>

            <div>
                <p class="text-xs text-[#4F6F8F]">Format Dokumen</p>
                <p class="mt-1 text-sm font-semibold">{{ $format }}</p>
            </div>

        </div>

        {{-- Nama file --}}
        <div class="mt-6 rounded-xl bg-[#E4EBF1]/60 p-4">
            <p class="text-xs text-[#4F6F8F]">Nama File</p>
            <p class="mt-1 break-all text-sm font-medium">{{ $namaFile }}</p>
        </div>

    </div>

    {{-- Pratinjau dokumen --}}
    <div class="mt-6 rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">

        <h2 class="font-serif text-lg font-bold">
            Pratinjau Dokumen
        </h2>

        <p class="mt-1 text-sm text-[#4F6F8F]">
            Periksa isi dokumen sebelum melakukan tindakan administrasi.
        </p>

        @if (strtoupper($format) === 'PDF')

            <div class="mt-5 flex min-h-96 items-center justify-center rounded-xl border-2 border-dashed border-[#A9BBCB] bg-[#F7F3EC] p-6 text-center">

                <div>
                    <div class="text-4xl">📄</div>
                    <p class="mt-3 font-semibold">Area Pratinjau PDF</p>
                    <p class="mt-2 text-sm text-[#4F6F8F]">
                        Pratinjau file asli akan tersedia setelah integrasi backend.
                    </p>
                </div>

            </div>

        @else

            <div class="mt-5 rounded-xl border border-[#A9BBCB]/40 bg-[#F7F3EC] p-8 text-center">
                <div class="text-4xl">📄</div>
                <p class="mt-3 font-semibold">Dokumen Word</p>
                <p class="mt-2 text-sm text-[#4F6F8F]">
                    Pratinjau dokumen Word belum tersedia. File dapat diperiksa melalui unduhan.
                </p>
            </div>

        @endif

    </div>

    {{-- Tindakan Admin --}}
    <div class="mt-6 rounded-2xl border border-[#A9BBCB]/30 bg-white p-6 shadow-sm">

        <h2 class="font-serif text-lg font-bold">
            Tindakan Admin
        </h2>

        <p class="mt-1 text-sm text-[#4F6F8F]">
            Tindakan terhadap arsip yang sedang diperiksa.
        </p>

        <div class="mt-5 flex flex-wrap gap-3">

            <button type="button"
                    class="rounded-full bg-yellow-100 px-5 py-3 text-sm font-semibold text-yellow-800 hover:bg-yellow-200">
                {{ $status === 'Ditampilkan' ? 'Sembunyikan Arsip' : 'Tampilkan Arsip' }}
            </button>

            <button type="button"
                    class="rounded-xl border border-red-300 px-5 py-3 text-sm font-semibold text-red-600 hover:bg-red-50">
                Hapus Arsip
            </button>

        </div>

        <p class="mt-4 text-xs text-[#4F6F8F]">
            Tombol tindakan belum terhubung dengan backend.
        </p>

    </div>

@endsection
