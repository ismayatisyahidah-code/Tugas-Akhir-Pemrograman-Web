
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') | SIAR</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#E4EBF1] font-sans text-[#0F2740]">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-[#0F2740] text-[#F7F3EC] flex flex-col">

            <!-- Logo -->
            <div class="px-6 py-6 border-b border-white/10">
                <h1 class="font-serif text-2xl font-bold">SIAR</h1>
                <p class="text-xs text-[#A9BBCB] mt-1">Panel Administrator</p>
            </div>

            <!-- Menu -->

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-[#A9BBCB]">
                    Menu Utama
                </p>

                <a href="{{ route('admin.dashboard') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.dashboard') ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'text-[#F7F3EC] hover:bg-[#1E3F63]' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.pengguna') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.pengguna') ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'text-[#F7F3EC] hover:bg-[#1E3F63]' }}">
                    Manajemen Pengguna
                </a>

                <a href="{{ route('admin.arsip') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.arsip') ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'text-[#F7F3EC] hover:bg-[#1E3F63]' }}">
                    Manajemen Arsip
                </a>

                <a href="{{ route('admin.laporan') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.laporan') ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'text-[#F7F3EC] hover:bg-[#1E3F63]' }}">
                    Laporan Dokumen
                </a>

                <a href="{{ route('admin.log-aktivitas') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.log-aktivitas') ? 'bg-[#1E3F63] text-[#F2DFC9]' : 'text-[#F7F3EC] hover:bg-[#1E3F63]' }}">
                    Log Aktivitas
                </a>

            </nav>


            <!-- Informasi Admin -->
            <div class="border-t border-white/10 p-4">
                <p class="text-sm font-medium">
                    {{ auth()->user()->nama ?? auth()->user()->name }}
                </p>

                <p class="text-xs text-[#A9BBCB] mt-1">Administrator</p>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg bg-white/10 px-4 py-2 text-left text-sm hover:bg-white/20">
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- Header -->
            <header class="flex items-center justify-between border-b border-[#A9BBCB]/40 bg-white px-8 py-5">
                <div>
                    <h2 class="font-serif text-xl font-semibold">
                        @yield('page-heading', 'Dashboard Admin')
                    </h2>
                    <p class="mt-1 text-xs text-[#4F6F8F]">
                        Sistem Informasi Arsip
                    </p>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-8">
                @yield('content')
            </main>

            <footer class="bg-[#0F2740] text-[#A9BBCB] text-center text-xs px-4 py-6">
                SIAR — Sistem Informasi Arsip | Program Studi Informatika • Itenas
            </footer>

        </div>

    </div>

</body>
</html>
