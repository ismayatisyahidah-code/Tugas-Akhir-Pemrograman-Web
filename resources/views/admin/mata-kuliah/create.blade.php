<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.mata-kuliah.store') }}" method="POST">
                    @csrf

                    {{-- PROGRAM STUDI --}}
                    <div class="mb-4">
                        <label for="program_studi_id"
                               class="block font-medium text-sm text-gray-700 mb-1">
                            Program Studi
                        </label>

                        <select
                            id="program_studi_id"
                            name="program_studi_id"
                            class="w-full border-gray-300 rounded-md shadow-sm">

                            <option value="">-- Pilih Program Studi --</option>

                            @foreach ($programStudis as $programStudi)
                                <option value="{{ $programStudi->id }}"
                                    {{ old('program_studi_id') == $programStudi->id ? 'selected' : '' }}>
                                    {{ $programStudi->kode }} - {{ $programStudi->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('program_studi_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KODE MATA KULIAH --}}
                    <div class="mb-4">
                        <label for="kode"
                               class="block font-medium text-sm text-gray-700 mb-1">
                            Kode Mata Kuliah
                        </label>

                        <input
                            type="text"
                            id="kode"
                            name="kode"
                            value="{{ old('kode') }}"
                            maxlength="20"
                            placeholder="Contoh: IF101"
                            class="w-full border-gray-300 rounded-md shadow-sm">

                        @error('kode')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA MATA KULIAH --}}
                    <div class="mb-4">
                        <label for="nama"
                               class="block font-medium text-sm text-gray-700 mb-1">
                            Nama Mata Kuliah
                        </label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            maxlength="100"
                            placeholder="Contoh: Pemrograman Web"
                            class="w-full border-gray-300 rounded-md shadow-sm">

                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SEMESTER --}}
                    <div class="mb-6">
                        <label for="semester"
                               class="block font-medium text-sm text-gray-700 mb-1">
                            Semester
                        </label>

                        <select
                            id="semester"
                            name="semester"
                            class="w-full border-gray-300 rounded-md shadow-sm">

                            <option value="">-- Pilih Semester --</option>

                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}"
                                    {{ old('semester') == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>

                        @error('semester')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>

                        <a href="{{ route('admin.mata-kuliah.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
