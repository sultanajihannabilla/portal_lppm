<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal LPPM') - LPPM Universitas Nusantara Cendekia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&family=PT+Serif:wght@700&family=PT+Mono&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; line-height: 1; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface min-h-screen flex flex-col">
    <div class="h-1 bg-accent w-full"></div>
    <header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 h-16 md:h-20 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 md:w-11 md:h-11 rounded bg-light-primary text-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px] md:text-[28px]" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col leading-tight">
                    <span class="font-[family-name:var(--font-headline)] text-base md:text-lg text-light-primary font-bold">LPPM Universitas</span>
                    <span class="text-xs text-light-on-surface-variant">Nusantara Cendekia</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm font-bold {{ request()->routeIs('home') ? 'text-light-primary border-b-2 border-accent' : 'text-light-on-surface-variant hover:text-light-primary' }} py-1 transition-colors">Beranda</a>
                <a href="{{ route('hibah') }}" class="text-sm font-bold {{ request()->routeIs('hibah') ? 'text-light-primary border-b-2 border-accent' : 'text-light-on-surface-variant hover:text-light-primary' }} py-1 transition-colors">Daftar Hibah</a>
                <a href="{{ route('home') }}#berita" class="text-sm font-bold text-light-on-surface-variant hover:text-light-primary py-1 transition-colors">Berita &amp; Pengumuman</a>
                <a href="{{ route('home') }}#profil" class="text-sm font-bold text-light-on-surface-variant hover:text-light-primary py-1 transition-colors">Visi &amp; Fasilitas</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="hidden md:inline-flex items-center gap-2 bg-light-primary text-white px-4 py-2 rounded text-sm font-bold hover:bg-light-tertiary transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Masuk Admin</span>
                </a>
                <button type="button" @click="open = !open" class="md:hidden inline-flex items-center justify-center p-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary" aria-label="Buka menu navigasi" :aria-expanded="open">
                    <span class="material-symbols-outlined text-[24px]" x-text="open ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        <nav x-show="open" x-cloak x-transition @click.outside="open = false" class="md:hidden border-t border-light-outline-variant bg-light-surface px-4 py-4 flex flex-col gap-3" aria-label="Menu mobile">
            <a href="{{ route('home') }}" class="text-sm font-bold py-1 pl-3 {{ request()->routeIs('home') ? 'text-light-primary border-l-4 border-accent' : 'text-light-on-surface-variant' }}">Beranda</a>
            <a href="{{ route('hibah') }}" class="text-sm font-bold py-1 pl-3 {{ request()->routeIs('hibah') ? 'text-light-primary border-l-4 border-accent' : 'text-light-on-surface-variant' }}">Daftar Hibah</a>
            <a href="{{ route('home') }}#berita" @click="open=false" class="text-sm font-bold text-light-on-surface-variant py-1 pl-3">Berita &amp; Pengumuman</a>
            <a href="{{ route('home') }}#profil" @click="open=false" class="text-sm font-bold text-light-on-surface-variant py-1 pl-3">Visi &amp; Fasilitas</a>
            <a href="{{ route('login') }}" class="mt-1 inline-flex items-center justify-center gap-2 bg-light-primary text-white px-4 py-2.5 rounded text-sm font-bold">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Admin</span>
            </a>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-light-primary text-white border-t-4 border-accent">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 flex flex-col gap-2">
                <span class="font-[family-name:var(--font-headline)] text-lg font-bold">LPPM Universitas Nusantara Cendekia</span>
                <p class="text-sm text-light-primary-container max-w-prose">Gedung Pusat Riset &amp; Inovasi Lt. 2, Jl. Pendidikan Raya No. 45, Kota Cendekia 40132.</p>
            </div>
            <div class="md:col-span-4 flex flex-col gap-2">
                <span class="text-sm font-bold text-accent">Tautan Cepat</span>
                <a href="{{ route('hibah') }}" class="text-sm text-light-primary-container hover:text-white transition-colors">Daftar Hibah Penelitian &amp; Pengabdian</a>
                <a href="{{ route('home') }}#berita" class="text-sm text-light-primary-container hover:text-white transition-colors">Pengumuman &amp; Jadwal Evaluasi</a>
                <a href="{{ route('login') }}" class="text-sm text-light-primary-container hover:text-white transition-colors">Portal Masuk Admin</a>
            </div>
            <div class="md:col-span-3 flex flex-col gap-2">
                <span class="text-sm font-bold text-accent">Kontak Resmi</span>
                <span class="text-sm text-light-primary-container">lppm@unc.ac.id</span>
                <span class="text-sm text-light-primary-container">(022) 250-4418</span>
            </div>
        </div>
        <div class="border-t border-light-tertiary">
            <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-4">
                <p class="text-sm text-light-primary-container">&copy; {{ date('Y') }} LPPM Universitas Nusantara Cendekia. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>
