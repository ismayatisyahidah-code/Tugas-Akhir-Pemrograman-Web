<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAR — Sistem Informasi Arsip</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,500;1,700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans antialiased bg-[#E4EBF1] text-[#0F2740]">
    @php
        $menu = auth()->user()->role === 'dosen'
            ? ['Dashboard' => route('dashboard'), 'Mata Kuliah Saya' => route('dosen.matkul'), 'Kelola Materi' => route('dosen.materi')]
            : ['Dashboard' => route('dashboard'), 'Katalog' => route('katalog'), 'Favorit' => route('favorit'), 'Riwayat' => route('riwayat'), 'Pengajuan' => route('pengajuan')];
        $inisial = collect(explode(' ', (auth()->user()->nama ?? auth()->user()->name)))->filter()->take(2)->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('');
    @endphp
    <nav class="sticky top-0 z-50 bg-[#0F2740] text-[#F7F3EC]">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap items-center gap-x-6">
            <a href="{{ route('dashboard') }}" class="h-16 flex items-center font-serif font-bold text-xl">SIAR</a>

            <div class="order-last md:order-none w-full md:w-auto flex gap-1 overflow-x-auto pb-3 md:pb-0">
                @foreach ($menu as $nama => $tautan)
                    <a href="{{ $tautan }}" class="rounded-full px-3 py-2 text-sm whitespace-nowrap {{ url()->current() === $tautan ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'hover:bg-[#1E3F63]' }}">{{ $nama }}</a>
                @endforeach
            </div>

            <div x-data="{ buka: false }" @click.outside="buka = false" @keydown.escape.window="buka = false" class="relative ml-auto">
                <button type="button" @click="buka = !buka" :aria-expanded="buka" aria-label="Menu akun" class="flex items-center gap-1">
                    <span class="w-9 h-9 rounded-full bg-[#F2DFC9] text-[#0F2740] text-sm font-semibold flex items-center justify-center">{{ $inisial }}</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                </button>
                <div x-show="buka" x-cloak class="absolute right-0 mt-2 w-52 rounded-xl bg-white text-[#0F2740] shadow-lg border border-[#A9BBCB]/60 p-2">
                    <p class="px-3 py-2 text-xs text-[#4F6F8F] truncate">{{ (auth()->user()->nama ?? auth()->user()->name) }}</p>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-[#E4EBF1]">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-sm hover:bg-[#E4EBF1]">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="bg-[#0F2740] text-[#A9BBCB] text-center text-xs px-4 py-6">SIAR — Sistem Informasi Arsip | Program Studi Informatika • Itenas</footer>
</body>
</html>