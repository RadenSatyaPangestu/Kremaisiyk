@extends('layouts.app')

@section('title', 'Denah Venue & Tenant — NISKALA KREMA ISI Yogyakarta 2026')

@push('styles')
<style>
    @keyframes denahBuildingFloat {
        0%, 100% {
            transform: translateY(-9px);
        }
        50% {
            transform: translateY(-19px);
        }
    }
    @keyframes denahBuildingFloat2D {
        0%, 100% {
            transform: translateY(-4px);
        }
        50% {
            transform: translateY(-9px);
        }
    }
    @keyframes denahPinFloat {
        0%, 100% {
            transform: translateY(-9px) scale(1.22);
        }
        50% {
            transform: translateY(-19px) scale(1.22);
        }
    }
    .denah-pin {
        cursor: pointer;
    }
    .denah-pin .denah-pin-badge {
        transition: transform 0.3s ease, filter 0.3s ease;
        transform-box: fill-box;
        transform-origin: center;
    }
    .denah-pin:hover .denah-pin-badge,
    .denah-pin.is-active .denah-pin-badge {
        transform: scale(1.22);
        filter: drop-shadow(0 0 12px rgba(245, 176, 65, 0.95));
    }
    .denah-pin.is-floating .denah-pin-badge {
        animation: denahPinFloat 2.6s ease-in-out infinite;
        filter: drop-shadow(0 14px 12px rgba(0, 0, 0, 0.6)) drop-shadow(0 0 16px rgba(245, 176, 65, 0.95));
    }
    .denah-building {
        cursor: pointer;
        transition: opacity 0.35s ease, filter 0.35s ease, transform 0.35s ease;
    }
    .denah-building:hover {
        filter: brightness(1.16) drop-shadow(0 0 14px rgba(188, 129, 51, 0.35));
    }
    .has-floating-focus .denah-building:not(.is-floating) {
        opacity: 0.45;
    }
    .has-floating-focus .denah-pin:not(.is-floating) {
        opacity: 0.55;
        transition: opacity 0.35s ease;
    }
    #isometricVenueSvg .denah-building.is-floating {
        opacity: 1;
        animation: denahBuildingFloat 2.6s ease-in-out infinite;
        filter: brightness(1.12) drop-shadow(0 22px 18px rgba(0, 0, 0, 0.8)) drop-shadow(0 0 18px rgba(245, 176, 65, 0.5));
    }
    #mapView2D .denah-building.is-floating {
        opacity: 1;
        animation: denahBuildingFloat2D 2.6s ease-in-out infinite;
        filter: brightness(1.14) drop-shadow(0 12px 12px rgba(0, 0, 0, 0.7)) drop-shadow(0 0 14px rgba(245, 176, 65, 0.55));
    }
    @media (prefers-reduced-motion: reduce) {
        .denah-pin.is-floating .denah-pin-badge,
        #isometricVenueSvg .denah-building.is-floating,
        #mapView2D .denah-building.is-floating {
            animation: none;
            transform: translateY(-10px);
        }
    }
    .denah-legend-item {
        transition: all 0.2s ease;
    }
    .denah-legend-item.is-active {
        border-color: #F5B041;
        background-color: rgba(110, 37, 49, 0.42);
        box-shadow: 0 0 18px rgba(245, 176, 65, 0.2);
    }
    .denah-tab-btn.is-active {
        background-color: #6E2531;
        color: #FFF8E7;
        border-color: #F5B041;
        box-shadow: 0 4px 18px rgba(110, 37, 49, 0.55);
    }
    .floor-pill.is-active {
        background-color: #F5B041;
        color: #0B1222;
        border-color: #FFF8E7;
        font-weight: 700;
    }
    .tenant-filter-btn.is-active {
        border-color: #F5B041;
        background-color: rgba(245, 176, 65, 0.16);
        color: #FFF8E7;
    }
    .tenant-layer {
        transition: opacity 0.25s ease;
    }
    .tenant-layer.is-dimmed {
        opacity: 0.14;
    }
    .plan-room {
        stroke: #DCC99D;
        stroke-width: 1.5;
        stroke-opacity: 0.65;
    }
    .plan-label {
        font-family: 'Space Mono', monospace;
        fill: #FFF8E7;
        text-anchor: middle;
        dominant-baseline: middle;
        font-weight: 700;
        pointer-events: none;
    }
    .plan-sub {
        font-family: 'Plus Jakarta Sans', sans-serif;
        fill: #DCC99D;
        text-anchor: middle;
        dominant-baseline: middle;
        font-size: 10px;
        pointer-events: none;
    }
    .plan-stairs {
        fill: url(#niskalaStairPattern);
        stroke: #DCC99D;
        stroke-width: 1.2;
        stroke-opacity: 0.6;
    }
    .plan-door {
        fill: #F5B041;
    }
    .plan-arrow {
        stroke: #BC8133;
        stroke-width: 2;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
        opacity: 0.85;
    }
    .plan-badge-yellow {
        fill: #F5B041;
        stroke: #FFF8E7;
        stroke-width: 1;
    }
    .plan-badge-text-dark {
        font-family: 'Space Mono', monospace;
        fill: #0B1222;
        font-weight: 700;
        text-anchor: middle;
        dominant-baseline: middle;
    }
</style>
@endpush

@section('content')
<section class="relative pt-28 sm:pt-36 pb-28 sm:pb-36 px-4 sm:px-10 lg:px-16 min-h-screen overflow-x-clip">
    <!-- Ambient Background Glow -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute top-20 left-1/4 w-[520px] h-[520px] rounded-full bg-[#6E2531]/16 blur-[140px]"></div>
        <div class="absolute bottom-10 right-1/4 w-[480px] h-[480px] rounded-full bg-[#18294A]/35 blur-[130px]"></div>
    </div>

    <div class="max-w-6xl mx-auto relative z-10 space-y-12 sm:space-y-16">

        <!-- =====================================================================
             HEADER / TITLE
        ====================================================================== -->
        <div class="text-center max-w-3xl mx-auto">
            <a href="{{ route('home') }}"
               class="btn-niskala-secondary px-4 py-1.5 text-[10px] font-mono-code uppercase tracking-[0.2em] inline-flex items-center gap-2 mb-6">
                <span>← Kembali ke Beranda</span>
            </a>

            <div class="flex items-center justify-center gap-3 text-[10px] sm:text-xs font-mono-code text-[#BC8133] tracking-[0.3em] uppercase mb-3">
                <span>•───</span>
                <span>PETA KREMA ISI YOGYAKARTA · XXVI</span>
                <span>───•</span>
            </div>

            <h1 class="font-display font-normal text-4xl sm:text-6xl text-[#F5EFE2] tracking-[0.22em] uppercase">
                DENAH
            </h1>

            <p class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/80 mt-3 leading-relaxed">
                Panduan interaktif tata ruang gedung, alur pameran, dan persebaran tenant KREMA Niskala 2026.
            </p>
        </div>

        <!-- =====================================================================
             BAGIAN 1: PETA ISOMETRIK VENUE (GAYA REFERENSI + PIN BINTANG BERNOMOR)
        ====================================================================== -->
        <div class="relative rounded-2xl bg-gradient-to-b from-[#0E182D]/95 to-[#080E1C]/95 border border-[#BC8133]/50 shadow-[0_25px_80px_rgba(0,0,0,0.8)] p-5 sm:p-8 overflow-hidden">
            <!-- Inner Filigree Border -->
            <div class="absolute inset-2.5 border border-[#BC8133]/15 rounded-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="block text-[10px] font-mono-code text-[#BC8133] tracking-[0.28em] uppercase mb-1">
                        PETA PANDUAN VENUE · GOOGLE MAPS &amp; PDF
                    </span>
                    <h2 class="font-display text-xl sm:text-3xl text-[#F5EFE2] tracking-[0.14em] uppercase">
                        Peta Area Pameran
                    </h2>
                </div>
                <div class="flex items-center gap-1.5 p-1 rounded-lg bg-[#050914] border border-[#BC8133]/35 self-start sm:self-auto">
                    <button type="button" id="mapMode3DBtn" onclick="switchMapMode('3d')"
                        class="denah-tab-btn is-active px-3.5 py-1.5 rounded-md border border-transparent text-[11px] font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        Isometrik 3D
                    </button>
                    <button type="button" id="mapMode2DBtn" onclick="switchMapMode('2d')"
                        class="denah-tab-btn px-3.5 py-1.5 rounded-md border border-transparent text-[11px] font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        Denah 2D
                    </button>
                </div>
            </div>

            <!-- Interactive Isometric SVG Venue Map -->
            <div class="relative z-10 w-full rounded-xl bg-[#070C18]/90 border border-[#BC8133]/25 p-3 sm:p-5 overflow-hidden">
                <div id="mapView3D">
                <svg id="isometricVenueSvg" viewBox="0 0 960 560" class="w-full h-auto select-none" role="img" aria-label="Peta Isometrik Venue KREMA Niskala 2026">
                    <defs>
                        <pattern id="niskalaStairPattern" width="12" height="12" patternUnits="userSpaceOnUse">
                            <rect width="12" height="6" fill="#DCC99D" fill-opacity="0.35" />
                            <rect y="6" width="12" height="6" fill="#0B1222" />
                        </pattern>
                        <!-- Subtle star glow -->
                        <filter id="goldGlow" x="-40%" y="-40%" width="180%" height="180%">
                            <feGaussianBlur stdDeviation="3" result="blur" />
                            <feMerge>
                                <feMergeNode in="blur" />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                        <!-- Star pin badge shape -->
                        <path id="starBadgeShape" d="M0,-17 L5.2,-11.2 L13.5,-11.8 L11.8,-4.2 L17,0 L11.8,4.2 L13.5,11.8 L5.2,11.2 L0,17 L-5.2,11.2 L-13.5,11.8 L-11.8,4.2 L-17,0 L-11.8,-4.2 L-13.5,-11.8 L-5.2,-11.2 Z" />
                        <linearGradient id="dekanatTop" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#3C629C" />
                            <stop offset="100%" stop-color="#274372" />
                        </linearGradient>
                        <linearGradient id="dekanatLeft" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#1E355B" />
                            <stop offset="100%" stop-color="#13223D" />
                        </linearGradient>
                        <linearGradient id="fotoTop" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#C988A6" />
                            <stop offset="100%" stop-color="#9B5E7D" />
                        </linearGradient>
                        <linearGradient id="animasiTop" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#D4B782" />
                            <stop offset="100%" stop-color="#A68750" />
                        </linearGradient>
                        <linearGradient id="ftvTop" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#3CA07A" />
                            <stop offset="100%" stop-color="#256D52" />
                        </linearGradient>
                        <linearGradient id="tamanGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#2E5F4E" />
                            <stop offset="100%" stop-color="#1E3F35" />
                        </linearGradient>
                        <linearGradient id="riverGrad" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0%" stop-color="#1E4B6E" />
                            <stop offset="50%" stop-color="#2C6E9B" />
                            <stop offset="100%" stop-color="#1A3F5D" />
                        </linearGradient>
                    </defs>

                    <!-- Subtle isometric guide grid -->
                    <g opacity="0.08" stroke="#BC8133" stroke-width="0.7">
                      <line x1="25.8" y1="370.2" x2="670.7" y2="122.2" />
                      <line x1="92.3" y1="405.9" x2="737.2" y2="157.8" />
                      <line x1="170.7" y1="447.8" x2="815.5" y2="199.8" />
                      <line x1="232.4" y1="480.9" x2="877.3" y2="232.9" />
                      <line x1="110.8" y1="332.1" x2="351.2" y2="460.9" />
                      <line x1="226.6" y1="287.6" x2="467" y2="416.3" />
                      <line x1="478.7" y1="190.6" x2="719.1" y2="319.4" />
                      <line x1="646.6" y1="126" x2="887" y2="254.8" />
                    </g>
                    <!-- True North Compass (matches Google Maps: North = toward G. Fotografi / UP-RIGHT) -->
                    <g transform="translate(888, 68)">
                      <circle r="28" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.6" stroke-width="1" />
                      <g transform="rotate(69)">
                        <path d="M0,-18 L6,6 L0,2 L-6,6 Z" fill="#F5B041" />
                      </g>
                      <text x="15" y="-12" text-anchor="middle" fill="#F5B041" font-family="Space Mono" font-size="9" font-weight="700">U</text>
                      <text x="0" y="39" text-anchor="middle" fill="#DCC99D" opacity="0.7" font-family="Space Mono" font-size="7.5">UTARA</text>
                    </g>
                    <!-- Roads, River/Canal, Bridge, Parking & Basketball Court -->
                    <polygon points="93.5,398.9 730.1,154 738.4,158.5 101.8,403.3" fill="#172235" stroke="#BC8133" stroke-opacity="0.32" stroke-width="0.9" />
                    <polygon points="231.2,480.3 892.6,225.9 905.7,232.9 244.3,487.3" fill="url(#riverGrad)" opacity="0.88" />
                    <polygon points="771.7,265.9 811.3,250.7 831.5,261.5 791.8,276.8" fill="#5A6373" stroke="#DCC99D" stroke-opacity="0.55" stroke-width="0.9" />
                    <polygon points="513.6,388 893.9,241.8 907,248.8 526.6,395" fill="#182235" stroke="#BC8133" stroke-opacity="0.38" stroke-width="0.9" />
                    <polygon points="252.8,487.3 342.1,452.9 362.3,463.7 273,498.1" fill="#5C442C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                    <text x="710.3" y="318.4" text-anchor="middle" fill="#DCC99D" opacity="0.6" font-family="Space Mono" font-size="7" transform="rotate(-21, 710.3, 318.4)">PARKIRAN PENGUNJUNG → G. SBG</text>
                    <!-- Gedung Asrama Putri (subtle context block west of Dekanat, from Google Maps) -->
                    <g opacity="0.52">
                      <polygon points="267.3,249 311.2,272.5 311.2,308.5 267.3,285" fill="#1E2735" stroke="#DCC99D" stroke-opacity="0.35" stroke-width="0.9" />
                      <polygon points="311.2,272.5 465,213.4 465,249.4 311.2,308.5" fill="#253042" stroke="#DCC99D" stroke-opacity="0.35" stroke-width="0.9" />
                      <polygon points="267.3,249 421.1,189.8 465,213.4 311.2,272.5" fill="#2E3A4D" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="366.1" y="231.2" text-anchor="middle" dominant-baseline="middle" fill="#DCC99D" opacity="0.7" font-family="Space Mono" font-size="7.5" transform="rotate(-21, 366.1, 231.2)">ASRAMA PUTRI</text>
                    </g>
                    <!-- G. FTV / Jurusan Televisi (2 floors, directly west of Animasi & SW of Pandeng) -->
                    <g class="denah-building" data-pins="13" onclick="selectPin(13)">
                      <polygon points="97.2,326.1 140,349 140,376.6 97.2,353.7" fill="#143B2C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="140,349 250.8,306.4 250.8,334 140,376.6" fill="#1E5B43" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="97.2,326.1 208,283.5 250.8,306.4 140,349" fill="#1B4F3B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="97.2,298.6 140,321.5 140,349 97.2,326.1" fill="#1B4F3B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="140,321.5 250.8,278.9 250.8,306.4 140,349" fill="#2A7A5B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="97.2,298.6 208,256 250.8,278.9 140,321.5" fill="url(#ftvTop)" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="174" y="288.7" text-anchor="middle" dominant-baseline="middle" fill="#FFF8E7" font-family="Space Mono" font-size="9.5" font-weight="700" transform="rotate(-21, 174, 288.7)">G. FTV</text>
                    </g>
                    <!-- G. FOTOGRAFI (3 floors, north of Dekanat across the Showcase corridor) -->
                    <g class="denah-building" data-pins="10,11" onclick="selectPin(10)">
                      <polygon points="622,176.9 709.8,224 709.8,255.8 622,208.7" fill="#633349" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="709.8,224 804.1,187.7 804.1,219.5 709.8,255.8" fill="#8A4B67" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="622,176.9 716.2,140.7 804.1,187.7 709.8,224" fill="#7C445D" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="622,145.1 709.8,192.2 709.8,224 622,176.9" fill="#7F4660" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="709.8,192.2 804.1,155.9 804.1,187.7 709.8,224" fill="#AC6585" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="622,145.1 716.2,108.9 804.1,155.9 709.8,192.2" fill="#9E5B79" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="622,113.3 709.8,160.4 709.8,192.2 622,145.1" fill="#985774" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="709.8,160.4 804.1,124.1 804.1,155.9 709.8,192.2" fill="#BD7998" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="622,113.3 716.2,77.1 804.1,124.1 709.8,160.4" fill="url(#fotoTop)" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="713" y="118.7" text-anchor="middle" dominant-baseline="middle" fill="#FFF8E7" font-family="Space Mono" font-size="9.5" font-weight="700" transform="rotate(-21, 713, 118.7)">FOTOGRAFI</text>
                    </g>
                    <!-- SHOWCASE (long orange strip filling the entire gap between G. Dekanat and G. Fotografi + south showcase block) -->
                    <g class="denah-building" data-pins="9" onclick="selectPin(9)">
                      <polygon points="564.1,216.1 643.6,258.7 643.6,273.6 564.1,231" fill="#A85D0E" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="643.6,258.7 689.9,240.9 689.9,255.8 643.6,273.6" fill="#C97316" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="564.1,216.1 610.4,198.3 689.9,240.9 643.6,258.7" fill="#E68A1E" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="627" y="228.5" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="7.5" font-weight="700" transform="rotate(28, 627, 228.5)">SHOWCASE</text>
                      <polygon points="649.6,261.9 673.3,274.6 673.3,289.5 649.6,276.8" fill="#A85D0E" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="673.3,274.6 719.6,256.8 719.6,271.7 673.3,289.5" fill="#C97316" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="649.6,261.9 695.9,244.1 719.6,256.8 673.3,274.6" fill="#E68A1E" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <!-- G. DEKANAT FSMR (3 floors, main blue centerpiece with curved East balcony) -->
                    <g class="denah-building" data-pins="6,7" onclick="selectPin(6)">
                      <polygon points="365.4,275.7 429.5,310 429.5,346.1 365.4,311.7" fill="#12213C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="429.5,310 621.4,236.3 621.4,272.3 429.5,346.1" fill="#1A2F56" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="365.4,275.7 557.3,201.9 621.4,236.3 429.5,310" fill="#172A4D" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="365.4,239.7 429.5,274 429.5,310 365.4,275.7" fill="#1E355B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="429.5,274 621.4,200.2 621.4,236.3 429.5,310" fill="#2E4F86" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="365.4,239.7 557.3,165.9 621.4,200.2 429.5,274" fill="#29487A" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="365.4,203.6 429.5,238 429.5,274 365.4,239.7" fill="url(#dekanatLeft)" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="429.5,238 621.4,164.2 621.4,200.2 429.5,274" fill="#3D619B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="365.4,203.6 557.3,129.8 621.4,164.2 429.5,238" fill="url(#dekanatTop)" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <path d="M494.9,212.8 Q538.5,208.1 556,189.3" fill="#3D619B" stroke="#F5EFE2" stroke-opacity="0.55" stroke-width="1.2" />
                      <text x="493.4" y="183.9" text-anchor="middle" dominant-baseline="middle" fill="#F5EFE2" font-family="Space Mono" font-size="10.5" font-weight="700" transform="rotate(-21, 493.4, 183.9)">GEDUNG DEKANAT</text>
                    </g>
                    <!-- GALERI PANDENG (attached south end of Dekanat) -->
                    <g class="denah-building" data-pins="5" onclick="selectPin(5)">
                      <polygon points="309.2,293.1 373.3,327.4 373.3,367.7 309.2,333.4" fill="#172B4C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="373.3,327.4 429.5,305.8 429.5,346.1 373.3,367.7" fill="#264370" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="309.2,293.1 365.4,271.5 429.5,305.8 373.3,327.4" fill="#3B5683" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="361.1" y="295" text-anchor="middle" dominant-baseline="middle" fill="#F5EFE2" font-family="Space Mono" font-size="7.5" font-weight="700" transform="rotate(-21, 361.1, 295)">PANDENG</text>
                    </g>
                    <!-- Tenant Sponsor Depan Dekanat (4 aqua booths) -->
                    <g class="denah-building" data-pins="8" onclick="selectPin(8)">
                      <polygon points="551,289.9 560.5,295 560.5,306.6 551,301.6" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="560.5,295 574.5,289.6 574.5,301.2 560.5,306.6" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="551,289.9 565,284.5 574.5,289.6 560.5,295" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="567.5,283.5 577,288.6 577,300.3 567.5,295.2" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="577,288.6 591.1,283.2 591.1,294.9 577,300.3" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="567.5,283.5 581.6,278.1 591.1,283.2 577,288.6" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="584,277.2 593.5,282.3 593.5,293.9 584,288.8" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="593.5,282.3 607.6,276.9 607.6,288.5 593.5,293.9" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="584,277.2 598.1,271.8 607.6,276.9 593.5,282.3" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="600.6,270.8 610.1,275.9 610.1,287.6 600.6,282.5" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="610.1,275.9 624.1,270.5 624.1,282.2 610.1,287.6" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="600.6,270.8 614.6,265.4 624.1,270.5 610.1,275.9" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <!-- Taman FSMR / Bazaar FNB (7 booths) -->
                    <g class="denah-building" data-pins="4" onclick="selectPin(4)">
                      <polygon points="436.7,357.5 640.1,279.3 680.5,300.9 477.1,379.1" fill="url(#tamanGrad)" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="1.1" />
                      <ellipse cx="524.7" cy="342.3" rx="24" ry="11.5" fill="#2A658A" stroke="#F5EFE2" stroke-opacity="0.7" stroke-width="1.4" />
                      <ellipse cx="524.7" cy="342.3" rx="10" ry="5" fill="#7BD5F5" fill-opacity="0.55" />
                      <polygon points="558.4,306.6 567.3,311.4 567.3,321 558.4,316.2" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="567.3,311.4 579.7,306.6 579.7,316.2 567.3,321" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="558.4,306.6 570.8,301.9 579.7,306.6 567.3,311.4" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="578.2,299 587.1,303.8 587.1,313.3 578.2,308.5" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="587.1,303.8 599.5,299 599.5,308.5 587.1,313.3" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="578.2,299 590.6,294.2 599.5,299 587.1,303.8" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="567.9,319.4 576.8,324.1 576.8,333.7 567.9,328.9" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="576.8,324.1 589.2,319.4 589.2,328.9 576.8,333.7" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="567.9,319.4 580.3,314.6 589.2,319.4 576.8,324.1" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="587.8,311.7 596.7,316.5 596.7,326 587.8,321.3" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="596.7,316.5 609.1,311.7 609.1,321.3 596.7,326" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="587.8,311.7 600.2,307 609.1,311.7 596.7,316.5" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="607.6,304.1 616.5,308.9 616.5,318.4 607.6,313.6" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="616.5,308.9 628.9,304.1 628.9,313.6 616.5,318.4" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="607.6,304.1 620,299.3 628.9,304.1 616.5,308.9" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="620.3,285 629.2,289.8 629.2,299.3 620.3,294.6" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="629.2,289.8 641.6,285 641.6,294.6 629.2,299.3" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="620.3,285 632.7,280.2 641.6,285 629.2,289.8" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="633.4,292 642.3,296.8 642.3,306.3 633.4,301.6" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="642.3,296.8 654.7,292 654.7,301.6 642.3,306.3" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="633.4,292 645.8,287.2 654.7,292 642.3,296.8" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="525.7" y="355" text-anchor="middle" fill="#DCC99D" font-family="Space Mono" font-size="7.5" font-weight="700" transform="rotate(-21, 525.7, 355)">TAMAN FSMR · BAZAAR</text>
                    </g>
                    <!-- TENANT PRODI 3x3 (courtyard between G. Animasi and Galeri Pandeng) -->
                    <g class="denah-building" data-pins="14" onclick="selectPin(14)">
                      <polygon points="230.9,364.9 243.9,371.9 243.9,383.6 230.9,376.6" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="243.9,371.9 262.1,364.9 262.1,376.6 243.9,383.6" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="230.9,364.9 249.1,357.9 262.1,364.9 243.9,371.9" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="253.4,377 266.5,384 266.5,395.7 253.4,388.7" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="266.5,384 284.7,377 284.7,388.7 266.5,395.7" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="253.4,377 271.6,370 284.7,377 266.5,384" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="278.2,367.5 291.3,374.5 291.3,386.1 278.2,379.1" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="291.3,374.5 309.5,367.5 309.5,379.1 291.3,386.1" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="278.2,367.5 296.4,360.5 309.5,367.5 291.3,374.5" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="303,357.9 316.1,364.9 316.1,376.6 303,369.6" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="316.1,364.9 334.3,357.9 334.3,369.6 316.1,376.6" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="303,357.9 321.2,350.9 334.3,357.9 316.1,364.9" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="285.2,391 298.3,398 298.3,409.7 285.2,402.7" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="298.3,398 316.5,391 316.5,402.7 298.3,409.7" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="285.2,391 303.4,384 316.5,391 298.3,398" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <!-- G. ANIMASI (3 floors, square-tall footprint facing NORTH toward Tenant Prodi & Pandeng) -->
                    <g class="denah-building" data-pins="12" onclick="selectPin(12)">
                      <polygon points="128.8,378.5 204.7,419.2 204.7,447.8 128.8,407.1" fill="#524022" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="204.7,419.2 277.5,391.2 277.5,419.8 204.7,447.8" fill="#6A5531" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="128.8,378.5 201.5,350.5 277.5,391.2 204.7,419.2" fill="#6D5732" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="128.8,349.9 204.7,390.6 204.7,419.2 128.8,378.5" fill="#6E5831" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="204.7,390.6 277.5,362.6 277.5,391.2 204.7,419.2" fill="#8A6F3E" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="128.8,349.9 201.5,321.9 277.5,362.6 204.7,390.6" fill="#8E7241" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.8" />
                      <polygon points="128.8,321.3 204.7,362 204.7,390.6 128.8,349.9" fill="#856A3B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="204.7,362 277.5,334 277.5,362.6 204.7,390.6" fill="#A98A54" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="128.8,321.3 201.5,293.3 277.5,334 204.7,362" fill="url(#animasiTop)" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="226.5,375.5 254.9,390.8 254.9,407.8 226.5,392.5" fill="#9B804F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="254.9,390.8 264.9,387 264.9,403.9 254.9,407.8" fill="#C4A56D" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="226.5,375.5 236.4,371.7 264.9,387 254.9,390.8" fill="#E3C996" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <text x="203.1" y="327.6" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="8.5" font-weight="700" transform="rotate(28, 203.1, 327.6)">ANIMASI</text>
                    </g>
                    <polygon points="323.6,406.5 346.7,397.6 369.3,409.7 346.1,418.6" fill="#1E6B47" stroke="#DCC99D" stroke-opacity="0.45" />
                    <g class="denah-building" data-pins="3" onclick="selectPin(3)">
                      <polygon points="352.4,382.7 376.2,395.5 376.2,410.3 352.4,397.6" fill="#7A6238" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="376.2,395.5 397.7,387.2 397.7,402 376.2,410.3" fill="#967B48" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="352.4,382.7 373.9,374.5 397.7,387.2 376.2,395.5" fill="#B5965C" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <g class="denah-building" data-pins="2" onclick="selectPin(2)">
                      <polygon points="394.8,379.6 406.7,385.9 406.7,400.8 394.8,394.4" fill="#B57B1C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="406.7,385.9 428.1,377.7 428.1,392.5 406.7,400.8" fill="#D99422" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="394.8,379.6 416.3,371.3 428.1,377.7 406.7,385.9" fill="#F5B041" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <g class="denah-building" data-pins="1" onclick="selectPin(1)">
                      <polygon points="432.9,353.5 440,357.3 440,391.2 432.9,387.4" fill="#2A436B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="440,357.3 448.2,354.1 448.2,388 440,391.2" fill="#3B5B8C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="432.9,353.5 441.1,350.3 448.2,354.1 440,357.3" fill="#4B6FA5" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="467.6,340.1 474.7,344 474.7,377.9 467.6,374.1" fill="#2A436B" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="474.7,344 483,340.8 483,374.7 474.7,377.9" fill="#3B5B8C" stroke="#DCC99D" stroke-opacity="0.5" stroke-width="0.9" />
                      <polygon points="467.6,340.1 475.8,337 483,340.8 474.7,344" fill="#4B6FA5" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                      <polygon points="430,342.9 438.3,347.3 438.3,357.9 430,353.5" fill="#B57B1C" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="0.9" />
                      <polygon points="438.3,347.3 484.6,329.5 484.6,340.1 438.3,357.9" fill="#D99422" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="0.9" />
                      <polygon points="430,342.9 476.3,325.1 484.6,329.5 438.3,347.3" fill="#F5B041" stroke="#DCC99D" stroke-opacity="0.85" stroke-width="1.2" />
                    
                    </g>
                    <!-- ============== NUMBERED GOLD PINS (1–14) ============== -->
                    <g id="isometricPins">
                      <g class="denah-pin" data-pin="1" transform="translate(457.3, 336.2)" onclick="selectPin(1)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">1</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="2" transform="translate(411.5, 372.3)" onclick="selectPin(2)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">2</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="3" transform="translate(375, 378.6)" onclick="selectPin(3)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">3</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="4" transform="translate(524, 324)" onclick="selectPin(4)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">4</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="5" transform="translate(399.1, 334.4)" onclick="selectPin(5)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">5</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="6" transform="translate(525.5, 256.2)" onclick="selectPin(6)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">6</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="7" transform="translate(525.5, 213.8)" onclick="selectPin(7)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">7</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="8" transform="translate(587.1, 275.1)" onclick="selectPin(8)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">8</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="9" transform="translate(652, 266)" onclick="selectPin(9)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">9</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="10" transform="translate(756.9, 212.2)" onclick="selectPin(10)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">10</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="11" transform="translate(756.9, 161.3)" onclick="selectPin(11)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">11</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="12" transform="translate(168.4, 371.7)" onclick="selectPin(12)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">12</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="13" transform="translate(132, 304)" onclick="selectPin(13)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">13</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="14" transform="translate(292, 357.1)" onclick="selectPin(14)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">14</text>
                        </g>
                      </g>
                    </g>
                </svg>
                </div>

                <!-- 2D TOP-DOWN OVERVIEW (MATCHING GOOGLE MAPS 90° CW & PDF P.14) -->
                <div id="mapView2D" class="hidden overflow-x-auto">
                    <svg viewBox="0 0 960 560" class="w-full min-w-[680px] h-auto select-none" role="img" aria-label="Denah 2D Tampak Atas Venue KREMA Niskala 2026">
                        <rect x="8" y="8" width="944" height="544" rx="10" fill="#0A1222" stroke="#BC8133" stroke-opacity="0.4" stroke-width="1.2" />
                        <!-- Inner service road separating West (FTV/Asrama) from East (Animasi/Pandeng/Dekanat/Fotografi) -->
                        <rect x="24" y="166" width="828" height="14" fill="#1B273E" stroke="#BC8133" stroke-opacity="0.3" />
                        <!-- True North arrow pointing RIGHT (matches Google Maps: North = toward G. Fotografi) -->
                        <g transform="translate(876, 86)">
                            <circle r="28" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.6" stroke-width="1" />
                            <g transform="rotate(90)">
                                <path d="M0,-17 L6,6 L0,2 L-6,6 Z" fill="#F5B041" />
                            </g>
                            <text y="40" text-anchor="middle" fill="#F5B041" font-family="Space Mono" font-size="9" font-weight="700">UTARA →</text>
                        </g>
                        <!-- West side: G. FTV (SW behind Animasi) & Asrama Putri (behind Dekanat) -->
                        <rect x="62" y="62" width="176" height="92" rx="4" fill="#225742" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="1.4" class="denah-building" data-pins="13" onclick="selectPin(13)" />
                        <text x="150" y="100" class="plan-label" font-size="13">G. FTV</text>
                        <text x="150" y="120" class="plan-sub" font-size="9">(Jurusan Televisi · Studio 1 &amp; Workshop)</text>
                        <rect x="308" y="52" width="246" height="102" rx="4" fill="#242E40" stroke="#DCC99D" stroke-opacity="0.4" stroke-dasharray="4 3" />
                        <text x="431" y="98" class="plan-label" font-size="12" opacity="0.75">ASRAMA PUTRI</text>
                        <text x="431" y="116" class="plan-sub" font-size="8.5" opacity="0.65">(Patokan belakang G. Dekanat)</text>
                        <!-- South-West: G. Animasi (facing Courtyard/Pandeng) -->
                        <rect x="34" y="196" width="108" height="148" rx="4" fill="#7D6335" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.5" class="denah-building" data-pins="12" onclick="selectPin(12)" />
                        <rect x="142" y="242" width="12" height="56" fill="#E3C996" stroke="#DCC99D" stroke-opacity="0.7" />
                        <text x="88" y="262" class="plan-label" font-size="12">G. ANIMASI</text>
                        <text x="88" y="280" class="plan-sub" font-size="8">(Theater, Lab TEFA,</text>
                        <text x="88" y="292" class="plan-sub" font-size="8">R. Panitia, Konsum)</text>
                        <rect x="34" y="356" width="96" height="42" rx="3" fill="#3D362D" stroke="#DCC99D" stroke-opacity="0.5" />
                        <text x="82" y="377" class="plan-sub" font-size="8.5">Kantin (area rokok)</text>
                        <!-- Courtyard: Tenant Prodi 3x3 (Pink) -->
                        <g class="denah-building" data-pins="14" onclick="selectPin(14)">
                            <rect x="168" y="222" width="24" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                            <rect x="168" y="262" width="24" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                            <rect x="198" y="262" width="24" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                            <rect x="228" y="262" width="24" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                            <rect x="172" y="314" width="26" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                            <text x="210" y="302" text-anchor="middle" fill="#E8C0DE" font-family="Space Mono" font-size="7.5" font-weight="700">TENANT PRODI</text>
                        </g>
                        <!-- G. Pandeng (curved south end) + G. Dekanat (curved East balcony) -->
                        <path d="M280,196 h84 v126 h-84 a36,63 0 0 1 0,-126 Z" fill="#2B4A7C" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.5" class="denah-building" data-pins="5" onclick="selectPin(5)" />
                        <text x="320" y="254" class="plan-label" font-size="11">PANDENG</text>
                        <text x="320" y="270" class="plan-sub" font-size="8">(Pameran)</text>
                        <rect x="364" y="196" width="232" height="126" fill="#223C66" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.5" class="denah-building" data-pins="6,7" onclick="selectPin(6)" />
                        <path d="M440,322 q40,24 80,0" fill="#305187" stroke="#F5EFE2" stroke-opacity="0.55" stroke-width="1.3" />
                        <text x="480" y="250" class="plan-label" font-size="13.5">G. DEKANAT FSMR</text>
                        <text x="480" y="269" class="plan-sub" font-size="8.5">Lt. 2 Pameran · Lt. 3 AUVI (100 seat)</text>
                        <!-- Long Orange SHOWCASE running all the way between Dekanat & Fotografi -->
                        <g class="denah-building" data-pins="9" onclick="selectPin(9)">
                            <rect x="606" y="196" width="54" height="140" rx="3" fill="#D97A18" stroke="#FFF8E7" stroke-opacity="0.75" stroke-width="1.2" />
                            <text x="633" y="266" class="plan-badge-text-dark" font-size="9" transform="rotate(90, 633, 266)">SHOWCASE</text>
                            <rect x="606" y="348" width="54" height="42" rx="3" fill="#D97A18" stroke="#FFF8E7" stroke-opacity="0.75" stroke-width="1.2" />
                            <text x="633" y="369" class="plan-badge-text-dark" font-size="7.5">Showcase</text>
                        </g>
                        <!-- G. Fotografi (North end) -->
                        <rect x="672" y="196" width="130" height="162" rx="4" fill="#8C4E69" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.5" class="denah-building" data-pins="10,11" onclick="selectPin(10)" />
                        <text x="737" y="268" class="plan-label" font-size="12">G. FOTOGRAFI</text>
                        <text x="737" y="287" class="plan-sub" font-size="8">(Display Foto, RK 1–5,</text>
                        <text x="737" y="299" class="plan-sub" font-size="8">R. Studio)</text>
                        <!-- Parkiran VIP -->
                        <rect x="820" y="196" width="42" height="162" fill="#334155" stroke="#BC8133" stroke-opacity="0.5" />
                        <text x="841" y="277" class="plan-sub" font-size="8.5" transform="rotate(90, 841, 277)">PARKIRAN VIP</text>
                        <!-- Taman FSMR, Fountain, FNB 2x2 & Sponsor Depan Dekanat -->
                        <rect x="352" y="346" width="244" height="66" rx="4" fill="#1E4D3D" stroke="#DCC99D" stroke-opacity="0.6" class="denah-building" data-pins="4" onclick="selectPin(4)" />
                        <circle cx="428" cy="379" r="20" fill="#1C4E73" stroke="#F5EFE2" stroke-opacity="0.7" stroke-width="1.5" />
                        <circle cx="428" cy="379" r="9" fill="#56B8E8" fill-opacity="0.55" />
                        <g>
                            <rect x="484" y="356" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="506" y="356" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="474" y="388" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="496" y="388" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="518" y="388" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="554" y="360" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="554" y="382" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                        </g>
                        <!-- Sponsor booths along East Dekanat wall -->
                        <g class="denah-building" data-pins="8" onclick="selectPin(8)">
                            <rect x="510" y="326" width="15" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="530" y="326" width="15" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="550" y="326" width="15" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                            <rect x="570" y="326" width="15" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                        </g>
                        <!-- QR, FO, Satpam & Gate -->
                        <rect x="276" y="326" width="24" height="16" rx="2" class="plan-badge-yellow" />
                        <text x="288" y="334" class="plan-badge-text-dark" font-size="7.5">QR</text>
                        <rect x="668" y="342" width="18" height="32" rx="2" class="plan-badge-yellow" />
                        <text x="677" y="358" class="plan-badge-text-dark" font-size="7" transform="rotate(90, 677, 358)">QR</text>
                        <rect x="196" y="362" width="28" height="42" rx="2" fill="#B5965C" stroke="#DCC99D" stroke-opacity="0.6" class="denah-building" data-pins="3" onclick="selectPin(3)" />
                        <text x="210" y="383" class="plan-badge-text-dark" font-size="6.5">Satpam</text>
                        <rect x="236" y="386" width="26" height="16" rx="2" class="plan-badge-yellow denah-building" data-pins="2" onclick="selectPin(2)" />
                        <text x="249" y="394" class="plan-badge-text-dark" font-size="7">FO</text>
                        <rect x="236" y="406" width="104" height="18" rx="2" class="plan-badge-yellow denah-building" data-pins="1" onclick="selectPin(1)" />
                        <text x="288" y="415" class="plan-badge-text-dark" font-size="7.5">GATE / REGISTRASI</text>
                        <!-- River, Bridge, Basketball court, Parking & G. SBG -->
                        <rect x="24" y="432" width="858" height="22" fill="#1E5D88" fill-opacity="0.78" />
                        <rect x="806" y="426" width="50" height="34" fill="#5A6373" stroke="#DCC99D" stroke-opacity="0.6" />
                        <rect x="34" y="466" width="120" height="70" fill="#6E4E2E" stroke="#DCC99D" stroke-opacity="0.55" />
                        <line x1="94" y1="466" x2="94" y2="536" stroke="#FFF8E7" stroke-opacity="0.4" />
                        <circle cx="94" cy="501" r="13" fill="none" stroke="#FFF8E7" stroke-opacity="0.4" />
                        <text x="94" y="528" class="plan-sub" font-size="7">Lap. Basket</text>
                        <rect x="352" y="466" width="420" height="70" fill="#2A3242" stroke="#BC8133" stroke-opacity="0.45" />
                        <text x="562" y="501" class="plan-sub" font-size="11">PARKIRAN PENGUNJUNG</text>
                        <rect x="786" y="466" width="146" height="70" fill="#394150" stroke="#DCC99D" stroke-opacity="0.5" />
                        <text x="859" y="501" class="plan-label" font-size="12">G. SBG</text>
                        <!-- Trash Markers -->
                        <g fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9">
                            <rect x="142" y="196" width="11" height="11" rx="2" />
                            <rect x="424" y="326" width="11" height="11" rx="2" />
                            <rect x="588" y="398" width="11" height="11" rx="2" />
                            <rect x="662" y="296" width="11" height="11" rx="2" />
                            <rect x="356" y="398" width="11" height="11" rx="2" />
                        </g>
                    </svg>
                </div>

                <!-- Active Pin Quick Detail Bar -->
                <div id="activePinBanner" class="mt-3 px-4 py-2.5 rounded-lg bg-[#0B1222]/90 border border-[#BC8133]/35 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2.5">
                        <span id="activePinNum" class="w-6 h-6 rounded-full bg-[#F5B041] text-[#0B1222] font-mono-code font-bold text-[11px] flex items-center justify-center shrink-0">7</span>
                        <div>
                            <span id="activePinTitle" class="font-display font-bold text-[#FFF8E7] tracking-wider uppercase block">Gedung Dekanat · Lt. 3 (AUVI)</span>
                            <span id="activePinDesc" class="text-[11px] text-[#DCC99D]/75 font-mono-code">AUVI Talk Show (100 seat), Screening, R. Operasional, R. Kesehatan, R. Transit</span>
                        </div>
                    </div>
                    <button type="button" id="activePinJumpBtn" onclick="jumpToActivePinPlan()"
                        class="btn-niskala-secondary px-3 py-1.5 text-[10px] font-mono-code uppercase tracking-wider cursor-pointer whitespace-nowrap">
                        Buka Denah Ruangan ↓
                    </button>
                </div>

                <!-- Color & Symbol Legend Strip -->
                <div class="mt-4 pt-3.5 border-t border-[#BC8133]/20 flex flex-wrap items-center gap-x-5 gap-y-2 text-[10px] font-mono-code text-[#DCC99D]/85">
                    <span class="text-[#BC8133] uppercase tracking-[0.2em] font-bold">Legenda:</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#3C629C] border border-[#DCC99D]/60"></span>G. Dekanat / Pandeng</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#A86684] border border-[#DCC99D]/60"></span>G. Fotografi</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#B5945A] border border-[#DCC99D]/60"></span>G. Animasi</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#2A7A5B] border border-[#DCC99D]/60"></span>G. FTV</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#E0A1D2] border border-[#FFF8E7]/70"></span>Tenant Prodi (3×3)</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#7C5CF0] border border-[#FFF8E7]/70"></span>Tenant FNB (2×2)</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#56B8E8] border border-[#FFF8E7]/70"></span>Tenant Sponsor</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#E68A1E] border border-[#FFF8E7]/70"></span>Showcase</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#F5B041] border border-[#FFF8E7]/70"></span>Registrasi / FO / QR</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#F43F5E] border border-[#FFF8E7]/70"></span>Tempat Sampah</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#2E3A4D] border border-[#DCC99D]/40"></span>Asrama Putri (Patokan)</span>
                </div>
            </div>

            <!-- Numbered Legend Grid (Echoing Reference Screenshot) -->
            <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <!-- Col 1: Pintu & Akses -->
                <div class="space-y-2">
                    <h3 class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.22em] pb-1 border-b border-[#BC8133]/25">
                        Akses &amp; Titik Utama
                    </h3>
                    <button type="button" data-legend="1" onclick="selectPin(1)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">1</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Gate</strong> · Registrasi Utama</span>
                    </button>
                    <button type="button" data-legend="2" onclick="selectPin(2)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">2</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Front Office (FO)</strong></span>
                    </button>
                    <button type="button" data-legend="3" onclick="selectPin(3)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">3</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Satpam &amp; Pos Keamanan</strong></span>
                    </button>
                    <button type="button" data-legend="4" onclick="selectPin(4)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">4</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Taman FSMR</strong> · Bazaar FNB (2×2) &amp; Papan Aspirasi</span>
                    </button>
                    <button type="button" data-legend="14" onclick="selectPin(14)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">14</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Tenant Prodi</strong> · Booth 3×3</span>
                    </button>
                </div>

                <!-- Col 2: Gedung Dekanat & Fotografi -->
                <div class="space-y-2">
                    <h3 class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.22em] pb-1 border-b border-[#BC8133]/25">
                        Gedung Dekanat &amp; Fotografi
                    </h3>
                    <button type="button" data-legend="6" onclick="selectPin(6)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">6</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Dekanat Lt. 2</strong> · Photo Sketch, Art Book &amp; Trailer</span>
                    </button>
                    <button type="button" data-legend="7" onclick="selectPin(7)" class="denah-legend-item is-active w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">7</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Dekanat Lt. 3 (AUVI)</strong> · Talkshow 100 seat, R. Transit</span>
                    </button>
                    <button type="button" data-legend="8" onclick="selectPin(8)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">8</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Depan Dekanat</strong> · Tenant Sponsor &amp; QR</span>
                    </button>
                    <button type="button" data-legend="10" onclick="selectPin(10)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">10</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Fotografi Lt. 1</strong> · Lobby Display Foto, R. Kajur</span>
                    </button>
                    <button type="button" data-legend="11" onclick="selectPin(11)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">11</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Fotografi Lt. 2–3</strong> · RK 1–5 Paralel &amp; R. Studio</span>
                    </button>
                </div>

                <!-- Col 3: Pandeng, Showcase, Animasi & FTV -->
                <div class="space-y-2">
                    <h3 class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.22em] pb-1 border-b border-[#BC8133]/25">
                        Galeri, Showcase &amp; Jurusan
                    </h3>
                    <button type="button" data-legend="5" onclick="selectPin(5)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">5</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Galeri Pandeng</strong> · Pameran &amp; QR</span>
                    </button>
                    <button type="button" data-legend="9" onclick="selectPin(9)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">9</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>Kanan Taman</strong> · Showcase &amp; QR</span>
                    </button>
                    <button type="button" data-legend="12" onclick="selectPin(12)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">12</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>G. Animasi (Lt. 1–3)</strong> · Theater, Lab TEFA, Panitia</span>
                    </button>
                    <button type="button" data-legend="13" onclick="selectPin(13)" class="denah-legend-item w-full text-left flex items-center gap-2.5 p-2 rounded-lg border border-transparent hover:border-[#BC8133]/35 cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-[#F5B041]/90 text-[#0B1222] font-mono-code text-[10px] font-bold flex items-center justify-center shrink-0">13</span>
                        <span class="text-xs text-[#F5EFE2]"><strong>G. FTV (Lt. 1–2)</strong> · Studio I, Workshop, Transit</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- =====================================================================
             BAGIAN 2: DENAH RUANGAN & LAYOUT TENANT (SEMUA 14 HALAMAN PDF)
        ====================================================================== -->
        <div id="detailDenahSection" class="relative rounded-2xl bg-gradient-to-b from-[#0E182D]/95 to-[#080E1C]/95 border border-[#BC8133]/50 shadow-[0_25px_80px_rgba(0,0,0,0.8)] p-5 sm:p-8 scroll-mt-32">
            <div class="absolute inset-2.5 border border-[#BC8133]/15 rounded-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col gap-5">
                <!-- Title -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <span class="block text-[10px] font-mono-code text-[#BC8133] tracking-[0.28em] uppercase mb-1">
                            BLUEPRINT DETAIL
                        </span>
                        <h2 class="font-display text-xl sm:text-3xl text-[#F5EFE2] tracking-[0.14em] uppercase">
                            Denah Ruangan &amp; Tenant
                        </h2>
                    </div>
                    <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-[0.18em]">
                        Sumber: Denah Resmi Venue KREMA
                    </span>
                </div>

                <!-- Building / Category Tabs -->
                <div class="flex flex-wrap gap-2" role="tablist">
                    <button type="button" data-tab="tenant" onclick="switchDenahTab('tenant')"
                        class="denah-tab-btn is-active px-4 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222] text-xs font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        Layout Tenant &amp; Venue
                    </button>
                    <button type="button" data-tab="dekanat" onclick="switchDenahTab('dekanat')"
                        class="denah-tab-btn px-4 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222] text-xs font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        G. Dekanat
                    </button>
                    <button type="button" data-tab="fotografi" onclick="switchDenahTab('fotografi')"
                        class="denah-tab-btn px-4 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222] text-xs font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        G. Fotografi
                    </button>
                    <button type="button" data-tab="animasi" onclick="switchDenahTab('animasi')"
                        class="denah-tab-btn px-4 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222] text-xs font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        G. Animasi
                    </button>
                    <button type="button" data-tab="ftv" onclick="switchDenahTab('ftv')"
                        class="denah-tab-btn px-4 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222] text-xs font-mono-code uppercase tracking-wider text-[#DCC99D] cursor-pointer transition-all">
                        G. FTV
                    </button>
                </div>

                <!-- =============================================================
                     TAB 1: LAYOUT TENANT + TEMPAT SAMPAH & REGIST + VENUE 2D
                ============================================================== -->
                <div id="tab-tenant" class="denah-panel space-y-4">
                    <!-- Filter Controls -->
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-wider mr-1">Filter:</span>
                        <button type="button" data-filter="all" onclick="filterTenantLayer('all')" class="tenant-filter-btn is-active px-3 py-1 rounded-full border border-[#BC8133]/35 text-[10px] font-mono-code uppercase text-[#DCC99D] cursor-pointer">Semua</button>
                        <button type="button" data-filter="prodi" onclick="filterTenantLayer('prodi')" class="tenant-filter-btn px-3 py-1 rounded-full border border-[#D59AC7]/50 text-[10px] font-mono-code uppercase text-[#E8C0DE] cursor-pointer">■ Tenant Prodi 3×3</button>
                        <button type="button" data-filter="fnb" onclick="filterTenantLayer('fnb')" class="tenant-filter-btn px-3 py-1 rounded-full border border-[#7E61F0]/60 text-[10px] font-mono-code uppercase text-[#C4B5FD] cursor-pointer">■ Tenant FNB 2×2</button>
                        <button type="button" data-filter="sponsor" onclick="filterTenantLayer('sponsor')" class="tenant-filter-btn px-3 py-1 rounded-full border border-[#56B8E8]/60 text-[10px] font-mono-code uppercase text-[#BAE6FD] cursor-pointer">■ Tenant Sponsor</button>
                        <button type="button" data-filter="regist" onclick="filterTenantLayer('regist')" class="tenant-filter-btn px-3 py-1 rounded-full border border-[#F5B041]/60 text-[10px] font-mono-code uppercase text-[#FDE68A] cursor-pointer">■ Registrasi &amp; QR</button>
                        <button type="button" data-filter="trash" onclick="filterTenantLayer('trash')" class="tenant-filter-btn px-3 py-1 rounded-full border border-[#F43F5E]/60 text-[10px] font-mono-code uppercase text-[#FECDD3] cursor-pointer">■ Tempat Sampah</button>
                    </div>

                    <!-- Full 2D Venue & Tenant Map (from PDF p.12, p.13, p.14) -->
                    <div class="rounded-xl bg-[#070C18] border border-[#BC8133]/25 p-3 sm:p-5 overflow-x-auto">
                        <svg viewBox="0 0 1000 610" class="w-full min-w-[720px] h-auto select-none">
                            <!-- Outer border -->
                            <rect x="8" y="8" width="984" height="594" rx="10" fill="#0A1222" stroke="#BC8133" stroke-opacity="0.45" stroke-width="1.5" />

                            <!-- Top band: Parkiran Panitia, G. FTV, Asrama, North -->
                            <rect x="34" y="42" width="60" height="86" fill="#2A241E" stroke="#BC8133" stroke-opacity="0.5" />
                            <rect x="132" y="28" width="68" height="28" fill="#3B3126" stroke="#BC8133" stroke-opacity="0.5" />
                            <text x="166" y="42" class="plan-sub" font-size="8.5">Parkiran Panitia</text>
                            <rect x="132" y="56" width="118" height="92" fill="#225742" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="1.5" />
                            <path d="M250,56 h66 v46 h-66" fill="#225742" stroke="#DCC99D" stroke-opacity="0.55" />
                            <path d="M262,102 a22,22 0 0 0 42,0" fill="#2E6B52" stroke="#DCC99D" stroke-opacity="0.55" />
                            <text x="191" y="96" class="plan-label" font-size="13">G. FTV</text>
                            <text x="191" y="114" class="plan-sub" font-size="9.5">(workshop)</text>

                            <!-- Corridor divider -->
                            <rect x="380" y="34" width="10" height="114" fill="#334155" stroke="#BC8133" stroke-opacity="0.3" />

                            <!-- ASRAMA -->
                            <rect x="498" y="36" width="190" height="94" fill="#362C22" stroke="#DCC99D" stroke-opacity="0.5" />
                            <text x="593" y="84" class="plan-label" font-size="13" opacity="0.85">ASRAMA</text>

                            <!-- North arrow (matches Google Maps: North = RIGHT toward G. Fotografi) -->
                            <g transform="translate(835, 78)">
                                <g transform="rotate(90)">
                                    <path d="M0,-32 L20,22 L0,11 L-20,22 Z" fill="#BC8133" fill-opacity="0.85" />
                                </g>
                                <text y="40" class="plan-label" font-size="10">UTARA →</text>
                            </g>

                            <!-- Road strip -->
                            <rect x="34" y="176" width="848" height="10" fill="#263147" stroke="#BC8133" stroke-opacity="0.35" />

                            <!-- G. ANIMASI -->
                            <rect x="34" y="218" width="96" height="132" fill="#5E4D2D" stroke="#DCC99D" stroke-opacity="0.7" stroke-width="1.5" />
                            <text x="82" y="274" class="plan-label" font-size="11.5">G. ANIMASI</text>
                            <text x="82" y="292" class="plan-sub" font-size="7.5">(R. Panitia, Konsum,</text>
                            <text x="82" y="303" class="plan-sub" font-size="7.5">R. Kebersihan)</text>

                            <!-- Kantin -->
                            <rect x="34" y="370" width="88" height="44" fill="#3D362D" stroke="#DCC99D" stroke-opacity="0.5" />
                            <text x="78" y="388" class="plan-sub" font-size="9">Kantin</text>
                            <text x="78" y="401" class="plan-sub" font-size="7.5">(area rokok)</text>

                            <!-- Green lawn + flag + satpam -->
                            <rect x="164" y="366" width="38" height="48" fill="#1E6B47" stroke="#DCC99D" stroke-opacity="0.4" />
                            <g transform="translate(210, 326)">
                                <rect width="38" height="10" fill="#1D4ED8" />
                                <rect y="10" width="38" height="10" fill="#EAB308" />
                                <rect y="20" width="38" height="10" fill="#DC2626" />
                            </g>
                            <rect x="206" y="368" width="26" height="46" fill="#B58238" fill-opacity="0.8" />
                            <text x="219" y="391" class="plan-badge-text-dark" font-size="7.5">Satpam</text>

                            <!-- G. PANDENG -->
                            <path d="M268,218 h92 v102 h-92 a35,51 0 0 1 0,-102 Z" fill="#4A3E2B" stroke="#DCC99D" stroke-opacity="0.7" stroke-width="1.5" />
                            <text x="314" y="264" class="plan-label" font-size="11.5">G. PANDENG</text>
                            <text x="314" y="280" class="plan-sub" font-size="8.5">(PAMERAN)</text>

                            <!-- G. DEKANAT -->
                            <rect x="360" y="218" width="256" height="102" fill="#2A4472" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="1.5" />
                            <path d="M448,218 q40,-28 80,0" fill="#243A61" stroke="#DCC99D" stroke-opacity="0.5" />
                            <path d="M448,320 q40,28 80,0" fill="#243A61" stroke="#DCC99D" stroke-opacity="0.5" />
                            <text x="488" y="256" class="plan-label" font-size="13">G. DEKANAT</text>
                            <text x="488" y="274" class="plan-sub" font-size="8">(Ruang Screening, R. Operasional,</text>
                            <text x="488" y="286" class="plan-sub" font-size="8">R. Transit, Pameran, R. Kesehatan)</text>

                            <!-- Area boleh rokok -->
                            <rect x="616" y="194" width="98" height="32" fill="#334155" stroke="#DCC99D" stroke-opacity="0.4" />
                            <text x="665" y="210" class="plan-sub" font-size="8">Area boleh rokok</text>

                            <!-- SHOWCASE (orange blocks) -->
                            <rect x="634" y="246" width="52" height="96" fill="#C97316" stroke="#FFF8E7" stroke-opacity="0.65" />
                            <text x="660" y="294" class="plan-badge-text-dark" font-size="9" transform="rotate(90, 660, 294)">SHOWCASE</text>
                            <rect x="634" y="362" width="52" height="36" fill="#C97316" stroke="#FFF8E7" stroke-opacity="0.65" />
                            <text x="660" y="380" class="plan-badge-text-dark" font-size="7.5">Showcase</text>

                            <!-- G. FOTOGRAFI -->
                            <rect x="714" y="198" width="124" height="162" fill="#8C4E69" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="1.5" />
                            <text x="776" y="266" class="plan-label" font-size="11.5">G. FOTOGRAFI</text>
                            <text x="776" y="284" class="plan-sub" font-size="7.5">(Pameran Foto, R. Paralel,</text>
                            <text x="776" y="296" class="plan-sub" font-size="7.5">R PDD (HMJ))</text>

                            <!-- PARKIRAN VIP -->
                            <rect x="858" y="198" width="44" height="166" fill="#394150" stroke="#BC8133" stroke-opacity="0.5" />
                            <text x="880" y="281" class="plan-sub" font-size="9" transform="rotate(90, 880, 281)">PARKIRAN VIP</text>

                            <!-- Central Plaza / Taman FSMR -->
                            <rect x="342" y="352" width="276" height="66" fill="#1F3B36" stroke="#DCC99D" stroke-opacity="0.5" />
                            <rect x="358" y="362" width="32" height="32" fill="#C97316" stroke="#FFF8E7" stroke-opacity="0.5" />
                            <text x="374" y="378" class="plan-badge-text-dark" font-size="6">ASPIRASI</text>
                            <circle cx="426" cy="385" r="21" fill="#1C4E73" stroke="#DCC99D" stroke-opacity="0.7" stroke-width="2" />
                            <circle cx="426" cy="385" r="10" fill="#56B8E8" fill-opacity="0.5" />
                            <circle cx="514" cy="382" r="7" fill="#22C55E" fill-opacity="0.65" stroke="#FFF8E7" stroke-opacity="0.5" />

                            <!-- Pos Keamanan -->
                            <rect x="340" y="454" width="66" height="22" fill="#9E7640" stroke="#DCC99D" stroke-opacity="0.5" />
                            <text x="373" y="465" class="plan-badge-text-dark" font-size="6.5">POS KEAMANAN</text>

                            <!-- Stream / River & embankments -->
                            <rect x="34" y="424" width="848" height="22" fill="#1E5D88" fill-opacity="0.7" />
                            <rect x="34" y="416" width="212" height="8" fill="#1E7B4F" />
                            <rect x="394" y="416" width="430" height="8" fill="#1E7B4F" />
                            <rect x="394" y="446" width="430" height="8" fill="#1E7B4F" />
                            <rect x="814" y="420" width="52" height="30" fill="#5A6373" stroke="#DCC99D" stroke-opacity="0.6" />

                            <!-- Lower Parking & Sports Court & G. SBG -->
                            <rect x="34" y="456" width="120" height="36" fill="#2A2D36" stroke="#BC8133" stroke-opacity="0.5" />
                            <text x="94" y="474" class="plan-sub" font-size="9">PARKIRAN</text>
                            <rect x="34" y="502" width="120" height="84" fill="#6E4E2E" stroke="#DCC99D" stroke-opacity="0.55" />
                            <line x1="94" y1="502" x2="94" y2="586" stroke="#FFF8E7" stroke-opacity="0.45" />
                            <circle cx="94" cy="544" r="14" fill="none" stroke="#FFF8E7" stroke-opacity="0.45" />
                            <rect x="410" y="460" width="414" height="30" fill="#2D3340" stroke="#BC8133" stroke-opacity="0.45" />
                            <text x="617" y="475" class="plan-sub" font-size="10">PARKIRAN PENGUNJUNG</text>
                            <rect x="410" y="498" width="328" height="84" fill="#2D3340" stroke="#BC8133" stroke-opacity="0.45" />
                            <text x="574" y="540" class="plan-sub" font-size="11">PARKIRAN PENGUNJUNG</text>
                            <rect x="752" y="498" width="144" height="84" fill="#394150" stroke="#DCC99D" stroke-opacity="0.55" />
                            <text x="824" y="540" class="plan-label" font-size="12">G. SBG</text>

                            <!-- ====== FILTERABLE TENANT & UTILITY LAYERS ====== -->
                            <!-- Tenant Prodi 3x3 (Pink/Lavender) -->
                            <g class="tenant-layer" data-layer="prodi">
                                <rect x="164" y="294" width="22" height="22" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                                <text x="175" y="305" class="plan-badge-text-dark" font-size="8">P1</text>
                                <rect x="194" y="294" width="22" height="22" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                                <text x="205" y="305" class="plan-badge-text-dark" font-size="8">P2</text>
                                <rect x="224" y="294" width="22" height="22" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                                <text x="235" y="305" class="plan-badge-text-dark" font-size="8">P3</text>
                                <rect x="164" y="266" width="22" height="22" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                                <text x="175" y="277" class="plan-badge-text-dark" font-size="8">P4</text>
                                <rect x="164" y="330" width="26" height="24" rx="3" fill="#E0A1D2" stroke="#FFF8E7" stroke-width="1" />
                                <text x="177" y="342" class="plan-badge-text-dark" font-size="8">P5</text>
                            </g>

                            <!-- Tenant FNB 2x2 (Indigo/Violet) -->
                            <g class="tenant-layer" data-layer="fnb">
                                <rect x="490" y="362" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="514" y="362" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="476" y="400" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="500" y="400" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="524" y="400" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="572" y="368" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="572" y="388" width="14" height="14" rx="2" fill="#7C5CF0" stroke="#FFF8E7" stroke-width="0.9" />
                                <text x="530" y="352" text-anchor="middle" fill="#C4B5FD" font-family="Space Mono" font-size="7.5" font-weight="700">TENANT FNB (2×2)</text>
                            </g>

                            <!-- Tenant Sponsor Depan Dekanat (Sky Blue) -->
                            <g class="tenant-layer" data-layer="sponsor">
                                <rect x="536" y="324" width="14" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="556" y="324" width="14" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="576" y="324" width="14" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="596" y="324" width="14" height="14" rx="2" fill="#56B8E8" stroke="#FFF8E7" stroke-width="0.9" />
                            </g>

                            <!-- Registrasi, FO & QR (Gold/Yellow) -->
                            <g class="tenant-layer" data-layer="regist">
                                <rect x="114" y="64" width="16" height="58" rx="2" class="plan-badge-yellow" />
                                <text x="122" y="93" class="plan-badge-text-dark" font-size="6.5" transform="rotate(90, 122, 93)">REGIST</text>

                                <rect x="268" y="324" width="24" height="18" rx="2" class="plan-badge-yellow" />
                                <text x="280" y="333" class="plan-badge-text-dark" font-size="7.5">QR</text>

                                <rect x="242" y="392" width="22" height="16" rx="2" class="plan-badge-yellow" />
                                <text x="253" y="400" class="plan-badge-text-dark" font-size="7">FO</text>

                                <rect x="242" y="414" width="96" height="18" rx="2" class="plan-badge-yellow" />
                                <text x="290" y="423" class="plan-badge-text-dark" font-size="7.5">REGISTRASI</text>

                                <rect x="692" y="346" width="18" height="32" rx="2" class="plan-badge-yellow" />
                                <text x="701" y="362" class="plan-badge-text-dark" font-size="7" transform="rotate(90, 701, 362)">QR</text>
                            </g>

                            <!-- Tempat Sampah (Crimson/Rose) -->
                            <g class="tenant-layer" data-layer="trash">
                                <rect x="134" y="218" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="424" y="322" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="514" y="322" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="454" y="378" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="348" y="404" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="602" y="404" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="688" y="302" width="12" height="12" rx="2" fill="#F43F5E" stroke="#FFF8E7" stroke-width="0.9" />
                                <rect x="920" y="286" width="22" height="58" rx="3" fill="#F43F5E" stroke="#FFF8E7" stroke-width="1" />
                                <text x="931" y="315" fill="#FFF8E7" font-family="Space Mono" font-size="7" font-weight="700" text-anchor="middle" transform="rotate(90, 931, 315)">SAMPAH</text>
                            </g>
                        </svg>
                    </div>

                    <!-- Tenant Index Cards (from PDF p.12 — names ready to fill in later) -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-xl bg-[#0B1222]/80 border border-[#D59AC7]/35 p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-3 h-3 rounded-sm bg-[#E0A1D2] inline-block"></span>
                                <h4 class="font-display text-xs text-[#F5EFE2] uppercase tracking-wider">Tenant Prodi (3×3)</h4>
                            </div>
                            <p class="text-[11px] font-mono-code text-[#DCC99D]/70 leading-relaxed">
                                5 titik booth (P1–P5) di sisi barat antara G. Animasi, G. Pandeng, dan Kantin. Daftar nama tenant akan diperbarui menyusul.
                            </p>
                        </div>
                        <div class="rounded-xl bg-[#0B1222]/80 border border-[#7E61F0]/45 p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-3 h-3 rounded-sm bg-[#7C5CF0] inline-block"></span>
                                <h4 class="font-display text-xs text-[#F5EFE2] uppercase tracking-wider">Tenant FNB (2×2)</h4>
                            </div>
                            <p class="text-[11px] font-mono-code text-[#DCC99D]/70 leading-relaxed">
                                7 titik booth kuliner di area Taman FSMR sekitar air mancur tengah. Daftar nama tenant akan diperbarui menyusul.
                            </p>
                        </div>
                        <div class="rounded-xl bg-[#0B1222]/80 border border-[#56B8E8]/45 p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-3 h-3 rounded-sm bg-[#56B8E8] inline-block"></span>
                                <h4 class="font-display text-xs text-[#F5EFE2] uppercase tracking-wider">Tenant Sponsor</h4>
                            </div>
                            <p class="text-[11px] font-mono-code text-[#DCC99D]/70 leading-relaxed">
                                4 titik booth sponsor tepat di depan sisi selatan Gedung Dekanat. Daftar nama sponsor akan diperbarui menyusul.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     TAB 2: GEDUNG DEKANAT (LT 1, LT 2, LT 3)
                ============================================================== -->
                <div id="tab-dekanat" class="denah-panel hidden space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-wider mr-1">Lantai:</span>
                        <button type="button" onclick="switchFloor('dekanat', 3)" data-floor-btn="dekanat-3" class="floor-pill is-active px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 3 (AUVI)</button>
                        <button type="button" onclick="switchFloor('dekanat', 2)" data-floor-btn="dekanat-2" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 2</button>
                        <button type="button" onclick="switchFloor('dekanat', 1)" data-floor-btn="dekanat-1" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 1</button>
                    </div>

                    <div class="rounded-xl bg-[#070C18] border border-[#BC8133]/25 p-3 sm:p-5 overflow-x-auto">
                        <!-- Dekanat Lantai 3 (PDF p.9) -->
                        <svg id="floor-dekanat-3" viewBox="0 0 800 500" class="w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">DEKANAT · LANTAI 3</text>
                            <!-- AUVI Talk Show 100 seat (left wing) -->
                            <rect x="60" y="72" width="160" height="380" fill="#6E2531" fill-opacity="0.72" class="plan-room" />
                            <text x="140" y="246" class="plan-label" font-size="16">AUVI</text>
                            <text x="140" y="268" class="plan-sub" font-size="11">TALK SHOW · 100 SEAT</text>
                            <!-- WC & Teknis strip -->
                            <rect x="220" y="72" width="60" height="110" fill="#18294A" class="plan-room" />
                            <text x="250" y="128" class="plan-label" font-size="11">WC</text>
                            <rect x="220" y="182" width="60" height="190" fill="#101B32" class="plan-room" />
                            <rect x="220" y="372" width="60" height="80" fill="#18294A" class="plan-room" />
                            <text x="250" y="412" class="plan-label" font-size="9">TEKNIS</text>
                            <!-- Registrasi badge -->
                            <rect x="288" y="190" width="76" height="30" rx="4" class="plan-badge-yellow" />
                            <text x="326" y="205" class="plan-badge-text-dark" font-size="9.5">REGISTRASI</text>
                            <!-- Stairs -->
                            <rect x="358" y="72" width="66" height="96" class="plan-stairs" />
                            <rect x="424" y="72" width="66" height="96" class="plan-stairs" />
                            <!-- Ruang Operasional -->
                            <rect x="490" y="72" width="108" height="118" fill="#1E355B" class="plan-room" />
                            <text x="544" y="122" class="plan-label" font-size="10">RUANG</text>
                            <text x="544" y="138" class="plan-label" font-size="10">OPERASIONAL</text>
                            <!-- Corner shaded room -->
                            <rect x="598" y="72" width="142" height="118" fill="#1B2436" class="plan-room" />
                            <!-- Right edge rooms -->
                            <rect x="688" y="196" width="52" height="114" fill="#2A4472" class="plan-room" />
                            <text x="714" y="253" class="plan-label" font-size="8.5" transform="rotate(90, 714, 253)">R. KESEHATAN</text>
                            <rect x="688" y="310" width="52" height="110" fill="#2A4472" class="plan-room" />
                            <text x="714" y="365" class="plan-label" font-size="8.5" transform="rotate(90, 714, 365)">R. TRANSIT</text>
                            <!-- Bottom R. Dosen -->
                            <rect x="316" y="346" width="110" height="106" fill="#24314A" class="plan-room" />
                            <text x="371" y="399" class="plan-label" font-size="11">R. DOSEN</text>
                            <rect x="426" y="346" width="110" height="106" fill="#24314A" class="plan-room" />
                            <text x="481" y="399" class="plan-label" font-size="11">R. DOSEN</text>
                            <rect x="536" y="346" width="112" height="106" fill="#1B2436" class="plan-room" />
                            <!-- Pameran strips -->
                            <rect x="598" y="192" width="58" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="627" y="201" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <rect x="590" y="326" width="58" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="619" y="335" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <!-- Doors -->
                            <rect x="275" y="220" width="10" height="44" class="plan-door" />
                            <rect x="215" y="232" width="10" height="44" class="plan-door" />
                            <rect x="215" y="400" width="10" height="34" class="plan-door" />
                            <rect x="352" y="342" width="38" height="8" class="plan-door" />
                            <rect x="520" y="186" width="42" height="8" class="plan-door" />
                            <!-- Flow arrows -->
                            <path d="M460,204 v36 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                            <path d="M420,276 h-38 m7,-7 l-7,7 l7,7" class="plan-arrow" />
                            <path d="M510,276 h38 m-7,-7 l7,7 l-7,7" class="plan-arrow" />
                        </svg>

                        <!-- Dekanat Lantai 2 (PDF p.10) -->
                        <svg id="floor-dekanat-2" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">DEKANAT · LANTAI 2</text>
                            <rect x="60" y="72" width="90" height="122" fill="#1B2436" class="plan-room" />
                            <rect x="150" y="72" width="120" height="122" fill="#1E355B" class="plan-room" />
                            <text x="210" y="133" class="plan-label" font-size="13">WC</text>
                            <rect x="320" y="88" width="72" height="92" class="plan-stairs" />
                            <rect x="400" y="88" width="72" height="92" class="plan-stairs" />
                            <rect x="502" y="72" width="110" height="122" fill="#1E355B" class="plan-room" />
                            <text x="557" y="133" class="plan-label" font-size="12">MUSOLA</text>
                            <rect x="612" y="72" width="128" height="122" fill="#1B2436" class="plan-room" />
                            <!-- Photo Sketch (left) -->
                            <rect x="74" y="220" width="66" height="114" fill="#6E2531" fill-opacity="0.8" class="plan-room" />
                            <text x="107" y="277" class="plan-label" font-size="9" transform="rotate(90, 107, 277)">PHOTO SKETCH</text>
                            <!-- Art Book & Trailer (right) -->
                            <rect x="660" y="220" width="68" height="114" fill="#6E2531" fill-opacity="0.8" class="plan-room" />
                            <text x="694" y="268" class="plan-label" font-size="8.5" transform="rotate(90, 694, 268)">ART BOOK &amp; TRAILER</text>
                            <!-- Bottom block -->
                            <rect x="160" y="340" width="580" height="112" fill="#1B2436" class="plan-room" />
                            <!-- Pameran Panels -->
                            <rect x="180" y="196" width="58" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="209" y="205" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <rect x="580" y="196" width="58" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="609" y="205" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <rect x="190" y="320" width="62" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="221" y="329" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <rect x="370" y="320" width="62" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="401" y="329" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <rect x="560" y="320" width="62" height="18" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="591" y="329" class="plan-sub" font-size="7.5">PAMERAN</text>
                            <!-- Doors -->
                            <rect x="528" y="190" width="52" height="8" class="plan-door" />
                            <!-- Arrows -->
                            <path d="M362,272 v-40 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M438,232 v40 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                        </svg>

                        <!-- Dekanat Lantai 1 (PDF p.11) -->
                        <svg id="floor-dekanat-1" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">DEKANAT · LANTAI 1</text>
                            <!-- WC left -->
                            <rect x="80" y="72" width="124" height="156" fill="#18294A" class="plan-room" />
                            <text x="142" y="150" class="plan-label" font-size="14">WC</text>
                            <rect x="80" y="228" width="102" height="224" fill="#1B2436" class="plan-room" />
                            <!-- Stairs -->
                            <rect x="282" y="72" width="120" height="156" class="plan-stairs" />
                            <!-- Admin -->
                            <rect x="402" y="72" width="154" height="156" fill="#24314A" class="plan-room" />
                            <text x="479" y="138" class="plan-label" font-size="13">ADMIN</text>
                            <!-- QR Badge -->
                            <rect x="410" y="196" width="136" height="32" rx="4" class="plan-badge-yellow" />
                            <text x="478" y="212" class="plan-badge-text-dark" font-size="12">QR</text>
                            <!-- Right shaded blocks -->
                            <rect x="556" y="72" width="120" height="290" fill="#1B2436" class="plan-room" />
                            <rect x="676" y="72" width="64" height="380" fill="#141C2B" class="plan-room" />
                            <!-- Main entrance bar -->
                            <rect x="306" y="444" width="186" height="14" class="plan-door" />
                            <!-- Arrows -->
                            <path d="M342,300 v-44 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M478,300 v-44 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M402,424 v-44 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                        </svg>
                    </div>
                </div>

                <!-- =============================================================
                     TAB 3: GEDUNG FOTOGRAFI (LT 1, LT 2, LT 3)
                ============================================================== -->
                <div id="tab-fotografi" class="denah-panel hidden space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-wider mr-1">Lantai:</span>
                        <button type="button" onclick="switchFloor('fotografi', 3)" data-floor-btn="fotografi-3" class="floor-pill is-active px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 3</button>
                        <button type="button" onclick="switchFloor('fotografi', 2)" data-floor-btn="fotografi-2" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 2</button>
                        <button type="button" onclick="switchFloor('fotografi', 1)" data-floor-btn="fotografi-1" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 1</button>
                    </div>

                    <div class="rounded-xl bg-[#070C18] border border-[#BC8133]/25 p-3 sm:p-5 overflow-x-auto">
                        <!-- Fotografi Lantai 3 (PDF p.6) -->
                        <svg id="floor-fotografi-3" viewBox="0 0 800 500" class="w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">FOTOGRAFI · LANTAI 3</text>
                            <rect x="210" y="72" width="110" height="86" class="plan-stairs" />
                            <rect x="130" y="204" width="276" height="162" fill="#7D435E" class="plan-room" />
                            <text x="268" y="285" class="plan-label" font-size="15">R. STUDIO</text>
                            <rect x="130" y="394" width="150" height="58" fill="#5D3246" class="plan-room" />
                            <text x="205" y="423" class="plan-label" font-size="12">WC</text>
                            <!-- Right wing -->
                            <rect x="556" y="72" width="184" height="114" fill="#6B3A50" class="plan-room" />
                            <text x="648" y="129" class="plan-label" font-size="14">R?</text>
                            <rect x="556" y="186" width="184" height="266" fill="#7D435E" class="plan-room" />
                            <text x="648" y="308" class="plan-label" font-size="15">RK 5</text>
                            <text x="648" y="330" class="plan-sub" font-size="10">PARALEL</text>
                            <rect x="518" y="356" width="32" height="56" rx="3" class="plan-badge-yellow" />
                            <text x="534" y="384" class="plan-badge-text-dark" font-size="7.5" transform="rotate(-90, 534, 384)">REGIST</text>
                            <!-- Doors -->
                            <rect x="172" y="200" width="44" height="8" class="plan-door" />
                            <rect x="342" y="362" width="44" height="8" class="plan-door" />
                            <rect x="550" y="88" width="8" height="36" class="plan-door" />
                            <rect x="550" y="398" width="8" height="36" class="plan-door" />
                            <!-- Arrows -->
                            <path d="M478,242 v40 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                            <path d="M460,420 h36 m-7,-7 l7,7 l-7,7" class="plan-arrow" />
                        </svg>

                        <!-- Fotografi Lantai 2 (PDF p.7) -->
                        <svg id="floor-fotografi-2" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">FOTOGRAFI · LANTAI 2</text>
                            <rect x="394" y="72" width="90" height="114" fill="#18294A" class="plan-room" />
                            <text x="439" y="129" class="plan-label" font-size="11">NAIK</text>
                            <rect x="484" y="72" width="90" height="114" class="plan-stairs" />
                            <!-- Left -->
                            <rect x="110" y="186" width="128" height="184" fill="#7D435E" class="plan-room" />
                            <text x="174" y="278" class="plan-label" font-size="14">RK 1</text>
                            <rect x="110" y="370" width="128" height="82" fill="#5D3246" class="plan-room" />
                            <text x="174" y="411" class="plan-label" font-size="12">WC</text>
                            <rect x="238" y="186" width="146" height="108" fill="#7D435E" class="plan-room" />
                            <text x="311" y="240" class="plan-label" font-size="14">RK 2</text>
                            <!-- Right top & bottom -->
                            <rect x="574" y="186" width="84" height="90" fill="#6B3A50" class="plan-room" />
                            <rect x="658" y="186" width="82" height="90" fill="#6B3A50" class="plan-room" />
                            <rect x="550" y="352" width="96" height="100" fill="#7D435E" class="plan-room" />
                            <text x="598" y="402" class="plan-label" font-size="13">RK 3</text>
                            <rect x="646" y="352" width="94" height="100" fill="#7D435E" class="plan-room" />
                            <text x="693" y="402" class="plan-label" font-size="13">RK 4</text>
                            <!-- Pameran -->
                            <rect x="386" y="246" width="18" height="44" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <rect x="444" y="336" width="56" height="16" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="472" y="344" class="plan-sub" font-size="7">PAMERAN</text>
                            <!-- Arrows -->
                            <path d="M438,244 v-36 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M528,208 v36 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                        </svg>

                        <!-- Fotografi Lantai 1 (PDF p.8) -->
                        <svg id="floor-fotografi-1" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">FOTOGRAFI · LANTAI 1</text>
                            <rect x="380" y="72" width="110" height="128" class="plan-stairs" />
                            <rect x="110" y="102" width="174" height="132" fill="#7D435E" class="plan-room" />
                            <text x="197" y="168" class="plan-label" font-size="13">R. DOSEN</text>
                            <rect x="284" y="102" width="96" height="132" fill="#6B3A50" class="plan-room" />
                            <rect x="284" y="234" width="60" height="96" fill="#6B3A50" class="plan-room" />
                            <rect x="110" y="330" width="234" height="32" fill="#7D435E" class="plan-room" />
                            <text x="227" y="346" class="plan-label" font-size="11">R. KAJUR</text>
                            <rect x="110" y="362" width="117" height="90" fill="#6B3A50" class="plan-room" />
                            <rect x="227" y="362" width="117" height="90" fill="#6B3A50" class="plan-room" />
                            <!-- Lobby Display Foto -->
                            <rect x="344" y="200" width="248" height="162" fill="#17243D" class="plan-room" />
                            <text x="468" y="274" class="plan-label" font-size="14">LOBBY</text>
                            <text x="468" y="294" class="plan-sub" font-size="11">display foto</text>
                            <!-- Curved wing right -->
                            <path d="M592,200 h92 a66,66 0 0 1 0,132 h-92 Z" fill="#7D435E" class="plan-room" />
                            <!-- Pameran & arrows -->
                            <rect x="366" y="346" width="56" height="16" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="394" y="354" class="plan-sub" font-size="7">PAMERAN</text>
                            <rect x="518" y="346" width="56" height="16" fill="#3B2B1B" stroke="#F5B041" stroke-width="1" />
                            <text x="546" y="354" class="plan-sub" font-size="7">PAMERAN</text>
                            <rect x="440" y="356" width="60" height="10" class="plan-door" />
                            <path d="M470,428 v-38 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M424,250 v-32 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                        </svg>
                    </div>
                </div>

                <!-- =============================================================
                     TAB 4: GEDUNG ANIMASI (LT 1, LT 2, LT 3)
                ============================================================== -->
                <div id="tab-animasi" class="denah-panel hidden space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-wider mr-1">Lantai:</span>
                        <button type="button" onclick="switchFloor('animasi', 3)" data-floor-btn="animasi-3" class="floor-pill is-active px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 3</button>
                        <button type="button" onclick="switchFloor('animasi', 2)" data-floor-btn="animasi-2" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 2</button>
                        <button type="button" onclick="switchFloor('animasi', 1)" data-floor-btn="animasi-1" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 1</button>
                    </div>

                    <div class="rounded-xl bg-[#070C18] border border-[#BC8133]/25 p-3 sm:p-5 overflow-x-auto">
                        <!-- Animasi Lantai 3 (PDF p.1) -->
                        <svg id="floor-animasi-3" viewBox="0 0 800 500" class="w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">ANIMASI · LANTAI 3</text>
                            <rect x="64" y="84" width="66" height="122" class="plan-stairs" />
                            <rect x="144" y="84" width="248" height="122" fill="#6D5732" class="plan-room" />
                            <text x="268" y="145" class="plan-label" font-size="14">RK</text>
                            <rect x="392" y="84" width="136" height="122" fill="#6D5732" class="plan-room" />
                            <text x="460" y="145" class="plan-label" font-size="12">R. KONSUMSI</text>
                            <rect x="572" y="84" width="90" height="122" fill="#5A4728" class="plan-room" />
                            <text x="617" y="138" class="plan-label" font-size="11">R. HIMA</text>
                            <text x="617" y="156" class="plan-sub" font-size="10">&amp; WC</text>
                            <rect x="662" y="84" width="72" height="122" class="plan-stairs" />
                            <!-- Bottom center -->
                            <rect x="206" y="302" width="194" height="114" fill="#6D5732" class="plan-room" />
                            <text x="303" y="359" class="plan-label" font-size="13">R. PANITIA</text>
                            <rect x="400" y="302" width="194" height="114" fill="#6D5732" class="plan-room" />
                            <text x="497" y="359" class="plan-label" font-size="13">R. PANITIA</text>
                        </svg>

                        <!-- Animasi Lantai 2 (PDF p.2) -->
                        <svg id="floor-animasi-2" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">ANIMASI · LANTAI 2</text>
                            <rect x="64" y="84" width="66" height="122" class="plan-stairs" />
                            <rect x="130" y="84" width="228" height="122" fill="#6D5732" class="plan-room" />
                            <text x="244" y="145" class="plan-label" font-size="13">LAB KOM</text>
                            <rect x="358" y="84" width="102" height="122" fill="#6D5732" class="plan-room" />
                            <text x="409" y="138" class="plan-label" font-size="9.5">R. REKAMAN</text>
                            <text x="409" y="154" class="plan-sub" font-size="9">&amp; KONTROL</text>
                            <rect x="460" y="84" width="94" height="122" fill="#6E2531" fill-opacity="0.82" class="plan-room" />
                            <text x="507" y="145" class="plan-label" font-size="11.5">THEATER</text>
                            <rect x="578" y="84" width="84" height="122" fill="#5A4728" class="plan-room" />
                            <text x="620" y="138" class="plan-label" font-size="10">MUSHALA</text>
                            <text x="620" y="156" class="plan-sub" font-size="9.5">&amp; WC</text>
                            <rect x="662" y="84" width="72" height="122" class="plan-stairs" />
                            <!-- Bottom center -->
                            <rect x="206" y="302" width="194" height="114" fill="#6D5732" class="plan-room" />
                            <text x="303" y="359" class="plan-label" font-size="13">LAB TEFA</text>
                            <rect x="400" y="302" width="194" height="114" fill="#6D5732" class="plan-room" />
                            <text x="497" y="350" class="plan-label" font-size="11">R. KETUA JURUSAN</text>
                            <text x="497" y="368" class="plan-label" font-size="11">ANIMASI</text>
                            <!-- Doors -->
                            <rect x="148" y="202" width="38" height="8" class="plan-door" />
                            <rect x="368" y="202" width="34" height="8" class="plan-door" />
                            <rect x="414" y="202" width="34" height="8" class="plan-door" />
                            <rect x="502" y="202" width="38" height="8" class="plan-door" />
                            <rect x="226" y="298" width="38" height="8" class="plan-door" />
                            <rect x="536" y="298" width="38" height="8" class="plan-door" />
                        </svg>

                        <!-- Animasi Lantai 1 (PDF p.3) -->
                        <svg id="floor-animasi-1" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">ANIMASI · LANTAI 1</text>
                            <rect x="64" y="84" width="66" height="122" class="plan-stairs" />
                            <rect x="130" y="84" width="74" height="122" fill="#4A3E2B" class="plan-room" />
                            <text x="167" y="145" class="plan-sub" font-size="9.5">kosong</text>
                            <rect x="204" y="84" width="268" height="122" fill="#6D5732" class="plan-room" />
                            <text x="338" y="145" class="plan-label" font-size="14">RUANG DOSEN</text>
                            <rect x="502" y="84" width="84" height="62" fill="#5A4728" class="plan-room" />
                            <text x="544" y="115" class="plan-label" font-size="12">WC</text>
                            <rect x="502" y="146" width="84" height="60" fill="#4A3E2B" class="plan-room" />
                            <rect x="586" y="84" width="76" height="122" fill="#5A4728" class="plan-room" />
                            <text x="624" y="145" class="plan-sub" font-size="9">kebersihan</text>
                            <rect x="662" y="84" width="72" height="122" class="plan-stairs" />
                            <!-- Bottom -->
                            <rect x="148" y="328" width="174" height="114" fill="#6D5732" class="plan-room" />
                            <text x="235" y="385" class="plan-label" font-size="13">R. TU</text>
                            <rect x="448" y="328" width="174" height="114" fill="#6D5732" class="plan-room" />
                            <text x="535" y="385" class="plan-label" font-size="13">R. RAPAT</text>
                            <!-- Doors & arrows -->
                            <rect x="218" y="202" width="42" height="8" class="plan-door" />
                            <rect x="414" y="202" width="42" height="8" class="plan-door" />
                            <rect x="166" y="324" width="42" height="8" class="plan-door" />
                            <rect x="470" y="324" width="42" height="8" class="plan-door" />
                            <rect x="366" y="438" width="42" height="8" class="plan-door" />
                            <path d="M104,282 v-38 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M338,266 h-42 m7,-7 l-7,7 l7,7" class="plan-arrow" />
                            <path d="M388,378 v-38 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                        </svg>
                    </div>
                </div>

                <!-- =============================================================
                     TAB 5: GEDUNG FTV (LT 1, LT 2)
                ============================================================== -->
                <div id="tab-ftv" class="denah-panel hidden space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-mono-code text-[#DCC99D]/60 uppercase tracking-wider mr-1">Lantai:</span>
                        <button type="button" onclick="switchFloor('ftv', 2)" data-floor-btn="ftv-2" class="floor-pill is-active px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 2</button>
                        <button type="button" onclick="switchFloor('ftv', 1)" data-floor-btn="ftv-1" class="floor-pill px-3.5 py-1 rounded-full border border-[#BC8133]/40 text-xs font-mono-code text-[#DCC99D] cursor-pointer">Lantai 1</button>
                    </div>

                    <div class="rounded-xl bg-[#070C18] border border-[#BC8133]/25 p-3 sm:p-5 overflow-x-auto">
                        <!-- FTV Lantai 2 (PDF p.4) -->
                        <svg id="floor-ftv-2" viewBox="0 0 800 500" class="w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">FTV · LANTAI 2</text>
                            <rect x="148" y="84" width="166" height="200" fill="#1F6E50" class="plan-room" />
                            <rect x="314" y="84" width="66" height="84" class="plan-stairs" />
                            <rect x="380" y="84" width="66" height="84" fill="#18294A" class="plan-room" />
                            <text x="413" y="126" class="plan-label" font-size="10">TANGGA</text>
                            <rect x="498" y="170" width="84" height="168" fill="#1F6E50" class="plan-room" />
                            <rect x="148" y="338" width="218" height="114" fill="#257C5B" class="plan-room" />
                            <text x="257" y="395" class="plan-label" font-size="14">RK 2</text>
                            <rect x="366" y="338" width="216" height="114" fill="#257C5B" class="plan-room" />
                            <text x="474" y="384" class="plan-label" font-size="14">RK 1</text>
                            <text x="474" y="406" class="plan-sub" font-size="10">TRANSIT PEMATERI</text>
                            <!-- Doors & arrows -->
                            <rect x="166" y="334" width="40" height="8" class="plan-door" />
                            <rect x="392" y="334" width="40" height="8" class="plan-door" />
                            <rect x="494" y="294" width="8" height="36" class="plan-door" />
                            <path d="M352,188 v36 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                            <path d="M438,266 v36 m-7,-7 l7,7 l7,-7" class="plan-arrow" />
                        </svg>

                        <!-- FTV Lantai 1 (PDF p.5) -->
                        <svg id="floor-ftv-1" viewBox="0 0 800 500" class="hidden w-full min-w-[600px] h-auto">
                            <rect x="30" y="20" width="740" height="460" rx="8" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.4" />
                            <text x="400" y="46" class="plan-label" font-size="16">FTV · LANTAI 1</text>
                            <rect x="372" y="76" width="112" height="58" class="plan-stairs" />
                            <rect x="372" y="160" width="112" height="42" fill="#1F6E50" class="plan-room" />
                            <rect x="372" y="202" width="112" height="72" fill="#257C5B" class="plan-room" />
                            <text x="428" y="238" class="plan-label" font-size="12">ADMIN</text>
                            <rect x="372" y="274" width="112" height="62" fill="#1F6E50" class="plan-room" />
                            <!-- Right wing -->
                            <rect x="598" y="102" width="114" height="92" fill="#1F6E50" class="plan-room" />
                            <rect x="598" y="194" width="114" height="74" fill="#257C5B" class="plan-room" />
                            <text x="655" y="231" class="plan-label" font-size="12">R. DOSEN</text>
                            <rect x="598" y="268" width="114" height="68" fill="#257C5B" class="plan-room" />
                            <text x="655" y="302" class="plan-label" font-size="12">WC</text>
                            <!-- Studio I & Registrasi -->
                            <rect x="394" y="336" width="158" height="116" fill="#257C5B" class="plan-room" />
                            <text x="473" y="386" class="plan-label" font-size="14">STUDIO I</text>
                            <text x="473" y="408" class="plan-sub" font-size="10">RUANG PRAKTEK</text>
                            <rect x="358" y="336" width="32" height="58" rx="3" class="plan-badge-yellow" />
                            <text x="374" y="365" class="plan-badge-text-dark" font-size="7.5" transform="rotate(-90, 374, 365)">REGIST</text>
                            <!-- Doors & arrows -->
                            <rect x="388" y="396" width="8" height="36" class="plan-door" />
                            <rect x="498" y="332" width="38" height="8" class="plan-door" />
                            <path d="M312,412 h48 m-7,-7 l7,7 l-7,7" class="plan-arrow" />
                            <path d="M542,306 v-40 m-7,7 l7,-7 l7,7" class="plan-arrow" />
                            <path d="M570,114 h-44 m7,-7 l-7,7 l7,7" class="plan-arrow" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
    const PIN_DATA = {
        1:  { title: 'Gate & Registrasi Utama', desc: 'Akses masuk utama, meja registrasi & penukaran pass pengunjung', tab: 'tenant' },
        2:  { title: 'Front Office (FO)', desc: 'Pusat informasi & bantuan pengunjung di depan Taman FSMR', tab: 'tenant' },
        3:  { title: 'Pos Satpam & Keamanan', desc: 'Pos keamanan di sisi barat gerbang masuk & jembatan', tab: 'tenant' },
        4:  { title: 'Taman FSMR · Bazaar FNB (2×2)', desc: '7 booth kuliner FNB, air mancur tengah, dan Papan Aspirasi', tab: 'tenant', filter: 'fnb' },
        5:  { title: 'Galeri Pandeng', desc: 'Area pameran karya & titik scan QR di sisi selatan', tab: 'tenant' },
        6:  { title: 'Gedung Dekanat · Lt. 2', desc: 'Photo Sketch, Art Book & Trailer, Musola, WC, dan panel pameran', tab: 'dekanat', floor: 2 },
        7:  { title: 'Gedung Dekanat · Lt. 3 (AUVI)', desc: 'AUVI Talk Show (100 seat), Screening, R. Operasional, R. Kesehatan, R. Transit', tab: 'dekanat', floor: 3 },
        8:  { title: 'Depan Dekanat · Tenant Sponsor', desc: '4 booth sponsor di depan sisi selatan Gedung Dekanat', tab: 'tenant', filter: 'sponsor' },
        9:  { title: 'Kanan Taman · Showcase & QR', desc: 'Dua blok area showcase, area boleh rokok (utara), dan titik QR', tab: 'tenant' },
        10: { title: 'Gedung Fotografi · Lt. 1', desc: 'Lobby display foto, R. Dosen, R. Kajur, dan panel pameran', tab: 'fotografi', floor: 1 },
        11: { title: 'Gedung Fotografi · Lt. 2 & 3', desc: 'RK 1–4 & RK 5 Paralel, R. Studio, WC, area registrasi & pameran', tab: 'fotografi', floor: 3 },
        12: { title: 'Gedung Animasi · Lt. 1–3', desc: 'Theater, Lab TEFA, Lab Kom, R. Rekaman & Kontrol, R. Panitia, R. Konsumsi', tab: 'animasi', floor: 2 },
        13: { title: 'Gedung FTV · Lt. 1–2', desc: 'Studio I (Ruang Praktek), Workshop, Registrasi, RK 1 Transit Pemateri & RK 2', tab: 'ftv', floor: 1 },
        14: { title: 'Tenant Prodi (3×3)', desc: '5 booth prodi (P1–P5) di sisi barat antara G. Animasi, Pandeng & Kantin', tab: 'tenant', filter: 'prodi' },
    };

    let activePinId = 7;
    let floatingPinId = null;

    function clearFloatingFocus() {
        floatingPinId = null;
        document.getElementById('isometricVenueSvg')?.classList.remove('has-floating-focus');
        document.getElementById('mapView2D')?.classList.remove('has-floating-focus');
        document.querySelectorAll('.denah-building.is-floating').forEach(el => el.classList.remove('is-floating'));
        document.querySelectorAll('.denah-pin.is-floating').forEach(el => el.classList.remove('is-floating'));
    }

    function selectPin(id, triggerFloat = true) {
        const info = PIN_DATA[id];
        if (!info) return;

        // Toggle off floating if user clicks the exact same floating pin again
        const shouldFloat = triggerFloat && floatingPinId !== id;
        activePinId = id;

        document.querySelectorAll('.denah-pin').forEach(el => {
            el.classList.toggle('is-active', Number(el.dataset.pin) === id);
        });
        document.querySelectorAll('.denah-legend-item').forEach(el => {
            el.classList.toggle('is-active', Number(el.dataset.legend) === id);
        });

        document.getElementById('activePinNum').textContent = id;
        document.getElementById('activePinTitle').textContent = info.title;
        document.getElementById('activePinDesc').textContent = info.desc;

        if (!triggerFloat) {
            return;
        }

        if (!shouldFloat) {
            clearFloatingFocus();
            return;
        }

        floatingPinId = id;
        const isoSvg = document.getElementById('isometricVenueSvg');
        const map2d = document.getElementById('mapView2D');
        isoSvg?.classList.add('has-floating-focus');
        map2d?.classList.add('has-floating-focus');

        // Float matching building(s) in both 3D and 2D maps
        document.querySelectorAll('.denah-building').forEach(el => {
            const pinsAttr = (el.dataset.pins || '').split(',').map(n => Number(n.trim())).filter(Boolean);
            const isMatch = pinsAttr.includes(id);
            el.classList.toggle('is-floating', isMatch);
        });

        // Float matching star pin(s) in sync with its building
        document.querySelectorAll('.denah-pin').forEach(el => {
            el.classList.toggle('is-floating', Number(el.dataset.pin) === id);
        });
    }
    window.selectPin = selectPin;
    window.clearFloatingFocus = clearFloatingFocus;

    function jumpToActivePinPlan() {
        const info = PIN_DATA[activePinId];
        if (!info) return;
        switchDenahTab(info.tab);
        if (info.floor) {
            switchFloor(info.tab, info.floor);
        }
        if (info.filter) {
            filterTenantLayer(info.filter);
        }
        document.getElementById('detailDenahSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    window.jumpToActivePinPlan = jumpToActivePinPlan;

    function switchMapMode(mode) {
        const is3D = mode === '3d';
        document.getElementById('mapView3D')?.classList.toggle('hidden', !is3D);
        document.getElementById('mapView2D')?.classList.toggle('hidden', is3D);
        document.getElementById('mapMode3DBtn')?.classList.toggle('is-active', is3D);
        document.getElementById('mapMode2DBtn')?.classList.toggle('is-active', !is3D);
    }
    window.switchMapMode = switchMapMode;

    function switchDenahTab(tab) {
        document.querySelectorAll('.denah-tab-btn').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.tab === tab);
        });
        document.querySelectorAll('.denah-panel').forEach(panel => {
            panel.classList.toggle('hidden', panel.id !== `tab-${tab}`);
        });
    }
    window.switchDenahTab = switchDenahTab;

    function switchFloor(building, floor) {
        document.querySelectorAll(`[data-floor-btn^="${building}-"]`).forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.floorBtn === `${building}-${floor}`);
        });
        [1, 2, 3].forEach(n => {
            const svg = document.getElementById(`floor-${building}-${n}`);
            if (svg) svg.classList.toggle('hidden', n !== floor);
        });
    }
    window.switchFloor = switchFloor;

    function filterTenantLayer(filter) {
        document.querySelectorAll('.tenant-filter-btn').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.filter === filter);
        });
        document.querySelectorAll('.tenant-layer').forEach(layer => {
            const match = filter === 'all' || layer.dataset.layer === filter;
            layer.classList.toggle('is-dimmed', !match);
        });
    }
    window.filterTenantLayer = filterTenantLayer;

    // Initialize pin 7 cleanly without dimming other buildings on first load
    selectPin(7, false);
</script>
@endsection
