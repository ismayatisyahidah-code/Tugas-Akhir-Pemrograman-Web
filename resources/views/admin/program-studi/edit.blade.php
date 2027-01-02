<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Program Studi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.program-studi.update', $programStudi) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- KODE PROGRAM STUDI --}}
                    <div class="mb-5">
                        <label for="kode"
                               class="block font-medium text-sm text-gray-700 mb-2">
                            Kode Program Studi
                        </label>

                        <input type="text"
                               id="kode"
                               name="kode"
                               value="{{ old('kode', $programStudi->kode) }}"
                               maxlength="10"
                               required
                               class="w-full border-gray-300 rounded-lg shadow-sm">

                        @error('kode')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA PROGRAM STUDI --}}
                    <div class="mb-5">
                        <label for="nama"
                               class="block font-medium text-sm text-gray-700 mb-2">
                            Nama Program Studi
                        </label>

                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $programStudi->nama) }}"
                               maxlength="100"
                               required
                               class="w-full border-gray-300 rounded-lg shadow-sm">

                        @error('nama')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.program-studi.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>