<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NISKALA — KREMA ISI Yogyakarta 2026')</title>

    <!-- Google Fonts: Cinzel, Fraunces, Plus Jakarta Sans, Space Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..600&family=Plus+Jakarta+Sans:ital,wght@0,300..700;1,300..700&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- QR Code & Canvas Generators for ID Pass -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    @stack('styles')
</head>

<body
    class="bg-[#0B1222] text-[#DCC99D] selection:bg-[#6E2531] selection:text-[#F5EFE2] niskala-grain min-h-screen flex flex-col justify-between relative">

    <!-- =========================================================================
         AMBIENT CONSTELLATION CANVAS & CANDLELIGHT FOLLOWER
    ========================================================================= -->
    <canvas id="constellationCanvas" class="fixed inset-0 pointer-events-none z-0"></canvas>
    <div id="candleSpotlight" class="hidden md:block"></div>

    <!-- =========================================================================
         FIXED ORNATE VIEWPORT FRAME (EXACT PDF PAGES 2, 3, 4 FILIGREE & 8-POINT STARS)
         Frames the entire screen like an living exhibition manuscript
    ========================================================================= -->
    <div class="niskala-viewport-frame fixed inset-1.5 sm:inset-4 pointer-events-none z-30 overflow-hidden">
        <!-- Hairline Outer Perimeter -->
        <div class="absolute inset-0 border border-[#BC8133]/30"></div>

        <!-- TOP-LEFT ORNATE CORNER (8-Pointed Star + Stepped Curve + Constellation Dots) -->
        <svg class="absolute top-0 left-0 w-16 h-16 sm:w-40 sm:h-40 text-[#BC8133]/80" viewBox="0 0 160 160" fill="none">
            <!-- 8-Pointed Compass Star in Corner -->
            <g transform="translate(22, 22)">
                <path d="M0 -16 L3.5 -3.5 L16 0 L3.5 3.5 L0 16 L-3.5 3.5 L-16 0 L-3.5 -3.5 Z" fill="currentColor" />
                <path d="M-10 -10 L-2 -3.5 L0 0 L-3.5 -2 Z" fill="currentColor" />
                <path d="M10 -10 L3.5 -2 L0 0 L2 -3.5 Z" fill="currentColor" />
                <path d="M-10 10 L-3.5 2 L0 0 L-2 3.5 Z" fill="currentColor" />
                <path d="M10 10 L2 3.5 L0 0 L3.5 2 Z" fill="currentColor" />
            </g>
            <!-- Inner Curved Filigree Frame Lines (From PDF Page 2-4) -->
            <path d="M46 10 H155 M10 46 V155" stroke="currentColor" stroke-width="1.2" />
            <path d="M46 10 V24 C32 24 24 32 24 46 H10" stroke="currentColor" stroke-width="1.5" />
            <path d="M52 16 V28 C36 28 28 36 28 52 H16" stroke="currentColor" stroke-width="0.9" opacity="0.7" />
            <!-- Constellation Nodes (•───•───•) -->
            <line x1="65" y1="22" x2="125" y2="22" stroke="currentColor" stroke-width="1" />
            <circle cx="65" cy="22" r="2.2" fill="currentColor" />
            <circle cx="92" cy="22" r="2" fill="currentColor" />
            <circle cx="102" cy="22" r="3" fill="currentColor" />
            <circle cx="125" cy="22" r="2.2" fill="currentColor" />
        </svg>

        <!-- TOP-RIGHT ORNATE CORNER -->
        <svg class="absolute top-0 right-0 w-16 h-16 sm:w-40 sm:h-40 text-[#BC8133]/80 scale-x-[-1]" viewBox="0 0 160 160" fill="none">
            <g transform="translate(22, 22)">
                <path d="M0 -16 L3.5 -3.5 L16 0 L3.5 3.5 L0 16 L-3.5 3.5 L-16 0 L-3.5 -3.5 Z" fill="currentColor" />
            </g>
            <path d="M46 10 H155 M10 46 V155" stroke="currentColor" stroke-width="1.2" />
            <path d="M46 10 V24 C32 24 24 32 24 46 H10" stroke="currentColor" stroke-width="1.5" />
            <path d="M52 16 V28 C36 28 28 36 28 52 H16" stroke="currentColor" stroke-width="0.9" opacity="0.7" />
            <line x1="65" y1="22" x2="125" y2="22" stroke="currentColor" stroke-width="1" />
            <circle cx="65" cy="22" r="2.2" fill="currentColor" />
            <circle cx="92" cy="22" r="2" fill="currentColor" />
            <circle cx="102" cy="22" r="3" fill="currentColor" />
            <circle cx="125" cy="22" r="2.2" fill="currentColor" />
        </svg>

        <!-- BOTTOM-LEFT ORNATE CORNER -->
        <svg class="absolute bottom-0 left-0 w-16 h-16 sm:w-40 sm:h-40 text-[#BC8133]/80 scale-y-[-1]" viewBox="0 0 160 160" fill="none">
            <g transform="translate(22, 22)">
                <path d="M0 -16 L3.5 -3.5 L16 0 L3.5 3.5 L0 16 L-3.5 3.5 L-16 0 L-3.5 -3.5 Z" fill="currentColor" />
            </g>
            <path d="M46 10 H155 M10 46 V155" stroke="currentColor" stroke-width="1.2" />
            <path d="M46 10 V24 C32 24 24 32 24 46 H10" stroke="currentColor" stroke-width="1.5" />
            <path d="M52 16 V28 C36 28 28 36 28 52 H16" stroke="currentColor" stroke-width="0.9" opacity="0.7" />
            <line x1="65" y1="22" x2="125" y2="22" stroke="currentColor" stroke-width="1" />
            <circle cx="65" cy="22" r="2.2" fill="currentColor" />
            <circle cx="92" cy="22" r="2" fill="currentColor" />
            <circle cx="102" cy="22" r="3" fill="currentColor" />
            <circle cx="125" cy="22" r="2.2" fill="currentColor" />
        </svg>

        <!-- BOTTOM-RIGHT ORNATE CORNER -->
        <svg class="absolute bottom-0 right-0 w-16 h-16 sm:w-40 sm:h-40 text-[#BC8133]/80 scale-[-1]" viewBox="0 0 160 160" fill="none">
            <g transform="translate(22, 22)">
                <path d="M0 -16 L3.5 -3.5 L16 0 L3.5 3.5 L0 16 L-3.5 3.5 L-16 0 L-3.5 -3.5 Z" fill="currentColor" />
            </g>
            <path d="M46 10 H155 M10 46 V155" stroke="currentColor" stroke-width="1.2" />
            <path d="M46 10 V24 C32 24 24 32 24 46 H10" stroke="currentColor" stroke-width="1.5" />
            <path d="M52 16 V28 C36 28 28 36 28 52 H16" stroke="currentColor" stroke-width="0.9" opacity="0.7" />
            <line x1="65" y1="22" x2="125" y2="22" stroke="currentColor" stroke-width="1" />
            <circle cx="65" cy="22" r="2.2" fill="currentColor" />
            <circle cx="92" cy="22" r="2" fill="currentColor" />
            <circle cx="102" cy="22" r="3" fill="currentColor" />
            <circle cx="125" cy="22" r="2.2" fill="currentColor" />
        </svg>
    </div>

    <!-- =========================================================================
         MINIMAL FLOATING TOP INSCRIPTION & ASTROLABE BOTTOM COMPASS NAV
         (Replaces rigid conventional top navbar)
    ========================================================================= -->
    <header class="fixed top-6 sm:top-14 left-0 right-0 z-40 px-6 sm:px-20 flex items-center justify-between pointer-events-none">
        <a href="{{ route('home') }}" class="pointer-events-auto flex items-center gap-2 sm:gap-3 group bg-[#0B1222]/85 sm:bg-transparent backdrop-blur-md sm:backdrop-blur-none px-2.5 py-1 sm:p-0 rounded-full border border-[#BC8133]/30 sm:border-0 shadow-lg sm:shadow-none">
            <img src="{{ asset('images/logo-krema-niskala.png') }}"
                 alt="Logo KREMA Niskala"
                 class="h-8 sm:h-12 w-auto object-contain drop-shadow-[0_4px_12px_rgba(0,0,0,0.65)] group-hover:scale-105 transition-transform duration-300" />
            <span class="hidden sm:inline-block text-[9px] font-mono-code text-[#DCC99D]/70 tracking-[0.2em] uppercase border-l border-[#BC8133]/40 pl-3">
                KREMA ISI YK · XXVI
            </span>
        </a>

        <div class="pointer-events-auto flex items-center gap-1.5 sm:gap-3">
            <a href="{{ route('admin.dashboard') }}"
                class="btn-niskala-secondary px-2.5 sm:px-3.5 py-1.5 text-[9px] sm:text-[10px] font-mono-code uppercase tracking-[0.15em] sm:tracking-[0.2em] whitespace-nowrap flex items-center gap-1">
                <span class="sm:hidden text-[#BC8133]">✦</span>
                <span class="hidden sm:inline">Ruang Kurator ↗</span>
                <span class="sm:hidden">Kurator</span>
            </a>
            <a href="{{ route('home') }}#daftar-pass"
                class="burgundy-seal px-3 sm:px-5 py-1.5 sm:py-2 text-[10px] sm:text-xs font-display font-semibold tracking-[0.16em] sm:tracking-[0.22em] uppercase flex items-center gap-1 sm:gap-1.5 whitespace-nowrap shadow-md">
                <span class="text-[#BC8133] constellation-star-node">✦</span>
                <span class="hidden sm:inline">Artefak Pass</span>
                <span class="sm:hidden">Pass</span>
            </a>
        </div>
    </header>

    <!-- Floating Bottom Astrolabe Compass Dock (Mobile First Responsive Architecture) -->
    <nav class="fixed bottom-2.5 sm:bottom-7 left-1/2 -translate-x-1/2 z-40 pointer-events-auto w-[95vw] sm:w-auto max-w-lg sm:max-w-none pb-[env(safe-area-inset-bottom,0)]">
        <div id="bottomCompassDock"
            class="px-2 sm:px-6 py-1.5 sm:py-2.5 rounded-full bg-[#0B1222]/95 backdrop-blur-2xl border border-[#BC8133]/45 shadow-[0_12px_45px_rgba(0,0,0,0.92)] flex items-center justify-between sm:justify-center gap-1 sm:gap-6 text-[8.5px] sm:text-xs font-mono-code uppercase tracking-[0.08em] sm:tracking-[0.18em] text-[#DCC99D]/80">
            <a href="{{ route('home') }}#heroCoverStage" data-nav-target="heroCoverStage"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">0.</span>
                <span class="hidden sm:inline">Prelude</span>
                <span class="sm:hidden">Awal</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('home') }}#tentang" data-nav-target="tentang"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">I.</span>
                <span class="hidden sm:inline">Manifesto</span>
                <span class="sm:hidden">Konsep</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('home') }}#katalog" data-nav-target="katalog"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">II.</span>
                <span class="hidden sm:inline">Arkana</span>
                <span class="sm:hidden">Film</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('home') }}#artikel" data-nav-target="artikel"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">III.</span>
                <span>Buku</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('home') }}#jadwal" data-nav-target="jadwal"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">IV.</span>
                <span>Rasi</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('home') }}#daftar-pass" data-nav-target="daftar-pass"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1">
                <span class="text-[#BC8133] font-bold">V.</span>
                <span>Pass</span>
            </a>
            <span class="hidden sm:inline text-[#BC8133]/35">•</span>
            <a href="{{ route('denah') }}" data-nav-target="denah"
               class="nav-compass-item px-2 py-1.5 sm:py-1 rounded-full transition-all duration-300 flex items-center gap-1 {{ request()->routeIs('denah') ? 'text-[#FFF8E7] bg-[#6E2531]/80 border border-[#BC8133]/60' : '' }}">
                <span class="text-[#BC8133] font-bold">VI.</span>
                <span>Denah</span>
            </a>
        </div>
    </nav>

    <!-- Main Content Slot -->
    <main class="flex-grow relative z-10">
        @if(session('success'))
            <div class="max-w-xl mx-auto pt-20 px-4">
                <div
                    class="bg-[#18294A] border border-[#BC8133] text-[#F5EFE2] px-5 py-3.5 flex items-center justify-between shadow-2xl">
                    <div class="flex items-center gap-3">
                        <span class="text-[#BC8133]">✦</span>
                        <p class="text-xs font-mono-code">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()"
                        class="text-[#DCC99D] hover:text-white text-lg">&times;</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Contemplative Niskala Colophon Footer -->
    <footer class="relative z-10 bg-[#080D1A] border-t border-[#BC8133]/30 pt-20 pb-28">
        <div class="max-w-6xl mx-auto px-6 sm:px-12 text-center">
            <!-- Rotating Celestial Astrolabe Emblem -->
            <div class="relative w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                <svg class="w-full h-full text-[#BC8133]/45 orbit-cw absolute inset-0" viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="46" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 4" />
                    <circle cx="50" cy="50" r="36" stroke="currentColor" stroke-width="0.8" />
                    <path d="M50 0 V12 M50 88 V100 M0 50 H12 M88 50 H100" stroke="currentColor" stroke-width="1" />
                </svg>
                <span class="text-[#DCC99D] text-2xl">✦</span>
            </div>

            <h3 class="font-display text-3xl sm:text-4xl font-normal tracking-[0.35em] text-[#F5EFE2]">
                NISKALA
            </h3>
            <p class="font-serif-editorial italic text-sm sm:text-base text-[#DCC99D]/75 max-w-lg mx-auto mt-3 leading-relaxed">
                "Dari yang abstrak dan tak bernama, menuju wujud karya yang bermakna melalui perjumpaannya dengan audiens."
            </p>

            <div class="flex flex-wrap items-center justify-center gap-6 mt-8 text-[11px] font-mono-code text-[#DCC99D]/60 uppercase tracking-[0.2em]">
                <span>KREMA ISI YOGYAKARTA</span>
                <span class="text-[#BC8133]">✦</span>
                <span>25 – 28 NOVEMBER 2026</span>
                <span class="text-[#BC8133]">✦</span>
                <a href="{{ route('admin.login') }}" class="text-[#BC8133] hover:text-[#F5EFE2] underline">Gerbang Kurator</a>
            </div>

            <!-- Modest & Elegant Digital Colophon Credits -->
            <div class="mt-12 pt-7 border-t border-[#BC8133]/15 max-w-lg mx-auto">
                <span class="block text-[9.5px] font-mono-code text-[#BC8133]/70 uppercase tracking-[0.28em] mb-2.5">
                    ✦ Rekayasa Digital &amp; Pengembangan Sistem ✦
                </span>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs font-mono-code text-[#DCC99D]/65 tracking-wider">
                    <span class="hover:text-[#F5EFE2] transition-colors">Raden Satya</span>
                    <span class="text-[#BC8133]/40">•</span>
                    <span class="hover:text-[#F5EFE2] transition-colors">Christian Banyubiru</span>
                    <span class="text-[#BC8133]/40">•</span>
                    <span class="hover:text-[#F5EFE2] transition-colors">Daniel Anlindra Kenanga</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Modals Slot (Direct child of body to escape stacking context) -->
    @stack('modals')

    @stack('scripts')
</body>

</html>
