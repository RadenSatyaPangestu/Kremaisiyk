@extends('layouts.app')

@section('title', 'Denah Venue & Tenant — NISKALA KREMA ISI Yogyakarta 2026')

@push('styles')
<style>
    .denah-pin {
        cursor: pointer;
    }
    .denah-pin .denah-pin-badge {
        transition: transform 0.25s ease, filter 0.25s ease;
        transform-box: fill-box;
        transform-origin: center;
    }
    .denah-pin:hover .denah-pin-badge,
    .denah-pin.is-active .denah-pin-badge {
        transform: scale(1.24);
        filter: drop-shadow(0 0 12px rgba(245, 176, 65, 0.95));
    }
    .denah-building {
        cursor: pointer;
        transition: opacity 0.25s ease, filter 0.25s ease;
    }
    .denah-building:hover {
        filter: brightness(1.16) drop-shadow(0 0 14px rgba(188, 129, 51, 0.35));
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
                        PETA PANDUAN VENUE
                    </span>
                    <h2 class="font-display text-xl sm:text-3xl text-[#F5EFE2] tracking-[0.14em] uppercase">
                        Isometrik Area Pameran
                    </h2>
                </div>
                <p class="text-[11px] font-mono-code text-[#DCC99D]/65 max-w-sm">
                    Klik bintang bernomor atau legenda untuk menyorot lokasi &amp; langsung membuka denah ruangannya.
                </p>
            </div>

            <!-- Interactive Isometric SVG Venue Map -->
            <div class="relative z-10 w-full rounded-xl bg-[#070C18]/90 border border-[#BC8133]/25 p-3 sm:p-5 overflow-hidden">
                <svg id="isometricVenueSvg" viewBox="0 0 960 540" class="w-full h-auto select-none" role="img" aria-label="Peta Isometrik Venue KREMA Niskala 2026">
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

                    <!-- Decorative celestial isometric grid -->
                    <g opacity="0.09" stroke="#BC8133" stroke-width="0.7">
                      <line x1="58" y1="390.6" x2="697.5" y2="142.8" />
                      <line x1="92.6" y1="409.2" x2="732" y2="161.4" />
                      <line x1="157.4" y1="444.1" x2="796.8" y2="196.3" />
                      <line x1="211.3" y1="473.2" x2="850.8" y2="225.4" />
                      <line x1="119.5" y1="346.8" x2="321.9" y2="455.8" />
                      <line x1="235.8" y1="301.8" x2="438.2" y2="410.8" />
                      <line x1="489.1" y1="203.6" x2="691.5" y2="312.6" />
                      <line x1="642.7" y1="144.1" x2="845.1" y2="253.1" />
                    </g>
                    <!-- Compass Rose (North indicator from PDF p.14) -->
                    <g transform="translate(888, 66)">
                      <circle r="24" fill="#0B1222" stroke="#BC8133" stroke-opacity="0.55" stroke-width="1" />
                      <path d="M0,-16 L6,6 L0,2 L-6,6 Z" fill="#F5B041" />
                      <text x="0" y="-20" text-anchor="middle" fill="#DCC99D" font-family="Space Mono" font-size="9" font-weight="700">U</text>
                    </g>
                    <!-- North road (separating FTV from Dekanat/Pandeng) -->
                    <polygon points="85,405.2 724.5,157.4 731,160.9 91.5,408.7" fill="#182338" stroke="#BC8133" stroke-opacity="0.32" stroke-width="0.9" />
                    <!-- River / stream & bridge & south parking strip -->
                    <polygon points="212.4,473.8 868.5,219.5 880.4,225.9 224.3,480.2" fill="url(#riverGrad)" opacity="0.88" />
                    <polygon points="747.3,260.4 788.8,244.3 807.2,254.2 765.7,270.3" fill="#5A6373" stroke="#DCC99D" stroke-opacity="0.55" stroke-width="0.9" />
                    <polygon points="487.1,383.3 885.8,228.8 896.6,234.7 497.9,389.1" fill="#182235" stroke="#BC8133" stroke-opacity="0.35" stroke-width="1" />
                    <!-- G. FTV (2 floors, close behind Pandeng/Dekanat right across north road) -->
                    <g class="denah-building" onclick="selectPin(13)">
                      <polygon points="201.8,294.9 240.7,315.9 240.7,342.9 201.8,321.9" fill="#143B2C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="240.7,315.9 350.3,273.4 350.3,300.4 240.7,342.9" fill="#1E5B43" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="201.8,294.9 311.4,252.5 350.3,273.4 240.7,315.9" fill="#1B4F3B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="201.8,268 240.7,288.9 240.7,315.9 201.8,294.9" fill="#1B4F3B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="240.7,288.9 350.3,246.4 350.3,273.4 240.7,315.9" fill="#2A7A5B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="201.8,268 311.4,225.5 350.3,246.4 240.7,288.9" fill="url(#ftvTop)" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="276" y="257.2" text-anchor="middle" dominant-baseline="middle" fill="#FFF8E7" font-family="Space Mono" font-size="9.5" font-weight="700" transform="rotate(-21, 276, 257.2)">G. FTV</text>
                    </g>
                    <!-- G. FOTOGRAFI (3 floors, tall N-S matching PDF p.14) -->
                    <g class="denah-building" onclick="selectPin(10)">
                      <polygon points="600.9,178.1 687.3,224.6 687.3,255.8 600.9,209.3" fill="#633349" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="687.3,224.6 782,187.9 782,219.1 687.3,255.8" fill="#8A4B67" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="600.9,178.1 695.6,141.4 782,187.9 687.3,224.6" fill="#7C445D" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="600.9,147 687.3,193.5 687.3,224.6 600.9,178.1" fill="#7F4660" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="687.3,193.5 782,156.8 782,187.9 687.3,224.6" fill="#AC6585" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="600.9,147 695.6,110.3 782,156.8 687.3,193.5" fill="#9E5B79" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="600.9,115.8 687.3,162.3 687.3,193.5 600.9,147" fill="#985774" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="687.3,162.3 782,125.7 782,156.8 687.3,193.5" fill="#BD7998" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="600.9,115.8 695.6,79.1 782,125.7 687.3,162.3" fill="url(#fotoTop)" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="691.4" y="120.7" text-anchor="middle" dominant-baseline="middle" fill="#FFF8E7" font-family="Space Mono" font-size="9.5" font-weight="700" transform="rotate(-21, 691.4, 120.7)">FOTOGRAFI</text>
                    </g>
                    <!-- SHOWCASE (long orange strip filling the entire gap between G. Dekanat and G. Fotografi + south showcase block) -->
                    <g class="denah-building" onclick="selectPin(9)">
                      <polygon points="551,217.1 623.3,256 623.3,270.5 551,231.6" fill="#A85D0E" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="623.3,256 666.5,239.3 666.5,253.8 623.3,270.5" fill="#C97316" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="551,217.1 594.2,200.3 666.5,239.3 623.3,256" fill="#E68A1E" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="608.8" y="228.2" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="7.5" font-weight="700" transform="rotate(28, 608.8, 228.2)">SHOWCASE</text>
                      <polygon points="629.8,259.5 652.5,271.7 652.5,286.2 629.8,274" fill="#A85D0E" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="652.5,271.7 695.7,255 695.7,269.5 652.5,286.2" fill="#C97316" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="629.8,259.5 673,242.8 695.7,255 652.5,271.7" fill="#E68A1E" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- G. DEKANAT (3 floors, main blue block) -->
                    <g class="denah-building" onclick="selectPin(6)">
                      <polygon points="347.7,279.1 406,310.5 406,345.8 347.7,314.4" fill="#12213C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="406,310.5 603.7,233.9 603.7,269.2 406,345.8" fill="#1A2F56" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="347.7,279.1 545.4,202.5 603.7,233.9 406,310.5" fill="#172A4D" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="347.7,243.8 406,275.2 406,310.5 347.7,279.1" fill="#1E355B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="406,275.2 603.7,198.6 603.7,233.9 406,310.5" fill="#2E4F86" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="347.7,243.8 545.4,167.2 603.7,198.6 406,275.2" fill="#29487A" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="347.7,208.5 406,239.9 406,275.2 347.7,243.8" fill="url(#dekanatLeft)" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="406,239.9 603.7,163.3 603.7,198.6 406,275.2" fill="#3D619B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="347.7,208.5 545.4,131.9 603.7,163.3 406,239.9" fill="url(#dekanatTop)" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="475.7" y="185.9" text-anchor="middle" dominant-baseline="middle" fill="#F5EFE2" font-family="Space Mono" font-size="11" font-weight="700" transform="rotate(-21, 475.7, 185.9)">GEDUNG DEKANAT</text>
                    </g>
                    <!-- GALERI PANDENG (west wing of Dekanat) -->
                    <g class="denah-building" onclick="selectPin(5)">
                      <polygon points="289.6,299.5 347.9,330.9 347.9,368.3 289.6,336.9" fill="#172B4C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="347.9,330.9 406,308.4 406,345.8 347.9,368.3" fill="#264370" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="289.6,299.5 347.7,277 406,308.4 347.9,330.9" fill="#3B5683" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="347.8" y="304" text-anchor="middle" dominant-baseline="middle" fill="#F5EFE2" font-family="Space Mono" font-size="7.5" font-weight="700" transform="rotate(-21, 347.8, 304)">PANDENG</text>
                    </g>
                    <!-- Tenant Sponsor Depan Dekanat -->
                    <g class="denah-building" onclick="selectPin(8)">
                      <polygon points="531.1,287.9 539.7,292.5 539.7,304 531.1,299.3" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="539.7,292.5 553.8,287.1 553.8,298.5 539.7,304" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="531.1,287.9 545.2,282.4 553.8,287.1 539.7,292.5" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="547.7,281.4 556.3,286.1 556.3,297.5 547.7,292.9" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="556.3,286.1 570.4,280.6 570.4,292 556.3,297.5" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="547.7,281.4 561.8,276 570.4,280.6 556.3,286.1" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="564.3,275 572.9,279.7 572.9,291.1 564.3,286.4" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="572.9,279.7 587,274.2 587,285.6 572.9,291.1" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="564.3,275 578.4,269.5 587,274.2 572.9,279.7" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="580.9,268.6 589.5,273.2 589.5,284.6 580.9,280" fill="#2F728F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="589.5,273.2 603.7,267.8 603.7,279.2 589.5,284.6" fill="#3F8EB0" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="580.9,268.6 595,263.1 603.7,267.8 589.5,273.2" fill="#56B8E8" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- Taman FSMR / Bazaar FNB (7 booths) -->
                    <g class="denah-building" onclick="selectPin(4)">
                      <polygon points="415.1,355.3 619.3,276.1 656.1,295.9 451.8,375" fill="url(#tamanGrad)" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="1.1" />
                      <ellipse cx="501.5" cy="338.7" rx="25" ry="12" fill="#2A658A" stroke="#F5EFE2" stroke-opacity="0.7" stroke-width="1.4" />
                      <ellipse cx="501.5" cy="338.7" rx="11" ry="5" fill="#7BD5F5" fill-opacity="0.55" />
                      <polygon points="536.7,303.8 544.8,308.1 544.8,317.5 536.7,313.1" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="544.8,308.1 557.3,303.3 557.3,312.6 544.8,317.5" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="536.7,303.8 549.2,298.9 557.3,303.3 544.8,308.1" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="556.7,296 564.7,300.4 564.7,309.7 556.7,305.4" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="564.7,300.4 577.2,295.6 577.2,304.9 564.7,309.7" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="556.7,296 569.1,291.2 577.2,295.6 564.7,300.4" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="544.6,315.7 552.7,320.1 552.7,329.4 544.6,325" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="552.7,320.1 565.2,315.2 565.2,324.6 552.7,329.4" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="544.6,315.7 557.1,310.9 565.2,315.2 552.7,320.1" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="564.5,308 572.6,312.3 572.6,321.7 564.5,317.3" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="572.6,312.3 585.1,307.5 585.1,316.9 572.6,321.7" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="564.5,308 577,303.2 585.1,307.5 572.6,312.3" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="584.5,300.3 592.6,304.6 592.6,314 584.5,309.6" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="592.6,304.6 605,299.8 605,309.1 592.6,314" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="584.5,300.3 596.9,295.4 605,299.8 592.6,304.6" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="598.7,281.8 606.8,286.1 606.8,295.5 598.7,291.1" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="606.8,286.1 619.2,281.3 619.2,290.6 606.8,295.5" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="598.7,281.8 611.1,276.9 619.2,281.3 606.8,286.1" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="610.5,288.2 618.6,292.5 618.6,301.9 610.5,297.5" fill="#4F35B3" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="618.6,292.5 631.1,287.7 631.1,297 618.6,301.9" fill="#6445D6" stroke="#DCC99D" stroke-opacity="0.6" stroke-width="0.9" />
                      <polygon points="610.5,288.2 623,283.3 631.1,287.7 618.6,292.5" fill="#7C5CF0" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="501.2" y="350.9" text-anchor="middle" fill="#DCC99D" font-family="Space Mono" font-size="7.8" font-weight="700" transform="rotate(-21, 501.2, 350.9)">TAMAN FSMR · BAZAAR</text>
                    </g>
                    <!-- TENANT PRODI 3x3 (5 booths: P4 north, P1-P3 horizontal row, P5 south — courtyard between Animasi & Pandeng) -->
                    <g class="denah-building" onclick="selectPin(14)">
                      <polygon points="213.4,366 225.3,372.4 225.3,383.8 213.4,377.4" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="225.3,372.4 243.6,365.3 243.6,376.7 225.3,383.8" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="213.4,366 231.7,358.9 243.6,365.3 225.3,372.4" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="233.9,377 245.8,383.4 245.8,394.8 233.9,388.4" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="245.8,383.4 264.1,376.3 264.1,387.8 245.8,394.8" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="233.9,377 252.2,370 264.1,376.3 245.8,383.4" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="258,367.7 269.9,374.1 269.9,385.5 258,379.1" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="269.9,374.1 288.2,367 288.2,378.4 269.9,385.5" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="258,367.7 276.3,360.6 288.2,367 269.9,374.1" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="282.1,358.4 294,364.8 294,376.2 282.1,369.8" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="294,364.8 312.2,357.7 312.2,369.1 294,376.2" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="282.1,358.4 300.4,351.3 312.2,357.7 294,364.8" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="264.2,390.3 276.1,396.7 276.1,408.1 264.2,401.7" fill="#A36696" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="276.1,396.7 294.4,389.6 294.4,401 276.1,408.1" fill="#C481B6" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="264.2,390.3 282.5,383.2 294.4,389.6 276.1,396.7" fill="#E0A1D2" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- G. ANIMASI (3 floors, tall N-S, facing EAST toward Tenant Prodi & G. Pandeng, matching PDF p.14) -->
                    <g class="denah-building" onclick="selectPin(12)">
                      <polygon points="113.5,376.1 191.3,417.9 191.3,447 113.5,405.1" fill="#524022" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="191.3,417.9 262.7,390.2 262.7,419.3 191.3,447" fill="#6A5531" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="113.5,376.1 184.9,348.4 262.7,390.2 191.3,417.9" fill="#6D5732" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="113.5,347 191.3,388.8 191.3,417.9 113.5,376.1" fill="#6E5831" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="191.3,388.8 262.7,361.2 262.7,390.2 191.3,417.9" fill="#8A6F3E" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="113.5,347 184.9,319.3 262.7,361.2 191.3,388.8" fill="#8E7241" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.8" />
                      <polygon points="113.5,317.9 191.3,359.8 191.3,388.8 113.5,347" fill="#856A3B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="191.3,359.8 262.7,332.1 262.7,361.2 191.3,388.8" fill="#A98A54" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="113.5,317.9 184.9,290.2 262.7,332.1 191.3,359.8" fill="url(#animasiTop)" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="208.7,373.6 238.9,389.9 238.9,406.5 208.7,390.2" fill="#9B804F" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="238.9,389.9 248.9,386 248.9,402.7 238.9,406.5" fill="#C4A56D" stroke="#DCC99D" stroke-opacity="0.65" stroke-width="0.9" />
                      <polygon points="208.7,373.6 218.7,369.8 248.9,386 238.9,389.9" fill="#E3C996" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <text x="188.1" y="325" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="8.5" font-weight="700" transform="rotate(28, 188.1, 325)">ANIMASI</text>
                    </g>
                    <!-- Small lawn next to Satpam -->
                    <polygon points="300.9,404.5 325.8,394.8 346.3,405.9 321.4,415.5" fill="#1E6B47" stroke="#DCC99D" stroke-opacity="0.45" />
                    <!-- Pos Satpam -->
                    <g class="denah-building" onclick="selectPin(3)">
                      <polygon points="329.6,380.8 351.2,392.5 351.2,407 329.6,395.4" fill="#7A6238" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="351.2,392.5 372.8,384.1 372.8,398.6 351.2,407" fill="#967B48" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="329.6,380.8 351.2,372.5 372.8,384.1 351.2,392.5" fill="#B5965C" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- Front Office (FO) -->
                    <g class="denah-building" onclick="selectPin(2)">
                      <polygon points="370.8,376.9 381.6,382.7 381.6,397.2 370.8,391.4" fill="#B57B1C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="381.6,382.7 403.2,374.3 403.2,388.8 381.6,397.2" fill="#D99422" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="370.8,376.9 392.4,368.5 403.2,374.3 381.6,382.7" fill="#F5B041" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- Gate & Registrasi Arch -->
                    <g class="denah-building" onclick="selectPin(1)">
                      <polygon points="408.2,350.7 414.7,354.2 414.7,387.4 408.2,383.9" fill="#2A436B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="414.7,354.2 423,350.9 423,384.2 414.7,387.4" fill="#3B5B8C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="408.2,350.7 416.6,347.4 423,350.9 414.7,354.2" fill="#4B6FA5" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="443.1,337.1 449.6,340.6 449.6,373.9 443.1,370.4" fill="#2A436B" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="449.6,340.6 457.9,337.4 457.9,370.6 449.6,373.9" fill="#3B5B8C" stroke="#DCC99D" stroke-opacity="0.45" stroke-width="0.9" />
                      <polygon points="443.1,337.1 451.4,333.9 457.9,337.4 449.6,340.6" fill="#4B6FA5" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                      <polygon points="405.5,340.3 413.1,344.4 413.1,354.8 405.5,350.7" fill="#B57B1C" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="0.9" />
                      <polygon points="413.1,344.4 459.6,326.4 459.6,336.8 413.1,354.8" fill="#D99422" stroke="#DCC99D" stroke-opacity="0.75" stroke-width="0.9" />
                      <polygon points="405.5,340.3 452,322.3 459.6,326.4 413.1,344.4" fill="#F5B041" stroke="#DCC99D" stroke-opacity="0.8" stroke-width="1.2" />
                    
                    </g>
                    <!-- ============== NUMBERED GOLD STAR PINS ============== -->
                    <g id="isometricPins">
                      <g class="denah-pin" data-pin="1" transform="translate(432.5, 333.4)" onclick="selectPin(1)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">1</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="2" transform="translate(387, 369.4)" onclick="selectPin(2)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">2</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="3" transform="translate(351.2, 376.2)" onclick="selectPin(3)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">3</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="4" transform="translate(501.5, 328.4)" onclick="selectPin(4)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">4</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="5" transform="translate(362, 322)" onclick="selectPin(5)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">5</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="6" transform="translate(504.8, 254.5)" onclick="selectPin(6)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">6</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="7" transform="translate(504.8, 212)" onclick="selectPin(7)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">7</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="8" transform="translate(566.9, 272.8)" onclick="selectPin(8)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">8</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="9" transform="translate(608, 206)" onclick="selectPin(9)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="11" font-weight="700">9</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="10" transform="translate(734.6, 212.5)" onclick="selectPin(10)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">10</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="11" transform="translate(734.6, 162.7)" onclick="selectPin(11)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">11</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="12" transform="translate(182, 366)" onclick="selectPin(12)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">12</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="13" transform="translate(295.5, 284.2)" onclick="selectPin(13)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">13</text>
                        </g>
                      </g>
                      <g class="denah-pin" data-pin="14" transform="translate(272, 361)" onclick="selectPin(14)">
                        <g class="denah-pin-badge">
                          <use href="#starBadgeShape" fill="#F5B041" stroke="#0B1222" stroke-width="1.6" filter="url(#goldGlow)" />
                          <text y="1" text-anchor="middle" dominant-baseline="middle" fill="#0B1222" font-family="Space Mono" font-size="10" font-weight="700">14</text>
                        </g>
                      </g>
                    </g>
                </svg>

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

                            <!-- North arrow -->
                            <g transform="translate(835, 78)">
                                <path d="M0,-40 L26,28 L0,14 L-26,28 Z" fill="#BC8133" fill-opacity="0.85" />
                                <text y="44" class="plan-label" font-size="10">UTARA</text>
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

    function selectPin(id) {
        const info = PIN_DATA[id];
        if (!info) return;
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
    }
    window.selectPin = selectPin;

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

    // Initialize pin 7 as active
    selectPin(7);
</script>
@endsection
