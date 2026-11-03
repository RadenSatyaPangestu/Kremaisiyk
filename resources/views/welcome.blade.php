@extends('layouts.app')

@section('title', 'NISKALA — KREMA ISI Yogyakarta 2026 | Pameran & Sinema Mahasiswa')

@section('content')

    <!-- =========================================================================
         BABAK 0 — THE NISKALA COVER AWAKENING (EXACT PDF PAGE 1 COMPOSITION)
         Deep Burgundy-Night Canvas + Sacred Title + 7 Fanned Tarot Cards + Glowing Orb
    ========================================================================= -->
    <section id="heroCoverStage"
        class="niskala-cover-stage relative min-h-[120svh] sm:min-h-[135svh] lg:min-h-[150svh] w-full overflow-hidden flex flex-col items-center justify-between pt-20 sm:pt-28 pb-0 select-none">

        <!-- Rotating Astrolabe Celestial Rings in Background -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[360px] sm:w-[760px] h-[360px] sm:h-[760px] pointer-events-none opacity-25">
            <svg class="w-full h-full text-[#BC8133] orbit-cw" viewBox="0 0 600 600" fill="none">
                <circle cx="300" cy="300" r="280" stroke="currentColor" stroke-width="0.8" stroke-dasharray="4 8" />
                <circle cx="300" cy="300" r="235" stroke="currentColor" stroke-width="0.6" />
                <path d="M300 10 L300 40 M300 560 L300 590 M10 300 L40 300 M560 300 L590 300" stroke="currentColor" stroke-width="1.2" />
                <polygon points="300,65 306,82 294,82" fill="currentColor" />
            </svg>
        </div>

        <!-- Centerpiece Sacred Title (Matches PDF Page 1 Typography & Proportions) -->
        <div id="heroTitleCluster" class="relative z-20 text-center px-4 sm:px-6 mt-2 sm:mt-8">
            <div class="inline-flex items-center gap-2 sm:gap-3 text-[8px] sm:text-xs font-mono-code text-[#DCC99D]/80 tracking-[0.22em] sm:tracking-[0.35em] uppercase mb-3 sm:mb-5">
                <span>•───</span>
                <span>KREASI MAHASISWA ISI YOGYAKARTA · XXVI</span>
                <span>───•</span>
            </div>

            <h1
                class="font-display font-normal text-4xl sm:text-7xl md:text-8xl lg:text-[6.5rem] tracking-[0.2em] sm:tracking-[0.26em] text-[#DCC99D] leading-none drop-shadow-[0_10px_35px_rgba(0,0,0,0.65)]">
                NISKALA
            </h1>

            <p class="font-serif-editorial italic text-lg sm:text-3xl text-[#DCC99D]/90 mt-2 sm:mt-3 tracking-wide font-light">
                Visual &amp; Cinema Breakdown.
            </p>

            <!-- Subtle Scroll Prompt -->
            <div class="mt-4 sm:mt-6 flex flex-col items-center gap-1.5 sm:gap-2 text-[9px] sm:text-[10px] font-mono-code text-[#DCC99D]/65 tracking-[0.24em] sm:tracking-[0.28em] uppercase">
                <span>Gulir Untuk Menyingkap Arkana</span>
                <span class="w-[1px] h-6 sm:h-8 bg-gradient-to-b from-[#BC8133] to-transparent"></span>
            </div>
        </div>

        <!-- =====================================================================
             THE 7 FANNED TAROT CARDS & GLOWING CELESTIAL ORB (PDF PAGE 1 ARTWORK)
        ===================================================================== -->
        <div class="relative w-full max-w-5xl h-[280px] sm:h-[440px] lg:h-[480px] mx-auto flex items-end justify-center mt-6 sm:mt-16 lg:mt-24 mb-4 sm:mb-8">

            <!-- Floating 4-Pointed Dark & Gold Stars Around the Fan (Exact PDF Page 1 detail) -->
            <span class="absolute bottom-44 sm:bottom-64 left-[12%] sm:left-[22%] text-[#1A1116] text-lg sm:text-3xl pointer-events-none z-10">✦</span>
            <span class="absolute bottom-44 sm:bottom-64 right-[12%] sm:right-[22%] text-[#1A1116] text-lg sm:text-3xl pointer-events-none z-10">✦</span>
            <span class="absolute bottom-56 sm:bottom-80 left-[28%] sm:left-[33%] text-[#DCC99D] text-[10px] sm:text-xs pointer-events-none z-10">✦</span>
            <span class="absolute bottom-56 sm:bottom-80 right-[28%] sm:right-[33%] text-[#DCC99D] text-[10px] sm:text-xs pointer-events-none z-10">✦</span>

            <!-- CARD 1 (Far Left — Sunburst Ring) -->
            <div class="hero-tarot-card js-hero-tarot z-10 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
                <svg class="w-11 h-11 sm:w-20 sm:h-20 text-[#BC8133]" viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="22" stroke="currentColor" stroke-width="1.4" stroke-dasharray="2 4" />
                    <circle cx="50" cy="50" r="14" stroke="currentColor" stroke-width="1.2" />
                    <path d="M50 12 V24 M50 76 V88 M12 50 H24 M76 50 H88 M23 23 L32 32 M68 68 L77 77 M77 23 L68 32 M32 68 L23 77" stroke="currentColor" stroke-width="1.2" />
                </svg>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- CARD 2 (Mid-Left — Crescent Moon & Star) -->
            <div class="hero-tarot-card js-hero-tarot z-15 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>XVIII</span><span>✦</span></div>
                <svg class="w-12 h-12 sm:w-24 sm:h-24 text-[#BC8133]" viewBox="0 0 100 100" fill="currentColor">
                    <path d="M62 22 C42 25 30 44 35 64 C39 79 53 86 68 83 C52 92 31 85 23 68 C14 49 23 27 42 19 C49 16 56 17 62 22 Z" />
                    <path d="M66 36 L68 42 L74 44 L68 46 L66 52 L64 46 L58 44 L64 42 Z" />
                </svg>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- CARD 3 (Inner-Left — Eclipse Sphere) -->
            <div class="hero-tarot-card js-hero-tarot z-20 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>XIX</span><span>✦</span></div>
                <div class="relative w-12 h-12 sm:w-24 sm:h-24 rounded-full bg-gradient-to-br from-[#BC8133] to-[#5E3A14] border border-[#DCC99D]/60 flex items-center justify-center shadow-[0_0_25px_rgba(188,129,51,0.4)]">
                    <span class="text-[#FFF3D1] text-sm sm:text-xl">✦</span>
                </div>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- CARD 4 (Center Crown — The Seer / Mystic Arcana) -->
            <div class="hero-tarot-card js-hero-tarot z-25 flex flex-col items-center justify-between p-2.5 sm:p-4 border-[#DCC99D]">
                <div class="w-full flex justify-between text-[8px] sm:text-[10px] font-mono-code text-[#DCC99D]">
                    <span>✦</span><span>XVII</span><span>✦</span>
                </div>
                <svg class="w-14 h-16 sm:w-28 sm:h-32 text-[#DCC99D]" viewBox="0 0 100 120" fill="none">
                    <!-- Crescent Crown -->
                    <path d="M55 18 C47 20 43 28 46 35 C48 40 54 43 60 41 C53 45 43 42 39 34 C35 26 40 17 48 15 C51 14 53 15 55 18 Z" fill="currentColor" />
                    <!-- Mystic Silhouette Lines -->
                    <path d="M30 95 C32 68 40 55 50 55 C60 55 68 68 70 95" stroke="currentColor" stroke-width="1.2" />
                    <circle cx="43" cy="68" r="5" stroke="currentColor" stroke-width="1" />
                    <circle cx="57" cy="68" r="5" stroke="currentColor" stroke-width="1" />
                    <path d="M22 45 L24 50 L29 52 L24 54 L22 59 L20 54 L15 52 L20 50 Z" fill="currentColor" />
                    <path d="M78 45 L80 50 L85 52 L80 54 L78 59 L76 54 L71 52 L76 50 Z" fill="currentColor" />
                </svg>
                <span class="text-[7px] sm:text-[9px] font-display tracking-[0.22em] sm:tracking-[0.28em] text-[#DCC99D] uppercase">THE STAR</span>
            </div>

            <!-- CARD 5 (Inner-Right — Eclipse Sphere) -->
            <div class="hero-tarot-card js-hero-tarot z-20 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>XXI</span><span>✦</span></div>
                <div class="relative w-12 h-12 sm:w-24 sm:h-24 rounded-full bg-gradient-to-bl from-[#BC8133] to-[#5E3A14] border border-[#DCC99D]/60 flex items-center justify-center shadow-[0_0_25px_rgba(188,129,51,0.4)]">
                    <span class="text-[#FFF3D1] text-sm sm:text-xl">✦</span>
                </div>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- CARD 6 (Mid-Right — Crescent Moon & Star) -->
            <div class="hero-tarot-card js-hero-tarot z-15 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>IX</span><span>✦</span></div>
                <svg class="w-12 h-12 sm:w-24 sm:h-24 text-[#BC8133] scale-x-[-1]" viewBox="0 0 100 100" fill="currentColor">
                    <path d="M62 22 C42 25 30 44 35 64 C39 79 53 86 68 83 C52 92 31 85 23 68 C14 49 23 27 42 19 C49 16 56 17 62 22 Z" />
                    <path d="M66 36 L68 42 L74 44 L68 46 L66 52 L64 46 L58 44 L64 42 Z" />
                </svg>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- CARD 7 (Far Right — Sunburst Ring) -->
            <div class="hero-tarot-card js-hero-tarot z-10 flex flex-col items-center justify-between p-2.5 sm:p-4">
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
                <svg class="w-11 h-11 sm:w-20 sm:h-20 text-[#BC8133]" viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="22" stroke="currentColor" stroke-width="1.4" stroke-dasharray="2 4" />
                    <circle cx="50" cy="50" r="14" stroke="currentColor" stroke-width="1.2" />
                    <path d="M50 12 V24 M50 76 V88 M12 50 H24 M76 50 H88 M23 23 L32 32 M68 68 L77 77 M77 23 L68 32 M32 68 L23 77" stroke="currentColor" stroke-width="1.2" />
                </svg>
                <div class="w-full flex justify-between text-[7px] sm:text-[9px] text-[#BC8133]"><span>✦</span><span>✦</span></div>
            </div>

            <!-- =================================================================
                 THE GLOWING CELESTIAL CLOUD ORB & HANDS OF DESTINY (PDF PAGE 1)
            ================================================================= -->
            <div id="heroCelestialOrb"
                class="celestial-orb relative z-30 w-36 h-36 sm:w-64 sm:h-64 -mb-3 sm:-mb-6 flex flex-col items-center justify-center text-center p-4 sm:p-6">
                <!-- Swirling Golden Clouds & Cyan Celestial Spark Inside Orb -->
                <svg class="absolute inset-0 w-full h-full opacity-80" viewBox="0 0 200 200" fill="none">
                    <path d="M35 120 Q65 90 105 112 T170 105" stroke="#FFF8E7" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M25 140 Q80 115 125 135 T175 128" stroke="#FDEBD0" stroke-width="2" stroke-linecap="round" />
                    <!-- Subtle Electric Celestial Vein from PDF Cover -->
                    <path d="M75 45 L62 82 L84 95 L58 138 L95 152" stroke="#56E3E8" stroke-width="1.8" opacity="0.85" />
                </svg>

                <!-- Countdown Numbers Embedded Inside the Glowing Crystal Orb -->
                <div class="relative z-10">
                    <span class="block text-[7px] sm:text-[9px] font-mono-code text-[#4A1922] font-bold uppercase tracking-[0.18em] sm:tracking-[0.22em]">
                        MENUJU MALAM LAYAR
                    </span>
                    <div class="flex items-baseline justify-center gap-1 sm:gap-2 mt-1 text-[#2B1118]">
                        <div>
                            <span id="days" class="font-display font-bold text-base sm:text-3xl">--</span>
                            <span class="block text-[6px] sm:text-[7px] font-mono-code uppercase">Hari</span>
                        </div>
                        <span class="font-bold text-xs sm:text-base">:</span>
                        <div>
                            <span id="hours" class="font-display font-bold text-base sm:text-3xl">--</span>
                            <span class="block text-[6px] sm:text-[7px] font-mono-code uppercase">Jam</span>
                        </div>
                        <span class="font-bold text-xs sm:text-base">:</span>
                        <div>
                            <span id="minutes" class="font-display font-bold text-base sm:text-3xl">--</span>
                            <span class="block text-[6px] sm:text-[7px] font-mono-code uppercase">Mnt</span>
                        </div>
                        <span class="font-bold text-xs sm:text-base">:</span>
                        <div>
                            <span id="seconds" class="font-display font-bold text-base sm:text-3xl">--</span>
                            <span class="block text-[6px] sm:text-[7px] font-mono-code uppercase">Dtk</span>
                        </div>
                    </div>
                    <span class="inline-block mt-1.5 sm:mt-2 px-2 sm:px-2.5 py-0.5 rounded-full bg-[#4A1922] text-[#F5EFE2] text-[7px] sm:text-[8px] font-mono-code tracking-widest uppercase">
                        25–28 NOV 2026
                    </span>
                </div>
            </div>

        </div>

        <!-- =====================================================================
             THE CELESTIAL HORIZON ARC (ORNAMENTAL CONTINUOUS BRIDGE TO BABAK I)
        ===================================================================== -->
        <div class="relative w-full overflow-hidden z-20 pointer-events-none mt-auto -mb-[1px]">
            <svg class="w-full h-12 sm:h-20 text-[#BC8133]" viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none">
                <!-- Sweeping Horizon Altar Arch merging seamlessly into #0B1222 -->
                <path d="M0,80 L0,48 Q720,2 1440,48 L1440,80 Z" fill="#0B1222" />
                <path d="M0,48 Q720,2 1440,48" stroke="#BC8133" stroke-width="1.2" opacity="0.8" />
                <path d="M0,53 Q720,7 1440,53" stroke="#DCC99D" stroke-width="0.6" stroke-dasharray="3 6" opacity="0.45" />
                <!-- Apex Center Star Nodes -->
                <circle cx="720" cy="25" r="3.5" fill="#DCC99D" />
                <circle cx="720" cy="25" r="7" stroke="#BC8133" stroke-width="0.8" opacity="0.7" />
                <circle cx="680" cy="29" r="2" fill="#BC8133" opacity="0.6" />
                <circle cx="760" cy="29" r="2" fill="#BC8133" opacity="0.6" />
            </svg>
        </div>
    </section>

    <!-- =========================================================================
         BABAK I — THE CELESTIAL MANUSCRIPT & INTERACTIVE ARCANA ALTAR
         Seamless Nocturnal Transition + Interactive 3-Card Tarot Spread + Page 3 Palette Plate
    ========================================================================= -->
    <section id="tentang" class="relative pt-6 sm:pt-10 pb-20 sm:pb-28 px-6 sm:px-12 lg:px-20 overflow-x-clip bg-[#0B1222]">

        <!-- Ambient Background Astrolabe & Glow Wrapper (Safely Isolated) -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
            <!-- Descending Golden Constellation Thread Connecting Orb to Babak I -->
            <div class="flex flex-col items-center justify-center -mt-8 sm:-mt-12 mb-6 sm:mb-8 relative z-20">
                <svg class="w-8 h-20 sm:h-28 text-[#BC8133]" viewBox="0 0 32 100" fill="none">
                    <line x1="16" y1="0" x2="16" y2="82" stroke="#BC8133" stroke-width="1.2" stroke-dasharray="2 4" opacity="0.8" />
                    <circle cx="16" cy="18" r="2.5" fill="#DCC99D" />
                    <circle cx="16" cy="46" r="2" fill="#BC8133" />
                    <!-- 8-Pointed Star Node Leading into Babak I -->
                    <g transform="translate(16, 82)">
                        <path d="M0 -9 L2 -2 L9 0 L2 2 L0 9 L-2 2 L-9 0 L-2 -2 Z" fill="#DCC99D" />
                    </g>
                </svg>
            </div>

            <!-- Soft Burgundy Candlelight Glow -->
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] h-[780px] rounded-full bg-[#6E2531]/15 blur-[150px]"></div>
            <div class="absolute -left-48 top-24 w-[520px] h-[520px] opacity-15">
                <svg class="w-full h-full text-[#BC8133] orbit-cw" viewBox="0 0 500 500" fill="none">
                    <circle cx="250" cy="250" r="230" stroke="currentColor" stroke-width="0.8" stroke-dasharray="4 8" />
                    <circle cx="250" cy="250" r="185" stroke="currentColor" stroke-width="0.6" />
                    <path d="M250 0 V500 M0 250 H500" stroke="currentColor" stroke-width="0.5" opacity="0.5" />
                </svg>
            </div>
        </div>

        <div class="max-w-6xl mx-auto relative z-10">

            <!-- 1. Poetic Prelude Statement (PDF Page 5 + Page 2 Fusion) -->
            <div class="text-center max-w-4xl mx-auto js-niskala-reveal">
                <span class="font-display text-3xl sm:text-4xl text-[#BC8133] block mb-1">I</span>
                <span class="font-serif-editorial italic text-lg sm:text-2xl text-[#DCC99D]/80 block">
                    Konsep Dasar &amp; Filosofi Visual.
                </span>

                <!-- Ornate Constellation Line Divider -->
                <div class="flex items-center justify-center gap-3 my-7 text-[#BC8133]">
                    <span class="w-20 sm:w-36 h-[1px] bg-gradient-to-r from-transparent to-[#BC8133]"></span>
                    <span class="text-xs">•</span>
                    <svg class="w-5 h-5 text-[#DCC99D]" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 1L14.8 9.2L23 12L14.8 14.8L12 23L9.2 14.8L1 12L9.2 9.2L12 1Z" />
                    </svg>
                    <span class="text-xs">•</span>
                    <span class="w-20 sm:w-36 h-[1px] bg-gradient-to-l from-transparent to-[#BC8133]"></span>
                </div>

                <!-- Dramatic Editorial Manifesto Quote -->
                <p class="font-serif-editorial text-2xl sm:text-4xl md:text-[2.65rem] text-[#F5EFE2] leading-[1.35] font-light tracking-wide">
                    "Menjelajahi perjalanan suatu gagasan dari sesuatu yang <span class="italic text-[#BC8133]">abstrak dan belum berwujud</span>, hingga menjadi karya yang ditemukan maknanya melalui <span class="italic text-[#DCC99D] underline decoration-[#6E2531] underline-offset-8">pertemuan dengan audiens</span>."
                </p>

                <p class="mt-6 text-sm sm:text-base text-[#DCC99D]/75 max-w-2xl mx-auto leading-relaxed">
                    Perpaduan bahasa simbolik <strong class="text-[#F5EFE2]">Tarot</strong> dan struktur relasional <strong class="text-[#F5EFE2]">Rasi Bintang</strong> membentuk satu sistem visual terpadu: simbol menjadi titik makna, garis menjadi penghubung gagasan, dan keseluruhan komposisi menjadi peta interpretasi yang terus berkembang.
                </p>
            </div>

            <!-- 2. Interactive Three-Pillar Tarot Reading Altar (Native Sticky Zero-Snap Track) -->
            <div id="philosophyScrollTrack" class="sticky-camera-track relative lg:h-[calc(100vh+500px)] mt-12 sm:mt-16">
                <div id="philosophyStickyStage" class="sticky-camera-stage lg:sticky lg:top-0 lg:h-screen lg:flex lg:flex-col lg:justify-center overflow-visible">
                    <div id="philosophyAltar" class="relative w-full">
                        <!-- Subtle Philosophy Altar Header -->
                        <div class="hidden lg:flex items-center justify-center gap-3 text-xs font-mono-code text-[#BC8133] tracking-[0.25em] uppercase mb-6 opacity-85">
                            <span class="text-[#DCC99D]">✦</span>
                            <span>TIGA PILAR FILOSOFI ARKANA</span>
                            <span class="text-[#DCC99D]">✦</span>
                        </div>

                        <!-- Background Connecting Constellation Curve Behind the 3 Pillars -->
                <svg id="philosophyCurve" class="hidden lg:block absolute top-1/2 left-0 right-0 w-full h-32 -translate-y-1/2 pointer-events-none z-0" viewBox="0 0 1200 120" fill="none">
                    <path d="M100 85 Q 600 -25, 1100 85" stroke="#BC8133" stroke-width="1.2" stroke-dasharray="5 5" opacity="0.45" />
                    <circle cx="200" cy="62" r="4" fill="#BC8133" />
                    <circle cx="600" cy="30" r="5" fill="#DCC99D" />
                    <circle cx="1000" cy="62" r="4" fill="#BC8133" />
                </svg>

                <div id="philosophyDeck" class="niskala-mobile-deck-stage lg:grid lg:grid-cols-3 lg:gap-10 lg:items-stretch lg:overflow-visible relative z-10">

                    <!-- PILLAR I: XVII · THE STAR (Potensi Simbol) -->
                    <div class="philosophy-card w-[82vw] max-w-[330px] sm:w-[340px] lg:w-auto lg:max-w-none shrink-0 snap-center js-tilt-card group relative rounded-2xl bg-gradient-to-b from-[#18294A] to-[#0D162B] border border-[#BC8133]/60 hover:border-[#DCC99D] p-6 sm:p-8 flex flex-col justify-between shadow-[0_25px_60px_rgba(0,0,0,0.85)] transition-[border-color,box-shadow] duration-300">
                        <!-- Inner Filigree Border -->
                        <div class="absolute inset-2.5 border border-[#DCC99D]/15 rounded-xl pointer-events-none"></div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-mono-code text-[#BC8133] border-b border-[#BC8133]/30 pb-3">
                                <span>ARKANA XVII</span>
                                <span>✦ SIMBOL MAKNA</span>
                            </div>

                            <!-- Arched Celestial Illustration -->
                            <div class="my-5 sm:my-6 py-5 sm:py-6 rounded-t-full border border-[#BC8133]/35 bg-[#0B1222]/80 flex flex-col items-center justify-center relative overflow-hidden">
                                <div class="w-24 h-24 rounded-full bg-[#BC8133]/10 blur-xl absolute"></div>
                                <svg class="w-20 h-20 sm:w-24 sm:h-24 text-[#F5EFE2] group-hover:scale-110 group-hover:rotate-12 transition-transform duration-700" viewBox="0 0 100 100" fill="currentColor">
                                    <path d="M50 4 L55 43 L94 50 L55 57 L50 96 L45 57 L6 50 L45 43 Z" />
                                    <path d="M22 22 L46 46 L50 50 L46 54 L22 78 L46 50 Z" opacity="0.45" />
                                    <path d="M78 22 L54 46 L50 50 L54 54 L78 78 L54 50 Z" opacity="0.45" />
                                </svg>
                                <span class="font-display text-xs tracking-[0.3em] text-[#BC8133] mt-3 uppercase">THE STAR</span>
                            </div>

                            <h3 class="font-display text-xl sm:text-2xl text-[#F5EFE2] tracking-wide text-center">
                                Bahasa Simbolik Tarot
                            </h3>
                            <p class="text-xs sm:text-sm text-[#DCC99D]/80 mt-3 leading-relaxed text-center font-light">
                                Tarot merepresentasikan potensi makna yang tersimpan dalam sebuah simbol. Setiap karya film mahasiswa bukan objek pasif, melainkan kepingan arkana yang memancarkan tafsir berbeda bagi setiap mata yang memandangnya.
                            </p>
                        </div>

                        <div class="mt-6 pt-3 border-t border-[#BC8133]/25 text-center font-mono-code text-[10px] text-[#BC8133] tracking-[0.25em] uppercase">
                            • TITIK I : POTENSI GAGASAN •
                        </div>
                    </div>

                    <!-- PILLAR II (CENTER CROWN): IX · THE HERMIT (Ruang Kontemplasi Malam) -->
                    <div class="philosophy-card w-[82vw] max-w-[330px] sm:w-[340px] lg:w-auto lg:max-w-none shrink-0 snap-center js-tilt-card group relative rounded-2xl bg-gradient-to-b from-[#4A1922] via-[#2B131D] to-[#121629] border-2 border-[#DCC99D]/80 p-6 sm:p-8 flex flex-col justify-between shadow-[0_30px_75px_rgba(110,37,49,0.5)] transition-[border-color,box-shadow] duration-300">
                        <div class="absolute inset-2.5 border border-[#DCC99D]/25 rounded-xl pointer-events-none"></div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-mono-code text-[#DCC99D] border-b border-[#DCC99D]/30 pb-3">
                                <span>ARKANA IX</span>
                                <span>✦ LENTERA SUNYI</span>
                            </div>

                            <!-- Arched Lantern Illustration -->
                            <div class="my-5 sm:my-6 py-5 sm:py-6 rounded-t-full border border-[#DCC99D]/40 bg-[#140B10]/85 flex flex-col items-center justify-center relative overflow-hidden">
                                <div class="w-28 h-28 rounded-full bg-[#F5B041]/20 blur-xl absolute"></div>
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border border-[#BC8133] bg-gradient-to-b from-[#BC8133]/30 to-transparent flex items-center justify-center shadow-[0_0_35px_rgba(245,176,65,0.45)] group-hover:scale-110 transition-transform duration-700">
                                    <svg class="w-10 h-10 sm:w-12 sm:h-12 text-[#FFF3D1]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 1L14.8 9.2L23 12L14.8 14.8L12 23L9.2 14.8L1 12L9.2 9.2L12 1Z" />
                                    </svg>
                                </div>
                                <span class="font-display text-xs tracking-[0.3em] text-[#DCC99D] mt-3 uppercase">THE HERMIT</span>
                            </div>

                            <h3 class="font-display text-xl sm:text-2xl text-[#F5EFE2] tracking-wide text-center">
                                Galeri Cahaya Lilin
                            </h3>
                            <p class="text-xs sm:text-sm text-[#DCC99D]/85 mt-3 leading-relaxed text-center font-light">
                                Malam yang tenang diterangi cahaya lilin: tua tapi bersih, misterius tapi tidak menyeramkan—<strong class="text-[#F5EFE2]">seperti galeri yang lampunya menyala hanya pada karya</strong>, mengajak penonton berhenti sejenak untuk merenung.
                            </p>
                        </div>

                        <div class="mt-6 pt-3 border-t border-[#DCC99D]/25 text-center font-mono-code text-[10px] text-[#DCC99D] tracking-[0.25em] uppercase">
                            • TITIK II : PERJUMPAAN BATIN •
                        </div>
                    </div>

                    <!-- PILLAR III: 0 · THE FOOL & CONSTELLATION (Lompatan & Jaringan Rasi) -->
                    <div class="philosophy-card w-[82vw] max-w-[330px] sm:w-[340px] lg:w-auto lg:max-w-none shrink-0 snap-center js-tilt-card group relative rounded-2xl bg-gradient-to-b from-[#18294A] to-[#0D162B] border border-[#BC8133]/60 hover:border-[#DCC99D] p-6 sm:p-8 flex flex-col justify-between shadow-[0_25px_60px_rgba(0,0,0,0.85)] transition-[border-color,box-shadow] duration-300">
                        <div class="absolute inset-2.5 border border-[#DCC99D]/15 rounded-xl pointer-events-none"></div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-mono-code text-[#BC8133] border-b border-[#BC8133]/30 pb-3">
                                <span>ARKANA 0</span>
                                <span>✦ RASI BINTANG</span>
                            </div>

                            <!-- Arched Constellation Network Illustration -->
                            <div class="my-5 sm:my-6 py-5 sm:py-6 rounded-t-full border border-[#BC8133]/35 bg-[#0B1222]/80 flex flex-col items-center justify-center relative overflow-hidden">
                                <svg class="w-20 h-20 sm:w-24 sm:h-24 text-[#BC8133] group-hover:scale-110 transition-transform duration-700" viewBox="0 0 100 100" fill="none">
                                    <path d="M20 75 L42 32 L68 55 L82 20" stroke="currentColor" stroke-width="1.5" />
                                    <circle cx="20" cy="75" r="4" fill="#F5EFE2" />
                                    <circle cx="42" cy="32" r="5" fill="#BC8133" />
                                    <circle cx="68" cy="55" r="4" fill="#F5EFE2" />
                                    <circle cx="82" cy="20" r="5" fill="#DCC99D" />
                                </svg>
                                <span class="font-display text-xs tracking-[0.3em] text-[#BC8133] mt-3 uppercase">THE FOOL · RASI</span>
                            </div>

                            <h3 class="font-display text-xl sm:text-2xl text-[#F5EFE2] tracking-wide text-center">
                                Peta Rasi Interpretasi
                            </h3>
                            <p class="text-xs sm:text-sm text-[#DCC99D]/80 mt-3 leading-relaxed text-center font-light">
                                Rasi Bintang menghubungkan berbagai titik terpisah—kreator, karya, dan penonton—menjadi satu narasi utuh. Komposisi yang terbuka menjadi ruang lompatan keyakinan (*leap of faith*) menuju makna baru.
                            </p>
                        </div>

                        <div class="mt-6 pt-3 border-t border-[#BC8133]/25 text-center font-mono-code text-[10px] text-[#BC8133] tracking-[0.25em] uppercase">
                            • TITIK III : POLA KESADARAN •
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation & Interactive Shuffle Controls (< 1024px) -->
                <div class="lg:hidden mt-8 flex flex-col items-center gap-3 select-none">
                    <div class="flex items-center justify-between w-full max-w-[340px] px-1 text-xs font-mono-code text-[#DCC99D]">
                        <button type="button" onclick="shuffleMobileTarot(-1)"
                            class="px-3.5 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222]/90 hover:border-[#DCC99D] hover:text-[#FFF8E7] active:scale-95 transition-all flex items-center gap-1.5 cursor-pointer">
                            <span class="text-[#F5B041]">◄</span>
                            <span>Kocok Lalu</span>
                        </button>

                        <!-- 3 Roman Numeral Pills (Active Golden Glow) -->
                        <div id="mobileTarotPills" class="flex items-center gap-1.5">
                            <button type="button" onclick="jumpToMobileTarot(0)" class="mobile-tarot-pill active" data-pill-idx="0">
                                <span>XVII</span>
                            </button>
                            <span class="text-[#BC8133]/40 text-[10px]">•</span>
                            <button type="button" onclick="jumpToMobileTarot(1)" class="mobile-tarot-pill" data-pill-idx="1">
                                <span>IX</span>
                            </button>
                            <span class="text-[#BC8133]/40 text-[10px]">•</span>
                            <button type="button" onclick="jumpToMobileTarot(2)" class="mobile-tarot-pill" data-pill-idx="2">
                                <span>0</span>
                            </button>
                        </div>

                        <button type="button" onclick="shuffleMobileTarot(1)"
                            class="px-3.5 py-2 rounded-lg border border-[#BC8133]/40 bg-[#0B1222]/90 hover:border-[#DCC99D] hover:text-[#FFF8E7] active:scale-95 transition-all flex items-center gap-1.5 cursor-pointer">
                            <span>Lanjut</span>
                            <span class="text-[#F5B041]">►</span>
                        </button>
                    </div>

                    <!-- Micro Swipe Hint -->
                    <span class="text-[9.5px] font-mono-code text-[#BC8133]/70 uppercase tracking-[0.24em]">
                        ✦ Geser Jari atau Ketuk Kartu untuk Mengocok ✦
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

    <!-- =========================================================================
         BABAK II — THE NISKALA CELESTIAL DISC & REEL SLEEVE (MEJA KURATOR SEMI-3D)
         3D Square Gatefold Sleeves with Sliding Astrolabe Cinema Discs on a Curator's Table
    ========================================================================= -->
    <section id="katalog" class="py-28 sm:py-36 relative overflow-hidden">
        <!-- Ambient Candlelight Glow Behind Curator's Table -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[820px] h-[620px] rounded-full bg-[#6E2531]/15 blur-[150px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 sm:px-12 lg:px-16 relative z-10">

            <!-- Centered Celestial Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-14 js-niskala-reveal">
                <div class="inline-flex items-center gap-3 text-[#BC8133] text-xs font-mono-code uppercase tracking-[0.3em] mb-3">
                    <span>•───•</span>
                    <span>BABAK II · MEJA REKAMAN &amp; PIRINGAN SINEMA</span>
                    <span>•───•</span>
                </div>
                <h2 class="font-display font-normal text-4xl sm:text-6xl text-[#F5EFE2] tracking-[0.18em] uppercase">
                    ARKANA KARYA
                </h2>
                <p class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/80 mt-3">
                    Sentuh sampul persegi di atas meja kurator untuk mengintip piringan seluloid rasi, lalu ketuk untuk memutarnya di ruang proyeksi.
                </p>

                <!-- Filter Pills -->
                <div class="flex sm:flex-wrap items-center justify-start sm:justify-center overflow-x-auto sm:overflow-visible gap-2.5 sm:gap-3 mt-7 sm:mt-8 pb-2 sm:pb-0 -mx-6 px-6 sm:mx-0 sm:px-0 niskala-mobile-deck" id="categoryFilter">
                    <button onclick="filterCategory('all', this)"
                        class="niskala-filter-btn active shrink-0 px-4 sm:px-5 py-2 text-[11px] sm:text-xs font-mono-code uppercase tracking-[0.18em] cursor-pointer">
                        <span class="constellation-star-node mr-1.5 text-[#BC8133]">✦</span>
                        <span>Seluruh Rekaman ({{ $allFilms->count() }})</span>
                    </button>
                    @foreach($categories as $category)
                        <button onclick="filterCategory('{{ $category->slug }}', this)"
                            class="niskala-filter-btn shrink-0 px-4 sm:px-5 py-2 text-[11px] sm:text-xs font-mono-code uppercase tracking-[0.18em] cursor-pointer">
                            <span class="constellation-star-node mr-1.5 text-[#BC8133]/60">✦</span>
                            <span>{{ $category->name }} ({{ $category->films->count() }})</span>
                        </button>
                    @endforeach
                </div>
            </div>

            @php
                $romanNumerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                $constellationCodes = [
                    'RASI LYRA',
                    'RASI ORION',
                    'RASI CYGNUS',
                    'RASI CASSIOPEIA',
                    'RASI ANDROMEDA',
                    'RASI PERSEUS',
                    'RASI AQUILA',
                    'RASI VELA'
                ];
                $sleeveThemes = [
                    'sleeve-theme-burgundy',
                    'sleeve-theme-constellation',
                    'sleeve-theme-amber',
                ];
            @endphp

            <!-- Mobile Swipe Hint -->
            <div class="sm:hidden flex items-center justify-center gap-2 text-[10px] font-mono-code text-[#BC8133] mb-3 tracking-[0.22em] uppercase">
                <span>◄</span>
                <span>Geser Meja Rekaman · Ketuk Untuk Putar</span>
                <span>►</span>
            </div>

            <!-- 3D Perspective Curator's Tabletop Grid -->
            <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-3 overflow-x-auto sm:overflow-visible snap-x snap-mandatory gap-8 sm:gap-10 lg:gap-11 pt-4 pb-8 -mx-6 px-6 sm:mx-0 sm:px-0 relative z-10 niskala-mobile-deck js-niskala-reveal" id="filmGrid">
                @foreach($allFilms as $idx => $film)
                    @php
                        $roman = $romanNumerals[$idx % count($romanNumerals)];
                        $rasiName = $constellationCodes[$idx % count($constellationCodes)];
                        $sleeveTheme = $sleeveThemes[$idx % count($sleeveThemes)];
                    @endphp

                    <div class="film-item niskala-disc-scene w-[84vw] max-w-[360px] sm:w-auto sm:max-w-none shrink-0 snap-center group"
                        data-category="{{ $film->category->slug }}"
                        data-idx="{{ $idx }}"
                        onclick="openFilmModal({{ $idx }}, this)">

                        <!-- 3D Artifact Wrapper (Sleeve + Sliding Celestial Disc) -->
                        <div class="niskala-disc-artifact">

                            <!-- 1. THE SLIDING CELESTIAL CINEMA DISC (Peeks & Spins Out on Right) -->
                            <div class="niskala-celestial-disc">
                                <!-- SVG Astrolabe & 35mm Reel Markings on Disc -->
                                <svg class="absolute inset-0 w-full h-full text-[#DCC99D]/40 pointer-events-none" viewBox="0 0 200 200" fill="none">
                                    <circle cx="100" cy="100" r="82" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 6" />
                                    <circle cx="100" cy="100" r="64" stroke="#BC8133" stroke-width="0.7" opacity="0.65" />
                                    <line x1="100" y1="12" x2="100" y2="52" stroke="currentColor" stroke-width="1" />
                                    <line x1="100" y1="148" x2="100" y2="188" stroke="currentColor" stroke-width="1" />
                                    <line x1="12" y1="100" x2="52" y2="100" stroke="currentColor" stroke-width="1" />
                                    <line x1="148" y1="100" x2="188" y2="100" stroke="currentColor" stroke-width="1" />
                                    <circle cx="100" cy="30" r="4" fill="#BC8133" opacity="0.7" />
                                    <circle cx="170" cy="100" r="4" fill="#BC8133" opacity="0.7" />
                                    <circle cx="100" cy="170" r="4" fill="#BC8133" opacity="0.7" />
                                    <circle cx="30" cy="100" r="4" fill="#BC8133" opacity="0.7" />
                                </svg>

                                <!-- Center Disc Label with Miniature Poster & Spindle Hole -->
                                <div class="niskala-disc-center-label">
                                    @if($film->poster_url)
                                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-full object-cover opacity-85">
                                    @endif
                                    <div class="niskala-disc-spindle-hole"></div>
                                </div>
                            </div>

                            <!-- 2. THE FRONT 3D GATEFOLD SLEEVE (Portrait Cinema Slipcase) -->
                            <div class="niskala-disc-sleeve {{ $sleeveTheme }}">
                                <!-- Left 3D Box Spine -->
                                <div class="niskala-sleeve-spine"></div>
                                <!-- Right Pocket Thumb Cutout Notch -->
                                <div class="niskala-sleeve-thumb-notch"></div>

                                <!-- ZONA 1: Clean Cinematic Portrait Cover Photo Window (True 2:3 Movie Ratio) -->
                                <div class="niskala-sleeve-cover-window">
                                    @if($film->poster_url)
                                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-[#DCC99D]/40 p-4 text-center">
                                            <span class="text-3xl text-[#BC8133] mb-1">✦</span>
                                            <span class="text-[10px] font-mono-code uppercase tracking-widest">Visual Rekaman</span>
                                        </div>
                                    @endif

                                    <!-- Top Metadata Pills on Cover Corner -->
                                    <div class="absolute top-2.5 left-2.5 right-2.5 flex items-center justify-between gap-2 z-10">
                                        <span class="px-2.5 py-0.5 rounded-sm bg-[#6E2531]/95 text-[#FFF8E7] border border-[#DCC99D]/60 text-[9px] font-mono-code uppercase tracking-wider shadow-md">
                                            {{ $film->category->name }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-sm bg-[#080D1A]/90 border border-[#BC8133]/60 text-[9px] font-mono-code text-[#DCC99D]">
                                            {{ $film->duration_minutes }}m · {{ $film->age_rating }}
                                        </span>
                                    </div>

                                    @if($film->award_badges)
                                        <div class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 bg-[#080D1A]/90 border border-[#F5B041]/70 text-[8.5px] font-mono-code text-[#F5B041] uppercase tracking-wider z-10">
                                            ✦ {{ $film->award_badges }}
                                        </div>
                                    @endif

                                    <!-- Hover Play Seal Overlay -->
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-400 bg-[#080D1A]/60 backdrop-blur-[1.5px] z-20">
                                        <div class="px-4 py-1.5 rounded-full bg-[#6E2531] border border-[#FFF3D1] text-[#FFF3D1] flex items-center gap-2 text-[10px] font-mono-code uppercase tracking-[0.2em] shadow-[0_0_25px_rgba(188,129,51,0.85)] scale-90 group-hover:scale-100 transition-transform duration-400">
                                            <span>▶</span>
                                            <span>Putar Piringan</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- ZONA 2: Dedicated Royal Title Banner (100% Unclipped & Distinct Bottom Cap) -->
                                <div class="niskala-title-plaque">
                                    <h3 class="font-display font-bold text-lg sm:text-[19px] text-[#FFF8E7] group-hover:text-[#F5B041] transition-colors leading-snug tracking-wide pr-4">
                                        {{ $film->title }}
                                    </h3>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs font-serif-editorial italic text-[#F5B041]">
                                        <span>✦ Karya {{ $film->director_name }}</span>
                                        <span class="font-mono-code not-italic text-[9.5px] text-[#DCC99D]/75">· Angkatan {{ $film->batch_year }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- 3. TRUE 3D PERSPECTIVE TABLETOP DECK UNDERNEATH EACH RECORD -->
                        <div class="niskala-3d-table-deck">
                            <!-- Angled 3D Top Surface Plane (RotateX 58deg) with Contact Shadow -->
                            <div class="niskala-3d-table-surface">
                                <div class="niskala-disc-table-shadow"></div>
                            </div>
                            <!-- Thick 24px 3D Front Wood & Brass Ledge with Riveted Nameplate -->
                            <div class="niskala-3d-table-edge">
                                <span class="niskala-table-brass-plate">
                                    REKAMAN {{ $roman }} · {{ $rasiName }}
                                </span>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         BABAK III — THE NISKALA GRIMOIRE 3D BOOK SHELF & VINTAGE PAGE-FLIP READER
         Each Article is a 3D Leather/Foil Hardcover Book that Opens into a 3D Flipping Old-Book
    ========================================================================= -->
    <section id="artikel" class="relative py-28 sm:py-36 px-6 sm:px-12 lg:px-20 overflow-hidden bg-gradient-to-b from-[#0B1222] via-[#121D35] to-[#080D1A] border-t border-[#BC8133]/30">

        <!-- Warm Candlelight Glow Behind the Library Shelf -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] h-[780px] rounded-full bg-[#BC8133]/12 blur-[150px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10 js-niskala-reveal">

            @php
                $articleCategories = $articles->pluck('category')->unique()->filter()->values();
                $chronicleRomans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII', 'XIII', 'XIV', 'XV'];
                $bookThemes = ['book-theme-burgundy', 'book-theme-constellation', 'book-theme-amber'];
            @endphp

            <!-- Section Header & Category Filter -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-16 gap-8">
                <div>
                    <div class="inline-flex items-center gap-3 text-[#BC8133] text-xs font-mono-code uppercase tracking-[0.3em] mb-3">
                        <span>✦</span>
                        <span>BABAK III · PUSTAKA GRIMOIRE &amp; MANUSKRIP</span>
                        <span>✦</span>
                    </div>
                    <h2 class="font-display font-normal text-4xl sm:text-6xl text-[#F5EFE2] tracking-[0.16em] uppercase">
                        KOLEKSI BUKU NASKAH
                    </h2>
                    <p class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/80 mt-2 max-w-2xl">
                        Sentuh punggung atau sampul buku untuk mengintip lembarannya, lalu klik untuk membuka sampul dan membalik halaman kertas tua satu per satu.
                    </p>
                </div>

                <!-- Dynamic Article Category Filter Pills -->
                <div class="flex sm:flex-wrap overflow-x-auto sm:overflow-visible gap-2.5 pb-2 sm:pb-0 -mx-6 px-6 sm:mx-0 sm:px-0 niskala-mobile-deck" id="articleCategoryFilter">
                    <button type="button" onclick="filterChronicleCategory('all', this)"
                        class="niskala-filter-btn active shrink-0 px-4 py-2 text-[11px] sm:text-xs font-mono-code uppercase tracking-[0.18em] cursor-pointer">
                        <span class="constellation-star-node mr-1.5 text-[#BC8133]">✦</span>
                        <span>Seluruh Jilid ({{ $articles->count() }})</span>
                    </button>
                    @foreach($articleCategories as $catName)
                        <button type="button" onclick="filterChronicleCategory('{{ $catName }}', this)"
                            class="niskala-filter-btn shrink-0 px-4 py-2 text-[11px] sm:text-xs font-mono-code uppercase tracking-[0.18em] cursor-pointer">
                            <span class="constellation-star-node mr-1.5 text-[#BC8133]/60">✦</span>
                            <span>{{ $catName }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            @if($articles->count() > 0)
                <!-- =============================================================
                     STAGE 1: THE 3D HARDCOVER GRIMOIRE BOOK COLLECTION SHELF
                ============================================================= -->
                <div id="grimoireShelfStage">
                    <!-- Mobile Swipe Hint for 3D Grimoire Shelf -->
                    <div class="sm:hidden flex items-center justify-center gap-2 text-[10px] font-mono-code text-[#BC8133] mb-3 tracking-[0.22em] uppercase">
                        <span>◄</span>
                        <span>Geser Rak Buku · Ketuk Untuk Membuka</span>
                        <span>►</span>
                    </div>

                    <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 overflow-x-auto sm:overflow-visible snap-x snap-mandatory gap-7 sm:gap-10 lg:gap-9 pt-4 pb-10 sm:pb-12 -mx-6 px-8 sm:mx-0 sm:px-0 niskala-mobile-deck" id="grimoireBookGrid">
                        @foreach($articles as $idx => $article)
                            @php
                                $roman = $chronicleRomans[$idx % count($chronicleRomans)];
                                $themeClass = $bookThemes[$idx % count($bookThemes)];
                                $pubDate = $article->published_at ? $article->published_at->translatedFormat('d M Y') : '2026';
                                $staggerBook = ($idx % 2 === 1) ? 'lg:translate-y-6' : '';
                            @endphp

                            <div class="grimoire-book-item niskala-book-scene w-[72vw] max-w-[260px] sm:w-auto sm:max-w-none shrink-0 snap-center {{ $staggerBook }}"
                                data-idx="{{ $idx }}"
                                data-category="{{ $article->category }}"
                                onclick="openVintageBookReader({{ $idx }}, this)">

                                <div class="niskala-3d-book group">
                                    <!-- 1. Left 3D Leather Spine -->
                                    <div class="niskala-book-spine flex flex-col items-center justify-between py-6">
                                        <span class="w-full h-[1px] bg-[#BC8133]/60"></span>
                                        <span class="text-[8px] font-mono-code text-[#DCC99D] tracking-widest rotate-90 whitespace-nowrap">
                                            VOL. {{ $roman }} · NISKALA
                                        </span>
                                        <span class="w-full h-[1px] bg-[#BC8133]/60"></span>
                                    </div>

                                    <!-- 2. Inner Aged Paper Block (Revealed when cover swings ajar on hover) -->
                                    <div class="niskala-book-pages-block">
                                        <div class="w-4/5 text-right pr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                            <span class="font-mono-code text-[9px] text-[#6E2531] uppercase tracking-widest block font-bold">
                                                ✦ Klik Untuk Membuka
                                            </span>
                                            <p class="font-serif-editorial italic text-[11px] text-[#26151A]/85 line-clamp-4 mt-1">
                                                "{{ $article->excerpt }}"
                                            </p>
                                        </div>
                                    </div>

                                    <!-- 3. Front Gold-Foil Embossed Hardcover -->
                                    <div class="niskala-book-cover {{ $themeClass }} p-6 pl-8 flex flex-col justify-between text-[#F5EFE2]">
                                        <!-- Top Volume & Category -->
                                        <div>
                                            <div class="flex items-center justify-between text-[9px] font-mono-code text-[#BC8133] tracking-[0.22em] uppercase border-b border-[#BC8133]/35 pb-2">
                                                <span>VOLUME {{ $roman }}</span>
                                                <span>✦</span>
                                            </div>
                                            <span class="inline-block mt-2.5 px-2 py-0.5 text-[8px] font-mono-code uppercase tracking-widest bg-[#0B1222]/60 text-[#DCC99D] border border-[#BC8133]/40">
                                                {{ $article->category }}
                                            </span>
                                        </div>

                                        <!-- Center Oval/Arch Medallion Artwork on Book Cover -->
                                        <div class="my-auto py-3 flex flex-col items-center text-center">
                                            <div class="w-24 h-28 rounded-t-full overflow-hidden border-2 border-[#BC8133] p-0.5 bg-[#0B1222] shadow-inner mb-3">
                                                @if($article->thumbnail_url)
                                                     <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                                        class="w-full h-full object-cover rounded-t-full sepia-[0.25]">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-[#BC8133] text-2xl">✦</div>
                                                @endif
                                            </div>

                                            <h3 class="font-display font-bold text-sm sm:text-base text-[#F5EFE2] leading-snug line-clamp-3 tracking-wide px-1">
                                                {{ $article->title }}
                                            </h3>
                                        </div>

                                        <!-- Bottom Author & Open Prompt -->
                                        <div class="border-t border-[#BC8133]/35 pt-2.5 flex items-center justify-between text-[9px] font-mono-code text-[#DCC99D]/80">
                                            <span class="truncate max-w-[120px]">{{ $article->author_name }}</span>
                                            <span class="text-[#BC8133] uppercase tracking-wider">Buka Buku →</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    <!-- Wooden / Brass Library Shelf Line Under Books -->
                    <div class="h-3 w-full bg-gradient-to-r from-transparent via-[#BC8133]/45 to-transparent border-t border-[#DCC99D]/40 shadow-[0_15px_35px_rgba(0,0,0,0.95)]"></div>
                </div>
            @else
                <div class="niskala-double-frame p-12 text-center font-mono-code text-[#DCC99D]/60">
                    Koleksi buku naskah sedang disiapkan oleh dewan kurator.
                </div>
            @endif

        </div>
    </section>

    <!-- =========================================================================
         BABAK IV — 100% CARDLESS LIVING CONSTELLATION SPACE & 2-SECOND DEEP ZOOM
         Draggable / Parallax Star-Field + 3 Literal Star Points with Floating Text
    ========================================================================= -->
    <section id="jadwal" class="py-24 sm:py-32 relative overflow-hidden border-t border-[#BC8133]/20 bg-[radial-gradient(ellipse_at_50%_45%,#101D38_0%,#070C18_58%,#03060E_100%)]">

        @php
            $scheduleRoman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
            $scheduleRasiNames = ['RASI LYRA', 'RASI ORION', 'RASI CYGNUS', 'RASI CASSIOPEIA', 'RASI ANDROMEDA', 'RASI AQUILA'];
            $agendaDetails = [
                [
                    'badge' => 'HARI PERTAMA · SEREMONI PEMBUKAAN',
                    'rasi_myth' => 'RASI LYRA · KECAPI LANGIT',
                    'short_desc' => 'Seremoni pembukaan perhelatan KREMA 2026, sambutan kurator, & bincang panggung utama.',
                    'desc' => 'Seremoni pembukaan perhelatan KREMA 2026 di ISI Yogyakarta yang diawali dengan registrasi paspor pengunjung, sambutan dewan kurator, sesi pembuka panggung utama, serta forum bincang terbuka bersama para kreator muda lintas jurusan.',
                    'Rundown' => [
                        ['time' => '13:00 – 13:30 WIB', 'title' => 'Registrasi Paspor & Seremoni Pembukaan', 'note' => 'Penyambutan delegasi, pengesahan Paspor Niskala di gerbang utama, dan sambutan kuratorial.'],
                        ['time' => '13:30 – 14:05 WIB', 'title' => 'Panggung Utama Sesi Pembuka', 'note' => 'Rangkaian pembukaan panggung KREMA 2026 dan perkenalan kurasi tahun ini.'],
                        ['time' => '14:05 – 14:30 WIB', 'title' => 'Bincang Panggung & QnA Terbuka', 'note' => 'Dialog interaktif antara audiens, kurator, dan perwakilan kreator mahasiswa.'],
                    ],
                ],
                [
                    'badge' => 'HARI KEDUA · SOROTAN LINTAS MEDIUM',
                    'rasi_myth' => 'RASI ORION · SANG PEMBURU',
                    'short_desc' => 'Eksplorasi karya lintas medium, gelar arsip proses kreatif, & forum diskusi komunitas.',
                    'desc' => 'Hari kedua didedikasikan bagi eksplorasi gagasan lintas disiplin seni—mempertemukan eksperimen visual, arsip sketsa proses kreatif mahasiswa, serta ruang temu gagasan antarkomunitas seni di Yogyakarta.',
                    'Rundown' => [
                        ['time' => '15:30 – 16:00 WIB', 'title' => 'Gelar Arsip & Tur Ruang Pamer', 'note' => 'Menelusuri catatan produksi, sketsa konsep, dan artefak balik layar karya mahasiswa.'],
                        ['time' => '16:00 – 16:35 WIB', 'title' => 'Sesi Sorotan Lintas Medium', 'note' => 'Presentasi panggung kolaborasi lintas fakultas dan eksplorasi medium baru.'],
                        ['time' => '16:35 – 17:00 WIB', 'title' => 'Forum Bedah Proses & Jejaring', 'note' => 'Diskusi terbuka mengenai metode berkarya mandiri dan kolaborasi antarkampus.'],
                    ],
                ],
                [
                    'badge' => 'HARI KETIGA · MALAM PUNCAK & LAYAR TANCAP',
                    'rasi_myth' => 'RASI CYGNUS · GARUDA KOSMIK',
                    'short_desc' => 'Malam puncak perayaan di panggung terbuka ISI Yogyakarta, apresiasi, & penutupan.',
                    'desc' => 'Puncak perayaan KREMA 2026 di bawah langit terbuka ISI Yogyakarta. Menghadirkan suasana hangat layar tancap malam, pertunjukan pengantar senja, penganugerahan apresiasi kuratorial, serta seremoni penutupan.',
                    'Rundown' => [
                        ['time' => '19:00 – 19:35 WIB', 'title' => 'Panggung Senja & Pembuka Malam', 'note' => 'Penampilan pembuka suasana malam di pelataran panggung terbuka ISI Yogyakarta.'],
                        ['time' => '19:35 – 20:30 WIB', 'title' => 'Layar Tancap Panggung Terbuka', 'note' => 'Sesi utama malam puncak bersama seluruh pemegang Paspor Niskala.'],
                        ['time' => '20:30 – 21:00 WIB', 'title' => 'Malam Apresiasi & Penutupan Festival', 'note' => 'Penganugerahan apresiasi karya terpilih dan penutupan resmi rasi KREMA 2026.'],
                    ],
                ],
            ];

            $constellationPayload = $schedules->values()->map(function ($sched, $idx) use ($scheduleRoman, $scheduleRasiNames, $agendaDetails) {
                $cDate = \Carbon\Carbon::parse($sched->screening_date);
                $meta = $agendaDetails[$idx % count($agendaDetails)];
                $tRange = $sched->end_time
                    ? ($sched->start_time . ' – ' . $sched->end_time . ' WIB')
                    : ($sched->start_time . ' WIB');

                return [
                    'idx' => $idx,
                    'pointLabel' => 'TITIK BINTANG 0' . ($idx + 1),
                    'roman' => $scheduleRoman[$idx % count($scheduleRoman)],
                    'rasi' => $scheduleRasiNames[$idx % count($scheduleRasiNames)],
                    'rasiMyth' => $meta['rasi_myth'],
                    'dateFull' => $cDate->translatedFormat('d F Y'),
                    'dayName' => $cDate->translatedFormat('l'),
                    'timeRange' => $tRange,
                    'title' => $sched->session_type,
                    'hall' => $sched->hall_location,
                    'badge' => $meta['badge'],
                    'shortDesc' => $meta['short_desc'],
                    'fullDesc' => $meta['desc'],
                    'rundown' => $meta['Rundown'],
                    'code' => 'KREMA-H0' . ($idx + 1),
                ];
            });
        @endphp

        <!-- Floating Section Header -->
        <div class="max-w-4xl mx-auto px-6 text-center relative z-20 mb-8 js-niskala-reveal pointer-events-none">
            <div class="inline-flex items-center gap-3 text-[#BC8133] text-xs font-mono-code uppercase tracking-[0.3em] mb-3">
                <span>✦</span>
                <span>BABAK IV · PETA KONSTELASI WAKTU</span>
                <span>✦</span>
            </div>
            <h2 class="font-display font-normal text-4xl sm:text-6xl text-[#F5EFE2] tracking-[0.18em] uppercase">
                RASI PENAYANGAN
            </h2>
            <p class="font-serif-editorial italic text-base sm:text-lg text-[#DCC99D]/80 mt-2 max-w-2xl mx-auto">
                Geser langit malam untuk menjelajah rasi Niskala, lalu klik titik bintang untuk menyelami rangkaian acara di dalamnya.
            </p>
        </div>

        <!-- =====================================================================
             INTERACTIVE DRAGGABLE & PARALLAX SPACE VIEWPORT (100% CARDLESS)
        ===================================================================== -->
        <div id="constellationMapStage" class="niskala-space-viewport max-w-7xl mx-auto px-4 sm:px-12 py-6 relative">

            <!-- LAYER 1: DEEP BACKGROUND CONSTELLATION CLUSTERS & STARDUST (0.35x Parallax) -->
            <div id="skyBgLayer" class="absolute inset-[-120px] pointer-events-none z-0">
                <svg class="w-full h-full" viewBox="0 0 1400 800" fill="none" preserveAspectRatio="xMidYMid slice">
                    <!-- Faint Celestial Declination Orbit Rings -->
                    <circle cx="700" cy="400" r="340" stroke="rgba(188,129,51,0.12)" stroke-width="0.8" stroke-dasharray="4 8" />
                    <circle cx="700" cy="400" r="520" stroke="rgba(188,129,51,0.09)" stroke-width="0.7" />
                    <path d="M 50 180 Q 700 -40 1350 180" stroke="rgba(188,129,51,0.12)" stroke-width="0.7" stroke-dasharray="3 7" />
                    <path d="M 50 640 Q 700 840 1350 640" stroke="rgba(188,129,51,0.12)" stroke-width="0.7" stroke-dasharray="3 7" />

                    <!-- Ambient Constellation Cluster Top-Left (Cassiopeia) -->
                    <g opacity="0.42">
                        <polyline points="90,110 145,155 205,125 265,175 330,130" stroke="#BC8133" stroke-width="0.8" stroke-dasharray="2 4" />
                        <circle cx="90" cy="110" r="2.2" fill="#FFF8E7" />
                        <circle cx="145" cy="155" r="2.8" fill="#F5B041" />
                        <circle cx="205" cy="125" r="2.2" fill="#FFF8E7" />
                        <circle cx="265" cy="175" r="3" fill="#FFF8E7" />
                        <circle cx="330" cy="130" r="2" fill="#DCC99D" />
                        <text x="145" y="192" fill="#BC8133" font-family="monospace" font-size="8" letter-spacing="0.25em" opacity="0.65">✦ CASSIOPEIA</text>
                    </g>

                    <!-- Ambient Constellation Cluster Top-Right (Pleiades / Kartika) -->
                    <g opacity="0.42">
                        <polyline points="1040,95 1105,75 1165,105 1225,70 1265,125 1195,150 1165,105" stroke="#BC8133" stroke-width="0.8" />
                        <circle cx="1040" cy="95" r="2" fill="#DCC99D" />
                        <circle cx="1105" cy="75" r="3" fill="#FFF8E7" />
                        <circle cx="1165" cy="105" r="2.5" fill="#F5B041" />
                        <circle cx="1225" cy="70" r="2.2" fill="#FFF8E7" />
                        <circle cx="1265" cy="125" r="2.8" fill="#FFF8E7" />
                        <circle cx="1195" cy="150" r="2" fill="#DCC99D" />
                        <text x="1110" y="178" fill="#BC8133" font-family="monospace" font-size="8" letter-spacing="0.25em" opacity="0.65">✦ RASI KARTIKA</text>
                    </g>

                    <!-- Ambient Constellation Cluster Bottom-Left (Vela) -->
                    <g opacity="0.38">
                        <polyline points="110,590 175,540 250,575 295,640 190,665 110,590" stroke="#BC8133" stroke-width="0.75" stroke-dasharray="3 4" />
                        <circle cx="110" cy="590" r="2.5" fill="#FFF8E7" />
                        <circle cx="175" cy="540" r="2.2" fill="#F5B041" />
                        <circle cx="250" cy="575" r="2.8" fill="#FFF8E7" />
                        <circle cx="295" cy="640" r="2" fill="#DCC99D" />
                        <circle cx="190" cy="665" r="2.4" fill="#FFF8E7" />
                        <text x="145" y="692" fill="#BC8133" font-family="monospace" font-size="8" letter-spacing="0.25em" opacity="0.65">✦ RASI VELA</text>
                    </g>

                    <!-- Ambient Constellation Cluster Bottom-Right (Aquila) -->
                    <g opacity="0.4">
                        <polyline points="1030,610 1110,555 1195,585 1275,535 1215,650 1110,555" stroke="#BC8133" stroke-width="0.8" />
                        <circle cx="1030" cy="610" r="2.2" fill="#DCC99D" />
                        <circle cx="1110" cy="555" r="3.2" fill="#FFF8E7" />
                        <circle cx="1195" cy="585" r="2.4" fill="#F5B041" />
                        <circle cx="1275" cy="535" r="2.5" fill="#FFF8E7" />
                        <circle cx="1215" cy="650" r="2.2" fill="#DCC99D" />
                        <text x="1115" y="680" fill="#BC8133" font-family="monospace" font-size="8" letter-spacing="0.25em" opacity="0.65">✦ RASI AQUILA</text>
                    </g>

                    <!-- Scattered Background Stars -->
                    <g fill="#FFF8E7" opacity="0.55">
                        <circle cx="420" cy="95" r="1.3" /><circle cx="580" cy="65" r="1.8" /><circle cx="840" cy="110" r="1.4" />
                        <circle cx="350" cy="290" r="1.5" /><circle cx="670" cy="230" r="1.2" /><circle cx="960" cy="260" r="1.7" />
                        <circle cx="150" cy="390" r="1.6" /><circle cx="510" cy="420" r="1.3" /><circle cx="880" cy="460" r="1.5" />
                        <circle cx="1250" cy="370" r="1.8" /><circle cx="460" cy="670" r="1.4" /><circle cx="770" cy="690" r="1.6" />
                    </g>
                </svg>
            </div>

            <!-- LAYER 2 & 3: PANNABLE FOREGROUND CONSTELLATION PATH & 3 LITERAL STAR NODES -->
            <div id="skyPanLayer" class="niskala-space-pan-layer relative z-10 py-6 sm:py-10">

                <!-- Golden Constellation Line Connecting the 3 Star Points -->
                <svg class="hidden md:block absolute inset-0 w-full h-full pointer-events-none z-0" viewBox="0 0 1000 540" fill="none" preserveAspectRatio="none">
                    <!-- Faint guide line -->
                    <path d="M 160 85 C 450 115, 490 250, 620 270 C 480 330, 340 430, 210 465"
                        stroke="rgba(245, 176, 65, 0.24)" stroke-width="1.4" stroke-dasharray="4 7" />
                    <!-- Scroll-scrubbed glowing constellation line -->
                    <path id="constellationSvgPath"
                        d="M 160 85 C 450 115, 490 250, 620 270 C 480 330, 340 430, 210 465"
                        stroke="#F5B041" stroke-width="2" />
                    <!-- Secondary branching constellation twigs -->
                    <line x1="160" y1="85" x2="75" y2="42" stroke="rgba(188,129,51,0.3)" stroke-width="0.9" stroke-dasharray="2 4" />
                    <circle cx="75" cy="42" r="2.5" fill="#DCC99D" opacity="0.6" />
                    <line x1="620" y1="270" x2="735" y2="225" stroke="rgba(188,129,51,0.3)" stroke-width="0.9" stroke-dasharray="2 4" />
                    <circle cx="735" cy="225" r="2.5" fill="#DCC99D" opacity="0.6" />
                    <line x1="210" y1="465" x2="115" y2="510" stroke="rgba(188,129,51,0.3)" stroke-width="0.9" stroke-dasharray="2 4" />
                    <circle cx="115" cy="510" r="2.5" fill="#DCC99D" opacity="0.6" />
                </svg>

                <!-- 3 LITERAL STAR POINTS + PURE FLOATING TEXT (ZERO CARDS, ZERO BORDERS) -->
                <div id="scheduleTicketStack" class="space-y-16 md:space-y-20 relative z-10 max-w-5xl mx-auto">
                    @forelse($schedules as $idx => $sched)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($sched->screening_date);
                            $formattedDate = $carbonDate->translatedFormat('d F Y');
                            $rasiLabel = $scheduleRasiNames[$idx % count($scheduleRasiNames)];
                            $timeRange = $sched->end_time
                                ? ($sched->start_time . ' – ' . $sched->end_time . ' WIB')
                                : ($sched->start_time . ' WIB');

                            $agendaMeta = $agendaDetails[$idx % count($agendaDetails)];
                            $posClass = match($idx % 3) {
                                0 => 'md:ml-[10%]',
                                1 => 'md:ml-[52%]',
                                default => 'md:ml-[15%]',
                            };
                        @endphp

                        <div onclick="if(!window.__niskalaSpaceDragged) openConstellationDetail({{ $idx }}, this)"
                            class="schedule-ticket-item niskala-star-node-group max-w-lg {{ $posClass }} group js-niskala-reveal"
                            data-date="{{ $sched->screening_date }}">

                            <!-- 1. LITERAL GLOWING STAR NODE WITH DIFFRACTION SPIKES -->
                            <div class="niskala-literal-star-point js-star-beacon-anchor">
                                <svg class="w-9 h-9 text-[#FFF8E7] relative z-10 group-hover:scale-125 transition-transform duration-500" viewBox="0 0 40 40" fill="none">
                                    <!-- 4-Point Starburst Diffraction Rays -->
                                    <path d="M20 0 L22.2 17.8 L40 20 L22.2 22.2 L20 40 L17.8 22.2 L0 20 L17.8 17.8 Z" fill="#FFFDF9" />
                                    <!-- Diagonal Secondary Rays -->
                                    <path d="M8 8 L18.5 18.5 L32 8 L21.5 18.5 L32 32 L21.5 21.5 L8 32 L18.5 21.5 Z" fill="#F5B041" opacity="0.85" />
                                    <circle cx="20" cy="20" r="4.2" fill="#FFFFFF" />
                                </svg>
                            </div>

                            <!-- 2. PURE FLOATING TEXT BESIDE THE STAR (NO CARD, NO BOX, NO BORDER) -->
                            <div class="niskala-floating-star-label flex-1 min-w-0">
                                <!-- Floating Coordinate, Date & Time -->
                                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[10.5px] font-mono-code tracking-[0.2em] uppercase">
                                    <span class="text-[#F5B041] font-bold">{{ $rasiLabel }}</span>
                                    <span class="text-[#BC8133]">•</span>
                                    <span class="text-[#FFF8E7]">{{ $formattedDate }}</span>
                                    <span class="text-[#BC8133]">•</span>
                                    <span class="text-[#F5B041]">{{ $timeRange }}</span>
                                </div>

                                <!-- Floating Event Title -->
                                <h3 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] group-hover:text-[#FFD166] transition-colors tracking-wide leading-snug mt-1">
                                    {{ $sched->session_type }}
                                </h3>

                                <!-- Floating Location & Short Description -->
                                <p class="text-xs font-mono-code text-[#DCC99D]/90 mt-1 flex items-center gap-1.5">
                                    <span class="text-[#F5B041]">📍</span>
                                    <span>{{ $sched->hall_location }}</span>
                                </p>
                                <p class="font-serif-editorial italic text-xs sm:text-sm text-[#DCC99D]/75 line-clamp-1 mt-1">
                                    {{ $agendaMeta['short_desc'] }}
                                </p>

                                <!-- Subtle Floating Prompt -->
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-mono-code text-[#F5B041]/85 group-hover:text-[#FFF8E7] uppercase tracking-[0.22em] mt-2 transition-colors">
                                    <span>✦ Selami Konstelasi</span>
                                    <span class="group-hover:translate-x-1.5 transition-transform">→</span>
                                </span>
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-12 text-[#DCC99D]/60 font-mono-code">
                            Koordinat jadwal acara sedang disusun oleh dewan kurator.
                        </div>
                    @endforelse
                </div>

            </div>

            <!-- Subtle Bottom Floating Space Pan Hint -->
            <div class="mt-8 text-center pointer-events-none relative z-20">
                <span class="text-[10px] font-mono-code text-[#DCC99D]/55 uppercase tracking-[0.26em]">
                    ✥ Geser langit untuk menjelajah · Klik bintang untuk masuk ke dalam rasi ✥
                </span>
            </div>

        </div>
    </section>

    <!-- =========================================================================
         BABAK V — ARTEFAK IDENTITAS (GENERATOR ID PASS 4:3 NISKALA)
    ========================================================================= -->
    <section id="daftar-pass" class="py-28 sm:py-36 relative overflow-hidden">
        <!-- Rotating Celestial Ring Behind Pass Section -->
        <div class="absolute right-[-150px] top-1/2 -translate-y-1/2 w-[600px] h-[600px] pointer-events-none opacity-15">
            <svg class="w-full h-full text-[#BC8133] orbit-ccw" viewBox="0 0 500 500" fill="none">
                <circle cx="250" cy="250" r="230" stroke="currentColor" stroke-width="1" stroke-dasharray="6 6" />
                <circle cx="250" cy="250" r="180" stroke="currentColor" stroke-width="0.8" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 sm:px-12 relative z-10 js-niskala-reveal">

            <div class="text-center max-w-2xl mx-auto mb-16">
                <div class="inline-flex items-center gap-3 text-[#BC8133] text-xs font-mono-code uppercase tracking-[0.3em] mb-3">
                    <span>•───</span>
                    <span>BABAK V · ARTEFAK KEHADIRAN</span>
                    <span>───•</span>
                </div>
                <h2 class="font-display font-normal text-4xl sm:text-6xl text-[#F5EFE2] tracking-[0.18em] uppercase">
                    TEMPA PASS NISKALA
                </h2>
                <p class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/80 mt-3">
                    Cetak kartu identitas kolektibel rasio 4:3 berbingkai rasi bintang Niskala sebagai tanda masuk resmi ruang pemutaran.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">

                <!-- =============================================================
                     LEFT COLUMN: LOH BATU / PRASASTI EPOCH KUNO NISKALA (SPACIOUS)
                ============================================================= -->
                <div id="stoneMonolithContainer" class="lg:col-span-6 niskala-stone-monolith p-8 sm:p-11 relative">

                    <!-- Golden Spark Particles Layer (Emitted at Active Character Tip) -->
                    <div id="niskalaStylusSparks" class="niskala-stylus-sparks-layer" aria-hidden="true"></div>

                    <!-- OPSI 1: PANGOT / STYLUS PAHATAN EMAS KUNO (Per-Character Caret Tracker) -->
                    <div id="niskalaEngravingStylus" class="niskala-engraving-stylus" aria-hidden="true">
                        <!-- Molten Gold Contact Ember at Exact Nib Tip (6, 76) -->
                        <div id="niskalaStylusEmber" class="niskala-stylus-ember"></div>

                        <!-- Pivoting Stylus Body (Rotates around Nib Tip 6px, 76px on Keystroke) -->
                        <div id="niskalaStylusPivot" class="niskala-stylus-pivot">
                            <svg class="w-full h-full overflow-visible" viewBox="0 0 64 82" fill="none">
                                <defs>
                                    <linearGradient id="niskalaNibGold" x1="0" y1="0" x2="0" y2="-16" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FFFDF9" />
                                        <stop offset="35%" stop-color="#FFE082" />
                                        <stop offset="100%" stop-color="#C88A2E" />
                                    </linearGradient>
                                    <linearGradient id="niskalaBrassShaft" x1="-5" y1="-40" x2="5" y2="-40" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#7A4E16" />
                                        <stop offset="35%" stop-color="#F5C76B" />
                                        <stop offset="60%" stop-color="#FFF3D1" />
                                        <stop offset="100%" stop-color="#8C5819" />
                                    </linearGradient>
                                    <linearGradient id="niskalaVelvetGrip" x1="-4" y1="-30" x2="4" y2="-30" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#380E16" />
                                        <stop offset="45%" stop-color="#7D2938" />
                                        <stop offset="100%" stop-color="#2B0A10" />
                                    </linearGradient>
                                </defs>

                                <!-- Tilted at 36deg Calligraphy Angle from Nib Contact Point (6, 76) -->
                                <g transform="translate(6, 76) rotate(36)">
                                    <!-- 1. Chiseled White-Gold Nib Point (0,0 -> -15) -->
                                    <path d="M 0 0 L -3.4 -11.5 L -1.8 -15.5 L 1.8 -15.5 L 3.4 -11.5 Z"
                                        fill="url(#niskalaNibGold)" stroke="#FFF8E7" stroke-width="0.55" />
                                    <!-- Center Chisel Slit & Breather Hole -->
                                    <line x1="0" y1="-0.5" x2="0" y2="-9.2" stroke="#5A380C" stroke-width="0.65" />
                                    <circle cx="0" cy="-9.5" r="1.1" fill="#3A1D08" stroke="#FFF3D1" stroke-width="0.4" />

                                    <!-- 2. Ornate Brass Ferrule Guard (-15.5 -> -21) -->
                                    <path d="M -4.4 -15.5 L 4.4 -15.5 L 3.6 -21 L -3.6 -21 Z"
                                        fill="url(#niskalaBrassShaft)" stroke="#FFF3D1" stroke-width="0.5" />
                                    <line x1="-4.2" y1="-17.5" x2="4.2" y2="-17.5" stroke="#5A380C" stroke-width="0.6" />

                                    <!-- 3. Royal Burgundy Velvet Grip with Gold Wire Filigree (-21 -> -44) -->
                                    <path d="M -3.5 -21 L 3.5 -21 L 3.8 -44 L -3.8 -44 Z"
                                        fill="url(#niskalaVelvetGrip)" stroke="#D49B4B" stroke-width="0.6" />
                                    <!-- Criss-cross Gold Filigree Wrapping -->
                                    <path d="M -3.5 -25 L 3.6 -29 M -3.6 -31 L 3.7 -35 M -3.7 -37 L 3.8 -41"
                                        stroke="#F5B041" stroke-width="0.55" opacity="0.8" />
                                    <path d="M 3.5 -25 L -3.6 -29 M 3.6 -31 L -3.7 -35 M 3.7 -37 L -3.8 -41"
                                        stroke="#DCC99D" stroke-width="0.45" opacity="0.65" />
                                    <!-- Center Gold Band Ring -->
                                    <rect x="-4" y="-33.5" width="8" height="2.2" rx="0.8" fill="url(#niskalaBrassShaft)" stroke="#FFF3D1" stroke-width="0.35" />

                                    <!-- 4. Fluted Ancient Brass Upper Shaft (-44 -> -61) -->
                                    <path d="M -3.8 -44 L 3.8 -44 L 2.5 -61 L -2.5 -61 Z"
                                        fill="url(#niskalaBrassShaft)" stroke="#DCC99D" stroke-width="0.5" />
                                    <line x1="-1.2" y1="-44.5" x2="-0.8" y2="-60.5" stroke="#5A380C" stroke-width="0.45" opacity="0.7" />
                                    <line x1="1.2" y1="-44.5" x2="0.8" y2="-60.5" stroke="#FFF8E7" stroke-width="0.45" opacity="0.75" />

                                    <!-- 5. Astrolabe Star Finial Crown (-61 -> -74) -->
                                    <circle cx="0" cy="-66.5" r="5.2" fill="#0B1222" stroke="#F5B041" stroke-width="1" />
                                    <circle cx="0" cy="-66.5" r="3.6" stroke="#FFF3D1" stroke-width="0.45" stroke-dasharray="1.2 1.2" />
                                    <!-- 4-Point Niskala Star inside Crown -->
                                    <path d="M 0 -70.2 L 0.9 -67.4 L 3.7 -66.5 L 0.9 -65.6 L 0 -62.8 L -0.9 -65.6 L -3.7 -66.5 L -0.9 -67.4 Z"
                                        fill="#FFF8E7" />
                                    <!-- Crown Spire Tip -->
                                    <path d="M -1.1 -71.5 L 0 -75.5 L 1.1 -71.5 Z" fill="#F5B041" />
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- Subtle Kintsugi Golden Veins & Ancient Stele Relief SVG -->
                    <svg class="absolute top-0 inset-x-0 w-full h-36 text-[#BC8133]/20 pointer-events-none z-0" viewBox="0 0 600 140" fill="none" preserveAspectRatio="none">
                        <!-- Top Stele Arch Relief -->
                        <path d="M 60 0 Q 300 42 540 0" stroke="currentColor" stroke-width="1" stroke-dasharray="3 5" />
                        <!-- Left & Right Golden Kintsugi Crack Veins -->
                        <path d="M 0 28 L 42 44 L 68 36 L 105 58" stroke="#D49B4B" stroke-width="0.9" opacity="0.45" />
                        <path d="M 600 24 L 552 42 L 528 34 L 490 56" stroke="#D49B4B" stroke-width="0.9" opacity="0.45" />
                    </svg>

                    <!-- Monolith Crown Header -->
                    <div class="text-center border-b border-[#BC8133]/25 pb-6 mb-8 relative z-10">
                        <div class="inline-flex items-center gap-2.5 text-[#BC8133] text-[10px] font-mono-code uppercase tracking-[0.28em] mb-1.5">
                            <span>───</span>
                            <span>✦</span>
                            <span>───</span>
                        </div>
                        <h3 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-[0.16em] uppercase">
                            PRASASTI KEHADIRAN
                        </h3>
                        <p class="font-serif-editorial italic text-xs sm:text-sm text-[#DCC99D]/70 mt-1">
                            Pahat nama &amp; afiliasi Anda ke dalam loh batu untuk mencetak Paspor Niskala.
                        </p>
                    </div>

                    <form id="visitorForm" enctype="multipart/form-data" class="space-y-6 relative z-10">
                        @csrf
                        <input type="hidden" name="visitor_type" id="visitorTypeInput" value="Pengunjung Umum">

                        <!-- 1. KEPING TABLET BATU PERAN (Clean 2x2 Single-Line Tablets) -->
                        <div>
                            <label class="block text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em] mb-3">
                                Peran Kehadiran
                            </label>

                            <div class="grid grid-cols-2 gap-3" id="rolePlaqueGrid">
                                <button type="button" onclick="selectVisitorRole('Pengunjung Umum', 'Akses Penuh Ruang Layar', this)"
                                    class="niskala-stone-tablet active">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Apresiator Umum</span>
                                    <span class="tablet-star">✦</span>
                                </button>

                                <button type="button" onclick="selectVisitorRole('Mahasiswa ISI', 'Sivitas Akademika & Kreator', this)"
                                    class="niskala-stone-tablet">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Mahasiswa ISI</span>
                                    <span class="tablet-star">✦</span>
                                </button>

                                <button type="button" onclick="selectVisitorRole('Media & Pers', 'Akses Liputan & Dokumentasi', this)"
                                    class="niskala-stone-tablet">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Jurnalis &amp; Media</span>
                                    <span class="tablet-star">✦</span>
                                </button>

                                <button type="button" onclick="selectVisitorRole('Delegasi Seni', 'Tamu Kehormatan & Komunitas', this)"
                                    class="niskala-stone-tablet">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Delegasi Seni</span>
                                    <span class="tablet-star">✦</span>
                                </button>
                            </div>
                        </div>

                        <!-- 2. CEKUNGAN PAHATAN BATU INPUT (Spacious Carved Stone Slots) -->
                        <div class="space-y-5">
                            <div>
                                <label for="inputFullName" class="block text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em] mb-2">
                                    Nama Lengkap *
                                </label>
                                <div class="niskala-carved-slot">
                                    <input type="text" id="inputFullName" name="full_name" required maxlength="42"
                                        placeholder="Contoh: Arya Bimasena"
                                        class="niskala-carved-input font-display tracking-wide">
                                </div>
                            </div>

                            <div>
                                <label for="inputInstitution" class="block text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em] mb-2">
                                    Asal Instansi / Kampus *
                                </label>
                                <div class="niskala-carved-slot">
                                    <input type="text" id="inputInstitution" name="institution" required maxlength="55"
                                        placeholder="Contoh: ISI Yogyakarta / Umum"
                                        class="niskala-carved-input">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inputEmail" class="block text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em] mb-2">
                                        Alamat Email *
                                    </label>
                                    <div class="niskala-carved-slot">
                                        <input type="email" id="inputEmail" name="email" required
                                            placeholder="nama@email.com"
                                            class="niskala-carved-input">
                                    </div>
                                </div>
                                <div>
                                    <label for="inputPhone" class="block text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em] mb-2">
                                        Nomor WhatsApp
                                    </label>
                                    <div class="niskala-carved-slot">
                                        <input type="text" id="inputPhone" name="phone"
                                            placeholder="08xxxxxxxxxx"
                                            class="niskala-carved-input font-mono-code">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. BILIK POTRET SEDERHANA -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-[10.5px] font-mono-code text-[#DCC99D]/85 uppercase tracking-[0.2em]">
                                    Potret Diri (Opsional)
                                </label>
                                <button type="button" id="btnResetPhoto" onclick="resetPassportPhoto()"
                                    class="hidden text-[9.5px] font-mono-code text-[#E74C3C] hover:underline uppercase tracking-wider cursor-pointer">
                                    ✕ Reset
                                </button>
                            </div>

                            <input type="file" name="photo" id="photoInput" accept="image/*" class="hidden">

                            <div onclick="document.getElementById('photoInput').click()" class="niskala-stone-dropzone flex items-center gap-4">
                                <div class="w-11 h-13 rounded-t-full overflow-hidden border border-[#BC8133]/70 bg-[#0B1222] shrink-0 p-0.5">
                                    <img id="formPhotoThumb"
                                        src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop"
                                        alt="Thumb" class="w-full h-full object-cover rounded-t-full">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p id="formPhotoLabel" class="font-display text-xs text-[#FFF8E7] truncate">
                                        Unggah Potret Wajah
                                    </p>
                                    <p class="text-[10px] font-mono-code text-[#DCC99D]/55 mt-0.5">
                                        Format JPG / PNG (Maks. 2MB)
                                    </p>
                                </div>
                                <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider shrink-0">
                                    Pilih →
                                </span>
                            </div>
                        </div>

                        <!-- 4. TOMBOL PAHAT & SEGEL PASPOR -->
                        <div class="pt-2">
                            <button type="submit" id="btnSubmitVisitor"
                                class="w-full py-4 burgundy-seal font-display font-semibold text-xs sm:text-sm tracking-[0.22em] uppercase transition-all flex items-center justify-center gap-3 cursor-pointer shadow-lg">
                                <span class="text-[#BC8133] constellation-star-node">✦</span>
                                <span>Pahat &amp; Segel Paspor</span>
                            </button>
                        </div>

                        <!-- Inline Curatorial Confirmation Banner -->
                        <div id="passForgeSuccessBanner" class="hidden p-4 rounded-lg bg-[#142820] border border-[#2ECC71]/50 text-[#FFF8E7] text-xs font-mono-code flex items-center gap-3">
                            <span class="text-base text-[#2ECC71]">✓</span>
                            <span id="passForgeSuccessText">Paspor Niskala resmi disahkan! Silakan unduh di sebelah kanan.</span>
                        </div>
                    </form>
                </div>

                <!-- =============================================================
                     RIGHT COLUMN: THE NISKALA SCREENING PASSPORT (SPACIOUS & CLEAN)
                ============================================================= -->
                <div class="lg:col-span-6 flex flex-col items-center lg:sticky lg:top-24">
                    <div class="text-[10.5px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] mb-4 flex items-center gap-2">
                        <span>✦</span>
                        <span>ARTEFAK PASPOR KEHADIRAN</span>
                        <span>✦</span>
                    </div>

                    <!-- THE OPEN 2-PAGE COLLECTIBLE NISKALA SCREENING PASSPORT -->
                    <div id="idCardPass"
                        class="js-tilt-card niskala-passport-book w-full max-w-[560px] text-[#DCC99D] relative">

                        <!-- Golden Shimmer Sweep Effect on Forge -->
                        <div id="passportShimmerOverlay" class="niskala-passport-shimmer"></div>

                        <!-- Subtle Background Astrolabe Watermark -->
                        <svg class="absolute right-[-45px] bottom-[-45px] w-56 h-56 text-[#BC8133]/10 pointer-events-none" viewBox="0 0 200 200" fill="none">
                            <circle cx="100" cy="100" r="88" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6" />
                            <circle cx="100" cy="100" r="65" stroke="currentColor" stroke-width="0.8" />
                            <circle cx="100" cy="100" r="40" stroke="currentColor" stroke-width="0.8" />
                        </svg>

                        <!-- Inner Hairline Gold Border -->
                        <div class="absolute inset-2 border border-[#DCC99D]/20 rounded-lg pointer-events-none z-20"></div>

                        <!-- 2-Page Spread Grid (Spacious Padding) -->
                        <div class="grid grid-cols-12 relative z-10">

                            <!-- =================================================
                                 LEFT PAGE (FOLIO I: POTRET, TANDA TANGAN & CAP SEGEL)
                            ================================================= -->
                            <div class="col-span-5 sm:col-span-4 niskala-passport-spine p-5 sm:p-7 border-r border-[#BC8133]/30 bg-[#0A1120]/50 flex flex-col items-center justify-between text-center relative">
                                <span class="text-[7.5px] font-mono-code text-[#BC8133]/80 uppercase tracking-[0.22em]">
                                    FOLIO I
                                </span>

                                <!-- Arched Tarot Portrait Frame -->
                                <div class="relative my-4">
                                    <div class="w-20 h-24 sm:w-28 sm:h-34 overflow-hidden border-2 border-[#BC8133] rounded-t-full p-1 bg-[#0B1222] shadow-[0_10px_24px_rgba(0,0,0,0.85)]">
                                        <img id="previewPhoto"
                                            src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop"
                                            alt="Potret" class="w-full h-full object-cover rounded-t-full">
                                    </div>
                                    <!-- Official Wax Stamp -->
                                    <div id="passportWaxStamp"
                                        class="absolute -bottom-2 -right-2 w-8 h-8 sm:w-9 sm:h-9 rounded-full burgundy-wax-seal flex flex-col items-center justify-center text-[#FFF3D1] shadow-lg border border-[#F5B041]/70 rotate-[-12deg]">
                                        <span class="text-[8px] leading-none">✦</span>
                                        <span class="text-[5px] font-mono-code uppercase tracking-tighter leading-none mt-0.5">SAH</span>
                                    </div>
                                </div>

                                <!-- Auto-Generated Calligraphy Signature -->
                                <div class="w-full pt-2.5 border-t border-[#BC8133]/25">
                                    <p id="previewSignature" class="font-serif-editorial italic text-xs sm:text-sm text-[#F5B041] truncate">
                                        Satya Adi
                                    </p>
                                </div>
                            </div>

                            <!-- =================================================
                                 RIGHT PAGE (FOLIO II: IDENTITAS & QR GERBANG)
                            ================================================= -->
                            <div class="col-span-7 sm:col-span-8 p-5 sm:p-7 flex flex-col justify-between">
                                <!-- Top Passport Header -->
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#BC8133]/35 pb-3 mb-4">
                                        <div>
                                            <span class="font-display font-bold text-sm sm:text-lg tracking-[0.22em] text-[#FFF8E7] block leading-none">
                                                NISKALA
                                            </span>
                                            <span class="block text-[7px] font-mono-code text-[#BC8133] uppercase tracking-[0.2em] mt-1">
                                                KREMA ISI YOGYAKARTA · 2026
                                            </span>
                                        </div>

                                        <span id="previewBadgeType"
                                            class="text-[8px] sm:text-[9px] font-mono-code font-bold px-2.5 py-1 rounded-sm bg-[#6E2531] text-[#FFF8E7] border border-[#BC8133]/65 uppercase tracking-wider">
                                            Pengunjung Umum
                                        </span>
                                    </div>

                                    <!-- Holder Identity Fields (Spacious) -->
                                    <div class="space-y-3 text-left">
                                        <div>
                                            <span class="block text-[7px] font-mono-code text-[#BC8133] uppercase tracking-[0.18em]">
                                                PEMEGANG PASPOR
                                            </span>
                                            <h4 id="previewName"
                                                class="font-display font-bold text-sm sm:text-xl text-[#FFF8E7] tracking-wider leading-snug mt-0.5 truncate">
                                                SATYA ADI
                                            </h4>
                                            <p id="previewInstitution" class="text-[9.5px] sm:text-xs text-[#DCC99D]/85 truncate mt-0.5">
                                                Institut Seni Indonesia Yogyakarta
                                            </p>
                                        </div>

                                        <p id="previewAccessPrivilege" class="text-[8.5px] sm:text-[10px] text-[#F5B041] font-mono-code truncate">
                                            ✦ Akses Penuh Ruang Layar
                                        </p>
                                    </div>
                                </div>

                                <!-- Bottom Row: Constellation Serial Number & Gate QR Code -->
                                <div class="mt-5 pt-3.5 border-t border-[#BC8133]/30 flex items-center justify-between gap-3">
                                    <div class="space-y-1.5 min-w-0">
                                        <span class="text-[6.5px] font-mono-code text-[#DCC99D]/60 block uppercase tracking-[0.2em]">
                                            NOMOR SERI RASI
                                        </span>
                                        <span id="previewTicketCode"
                                            class="font-mono-code font-bold text-xs sm:text-base text-[#FFF8E7] tracking-[0.16em] block">
                                            KREMA-26-8812
                                        </span>
                                        <span class="text-[7px] font-mono-code text-[#DCC99D]/65 uppercase tracking-[0.14em] block pt-0.5">
                                            25–28 NOV 2026
                                        </span>
                                    </div>

                                    <!-- Gate QR Verification Box -->
                                    <div class="bg-[#F5EFE2] p-1.5 rounded-sm border border-[#BC8133] flex items-center justify-center shadow-md shrink-0"
                                        id="qrcodeContainer"></div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Pass Action Buttons -->
                    <div class="mt-7 flex flex-wrap gap-3.5 justify-center w-full max-w-[560px]">
                        <button id="btnDownloadCard" onclick="downloadPassAsPNG()"
                            class="flex-1 sm:flex-initial px-7 py-3.5 burgundy-seal font-display font-semibold text-xs tracking-[0.18em] uppercase transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span class="text-[#BC8133] constellation-star-node">✦</span>
                            <span>Unduh Paspor (PNG)</span>
                        </button>
                        <a id="btnPermalinkPass" href="#" target="_blank"
                            class="btn-niskala-secondary px-6 py-3.5 font-mono-code text-xs uppercase tracking-wider flex items-center justify-center gap-2 whitespace-nowrap">
                            <span class="text-[#BC8133] constellation-star-node">✦</span>
                            <span>Buka Pranala Pass</span>
                            <span class="text-[#BC8133]">↗</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

@push('modals')
    <!-- =========================================================================
         STAGE 1B: 3D FLYING BOOK PROXY (GSAP SHARED ELEMENT FLIGHT & COVER HINGE)
         Fleshes out genuine physical continuity from shelf to reader screen
    ========================================================================= -->
    <div id="flyingBookProxy">
        <div class="flying-book-wrap">
            <!-- Base paper layer underneath cover (Right folio) -->
            <div class="flying-book-base">
                <div id="proxyBaseContent" class="w-full h-full p-6 sm:p-8 flex flex-col justify-between">
                    <div class="flex justify-between text-[#6E2531] text-[9px] font-mono-code uppercase tracking-widest border-b border-[#6E2531]/30 pb-2">
                        <span id="proxyBaseVol">EX LIBRIS · NISKALA</span>
                        <span>FOLIO I</span>
                    </div>
                    <div class="my-auto py-2 text-center">
                        <div class="w-10 h-10 rounded-full border border-[#6E2531]/40 mx-auto flex items-center justify-center text-[#6E2531] mb-2">✦</div>
                        <h4 id="proxyBaseTitle" class="font-display font-bold text-sm sm:text-base text-[#26151A] tracking-wide line-clamp-2"></h4>
                        <p id="proxyBaseExcerpt" class="font-serif-editorial italic text-xs text-[#26151A]/75 mt-2 line-clamp-4 leading-relaxed"></p>
                    </div>
                    <div class="flex justify-between text-[#6E2531] text-[9px] font-mono-code uppercase tracking-widest border-t border-[#6E2531]/30 pt-2">
                        <span>LEMBAR PEMBUKA</span>
                        <span>HAL. 01</span>
                    </div>
                </div>
            </div>

            <!-- 3D Swinging Hardcover on Left Axis -->
            <div id="flyingBookHinge" class="flying-book-hinge-cover">
                <!-- FRONT of Cover (matches clicked shelf book) -->
                <div id="proxyCoverFront" class="flying-cover-face-front p-6 pl-8 flex flex-col justify-between text-[#F5EFE2] vintage-book-hardcover shadow-2xl">
                    <div class="flex items-center justify-between text-[9px] font-mono-code text-[#BC8133] tracking-[0.22em] uppercase border-b border-[#BC8133]/35 pb-2">
                        <span id="proxyFrontVol">VOLUME I</span>
                        <span>✦</span>
                    </div>
                    <div class="my-auto py-2 flex flex-col items-center text-center">
                        <div class="w-20 h-24 rounded-t-full overflow-hidden border-2 border-[#BC8133] p-0.5 bg-[#0B1222] shadow-inner mb-2">
                            <img id="proxyFrontThumb" src="" alt="Cover" class="w-full h-full object-cover rounded-t-full sepia-[0.25]">
                        </div>
                        <h4 id="proxyFrontTitle" class="font-display font-bold text-xs sm:text-sm text-[#F5EFE2] leading-snug line-clamp-2"></h4>
                    </div>
                    <div class="border-t border-[#BC8133]/35 pt-2 flex items-center justify-between text-[8px] font-mono-code text-[#DCC99D]/80">
                        <span id="proxyFrontAuthor" class="truncate max-w-[120px]">Dewan Kurator</span>
                        <span class="text-[#BC8133]">NISKALA ✦</span>
                    </div>
                </div>

                <!-- BACK of Cover (Inside front cover revealed when opened 180deg) -->
                <div class="flying-cover-face-back p-6 flex flex-col justify-between text-center select-none">
                    <div class="flex justify-between text-[#BC8133] text-xs">
                        <span>✦</span>
                        <span class="font-mono-code text-[9px] uppercase tracking-widest text-[#DCC99D]/75">NISKALA XXVI</span>
                        <span>✦</span>
                    </div>
                    <div class="my-auto py-3">
                        <span class="font-mono-code text-[9px] text-[#BC8133] tracking-[0.3em] uppercase block mb-1">
                            • MANUSKRIP KURASI •
                        </span>
                        <div class="w-10 h-10 rounded-full border border-[#BC8133] mx-auto flex items-center justify-center text-[#BC8133] text-sm my-2">
                            ✦
                        </div>
                        <p class="font-serif-editorial italic text-xs text-[#DCC99D]/85 leading-relaxed max-w-[200px] mx-auto">
                            "Menyingkap lapisan rasa dan dialektika sinema mahasiswa."
                        </p>
                    </div>
                    <div class="flex items-center justify-between text-[8px] font-mono-code text-[#BC8133] border-t border-[#BC8133]/30 pt-2">
                        <span>SAMPUL DALAM</span>
                        <span>✦</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         STAGE 2: INTERACTIVE 3D VINTAGE OLD-BOOK PAGE-FLIP READER OVERLAY
         Powered by StPageFlip — Real 3D curling paper pages & leather book binding
    ========================================================================= -->
    <div id="vintageBookModal"
        onclick="if(event.target === this) closeVintageBookReader()"
        data-lenis-prevent="true"
        class="fixed inset-0 z-[100] curator-sanctum-backdrop hidden flex flex-col items-center justify-between p-3 sm:py-5 sm:px-8 overflow-hidden select-none">

        <!-- =========================================================================
             ATMOSPHERIC CELESTIAL OBSERVATORY BACKGROUND (Non-Distracting Living Sky)
        ========================================================================= -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0 select-none">
            
            <!-- 1. Full-Screen Celestial Declination Arcs & Dome Coordinate Web -->
            <svg class="absolute inset-0 w-full h-full text-[#BC8133] opacity-20 celestial-dome-grid" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none">
                <!-- Sweeping celestial horizon and declination arcs -->
                <path d="M -100 250 Q 800 -80 1700 250" stroke="currentColor" stroke-width="0.75" stroke-dasharray="4 8" />
                <path d="M -100 450 Q 800 120 1700 450" stroke="currentColor" stroke-width="0.5" />
                <path d="M -100 650 Q 800 320 1700 650" stroke="currentColor" stroke-width="0.75" stroke-dasharray="3 6" />
                <path d="M -100 850 Q 800 520 1700 850" stroke="currentColor" stroke-width="0.5" stroke-dasharray="6 12" />
                <!-- Polar radiating ascension lines -->
                <line x1="800" y1="-200" x2="100" y2="1000" stroke="currentColor" stroke-width="0.4" stroke-dasharray="2 6" opacity="0.35" />
                <line x1="800" y1="-200" x2="400" y2="1000" stroke="currentColor" stroke-width="0.4" stroke-dasharray="2 6" opacity="0.35" />
                <line x1="800" y1="-200" x2="1200" y2="1000" stroke="currentColor" stroke-width="0.4" stroke-dasharray="2 6" opacity="0.35" />
                <line x1="800" y1="-200" x2="1500" y2="1000" stroke="currentColor" stroke-width="0.4" stroke-dasharray="2 6" opacity="0.35" />
            </svg>

            <!-- 2. FOUR CORNER CONSTELLATION CLUSTERS (Outside the Central Book Reading Zone) -->
            <!-- TOP-LEFT: Constellation Kartika / Pleiades & Crescent Alignment -->
            <div class="absolute -top-6 -left-6 sm:top-5 sm:left-7 w-64 sm:w-80 h-64 sm:h-80 opacity-40 constellation-cluster constellation-drift-1">
                <svg class="w-full h-full text-[#DCC99D]" viewBox="0 0 300 300" fill="none">
                    <!-- Constellation connecting hairlines -->
                    <polyline points="40,90 95,65 160,85 210,50 245,110 190,140 160,85" stroke="#BC8133" stroke-width="0.9" opacity="0.6" />
                    <line x1="95" y1="65" x2="80" y2="150" stroke="#BC8133" stroke-width="0.6" stroke-dasharray="2 4" opacity="0.5" />
                    <line x1="80" y1="150" x2="135" y2="180" stroke="#BC8133" stroke-width="0.8" opacity="0.6" />
                    <line x1="135" y1="180" x2="190" y2="140" stroke="#BC8133" stroke-width="0.8" opacity="0.6" />
                    <!-- Star Nodes with soft pulse -->
                    <g class="star-pulse-1"><circle cx="40" cy="90" r="3" fill="#F5EFE2" /><circle cx="40" cy="90" r="6" stroke="#BC8133" stroke-width="0.8" opacity="0.5" /></g>
                    <g class="star-pulse-2"><circle cx="95" cy="65" r="4.5" fill="#F5EFE2" /><path d="M95 55 L97 63 L105 65 L97 67 L95 75 L93 67 L85 65 L93 63 Z" fill="#BC8133" /></g>
                    <g class="star-pulse-3"><circle cx="160" cy="85" r="3.5" fill="#F5EFE2" /></g>
                    <g class="star-pulse-1"><circle cx="210" cy="50" r="3" fill="#DCC99D" /><circle cx="210" cy="50" r="5" stroke="#BC8133" stroke-width="0.6" opacity="0.5" /></g>
                    <g class="star-pulse-2"><circle cx="245" cy="110" r="4" fill="#F5EFE2" /></g>
                    <g class="star-pulse-4"><circle cx="190" cy="140" r="3.5" fill="#DCC99D" /></g>
                    <g class="star-pulse-3"><circle cx="80" cy="150" r="2.5" fill="#DCC99D" /></g>
                    <g class="star-pulse-1"><circle cx="135" cy="180" r="4.5" fill="#F5EFE2" /><circle cx="135" cy="180" r="7" stroke="#BC8133" stroke-width="0.8" opacity="0.6" /></g>
                    <!-- Mythological constellation label -->
                    <text x="145" y="215" fill="#BC8133" font-family="'JetBrains Mono', monospace" font-size="8" letter-spacing="0.25em" opacity="0.75">✦ RASI KARTIKA · PLEIADES</text>
                </svg>
            </div>

            <!-- TOP-RIGHT: Constellation Ursa Major / Bintang Biduk Navigasi Kuno -->
            <div class="absolute -top-6 -right-6 sm:top-5 sm:right-7 w-64 sm:w-84 h-64 sm:h-84 opacity-40 constellation-cluster constellation-drift-2">
                <svg class="w-full h-full text-[#DCC99D]" viewBox="0 0 320 300" fill="none">
                    <!-- Constellation connecting hairlines -->
                    <polyline points="280,70 230,85 180,75 140,115 80,110 50,170 115,185 140,115" stroke="#BC8133" stroke-width="0.9" opacity="0.65" />
                    <!-- Pointer stars to North Star -->
                    <line x1="50" y1="170" x2="35" y2="245" stroke="#BC8133" stroke-width="0.6" stroke-dasharray="3 4" opacity="0.6" />
                    <!-- Star Nodes with soft pulse -->
                    <g class="star-pulse-2"><circle cx="280" cy="70" r="3" fill="#DCC99D" /></g>
                    <g class="star-pulse-4"><circle cx="230" cy="85" r="3.5" fill="#F5EFE2" /></g>
                    <g class="star-pulse-1"><circle cx="180" cy="75" r="3" fill="#DCC99D" /></g>
                    <g class="star-pulse-3"><circle cx="140" cy="115" r="4.5" fill="#F5EFE2" /><path d="M140 105 L142 113 L150 115 L142 117 L140 125 L138 117 L130 115 L138 113 Z" fill="#BC8133" /></g>
                    <g class="star-pulse-2"><circle cx="80" cy="110" r="3.5" fill="#F5EFE2" /></g>
                    <g class="star-pulse-1"><circle cx="50" cy="170" r="4.5" fill="#F5EFE2" /><circle cx="50" cy="170" r="8" stroke="#BC8133" stroke-width="0.8" opacity="0.6" /></g>
                    <g class="star-pulse-3"><circle cx="115" cy="185" r="4" fill="#DCC99D" /></g>
                    <g class="star-pulse-4"><circle cx="35" cy="245" r="5" fill="#F5EFE2" /><circle cx="35" cy="245" r="10" stroke="#BC8133" stroke-width="0.8" opacity="0.7" /><path d="M35 233 L37 243 L47 245 L37 247 L35 257 L33 247 L23 245 L33 243 Z" fill="#F5EFE2" /></g>
                    <!-- Mythological constellation label -->
                    <text x="65" y="275" fill="#BC8133" font-family="'JetBrains Mono', monospace" font-size="8" letter-spacing="0.25em" opacity="0.75">✦ RASI BIDUK · URSA MAJOR</text>
                </svg>
            </div>

            <!-- BOTTOM-LEFT: Celestial Astrolabe Compass Rose (Mawar Kompas Penunjuk Arah) -->
            <div class="absolute -bottom-8 -left-8 sm:bottom-6 sm:left-7 w-60 sm:w-76 h-60 sm:h-76 opacity-35 constellation-cluster constellation-drift-3">
                <svg class="w-full h-full text-[#BC8133]" viewBox="0 0 280 280" fill="none">
                    <circle cx="140" cy="140" r="120" stroke="currentColor" stroke-width="0.6" stroke-dasharray="3 5" />
                    <circle cx="140" cy="140" r="100" stroke="currentColor" stroke-width="0.8" />
                    <circle cx="140" cy="140" r="70" stroke="currentColor" stroke-width="0.5" stroke-dasharray="2 4" />
                    <!-- 8-Pointed Celestial Compass -->
                    <path d="M140 30 L146 134 L250 140 L146 146 L140 250 L134 146 L30 140 L134 134 Z" fill="none" stroke="currentColor" stroke-width="0.9" />
                    <polygon points="140,40 144,136 140,140 136,136" fill="currentColor" opacity="0.8" />
                    <polygon points="140,240 144,144 140,140 136,144" fill="currentColor" opacity="0.6" />
                    <polygon points="240,140 144,144 140,140 144,136" fill="currentColor" opacity="0.6" />
                    <polygon points="40,140 136,144 140,140 136,136" fill="currentColor" opacity="0.6" />
                    <!-- Diagonal Pointers -->
                    <line x1="65" y1="65" x2="215" y2="215" stroke="currentColor" stroke-width="0.6" opacity="0.5" />
                    <line x1="215" y1="65" x2="65" y2="215" stroke="currentColor" stroke-width="0.6" opacity="0.5" />
                    <!-- Cardinal star nodes -->
                    <circle cx="140" cy="30" r="3.5" fill="#F5EFE2" class="star-pulse-1" />
                    <circle cx="250" cy="140" r="3" fill="#DCC99D" class="star-pulse-2" />
                    <circle cx="140" cy="250" r="3" fill="#DCC99D" class="star-pulse-3" />
                    <circle cx="30" cy="140" r="3" fill="#DCC99D" class="star-pulse-4" />
                    <text x="140" y="272" text-anchor="middle" fill="#BC8133" font-family="'JetBrains Mono', monospace" font-size="8" letter-spacing="0.25em" opacity="0.75">✦ KOMPAS CELESTIAL</text>
                </svg>
            </div>

            <!-- BOTTOM-RIGHT: Constellation Cygnus / Garuda Angsa Kosmik -->
            <div class="absolute -bottom-8 -right-8 sm:bottom-6 sm:right-7 w-60 sm:w-80 h-60 sm:h-80 opacity-40 constellation-cluster constellation-drift-4">
                <svg class="w-full h-full text-[#DCC99D]" viewBox="0 0 300 300" fill="none">
                    <!-- Cross lines of Cygnus -->
                    <line x1="150" y1="35" x2="150" y2="245" stroke="#BC8133" stroke-width="0.9" opacity="0.65" />
                    <line x1="55" y1="120" x2="245" y2="120" stroke="#BC8133" stroke-width="0.9" opacity="0.65" />
                    <line x1="95" y1="170" x2="205" y2="170" stroke="#BC8133" stroke-width="0.6" stroke-dasharray="3 4" opacity="0.5" />
                    <polyline points="55,120 95,170 150,245 205,170 245,120" stroke="#BC8133" stroke-width="0.5" stroke-dasharray="2 4" opacity="0.4" />
                    <!-- Star Nodes with soft pulse -->
                    <g class="star-pulse-1"><circle cx="150" cy="35" r="5" fill="#F5EFE2" /><path d="M150 25 L152 33 L160 35 L152 37 L150 45 L148 37 L140 35 L148 33 Z" fill="#F5EFE2" /><circle cx="150" cy="35" r="8" stroke="#BC8133" stroke-width="0.7" opacity="0.6" /></g>
                    <g class="star-pulse-3"><circle cx="150" cy="120" r="4.5" fill="#F5EFE2" /><circle cx="150" cy="120" r="7" stroke="#BC8133" stroke-width="0.6" opacity="0.5" /></g>
                    <g class="star-pulse-2"><circle cx="55" cy="120" r="3.5" fill="#DCC99D" /></g>
                    <g class="star-pulse-4"><circle cx="245" cy="120" r="3.5" fill="#DCC99D" /></g>
                    <g class="star-pulse-2"><circle cx="95" cy="170" r="3" fill="#DCC99D" /></g>
                    <g class="star-pulse-3"><circle cx="205" cy="170" r="3" fill="#DCC99D" /></g>
                    <g class="star-pulse-1"><circle cx="150" cy="245" r="4" fill="#F5EFE2" /></g>
                    <text x="150" y="275" text-anchor="middle" fill="#BC8133" font-family="'JetBrains Mono', monospace" font-size="8" letter-spacing="0.25em" opacity="0.75">✦ RASI CYGNUS · GARUDA</text>
                </svg>
            </div>

            <!-- 3. GENTLE FLOATING EMBER / COSMIC STARDUST PARTICLES (14 drifting specks) -->
            <div class="celestial-stardust-field">
                <span class="stardust-speck speck-1"></span>
                <span class="stardust-speck speck-2"></span>
                <span class="stardust-speck speck-3"></span>
                <span class="stardust-speck speck-4"></span>
                <span class="stardust-speck speck-5"></span>
                <span class="stardust-speck speck-6"></span>
                <span class="stardust-speck speck-7"></span>
                <span class="stardust-speck speck-8"></span>
                <span class="stardust-speck speck-9"></span>
                <span class="stardust-speck speck-10"></span>
                <span class="stardust-speck speck-11"></span>
                <span class="stardust-speck speck-12"></span>
                <span class="stardust-speck speck-13"></span>
                <span class="stardust-speck speck-14"></span>
            </div>

            <!-- 4. CENTER ASTROLABE (Expanded to 1100px so outer rings peek gracefully from behind book) -->
            <div class="absolute inset-0 flex items-center justify-center overflow-hidden">
                <div class="w-[680px] sm:w-[1100px] h-[680px] sm:h-[1100px] opacity-18 orbit-cw">
                    <svg class="w-full h-full text-[#BC8133]" viewBox="0 0 800 800" fill="none">
                        <circle cx="400" cy="400" r="390" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 6" />
                        <circle cx="400" cy="400" r="360" stroke="currentColor" stroke-width="0.5" />
                        <circle cx="400" cy="400" r="330" stroke="currentColor" stroke-width="0.6" stroke-dasharray="4 8" />
                        <circle cx="400" cy="400" r="270" stroke="currentColor" stroke-width="0.8" stroke-dasharray="4 8" />
                        <circle cx="400" cy="400" r="180" stroke="currentColor" stroke-width="0.5" />
                        <path d="M400 0 V800 M0 400 H800 M117 117 L683 683 M117 683 L683 117" stroke="currentColor" stroke-width="0.5" opacity="0.6" />
                        <g transform="translate(400, 10)"><polygon points="0,-8 3,-2 8,0 3,2 0,8 -3,2 -8,0 -3,-2" fill="currentColor"/></g>
                        <g transform="translate(400, 790)"><polygon points="0,-8 3,-2 8,0 3,2 0,8 -3,2 -8,0 -3,-2" fill="currentColor"/></g>
                        <g transform="translate(10, 400)"><polygon points="0,-8 3,-2 8,0 3,2 0,8 -3,2 -8,0 -3,-2" fill="currentColor"/></g>
                        <g transform="translate(790, 400)"><polygon points="0,-8 3,-2 8,0 3,2 0,8 -3,2 -8,0 -3,-2" fill="currentColor"/></g>
                    </svg>
                </div>
                <!-- Concentrated warm candlelight spotlight directly behind the open book -->
                <div class="absolute w-[500px] sm:w-[880px] h-[360px] sm:h-[580px] rounded-full bg-[#F5B041]/12 blur-[130px]"></div>
            </div>

            <!-- 5. PERIPHERAL VIGNETTE SHADOW (Gently deepens outside edges, spotlighting the book) -->
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_50%,transparent_35%,rgba(4,7,14,0.65)_100%)] pointer-events-none"></div>
        </div>

        <!-- Top Floating Book Controls -->
        <div class="w-full max-w-5xl shrink-0 flex flex-wrap items-center justify-between gap-3 mb-2 px-2 z-30">
            <div class="flex items-center gap-3">
                <span class="text-[#BC8133] text-lg">✦</span>
                <div>
                    <span id="openBookVolumeLabel" class="font-mono-code text-[10px] text-[#BC8133] uppercase tracking-[0.28em] block">
                        VOLUME I · PUSTAKA NISKALA
                    </span>
                    <h4 id="openBookHeaderTitle" class="font-display text-sm sm:text-base text-[#F5EFE2] tracking-wider truncate max-w-xs sm:max-w-md">
                        Judul Buku Naskah
                    </h4>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a id="openBookStandaloneLink" href="#"
                    class="btn-3d-enamel-plaque group px-4 sm:px-5 py-2 text-[10px] font-mono-code uppercase tracking-widest whitespace-nowrap flex items-center gap-2">
                    <span>Halaman Penuh</span>
                    <span class="text-xs text-[#BC8133] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white transition-all duration-300">↗</span>
                </a>
                <button type="button" onclick="closeVintageBookReader()"
                    class="btn-3d-wax-seal group px-5 py-2 text-xs font-mono-code uppercase tracking-wider flex items-center gap-2.5 whitespace-nowrap">
                    <span class="w-4 h-4 rounded-full bg-black/35 flex items-center justify-center text-[9px] text-[#F5EFE2] group-hover:rotate-90 group-hover:bg-white/20 transition-all duration-300">✕</span>
                    <span>Tutup Buku</span>
                </button>
            </div>
        </div>

        <!-- The Open Vintage Leather Binding Stage with Physical Book Details -->
        <div class="relative w-full max-w-5xl my-auto flex items-center justify-center px-3 sm:px-6">

            <!-- FLOATING ASTROLABE SIDE WING: PREVIOUS (◄) -->
            <button id="bookWingPrev" type="button" onclick="turnVintagePagePrev()"
                class="book-side-wing-btn book-side-wing-left group" title="Folio Sebelumnya [←]">
                <span class="text-sm group-hover:-translate-x-1 group-hover:scale-110 transition-all duration-300">◄</span>
                <span class="book-wing-tooltip">Folio Lalu [←]</span>
            </button>

            <!-- GILDED ARCHIVAL DESK MAT (Alas Meja Beludru Kurasi di Bawah Buku) -->
            <div class="archival-desk-mat"></div>

            <!-- THE BINDING CONTAINER (Clean Gutter: Zero Center Line) -->
            <div id="vintageBookStageWrapper" class="vintage-open-book-binding w-full relative flex flex-col items-center justify-center z-10">

                <!-- 1. 4 ORNATE BRASS FILIGREE CORNER BRACKETS -->
                <svg class="vintage-book-corner top-left" viewBox="0 0 40 40" fill="none">
                    <path d="M4 4 H36 M4 4 V36" stroke="currentColor" stroke-width="2" />
                    <path d="M4 14 C14 14 14 4 14 4" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 10 L18 18" stroke="currentColor" stroke-width="1" />
                    <circle cx="8" cy="8" r="2.5" fill="currentColor" />
                    <circle cx="24" cy="4" r="1.5" fill="currentColor" />
                    <circle cx="4" cy="24" r="1.5" fill="currentColor" />
                </svg>

                <svg class="vintage-book-corner top-right" viewBox="0 0 40 40" fill="none">
                    <path d="M4 4 H36 M4 4 V36" stroke="currentColor" stroke-width="2" />
                    <path d="M4 14 C14 14 14 4 14 4" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 10 L18 18" stroke="currentColor" stroke-width="1" />
                    <circle cx="8" cy="8" r="2.5" fill="currentColor" />
                    <circle cx="24" cy="4" r="1.5" fill="currentColor" />
                    <circle cx="4" cy="24" r="1.5" fill="currentColor" />
                </svg>

                <svg class="vintage-book-corner bottom-left" viewBox="0 0 40 40" fill="none">
                    <path d="M4 4 H36 M4 4 V36" stroke="currentColor" stroke-width="2" />
                    <path d="M4 14 C14 14 14 4 14 4" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 10 L18 18" stroke="currentColor" stroke-width="1" />
                    <circle cx="8" cy="8" r="2.5" fill="currentColor" />
                    <circle cx="24" cy="4" r="1.5" fill="currentColor" />
                    <circle cx="4" cy="24" r="1.5" fill="currentColor" />
                </svg>

                <svg class="vintage-book-corner bottom-right" viewBox="0 0 40 40" fill="none">
                    <path d="M4 4 H36 M4 4 V36" stroke="currentColor" stroke-width="2" />
                    <path d="M4 14 C14 14 14 4 14 4" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 10 L18 18" stroke="currentColor" stroke-width="1" />
                    <circle cx="8" cy="8" r="2.5" fill="currentColor" />
                    <circle cx="24" cy="4" r="1.5" fill="currentColor" />
                    <circle cx="4" cy="24" r="1.5" fill="currentColor" />
                </svg>

                <!-- 2. STACKED PAPER BLOCK THICKNESS ILLUSION (Left & Right Flanks) -->
                <div class="book-paper-stack-left"></div>
                <div class="book-paper-stack-right"></div>

                <!-- 3. StPageFlip Mount Container (Natural Unbroken Spread) -->
                <div id="flipBookMount" class="w-full flex items-center justify-center relative z-10"></div>

            </div>

            <!-- FLOATING ASTROLABE SIDE WING: NEXT (►) -->
            <button id="bookWingNext" type="button" onclick="turnVintagePageNext()"
                class="book-side-wing-btn book-side-wing-right group" title="Folio Berikutnya [→]">
                <span class="text-sm group-hover:translate-x-1 group-hover:scale-110 transition-all duration-300">►</span>
                <span class="book-wing-tooltip">Folio Maju [→]</span>
            </button>

        </div>

        <!-- SLEEK MODERN CELESTIAL READING DOCK (Rounded Capsule) -->
        <div class="w-full max-w-4xl shrink-0 mt-3 px-5 sm:px-8 py-2.5 rounded-full bg-[#070D1A]/90 backdrop-blur-2xl border border-[#BC8133]/55 border-b-[#BC8133]/45 shadow-[0_20px_50px_-8px_rgba(0,0,0,0.9),inset_0_1px_1px_rgba(255,243,209,0.25)] flex flex-wrap items-center justify-between gap-3 text-xs font-mono-code text-[#DCC99D] z-30">
            <!-- Left Prev Button with Sapphire Glass Styling -->
            <button id="bottomBtnPrev" type="button" onclick="turnVintagePagePrev()"
                class="btn-3d-enamel-plaque group px-4 py-1.5 uppercase tracking-wider whitespace-nowrap flex items-center gap-2">
                <span class="group-hover:-translate-x-1 transition-transform duration-300">◄</span>
                <span>Folio Lalu</span>
                <span class="recessed-key-badge hidden sm:inline-flex">←</span>
            </button>

            <!-- Center Interactive Folio Scrubber Timeline -->
            <div class="flex items-center gap-2 sm:gap-4 order-last sm:order-none w-full sm:w-auto justify-center">
                <span class="text-[#BC8133] text-xs">✦</span>
                <div id="folioScrubberContainer" class="flex items-center gap-1.5 sm:gap-2">
                    <!-- Populated dynamically via JS: Antique brass screw rivets [0] [I] [II] [III] [✦] -->
                </div>
                <span class="text-[#BC8133] text-xs">✦</span>
            </div>

            <!-- Right Next Button with Royal Garnet Glass Styling -->
            <button id="bottomBtnNext" type="button" onclick="turnVintagePageNext()"
                class="btn-3d-wax-seal group px-5 py-1.5 uppercase tracking-wider whitespace-nowrap flex items-center gap-2">
                <span id="bottomBtnNextLabel">Folio Maju</span>
                <span class="recessed-key-badge hidden sm:inline-flex bg-[#2D0F16] border-[#BC8133]/80 text-[#F5EFE2]">→</span>
                <span class="group-hover:translate-x-1 transition-transform duration-300">►</span>
            </button>
        </div>

    </div>

    <!-- =========================================================================
         THE NISKALA SCREENING ROOM & CURATORIAL DOSSIER MODAL (BABAK II)
    ========================================================================= -->
    <div id="filmModal"
        class="fixed inset-0 z-[100] bg-[#050912]/95 backdrop-blur-md hidden overflow-y-auto overscroll-contain"
        data-lenis-prevent="true">
        <div id="filmModalBackdrop" class="min-h-full w-full flex justify-center p-3 sm:p-6 py-6 sm:py-10">
            <div id="filmModalDialog"
                class="niskala-double-frame max-w-4xl w-full overflow-hidden relative my-auto shadow-[0_0_90px_rgba(0,0,0,0.98)]"
                data-lenis-prevent="true">

            <!-- Top Turntable Deck Header Bar -->
            <div class="flex items-center justify-between gap-3 px-5 sm:px-7 py-3 bg-[#080E1C] border-b border-[#BC8133]/40 relative z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Live Spinning Miniature Celestial Disc -->
                    <div class="w-9 h-9 rounded-full border border-[#BC8133] bg-[#101522] flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(188,129,51,0.45)] niskala-turntable-spinning overflow-hidden relative">
                        <img id="modalDiscThumb" src="" alt="" class="w-full h-full object-cover opacity-80 hidden">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#050912] border border-[#DCC99D] z-10"></div>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-[9px] font-mono-code text-[#BC8133] uppercase tracking-[0.22em]">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#E74C3C] animate-pulse"></span>
                            <span id="modalRecordIndexLabel">PEMUTAR PIRINGAN · REKAMAN #01</span>
                        </div>
                        <p class="text-xs font-serif-editorial italic text-[#DCC99D]/80 truncate">
                            Ruang Proyeksi &amp; Dossier Kurasi Sinema
                        </p>
                    </div>
                </div>

                <!-- Prev / Next Record & Close Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="navigateFilmRecord(-1)"
                        class="btn-3d-enamel-plaque px-2.5 py-1 text-[10px] font-mono-code uppercase tracking-wider" title="Rekaman Sebelumnya [←]">
                        ◄
                    </button>
                    <button type="button" onclick="navigateFilmRecord(1)"
                        class="btn-3d-enamel-plaque px-2.5 py-1 text-[10px] font-mono-code uppercase tracking-wider" title="Rekaman Berikutnya [→]">
                        ►
                    </button>
                    <button type="button" onclick="closeFilmModal()"
                        class="btn-niskala-close ml-1" title="Tutup Pemutar [Esc]">
                        <span class="text-base font-mono-code leading-none">✕</span>
                    </button>
                </div>
            </div>

            <!-- Video Trailer Player / Cinema Canvas Header -->
            <div class="niskala-screening-canvas relative">
                <!-- Top-Left HUD Marker -->
                <div class="absolute top-3 left-4 z-20 flex items-center gap-2 px-2.5 py-1 rounded bg-[#080D1A]/85 border border-[#BC8133]/40 text-[9px] font-mono-code text-[#DCC99D] uppercase tracking-wider backdrop-blur-sm pointer-events-none">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E74C3C] animate-pulse"></span>
                    <span>PROYEKSI REKAMAN · FORMAT SCOPE</span>
                </div>
                <div id="modalVideoArea" class="aspect-video w-full bg-[#050912] relative"></div>
            </div>

            <!-- Modal Body: Luxury Curatorial Dossier 2-Column Layout -->
            <div class="p-5 sm:p-8 relative z-10">
                <div class="flex flex-col md:flex-row gap-7 items-start">

                    <!-- =========================================================
                         LEFT COLUMN: MASTER POSTER + PEEKING VINYL + TECH PASSPORT + TICKET
                    ========================================================= -->
                    <div class="w-full md:w-60 shrink-0 space-y-4">
                        <!-- Master Art Poster + Peeking Spinning Celestial Disc (Opsi 2: Vinyl & Sleeve) -->
                        <div id="modalPosterSleeveStage" class="niskala-modal-vinyl-stage">

                            <!-- 1. Peeking & Spinning Celestial Disc Behind Poster -->
                            <div id="modalDockedDisc" class="niskala-modal-docked-disc">
                                <div class="niskala-modal-disc-rotor niskala-disc-spinning-continuous">
                                    <!-- SVG Astrolabe & 35mm Reel Markings -->
                                    <svg class="absolute inset-0 w-full h-full text-[#DCC99D]/45 pointer-events-none" viewBox="0 0 200 200" fill="none">
                                        <circle cx="100" cy="100" r="82" stroke="currentColor" stroke-width="0.9" stroke-dasharray="3 6" />
                                        <circle cx="100" cy="100" r="64" stroke="#BC8133" stroke-width="0.8" opacity="0.7" />
                                        <line x1="100" y1="12" x2="100" y2="52" stroke="currentColor" stroke-width="1" />
                                        <line x1="100" y1="148" x2="100" y2="188" stroke="currentColor" stroke-width="1" />
                                        <line x1="12" y1="100" x2="52" y2="100" stroke="currentColor" stroke-width="1" />
                                        <line x1="148" y1="100" x2="188" y2="100" stroke="currentColor" stroke-width="1" />
                                        <circle cx="100" cy="30" r="4" fill="#BC8133" opacity="0.75" />
                                        <circle cx="170" cy="100" r="4" fill="#BC8133" opacity="0.75" />
                                        <circle cx="100" cy="170" r="4" fill="#BC8133" opacity="0.75" />
                                        <circle cx="30" cy="100" r="4" fill="#BC8133" opacity="0.75" />
                                    </svg>
                                    <!-- Center Disc Label with Film Poster & Spindle Hole -->
                                    <div class="niskala-disc-center-label">
                                        <img id="modalDockedDiscThumb" src="" alt="" class="w-full h-full object-cover opacity-85">
                                        <div class="niskala-disc-spindle-hole"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Front Master Art Poster Sleeve -->
                            <div id="modalPosterContainer" class="w-full aspect-[2/3] rounded-lg overflow-hidden border-2 border-[#BC8133] shadow-[0_14px_34px_rgba(0,0,0,0.92)] bg-[#0B101E] relative z-10 group">
                                <img id="modalFullPoster" src="" alt="Full Master Poster" class="w-full h-full object-cover">
                                <!-- Right Pocket Thumb Cutout Notch (Matching Gatefold Sleeve) -->
                                <div class="niskala-sleeve-thumb-notch"></div>
                                <div class="absolute bottom-0 inset-x-0 p-1.5 bg-[#080D1A]/95 text-center border-t border-[#BC8133]/40 flex items-center justify-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#E74C3C] animate-pulse"></span>
                                    <span class="text-[8px] font-mono-code text-[#DCC99D] uppercase tracking-widest block">Poster &amp; Piringan Aktif</span>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Film Passport -->
                        <div class="niskala-spec-passport text-xs space-y-2">
                            <div class="flex items-center justify-between pb-1.5 border-b border-[#BC8133]/25 text-[10px] font-mono-code text-[#BC8133] uppercase tracking-wider">
                                <span>PASPOR KARYA</span>
                                <span id="modalSpecCode">#01</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-[#DCC99D]/75">Durasi</span>
                                <strong id="modalDuration" class="text-[#FFF8E7] font-mono-code font-normal">18 Menit</strong>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-[#DCC99D]/75">Kategori</span>
                                <span id="modalCategoryBadge" class="text-[#F5B041] font-mono-code">Fiksi</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-[#DCC99D]/75">Rating Usia</span>
                                <span id="modalAgeRating" class="px-1.5 py-0.5 rounded bg-[#080D1A] border border-[#BC8133]/40 text-[9px] font-mono-code text-[#DCC99D]">13+</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-[#DCC99D]/75">Institusi</span>
                                <strong id="modalBatchYear" class="text-[#FFF8E7] font-mono-code font-normal text-right truncate max-w-[120px]">ISI Solo</strong>
                            </div>
                            <div id="modalAwardRow" class="pt-1.5 border-t border-[#BC8133]/25 hidden">
                                <span class="text-[9px] font-mono-code text-[#BC8133] block uppercase tracking-wider mb-1">Apresiasi:</span>
                                <span id="modalAwardBadge" class="inline-block px-2 py-0.5 rounded bg-[#6E2531]/80 border border-[#DCC99D]/50 text-[8.5px] font-mono-code text-[#FFF3D1] uppercase"></span>
                            </div>
                        </div>

                        <!-- Direct Screening Ticket Box -->
                        <div id="modalScheduleBox" class="niskala-screening-ticket text-xs">
                            <div class="flex items-center justify-between text-[9px] font-mono-code text-[#DCC99D] uppercase tracking-widest pb-1 border-b border-[#DCC99D]/30 mb-2">
                                <span>TIKET TAYANG</span>
                                <span>✦</span>
                            </div>
                            <div id="modalScheduleInfo" class="space-y-1">
                                <p id="modalScheduleDate" class="text-xs text-[#FFF8E7] font-mono-code font-bold">26 Nov 2026</p>
                                <p id="modalScheduleTime" class="text-[11px] text-[#F5B041] font-mono-code">14:00 WIB</p>
                                <p id="modalScheduleHall" class="text-[11px] text-[#DCC99D]/85">📍 Hall Nusantara</p>
                            </div>
                            <a href="#daftar-pass" onclick="closeFilmModal()" class="mt-3 block text-center py-1.5 px-2 rounded bg-[#0B101E] border border-[#BC8133] hover:border-[#DCC99D] text-[#FFF8E7] text-[9.5px] font-mono-code uppercase tracking-wider transition-colors shadow-sm">
                                ✦ Ambil Pass Nonton →
                            </a>
                        </div>
                    </div>

                    <!-- =========================================================
                         RIGHT COLUMN: CURATORIAL DOSSIER TABS & NARRATIVE
                    ========================================================= -->
                    <div class="flex-1 min-w-0 space-y-4">
                        <!-- Film Title & Director Header -->
                        <div class="border-b border-[#BC8133]/30 pb-3">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[#BC8133] text-xs">✦</span>
                                <span id="modalTopRasiLabel" class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.22em]">REKAMAN #01 · RASI CYGNUS</span>
                            </div>
                            <h2 id="modalTitle" class="font-display font-bold text-2xl sm:text-3xl text-[#FFF8E7] tracking-wide leading-tight">
                                Judul Karya
                            </h2>
                            <p id="modalDirector" class="font-serif-editorial italic text-base text-[#F5B041] mt-1">
                                Karya Sutradara
                            </p>
                        </div>

                        <!-- 3 Dossier Navigation Tabs -->
                        <div class="flex border-b border-[#BC8133]/35 overflow-x-auto gap-1 niskala-mobile-deck" id="modalTabsBar">
                            <button type="button" onclick="switchModalTab('sinopsis')" id="tabBtn-sinopsis" class="niskala-dossier-tab-btn active">
                                ✦ Sinopsis
                            </button>
                            <button type="button" onclick="switchModalTab('manuskrip')" id="tabBtn-manuskrip" class="niskala-dossier-tab-btn">
                                ✦ Manuskrip Sutradara
                            </button>
                            <button type="button" onclick="switchModalTab('kru')" id="tabBtn-kru" class="niskala-dossier-tab-btn">
                                ✦ Peta Kru
                            </button>
                        </div>

                        <!-- TAB 1: SINOPSIS & LOGLINE -->
                        <div id="modalTab-sinopsis" class="space-y-3">
                            <h4 class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.2em]">
                                Sinopsis Resmi Kurasi
                            </h4>
                            <p id="modalSynopsis" class="illuminated-excerpt text-sm text-[#DCC99D]/90 leading-relaxed font-light">
                            </p>
                        </div>

                        <!-- TAB 2: MANUSKRIP CATATAN SUTRADARA (VINTAGE PARCHMENT LETTER) -->
                        <div id="modalTab-manuskrip" class="hidden">
                            <div id="modalDirectorNoteArea" class="relative p-5 sm:p-6 rounded-md bg-gradient-to-br from-[#FBF4E6] to-[#DEC699] text-[#241117] border border-[#9E7432] shadow-lg">
                                <!-- Burgundy Wax Seal on Top-Right Corner -->
                                <div class="absolute -top-3 -right-3 w-10 h-10 rounded-full burgundy-wax-seal flex items-center justify-center text-[#FFF3D1] text-xs font-serif-editorial shadow-md">
                                    ✦
                                </div>
                                <h4 class="text-[10px] font-mono-code text-[#6E2531] font-bold uppercase tracking-[0.22em] mb-2">
                                    SURAT REFLEKSI SUTRADARA
                                </h4>
                                <p id="modalDirectorNote" class="font-serif-editorial italic text-sm text-[#261218] leading-relaxed">
                                </p>
                                <div class="mt-4 pt-3 border-t border-[#9E7432]/30 flex items-center justify-between text-xs font-serif-editorial">
                                    <span class="text-[#6E2531] italic">Dewan Sinema KREMA ISI</span>
                                    <span id="modalDirectorSignature" class="font-bold text-[#241117]">Tertanda, Sutradara</span>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: PETA KRU & DEPARTEMEN PRODUKSI (PARSED GRID) -->
                        <div id="modalTab-kru" class="hidden space-y-3">
                            <h4 class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.2em]">
                                Departemen Produksi &amp; Kolaborator
                            </h4>
                            <div id="modalCrewGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <!-- Dynamically populated by JS into distinct department cards -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- =========================================================================
         FLOATING 3D CELESTIAL DISC FLIGHT PROXY (CATALOG SLEEVE -> MODAL DOCK)
    ========================================================================= -->
    <div id="flyingDiscProxy" class="niskala-flying-disc-proxy hidden">
        <div id="flyingDiscSurface" class="niskala-flying-disc-surface">
            <svg class="absolute inset-0 w-full h-full text-[#DCC99D]/55 pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="82" stroke="currentColor" stroke-width="0.9" stroke-dasharray="3 6" />
                <circle cx="100" cy="100" r="64" stroke="#BC8133" stroke-width="0.8" opacity="0.75" />
                <line x1="100" y1="12" x2="100" y2="52" stroke="currentColor" stroke-width="1" />
                <line x1="100" y1="148" x2="100" y2="188" stroke="currentColor" stroke-width="1" />
                <line x1="12" y1="100" x2="52" y2="100" stroke="currentColor" stroke-width="1" />
                <line x1="148" y1="100" x2="188" y2="100" stroke="currentColor" stroke-width="1" />
                <circle cx="100" cy="30" r="4" fill="#BC8133" opacity="0.8" />
                <circle cx="170" cy="100" r="4" fill="#BC8133" opacity="0.8" />
                <circle cx="100" cy="170" r="4" fill="#BC8133" opacity="0.8" />
                <circle cx="30" cy="100" r="4" fill="#BC8133" opacity="0.8" />
            </svg>
            <div class="niskala-disc-center-label">
                <img id="flyingDiscThumb" src="" alt="" class="w-full h-full object-cover opacity-90">
                <div class="niskala-disc-spindle-hole"></div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BABAK IV — 2-SECOND 3D STARFIELD WARP CANVAS & CARDLESS INNER RASI SPACE
    ========================================================================= -->
    <div id="celestialWarpOverlay" class="niskala-warp-overlay hidden" aria-hidden="true">
        <canvas id="spaceWarpCanvas" class="w-full h-full block"></canvas>
    </div>

    <div id="constellationDetailModal"
        class="niskala-inner-constellation-space hidden"
        data-lenis-prevent="true">

        <!-- Ambient Deep Space Background Stars & Slow Astrolabe Ring -->
        <div id="innerSpaceBgLayer" class="fixed inset-[-60px] pointer-events-none z-0 opacity-55">
            <svg class="w-full h-full" viewBox="0 0 1600 900" fill="none" preserveAspectRatio="xMidYMid slice">
                <circle cx="480" cy="450" r="360" stroke="rgba(188,129,51,0.14)" stroke-width="0.8" stroke-dasharray="4 8" />
                <circle cx="480" cy="450" r="240" stroke="rgba(245,176,65,0.12)" stroke-width="0.6" />
                <path d="M 0 180 Q 800 -60 1600 180" stroke="rgba(188,129,51,0.12)" stroke-width="0.6" stroke-dasharray="3 7" />
                <path d="M 0 740 Q 800 960 1600 740" stroke="rgba(188,129,51,0.12)" stroke-width="0.6" stroke-dasharray="3 7" />
                <g fill="#FFF8E7" opacity="0.6">
                    <circle cx="140" cy="120" r="1.4" /><circle cx="320" cy="80" r="1.8" /><circle cx="720" cy="110" r="1.3" />
                    <circle cx="1050" cy="95" r="1.6" /><circle cx="1390" cy="140" r="1.5" /><circle cx="180" cy="760" r="1.7" />
                    <circle cx="640" cy="810" r="1.4" /><circle cx="1180" cy="790" r="1.6" /><circle cx="1460" cy="680" r="1.5" />
                </g>
            </svg>
        </div>

        <!-- CARDLESS & BORDERLESS SPLIT COSMIC STAGE -->
        <div id="constellationDetailDialog"
            class="min-h-full w-full max-w-7xl mx-auto px-6 sm:px-12 lg:px-16 py-10 sm:py-14 flex flex-col justify-between relative z-10">

            <!-- Top Floating Cosmic Bar (No Box, Pure Floating Controls) -->
            <div class="flex flex-wrap items-center justify-between gap-4 niskala-floating-space-text">
                <button type="button" onclick="closeConstellationDetail()"
                    class="group inline-flex items-center gap-2.5 text-xs font-mono-code text-[#DCC99D] hover:text-[#FFD166] uppercase tracking-[0.24em] cursor-pointer transition-colors">
                    <span class="text-base text-[#F5B041] group-hover:-translate-x-1.5 transition-transform">←</span>
                    <span>Mundur ke Peta Langit</span>
                </button>

                <div class="flex items-center gap-5 text-xs font-mono-code text-[#DCC99D]/80">
                    <button type="button" onclick="navigateConstellationDetail(-1)"
                        class="hover:text-[#FFD166] uppercase tracking-[0.2em] cursor-pointer transition-colors flex items-center gap-1.5">
                        <span class="text-[#F5B041]">◄</span>
                        <span>Rasi Lalu</span>
                    </button>
                    <span class="text-[#BC8133]/50">|</span>
                    <button type="button" onclick="navigateConstellationDetail(1)"
                        class="hover:text-[#FFD166] uppercase tracking-[0.2em] cursor-pointer transition-colors flex items-center gap-1.5">
                        <span>Rasi Berikutnya</span>
                        <span class="text-[#F5B041]">►</span>
                    </button>
                </div>
            </div>

            <!-- MAIN SPLIT COSMIC VIEW: LEFT = CONSTELLATION STARS, RIGHT = FLOATING INFO -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center my-auto py-8">

                <!-- =============================================================
                     LEFT COLUMN: GIANT LIVING CONSTELLATION STAR CLUSTER (CARDLESS)
                ============================================================= -->
                <div id="innerConstellationVisualCol" class="lg:col-span-5 flex flex-col items-center justify-center relative will-change-transform">
                    <!-- Soft Golden Nebula Glow Behind the Star Cluster (Pure GPU Radial Gradient, Zero Blur Filter Lag) -->
                    <div class="absolute w-80 h-80 sm:w-[440px] sm:h-[440px] rounded-full pointer-events-none"
                        style="background: radial-gradient(circle, rgba(245,176,65,0.16) 0%, rgba(245,176,65,0.06) 42%, rgba(245,176,65,0) 70%);"></div>

                    <!-- Dynamic SVG Star Cluster Container (Populated per Rasi) -->
                    <div id="cModalConstellationSvgBox" class="w-full max-w-[380px] sm:max-w-[440px] aspect-square relative flex items-center justify-center">
                    </div>

                    <!-- Floating Mythological Constellation Name Under Cluster -->
                    <div class="text-center mt-2 niskala-floating-space-text">
                        <span id="cModalRasiMyth" class="font-mono-code text-[11px] text-[#F5B041] uppercase tracking-[0.32em] block">
                            ✦ RASI LYRA · KECAPI LANGIT ✦
                        </span>
                        <span id="cModalCode" class="font-mono-code text-[9.5px] text-[#DCC99D]/55 uppercase tracking-[0.24em] block mt-1">
                            KOORDINAT KREMA-H01 · DEKLINASI +38°
                        </span>
                    </div>
                </div>

                <!-- =============================================================
                     RIGHT COLUMN: 100% CARDLESS & BORDERLESS FLOATING EVENT INFO
                ============================================================= -->
                <div id="innerConstellationInfoCol" class="lg:col-span-7 space-y-7 niskala-floating-space-text">

                    <!-- 1. Floating Coordinate, Date, Time & Title -->
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono-code text-[#F5B041] uppercase tracking-[0.24em] mb-2">
                            <span>✦</span>
                            <span id="cModalPointLabel">TITIK BINTANG 01 · RASI LYRA</span>
                            <span>•</span>
                            <span id="cModalDayBadge" class="text-[#DCC99D]">HARI PERTAMA</span>
                        </div>

                        <h3 id="cModalTitle" class="font-display font-bold text-3xl sm:text-5xl text-[#FFF8E7] tracking-wide leading-tight">
                            Opening Screening &amp; QnA Sutradara
                        </h3>

                        <!-- Floating Time & Location Line (No Boxes) -->
                        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm font-mono-code text-[#FFF8E7]">
                            <span id="cModalDate" class="text-[#FFD166]">📅 Rabu, 25 November 2026</span>
                            <span class="text-[#BC8133]">•</span>
                            <span id="cModalTime" class="text-[#FFF8E7]">⏰ 13:00 – 14:30 WIB</span>
                            <span class="text-[#BC8133]">•</span>
                            <span id="cModalHall" class="text-[#DCC99D]">📍 Bioskop Mini Studio FSRD ISI</span>
                        </div>
                    </div>

                    <!-- 2. Floating Curatorial Description -->
                    <p id="cModalFullDesc" class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/90 leading-relaxed max-w-2xl">
                    </p>

                    <!-- 3. Floating Rundown Timeline (Pure Floating Text, Zero Boxes) -->
                    <div class="pt-2">
                        <span class="block text-[10px] font-mono-code text-[#F5B041] uppercase tracking-[0.28em] mb-4">
                            ✦ RANGKAIAN WAKTU &amp; KEGIATAN
                        </span>
                        <div id="cModalRundownList" class="space-y-4 border-l border-[#BC8133]/35 pl-5">
                            <!-- Populated dynamically via JS as pure floating text rows -->
                        </div>
                    </div>

                    <!-- 4. Floating Action Links -->
                    <div class="pt-4 flex flex-wrap items-center gap-6">
                        <button type="button" onclick="jumpFromConstellationToPass()"
                            class="px-7 py-3.5 burgundy-seal font-display font-semibold text-xs tracking-[0.2em] uppercase flex items-center gap-2.5 cursor-pointer shadow-[0_0_30px_rgba(188,129,51,0.35)]">
                            <span class="text-[#F5B041]">✦</span>
                            <span>Ambil Pass Acara Ini</span>
                        </button>

                        <button type="button" onclick="closeConstellationDetail()"
                            class="text-xs font-mono-code text-[#DCC99D]/80 hover:text-[#FFF8E7] uppercase tracking-[0.22em] cursor-pointer transition-colors">
                            ✕ Tutup &amp; Kembali ke Langit
                        </button>
                    </div>

                </div>

            </div>

            <!-- Bottom Floating Hint -->
            <div class="text-center text-[10px] font-mono-code text-[#DCC99D]/45 uppercase tracking-[0.26em] niskala-floating-space-text">
                ✦ Gunakan tombol panah [← / →] untuk berpindah rasi atau [Esc] untuk mundur ke peta langit ✦
            </div>

        </div>
    </div>
@endpush

@push('scripts')
    <script>
        // ---------------------------------------------------------
        // 1. ASTRONOMICAL COUNTDOWN INSIDE THE CELESTIAL ORB
        // ---------------------------------------------------------
        const festivalTargetDate = new Date("2026-11-25T09:00:00+07:00").getTime();
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = festivalTargetDate - now;

            if (diff > 0) {
                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                document.getElementById("days").innerText = String(d).padStart(2, '0');
                document.getElementById("hours").innerText = String(h).padStart(2, '0');
                document.getElementById("minutes").innerText = String(m).padStart(2, '0');
                document.getElementById("seconds").innerText = String(s).padStart(2, '0');
            }
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // ---------------------------------------------------------
        // 2. CATEGORY FILTER (WITH DISC SLEEVE RE-DEAL TRANSITION)
        // ---------------------------------------------------------
        function filterCategory(slug, btnElement) {
            const buttons = document.querySelectorAll('#categoryFilter .niskala-filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            const items = Array.from(document.querySelectorAll('#filmGrid .film-item'));
            const gsap = window.NiskalaGsap;

            if (gsap && items.length > 0) {
                gsap.to(items, {
                    scale: 0.94,
                    opacity: 0,
                    y: 16,
                    duration: 0.22,
                    ease: 'power2.in',
                    onComplete: () => {
                        const matchingItems = [];
                        items.forEach(item => {
                            if (slug === 'all' || item.getAttribute('data-category') === slug) {
                                item.style.display = '';
                                matchingItems.push(item);
                            } else {
                                item.style.display = 'none';
                            }
                        });

                        gsap.fromTo(matchingItems,
                            { scale: 0.88, opacity: 0, y: 28 },
                            {
                                scale: 1,
                                opacity: 1,
                                y: 0,
                                duration: 0.48,
                                stagger: 0.05,
                                ease: 'back.out(1.35)',
                                clearProps: 'scale,y,opacity'
                            }
                        );
                    }
                });
            } else {
                items.forEach(item => {
                    if (slug === 'all' || item.getAttribute('data-category') === slug) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
        }

        // ---------------------------------------------------------
        // 2B. HOROLOGIUM SCHEDULE DAY FILTER (BABAK IV)
        // ---------------------------------------------------------
        function filterScheduleDay(dateStr, btnElement) {
            const pills = document.querySelectorAll('#scheduleDayFilter .niskala-horologium-pill');
            pills.forEach(p => p.classList.remove('active'));
            if (btnElement) btnElement.classList.add('active');

            const tickets = Array.from(document.querySelectorAll('#scheduleTicketStack .schedule-ticket-item'));
            const gsap = window.NiskalaGsap;

            if (gsap && tickets.length > 0) {
                gsap.to(tickets, {
                    opacity: 0,
                    y: 14,
                    scale: 0.98,
                    duration: 0.2,
                    ease: 'power2.in',
                    onComplete: () => {
                        const visibleTickets = [];
                        tickets.forEach(t => {
                            if (dateStr === 'all' || t.getAttribute('data-date') === dateStr) {
                                t.style.display = '';
                                visibleTickets.push(t);
                            } else {
                                t.style.display = 'none';
                            }
                        });

                        gsap.fromTo(visibleTickets,
                            { opacity: 0, y: 22, scale: 0.97 },
                            {
                                opacity: 1,
                                y: 0,
                                scale: 1,
                                duration: 0.42,
                                stagger: 0.06,
                                ease: 'power3.out',
                                clearProps: 'transform,opacity'
                            }
                        );
                    }
                });
            } else {
                tickets.forEach(t => {
                    if (dateStr === 'all' || t.getAttribute('data-date') === dateStr) {
                        t.style.display = '';
                    } else {
                        t.style.display = 'none';
                    }
                });
            }
        }
        window.filterScheduleDay = filterScheduleDay;

        // ---------------------------------------------------------
        // 2C. INTERACTIVE SPACE PAN, 2-SECOND DEEP WARP & CARDLESS RASI VIEW
        // ---------------------------------------------------------
        const constellationSchedulesData = @json($constellationPayload);
        let activeConstellationIdx = 0;
        let activeWarpTimeline = null;
        let warpAnimFrameId = null;
        let isWarpCanvasRunning = false;
        let isConstellationTransitioning = false;
        let lastWarpOrigin = { xPercent: 50, yPercent: 50, screenX: window.innerWidth / 2, screenY: window.innerHeight / 2 };
        window.__niskalaSpaceDragged = false;

        // Interactive Space Pan / Drag & Multi-Layer Parallax
        (function initConstellationSpacePan() {
            const viewport = document.getElementById('constellationMapStage');
            const bgLayer = document.getElementById('skyBgLayer');
            const panLayer = document.getElementById('skyPanLayer');
            const innerModal = document.getElementById('constellationDetailModal');
            const innerBg = document.getElementById('innerSpaceBgLayer');
            const innerVisual = document.getElementById('innerConstellationVisualCol');
            if (!viewport || !panLayer) return;

            let isPointerDown = false;
            let startX = 0;
            let startY = 0;
            let panX = 0;
            let panY = 0;
            let basePanX = 0;
            let basePanY = 0;

            function applySpaceTransform(tx, ty, duration = 0.45) {
                const gsap = window.NiskalaGsap;
                if (gsap) {
                    gsap.to(panLayer, { x: tx, y: ty, duration, ease: 'power2.out', overwrite: 'auto', force3D: true });
                    if (bgLayer) {
                        gsap.to(bgLayer, { x: tx * 0.42, y: ty * 0.42, duration: duration * 1.15, ease: 'power2.out', overwrite: 'auto', force3D: true });
                    }
                } else {
                    panLayer.style.transform = `translate3d(${tx}px, ${ty}px, 0)`;
                }
            }

            viewport.addEventListener('pointerdown', (e) => {
                if (isConstellationTransitioning) return;
                if (e.button && e.button !== 0) return;
                isPointerDown = true;
                window.__niskalaSpaceDragged = false;
                startX = e.clientX;
                startY = e.clientY;
                viewport.classList.add('is-dragging');
            });

            window.addEventListener('pointermove', (e) => {
                if (isConstellationTransitioning) return;

                if (isPointerDown) {
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    if (Math.hypot(dx, dy) > 6) {
                        window.__niskalaSpaceDragged = true;
                    }
                    panX = Math.max(-145, Math.min(145, basePanX + dx * 0.75));
                    panY = Math.max(-85, Math.min(85, basePanY + dy * 0.75));
                    applySpaceTransform(panX, panY, 0.16);
                } else if (innerModal && !innerModal.classList.contains('hidden') && !isConstellationTransitioning) {
                    // Gentle parallax inside the zoomed-in inner constellation space only when fully idle
                    if (window.NiskalaGsap) {
                        const inx = ((e.clientX / window.innerWidth) - 0.5) * 20;
                        const iny = ((e.clientY / window.innerHeight) - 0.5) * 14;
                        if (innerBg) window.NiskalaGsap.to(innerBg, { x: -inx * 0.5, y: -iny * 0.5, duration: 0.6, ease: 'power2.out', overwrite: 'auto' });
                        if (innerVisual) window.NiskalaGsap.to(innerVisual, { x: inx * 0.4, y: iny * 0.4, duration: 0.6, ease: 'power2.out', overwrite: 'auto' });
                    }
                } else {
                    // Gentle ambient mouse parallax when hovering over the constellation sky
                    const rect = viewport.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        const nx = ((e.clientX / window.innerWidth) - 0.5) * 28;
                        const ny = ((e.clientY / window.innerHeight) - 0.5) * 18;
                        applySpaceTransform(basePanX + nx, basePanY + ny, 0.75);
                    }
                }
            });

            window.addEventListener('pointerup', () => {
                if (!isPointerDown) return;
                isPointerDown = false;
                basePanX = panX;
                basePanY = panY;
                viewport.classList.remove('is-dragging');
                setTimeout(() => { window.__niskalaSpaceDragged = false; }, 60);
            });
        })();

        // Giant Living Constellation SVG Generator for Left Side of Inner Space
        function getConstellationClusterSvg(idx) {
            const variant = idx % 3;
            if (variant === 0) {
                // RASI LYRA (The Celestial Harp & Alpha Star Vega)
                return `
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 400 400" fill="none">
                        <circle cx="200" cy="200" r="165" stroke="rgba(188,129,51,0.22)" stroke-width="0.9" stroke-dasharray="4 7" />
                        <circle cx="200" cy="200" r="115" stroke="rgba(245,176,65,0.14)" stroke-width="0.7" />
                        <!-- Constellation Lines of Lyra -->
                        <polyline points="265,78 210,145 145,165 210,145 235,235 165,305 115,245 145,165"
                            stroke="#F5B041" stroke-width="1.8" stroke-opacity="0.85" />
                        <line x1="235" y1="235" x2="115" y2="245" stroke="#DCC99D" stroke-width="1" stroke-dasharray="3 5" opacity="0.55" />
                        <!-- Alpha Lyrae (Vega) Major Star -->
                        <g transform="translate(265,78)">
                            <circle cx="0" cy="0" r="18" fill="rgba(245,176,65,0.25)" />
                            <path d="M0 -22 L2.5 -2.5 L22 0 L2.5 2.5 L0 22 L-2.5 2.5 L-22 0 L-2.5 -2.5 Z" fill="#FFFDF9" />
                            <circle cx="0" cy="0" r="5" fill="#FFFFFF" />
                            <text x="16" y="-10" fill="#FFD166" font-family="monospace" font-size="10" letter-spacing="0.2em">α VEGA</text>
                        </g>
                        <!-- Secondary Stars -->
                        <g transform="translate(210,145)"><circle r="9" fill="rgba(245,176,65,0.2)"/><circle r="4" fill="#FFF8E7"/><text x="12" y="4" fill="#DCC99D" font-family="monospace" font-size="8.5" opacity="0.8">ζ Lyrae</text></g>
                        <g transform="translate(145,165)"><circle r="8" fill="rgba(245,176,65,0.2)"/><circle r="3.8" fill="#F5B041"/><text x="-58" y="4" fill="#DCC99D" font-family="monospace" font-size="8.5" opacity="0.8">δ Lyrae</text></g>
                        <g transform="translate(235,235)"><circle r="10" fill="rgba(245,176,65,0.22)"/><circle r="4.5" fill="#FFF8E7"/><text x="12" y="4" fill="#DCC99D" font-family="monospace" font-size="8.5" opacity="0.8">β Sheliak</text></g>
                        <g transform="translate(165,305)"><circle r="11" fill="rgba(245,176,65,0.25)"/><path d="M0 -13 L1.6 -1.6 L13 0 L1.6 1.6 L0 13 L-1.6 1.6 L-13 0 L-1.6 -1.6 Z" fill="#FFF8E7"/><circle r="4.2" fill="#FFFFFF"/><text x="14" y="5" fill="#FFD166" font-family="monospace" font-size="9">γ Sulafat</text></g>
                        <g transform="translate(115,245)"><circle r="7" fill="rgba(245,176,65,0.18)"/><circle r="3.2" fill="#DCC99D"/></g>
                    </svg>
                `;
            } else if (variant === 1) {
                // RASI ORION (The Celestial Hunter & 3 Belt Stars)
                return `
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 400 400" fill="none">
                        <circle cx="200" cy="200" r="165" stroke="rgba(188,129,51,0.22)" stroke-width="0.9" stroke-dasharray="4 7" />
                        <circle cx="200" cy="200" r="115" stroke="rgba(245,176,65,0.14)" stroke-width="0.7" />
                        <!-- Constellation Lines of Orion -->
                        <polyline points="125,95 205,65 275,110 230,195 170,210 125,95" stroke="#F5B041" stroke-width="1.6" stroke-opacity="0.85" />
                        <polyline points="170,210 200,202 230,195 265,305 140,315 170,210" stroke="#F5B041" stroke-width="1.8" stroke-opacity="0.85" />
                        <!-- Betelgeuse -->
                        <g transform="translate(125,95)">
                            <circle r="16" fill="rgba(245,176,65,0.28)" />
                            <path d="M0 -20 L2.2 -2.2 L20 0 L2.2 2.2 L0 20 L-2.2 2.2 L-20 0 L-2.2 -2.2 Z" fill="#FFD166" />
                            <circle r="4.8" fill="#FFF8E7" />
                            <text x="-82" y="-8" fill="#FFD166" font-family="monospace" font-size="9.5">α BETELGEUSE</text>
                        </g>
                        <!-- Bellatrix -->
                        <g transform="translate(275,110)"><circle r="10" fill="rgba(245,176,65,0.22)"/><circle r="4.2" fill="#FFF8E7"/><text x="12" y="4" fill="#DCC99D" font-family="monospace" font-size="8.5">γ Bellatrix</text></g>
                        <!-- 3 Belt Stars -->
                        <g transform="translate(170,210)"><circle r="8" fill="rgba(255,248,231,0.25)"/><circle r="3.8" fill="#FFFFFF"/></g>
                        <g transform="translate(200,202)"><circle r="9" fill="rgba(255,248,231,0.3)"/><circle r="4.2" fill="#FFFFFF"/><text x="14" y="-8" fill="#FFD166" font-family="monospace" font-size="8.5">ε Alnilam</text></g>
                        <g transform="translate(230,195)"><circle r="8" fill="rgba(255,248,231,0.25)"/><circle r="3.8" fill="#FFFFFF"/></g>
                        <!-- Rigel & Saiph -->
                        <g transform="translate(265,305)">
                            <circle r="17" fill="rgba(255,248,231,0.28)" />
                            <path d="M0 -21 L2.3 -2.3 L21 0 L2.3 2.3 L0 21 L-2.3 2.3 L-21 0 L-2.3 -2.3 Z" fill="#FFFDF9" />
                            <circle r="5" fill="#FFFFFF" />
                            <text x="14" y="14" fill="#FFF8E7" font-family="monospace" font-size="10">β RIGEL</text>
                        </g>
                        <g transform="translate(140,315)"><circle r="9" fill="rgba(245,176,65,0.2)"/><circle r="3.8" fill="#DCC99D"/><text x="-55" y="12" fill="#DCC99D" font-family="monospace" font-size="8.5">κ Saiph</text></g>
                        <g transform="translate(205,65)"><circle r="3.2" fill="#DCC99D"/></g>
                    </svg>
                `;
            } else {
                // RASI CYGNUS (The Cosmic Swan / Garuda)
                return `
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 400 400" fill="none">
                        <circle cx="200" cy="200" r="165" stroke="rgba(188,129,51,0.22)" stroke-width="0.9" stroke-dasharray="4 7" />
                        <circle cx="200" cy="200" r="115" stroke="rgba(245,176,65,0.14)" stroke-width="0.7" />
                        <!-- Cross Lines of Cygnus -->
                        <line x1="200" y1="68" x2="200" y2="332" stroke="#F5B041" stroke-width="1.9" />
                        <polyline points="72,195 135,175 200,168 265,175 328,195" stroke="#F5B041" stroke-width="1.8" />
                        <polyline points="72,195 200,332 328,195" stroke="#DCC99D" stroke-width="0.9" stroke-dasharray="3 6" opacity="0.45" />
                        <!-- Alpha Cygni (Deneb) -->
                        <g transform="translate(200,68)">
                            <circle r="18" fill="rgba(245,176,65,0.28)" />
                            <path d="M0 -22 L2.5 -2.5 L22 0 L2.5 2.5 L0 22 L-2.5 2.5 L-22 0 L-2.5 -2.5 Z" fill="#FFFDF9" />
                            <circle r="5" fill="#FFFFFF" />
                            <text x="16" y="-6" fill="#FFD166" font-family="monospace" font-size="10">α DENEB</text>
                        </g>
                        <!-- Sadr (Heart Star) -->
                        <g transform="translate(200,168)">
                            <circle r="13" fill="rgba(245,176,65,0.25)" />
                            <path d="M0 -14 L1.8 -1.8 L14 0 L1.8 1.8 L0 14 L-1.8 1.8 L-14 0 L-1.8 -1.8 Z" fill="#FFD166" />
                            <circle r="4.5" fill="#FFF8E7" />
                            <text x="14" y="-8" fill="#FFF8E7" font-family="monospace" font-size="9">γ Sadr</text>
                        </g>
                        <!-- Wings & Beak (Albireo) -->
                        <g transform="translate(72,195)"><circle r="9" fill="rgba(245,176,65,0.2)"/><circle r="4" fill="#FFF8E7"/><text x="-12" y="20" fill="#DCC99D" font-family="monospace" font-size="8.5">δ Fawaris</text></g>
                        <g transform="translate(328,195)"><circle r="9" fill="rgba(245,176,65,0.2)"/><circle r="4" fill="#FFF8E7"/><text x="-35" y="20" fill="#DCC99D" font-family="monospace" font-size="8.5">ε Gienah</text></g>
                        <g transform="translate(200,332)"><circle r="12" fill="rgba(245,176,65,0.25)"/><circle r="4.5" fill="#FFD166"/><text x="14" y="5" fill="#FFD166" font-family="monospace" font-size="9">β ALBIREO</text></g>
                    </svg>
                `;
            }
        }

        function populateConstellationModal(idx) {
            const item = constellationSchedulesData[idx];
            if (!item) return;

            const pointEl = document.getElementById('cModalPointLabel');
            if (pointEl) pointEl.innerText = `${item.pointLabel} · ${item.rasi}`;

            const badgeEl = document.getElementById('cModalDayBadge');
            if (badgeEl) badgeEl.innerText = item.badge;

            const mythEl = document.getElementById('cModalRasiMyth');
            if (mythEl) mythEl.innerText = `✦ ${item.rasiMyth || item.rasi} ✦`;

            const codeEl = document.getElementById('cModalCode');
            if (codeEl) codeEl.innerText = `KOORDINAT ${item.code} · LANGIT NISKALA`;

            const titleEl = document.getElementById('cModalTitle');
            if (titleEl) titleEl.innerText = item.title;

            const dateEl = document.getElementById('cModalDate');
            if (dateEl) dateEl.innerText = `📅 ${item.dayName}, ${item.dateFull}`;

            const timeEl = document.getElementById('cModalTime');
            if (timeEl) timeEl.innerText = `⏰ ${item.timeRange}`;

            const hallEl = document.getElementById('cModalHall');
            if (hallEl) hallEl.innerText = `📍 ${item.hall}`;

            const descEl = document.getElementById('cModalFullDesc');
            if (descEl) descEl.innerText = item.fullDesc;

            const svgBox = document.getElementById('cModalConstellationSvgBox');
            if (svgBox) {
                svgBox.innerHTML = getConstellationClusterSvg(idx);
            }

            // Pure Floating Rundown Rows (Zero Card, Zero Box)
            const rundownContainer = document.getElementById('cModalRundownList');
            if (rundownContainer && Array.isArray(item.rundown)) {
                rundownContainer.innerHTML = item.rundown.map((step, sIdx) => `
                    <div class="relative group">
                        <span class="absolute -left-[25px] top-1.5 w-2 h-2 rounded-full bg-[#F5B041] shadow-[0_0_10px_#F5B041]"></span>
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h5 class="font-display font-bold text-base sm:text-lg text-[#FFF8E7] tracking-wide">
                                <span class="font-mono-code text-xs text-[#F5B041] mr-2">0${sIdx + 1}.</span>${step.title}
                            </h5>
                            <span class="font-mono-code text-xs text-[#FFD166] tracking-wider">
                                ${step.time}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-[#DCC99D]/80 mt-1 leading-relaxed max-w-xl">
                            ${step.note}
                        </p>
                    </div>
                `).join('');
            }
        }

        // 60fps 2-Second 3D Starfield Warp & Motion Blur Renderer (Optimized Hand-off)
        function playDeepSpaceWarpCanvas(originX, originY, durationMs = 2000) {
            const canvas = document.getElementById('spaceWarpCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            if (warpAnimFrameId) cancelAnimationFrame(warpAnimFrameId);
            isWarpCanvasRunning = true;

            // Cap internal resolution to 1:1 viewport for maximum GPU fill-rate efficiency during motion trails
            const w = (canvas.width = window.innerWidth);
            const h = (canvas.height = window.innerHeight);

            const numStars = 120;
            const stars = [];
            for (let i = 0; i < numStars; i++) {
                stars.push({
                    angle: Math.random() * Math.PI * 2,
                    dist: 10 + Math.random() * Math.max(w, h) * 0.65,
                    speed: 0.75 + Math.random() * 1.45,
                    size: 1.0 + Math.random() * 2.0,
                    isGold: Math.random() > 0.4
                });
            }

            const startTime = performance.now();

            function renderFrame(now) {
                if (!isWarpCanvasRunning) return;
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / durationMs);

                ctx.clearRect(0, 0, w, h);

                // Smooth bell-curve warp velocity: slow start -> high-speed hyperspace -> smooth deceleration
                const warpFactor = Math.sin(progress * Math.PI);
                const centerShift = Math.min(1, progress * 1.3);
                const cx = originX + (w / 2 - originX) * centerShift;
                const cy = originY + (h / 2 - originY) * centerShift;

                // Deep space radial glow at the target star center
                if (warpFactor > 0.04) {
                    const coreRadius = 50 + warpFactor * 320;
                    const grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, coreRadius);
                    grad.addColorStop(0, `rgba(255, 250, 235, ${0.52 * warpFactor})`);
                    grad.addColorStop(0.35, `rgba(245, 176, 65, ${0.25 * warpFactor})`);
                    grad.addColorStop(1, 'rgba(6, 11, 24, 0)');
                    ctx.fillStyle = grad;
                    ctx.fillRect(0, 0, w, h);
                }

                // Draw radially streaking stars with motion-blur trails
                for (let i = 0; i < numStars; i++) {
                    const s = stars[i];
                    const step = (2.5 + warpFactor * 34) * s.speed;
                    s.dist += step;

                    const maxR = Math.max(w, h) * 0.85;
                    if (s.dist > maxR) {
                        s.dist = 6 + Math.random() * 30;
                    }

                    const streakLen = Math.max(2, warpFactor * 88 * s.speed);
                    const r1 = Math.max(2, s.dist - streakLen);
                    const r2 = s.dist;

                    const x1 = cx + Math.cos(s.angle) * r1;
                    const y1 = cy + Math.sin(s.angle) * r1;
                    const x2 = cx + Math.cos(s.angle) * r2;
                    const y2 = cy + Math.sin(s.angle) * r2;

                    const alpha = Math.min(1, (0.25 + warpFactor * 0.85) * (1 - progress * 0.3));
                    ctx.strokeStyle = s.isGold
                        ? `rgba(245, 195, 95, ${alpha})`
                        : `rgba(255, 250, 240, ${alpha})`;
                    ctx.lineWidth = s.size * (0.85 + warpFactor * 0.65);
                    ctx.lineCap = 'round';
                    ctx.beginPath();
                    ctx.moveTo(x1, y1);
                    ctx.lineTo(x2, y2);
                    ctx.stroke();
                }

                // Gracefully halt canvas rendering once the modal begins to reveal (saving 100% GPU power for arrival)
                if (progress < 0.82 && isWarpCanvasRunning) {
                    warpAnimFrameId = requestAnimationFrame(renderFrame);
                } else {
                    isWarpCanvasRunning = false;
                }
            }

            warpAnimFrameId = requestAnimationFrame(renderFrame);
        }

        function openConstellationDetail(idx, cardEl = null) {
            if (!constellationSchedulesData || !constellationSchedulesData[idx]) return;
            activeConstellationIdx = idx;
            populateConstellationModal(idx);

            const stage = document.getElementById('constellationMapStage');
            const warpOverlay = document.getElementById('celestialWarpOverlay');
            const modal = document.getElementById('constellationDetailModal');
            const dialog = document.getElementById('constellationDetailDialog');
            const gsap = window.NiskalaGsap;

            if (window.NiskalaLenis) window.NiskalaLenis.stop();

            let screenX = window.innerWidth / 2;
            let screenY = window.innerHeight / 2;
            let originXPercent = 50;
            let originYPercent = 50;

            if (cardEl && stage) {
                const beaconEl = cardEl.querySelector('.js-star-beacon-anchor') || cardEl;
                const beaconRect = beaconEl.getBoundingClientRect();
                const stageRect = stage.getBoundingClientRect();

                screenX = beaconRect.left + beaconRect.width / 2;
                screenY = beaconRect.top + beaconRect.height / 2;

                if (stageRect.width > 0 && stageRect.height > 0) {
                    originXPercent = ((screenX - stageRect.left) / stageRect.width) * 100;
                    originYPercent = ((screenY - stageRect.top) / stageRect.height) * 100;
                }
            }

            lastWarpOrigin = { xPercent: originXPercent, yPercent: originYPercent, screenX, screenY };

            if (!gsap || !stage || !warpOverlay || !modal || !dialog) {
                if (modal) modal.classList.remove('hidden');
                return;
            }

            if (activeWarpTimeline) activeWarpTimeline.kill();
            isConstellationTransitioning = true;

            gsap.set(stage, {
                transformOrigin: `${originXPercent}% ${originYPercent}%`,
                visibility: 'visible'
            });

            warpOverlay.classList.remove('hidden');
            modal.classList.remove('hidden');
            gsap.set(warpOverlay, { opacity: 0, force3D: true });
            gsap.set(modal, { opacity: 0, force3D: true });
            gsap.set(dialog, { scale: 0.94, opacity: 0, force3D: true });

            // Launch 2.0-Second 3D Starfield Warp with Radial Motion Blur
            playDeepSpaceWarpCanvas(screenX, screenY, 2000);

            activeWarpTimeline = gsap.timeline({
                onComplete: () => {
                    isConstellationTransitioning = false;
                }
            });

            // STAGE 1 (0.00s - 0.22s): Subtle camera pull-back breathing before warp launch
            activeWarpTimeline.to(stage, {
                scale: 0.96,
                duration: 0.22,
                ease: 'power2.out',
                force3D: true
            }, 0);

            // STAGE 2 (0.18s - 0.52s): Zoom forward into the target star, stage fades & is cleanly hidden
            activeWarpTimeline.to(stage, {
                scale: 1.65,
                opacity: 0,
                duration: 0.34,
                ease: 'power2.in',
                force3D: true,
                onComplete: () => {
                    stage.style.visibility = 'hidden';
                }
            }, 0.18);

            activeWarpTimeline.to(warpOverlay, {
                opacity: 1,
                duration: 0.30,
                ease: 'power2.in',
                force3D: true
            }, 0.15);

            // STAGE 3 (1.38s - 2.00s): Single-layer 60fps arrival into the cardless Constellation Space
            activeWarpTimeline.to(modal, {
                opacity: 1,
                duration: 0.55,
                ease: 'power2.out',
                force3D: true
            }, 1.38);

            activeWarpTimeline.to(dialog, {
                scale: 1,
                opacity: 1,
                duration: 0.62,
                ease: 'power2.out',
                force3D: true
            }, 1.38);

            activeWarpTimeline.to(warpOverlay, {
                opacity: 0,
                duration: 0.42,
                ease: 'power2.out',
                force3D: true,
                onComplete: () => {
                    isWarpCanvasRunning = false;
                    if (warpAnimFrameId) {
                        cancelAnimationFrame(warpAnimFrameId);
                        warpAnimFrameId = null;
                    }
                    warpOverlay.classList.add('hidden');
                }
            }, 1.45);
        }
        window.openConstellationDetail = openConstellationDetail;

        function navigateConstellationDetail(delta) {
            if (!constellationSchedulesData || constellationSchedulesData.length === 0) return;
            activeConstellationIdx = (activeConstellationIdx + delta + constellationSchedulesData.length) % constellationSchedulesData.length;
            const visualCol = document.getElementById('innerConstellationVisualCol');
            const infoCol = document.getElementById('innerConstellationInfoCol');
            const gsap = window.NiskalaGsap;

            populateConstellationModal(activeConstellationIdx);

            if (gsap) {
                if (visualCol) {
                    gsap.fromTo(visualCol,
                        { opacity: 0.2, scale: 0.92 },
                        { opacity: 1, scale: 1, duration: 0.42, ease: 'power2.out', force3D: true }
                    );
                }
                if (infoCol) {
                    gsap.fromTo(infoCol,
                        { opacity: 0.2, x: delta > 0 ? 18 : -18 },
                        { opacity: 1, x: 0, duration: 0.38, ease: 'power2.out', force3D: true }
                    );
                }
            }
        }
        window.navigateConstellationDetail = navigateConstellationDetail;

        function closeConstellationDetail(skipScrollRestore = false) {
            const stage = document.getElementById('constellationMapStage');
            const warpOverlay = document.getElementById('celestialWarpOverlay');
            const modal = document.getElementById('constellationDetailModal');
            const dialog = document.getElementById('constellationDetailDialog');
            const gsap = window.NiskalaGsap;

            isWarpCanvasRunning = false;
            if (activeWarpTimeline) {
                activeWarpTimeline.kill();
                activeWarpTimeline = null;
            }
            if (warpAnimFrameId) {
                cancelAnimationFrame(warpAnimFrameId);
                warpAnimFrameId = null;
            }
            if (warpOverlay) warpOverlay.classList.add('hidden');

            if (gsap && stage && modal && dialog) {
                isConstellationTransitioning = true;
                stage.style.visibility = 'visible';

                const closeTl = gsap.timeline({
                    onComplete: () => {
                        isConstellationTransitioning = false;
                        modal.classList.add('hidden');
                        gsap.set(stage, { clearProps: 'transform,opacity,visibility' });
                        if (!skipScrollRestore && window.NiskalaLenis) {
                            window.NiskalaLenis.start();
                        }
                    }
                });

                // 1. Smoothly fade out the modal & dialog (pure GPU opacity & micro-scale)
                closeTl.to(dialog, {
                    scale: 0.95,
                    opacity: 0,
                    duration: 0.30,
                    ease: 'power2.in',
                    force3D: true
                }, 0);

                closeTl.to(modal, {
                    opacity: 0,
                    duration: 0.34,
                    ease: 'power2.inOut',
                    force3D: true
                }, 0.02);

                // 2. Stage smoothly settles back in from a gentle 1.06x scale to 1.0x (No massive 2.15x texture spike!)
                closeTl.fromTo(stage,
                    { scale: 1.06, opacity: 0 },
                    { scale: 1, opacity: 1, duration: 0.48, ease: 'power2.out', force3D: true },
                    0.08
                );
            } else {
                isConstellationTransitioning = false;
                if (modal) modal.classList.add('hidden');
                if (stage) {
                    stage.style.transform = '';
                    stage.style.opacity = '';
                    stage.style.visibility = '';
                }
                if (!skipScrollRestore && window.NiskalaLenis) {
                    window.NiskalaLenis.start();
                }
            }
        }
        window.closeConstellationDetail = closeConstellationDetail;

        function jumpFromConstellationToPass() {
            closeConstellationDetail(false);
            setTimeout(() => {
                const passSection = document.getElementById('daftar-pass');
                if (passSection) {
                    passSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                setTimeout(() => document.getElementById('inputFullName')?.focus(), 750);
            }, 600);
        }
        window.jumpFromConstellationToPass = jumpFromConstellationToPass;

        window.addEventListener('keydown', function (e) {
            const modal = document.getElementById('constellationDetailModal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') {
                closeConstellationDetail();
            } else if (e.key === 'ArrowLeft') {
                navigateConstellationDetail(-1);
            } else if (e.key === 'ArrowRight') {
                navigateConstellationDetail(1);
            }
        });

        // ---------------------------------------------------------
        // 3. TURNTABLE PROJECTION SANCTUM & CURATORIAL DOSSIER MODAL
        // ---------------------------------------------------------
        const niskalaFilmsData = @json($allFilms->values());
        let activeFilmRecordIdx = 0;
        const niskalaConstellationNames = [
            'RASI LYRA', 'RASI ORION', 'RASI CYGNUS', 'RASI CASSIOPEIA',
            'RASI ANDROMEDA', 'RASI PERSEUS', 'RASI AQUILA', 'RASI VELA'
        ];

        function escapeDossierHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function switchModalTab(tabId) {
            const tabs = ['sinopsis', 'manuskrip', 'kru'];
            tabs.forEach(t => {
                const btn = document.getElementById('tabBtn-' + t);
                const pane = document.getElementById('modalTab-' + t);
                if (btn) {
                    if (t === tabId) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                }
                if (pane) {
                    if (t === tabId) {
                        pane.classList.remove('hidden');
                        const gsap = window.NiskalaGsap;
                        if (gsap) {
                            gsap.fromTo(pane, { opacity: 0, y: 8 }, { opacity: 1, y: 0, duration: 0.28, ease: 'power2.out' });
                        }
                    } else {
                        pane.classList.add('hidden');
                    }
                }
            });
        }
        window.switchModalTab = switchModalTab;

        function populateFilmModalData(film, idx, deferVideo = false) {
            if (!film) return;

            // 1. Title & Director Headers
            const titleEl = document.getElementById('modalTitle');
            if (titleEl) titleEl.innerText = film.title || 'Karya Sinema Niskala';

            const dirEl = document.getElementById('modalDirector');
            if (dirEl) dirEl.innerText = 'Sutradara: ' + (film.director_name || 'Kreator Anonim');

            // 2. Technical Passport Data
            const specCodeEl = document.getElementById('modalSpecCode');
            if (specCodeEl) specCodeEl.innerText = `#0${idx + 1}`;

            const topRasiLabel = document.getElementById('modalTopRasiLabel');
            if (topRasiLabel) {
                const rasi = niskalaConstellationNames[idx % niskalaConstellationNames.length];
                topRasiLabel.innerText = `REKAMAN #0${idx + 1} · ${rasi}`;
            }

            const catBadge = document.getElementById('modalCategoryBadge');
            if (catBadge) catBadge.innerText = film.category ? film.category.name : 'Arkana Film';

            const ageRatingEl = document.getElementById('modalAgeRating');
            if (ageRatingEl) ageRatingEl.innerText = film.age_rating || '13+';

            const durEl = document.getElementById('modalDuration');
            if (durEl) durEl.innerText = '✦ ' + (film.duration_minutes || '—') + ' Menit';

            const batchEl = document.getElementById('modalBatchYear');
            if (batchEl) {
                const yearStr = film.batch_year ? String(film.batch_year) : '2026';
                batchEl.innerText = film.institution ? `${yearStr} · ${film.institution}` : `${yearStr} · ISI`;
            }

            // Award Badge Row
            const awardRow = document.getElementById('modalAwardRow');
            const awardBadge = document.getElementById('modalAwardBadge');
            if (awardRow && awardBadge) {
                if (film.award_badges && film.award_badges.trim().length > 0) {
                    awardBadge.innerText = '🏆 ' + film.award_badges.trim();
                    awardRow.classList.remove('hidden');
                } else {
                    awardRow.classList.add('hidden');
                }
            }

            // 3. Screening Schedule Box
            const schedBox = document.getElementById('modalScheduleBox');
            if (schedBox) {
                const schedDate = document.getElementById('modalScheduleDate');
                const schedTime = document.getElementById('modalScheduleTime');
                const schedHall = document.getElementById('modalScheduleHall');

                if (film.screening_schedules && film.screening_schedules.length > 0) {
                    const s = film.screening_schedules[0];
                    if (schedDate) {
                        if (s.screening_date) {
                            const d = new Date(s.screening_date.replace(/-/g, '/'));
                            schedDate.innerText = !isNaN(d.getTime())
                                ? d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
                                : s.screening_date;
                        } else {
                            schedDate.innerText = '26 Nov 2026';
                        }
                    }
                    if (schedTime) {
                        schedTime.innerText = (s.start_time || '14:00') + (s.end_time ? ' - ' + s.end_time : '') + ' WIB';
                    }
                    if (schedHall) {
                        schedHall.innerText = '📍 ' + (s.hall_location || 'Hall Nusantara');
                    }
                } else {
                    if (schedDate) schedDate.innerText = '26 - 28 Nov 2026';
                    if (schedTime) schedTime.innerText = 'Sesi Utama Festival';
                    if (schedHall) schedHall.innerText = '📍 Gedung Kesenian ISI';
                }
                schedBox.classList.remove('hidden');
            }

            // 4. Record Index & Miniature Turntable Thumbnail
            const recordLabel = document.getElementById('modalRecordIndexLabel');
            if (recordLabel) {
                recordLabel.innerText = `PEMUTAR PIRINGAN · REKAMAN #0${idx + 1}`;
            }

            const discThumb = document.getElementById('modalDiscThumb');
            if (discThumb) {
                if (film.poster_url) {
                    discThumb.src = film.poster_url;
                    discThumb.classList.remove('hidden');
                } else {
                    discThumb.classList.add('hidden');
                }
            }

            // Peeking Vinyl Disc Behind Master Poster (Opsi 2)
            const dockedDiscThumb = document.getElementById('modalDockedDiscThumb');
            if (dockedDiscThumb) {
                if (film.poster_url) {
                    dockedDiscThumb.src = film.poster_url;
                    dockedDiscThumb.classList.remove('hidden');
                } else {
                    dockedDiscThumb.classList.add('hidden');
                }
            }

            // 5. Master Poster in Left Column
            const modalFullPoster = document.getElementById('modalFullPoster');
            const posterContainer = document.getElementById('modalPosterContainer');
            const posterStage = document.getElementById('modalPosterSleeveStage');
            if (modalFullPoster && posterContainer) {
                if (film.poster_url) {
                    modalFullPoster.src = film.poster_url;
                    posterContainer.classList.remove('hidden');
                    if (posterStage) posterStage.classList.remove('hidden');
                } else {
                    posterContainer.classList.add('hidden');
                    if (posterStage) posterStage.classList.add('hidden');
                }
            }

            // 6. Synopsis Tab (Tab 1)
            const synEl = document.getElementById('modalSynopsis');
            if (synEl) synEl.innerText = film.synopsis || 'Sinopsis kurasi belum diunggah.';

            // 7. Director Note & Manuscript Tab (Tab 2)
            const noteArea = document.getElementById('modalDirectorNoteArea');
            const noteText = document.getElementById('modalDirectorNote');
            const dirSig = document.getElementById('modalDirectorSignature');
            if (noteText) {
                noteText.innerText = film.director_note
                    ? `"${film.director_note}"`
                    : '"Karya visual ini dipersembahkan sebagai cermin refleksi ruang dan waktu, menghubungkan jiwa penonton dengan jejak niskala sang kreator."';
            }
            if (dirSig) {
                dirSig.innerText = 'Tertanda, ' + (film.director_name || 'Sutradara');
            }
            if (noteArea) {
                noteArea.classList.remove('hidden');
            }

            // 8. Crew Grid (Tab 3)
            const crewGrid = document.getElementById('modalCrewGrid');
            if (crewGrid) {
                crewGrid.innerHTML = '';
                const rawCrew = film.crew_info || `Sutradara: ${film.director_name || 'Sineas ISI'}\nProduser: Komunitas KREMA ISI\nSinematografer: Studio Sinema ISI\nPenata Suara: Tim Tata Suara ISI`;
                const lines = rawCrew.split('\n').map(l => l.trim()).filter(l => l.length > 0);

                lines.forEach(line => {
                    const sepIdx = line.indexOf(':');
                    let role = 'Kru Produksi';
                    let name = line;
                    if (sepIdx !== -1) {
                        role = line.substring(0, sepIdx).trim();
                        name = line.substring(sepIdx + 1).trim() || '—';
                    }
                    const card = document.createElement('div');
                    card.className = 'p-3 rounded-md bg-[#080D1A]/90 border border-[#BC8133]/30 hover:border-[#DCC99D]/60 transition-colors shadow-sm';
                    card.innerHTML = `
                        <div class="text-[9.5px] font-mono-code text-[#BC8133] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                            <span class="text-xs">✦</span>
                            <span>${escapeDossierHtml(role)}</span>
                        </div>
                        <div class="text-xs font-serif-editorial text-[#FFF8E7] font-medium tracking-wide">
                            ${escapeDossierHtml(name)}
                        </div>
                    `;
                    crewGrid.appendChild(card);
                });
            }

            // 9. Video Trailer / Master Canvas (Supports deferred iframe mounting for 60fps animation)
            const videoArea = document.getElementById('modalVideoArea');
            if (videoArea) {
                if (!deferVideo && film.trailer_url && (film.trailer_url.includes('youtube.com') || film.trailer_url.includes('youtu.be/'))) {
                    mountFilmModalVideo(film);
                } else if (film.backdrop_url || film.poster_url) {
                    videoArea.innerHTML = `<img src="${film.backdrop_url || film.poster_url}" class="w-full h-full object-cover">`;
                } else {
                    videoArea.innerHTML = `<div class="w-full h-full flex items-center justify-center bg-[#070B14] text-[#BC8133]/60 font-mono-code text-xs uppercase tracking-widest">✦ Rekaman Proyeksi Eksklusif ✦</div>`;
                }
            }

            // Always reset to Tab 1 (Sinopsis) when loading fresh film
            switchModalTab('sinopsis');
        }

        function mountFilmModalVideo(film) {
            const videoArea = document.getElementById('modalVideoArea');
            if (!videoArea || !film) return;
            if (film.trailer_url && (film.trailer_url.includes('youtube.com') || film.trailer_url.includes('youtu.be/'))) {
                let videoId = 'dQw4w9WgXcQ';
                if (film.trailer_url.includes('v=')) {
                    videoId = film.trailer_url.split('v=')[1]?.split('&')[0] || videoId;
                } else if (film.trailer_url.includes('youtu.be/')) {
                    videoId = film.trailer_url.split('youtu.be/')[1]?.split('?')[0] || videoId;
                }
                videoArea.innerHTML = `<iframe class="w-full h-full" src="https://www.youtube.com/embed/${videoId}?autoplay=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            }
        }

        let activeSourceCardDisc = null;
        let activeDiscFlightTimeline = null;

        function openFilmModal(filmOrIdx, triggerEl = null) {
            let film = null;
            if (typeof filmOrIdx === 'number') {
                activeFilmRecordIdx = filmOrIdx;
                film = niskalaFilmsData[filmOrIdx];
            } else {
                film = filmOrIdx;
                const foundIdx = niskalaFilmsData.findIndex(f => f.id === film?.id);
                activeFilmRecordIdx = foundIdx >= 0 ? foundIdx : 0;
            }

            if (!film) return;

            // 1. Measure starting coordinates of the clicked catalog card's Celestial Disc
            const sourceCard = triggerEl || document.querySelector(`.film-item[data-idx="${activeFilmRecordIdx}"]`);
            const cardDisc = sourceCard ? sourceCard.querySelector('.niskala-celestial-disc') : null;
            let startRect = null;
            if (cardDisc) {
                const r = cardDisc.getBoundingClientRect();
                if (r.width > 0 && r.height > 0) {
                    startRect = { top: r.top, left: r.left, width: r.width, height: r.height };
                }
            }

            // Defer heavy YouTube iframe loading until after the 60fps disc animation finishes
            populateFilmModalData(film, activeFilmRecordIdx, true);

            const modal = document.getElementById('filmModal');
            const dialog = document.getElementById('filmModalDialog');
            const modalDockedDisc = document.getElementById('modalDockedDisc');
            const flyingProxy = document.getElementById('flyingDiscProxy');
            const flyingThumb = document.getElementById('flyingDiscThumb');
            if (!modal) return;

            if (activeDiscFlightTimeline) {
                activeDiscFlightTimeline.kill();
                activeDiscFlightTimeline = null;
            }
            if (activeSourceCardDisc) {
                activeSourceCardDisc.style.opacity = '';
                activeSourceCardDisc = null;
            }

            modal.classList.remove('hidden');
            modal.scrollTop = 0;
            document.body.style.overflow = 'hidden';
            if (window.NiskalaLenis) {
                window.NiskalaLenis.stop();
            }

            const gsap = window.NiskalaGsap;
            if (gsap && dialog) {
                // Reset dialog transform briefly to measure exact target coordinates of modalDockedDisc
                gsap.killTweensOf(dialog);
                gsap.set(dialog, { clearProps: 'transform,opacity' });
                if (modalDockedDisc) {
                    gsap.killTweensOf(modalDockedDisc);
                    gsap.set(modalDockedDisc, { clearProps: 'x,opacity' });
                }

                const rawEndRect = modalDockedDisc ? modalDockedDisc.getBoundingClientRect() : null;

                // 4-Stage 60fps Pure GPU Choreography:
                // Card Eject -> Fly Large to Screen Center -> Breathing Room + Modal Reveal Behind -> Glide Into Poster Sleeve
                if (startRect && rawEndRect && rawEndRect.width > 0 && flyingProxy && modalDockedDisc) {
                    const BASE_PROXY_SIZE = 250;
                    const halfProxy = BASE_PROXY_SIZE / 2;

                    activeSourceCardDisc = cardDisc;
                    if (cardDisc) cardDisc.style.opacity = '0';

                    if (flyingThumb) {
                        if (film.poster_url) {
                            flyingThumb.src = film.poster_url;
                            flyingThumb.classList.remove('hidden');
                        } else {
                            flyingThumb.classList.add('hidden');
                        }
                    }

                    // Compute pure GPU translate (x, y) & scale values
                    const startCx = startRect.left + startRect.width / 2;
                    const startCy = startRect.top + startRect.height / 2;
                    const startScale = startRect.width / BASE_PROXY_SIZE;

                    const ejectCx = startCx + 42;
                    const ejectCy = startCy - 8;
                    const ejectScale = startScale * 1.08;

                    const centerCx = window.innerWidth / 2;
                    const centerCy = window.innerHeight / 2;
                    const heroDiameter = Math.min(256, Math.min(window.innerWidth, window.innerHeight) * 0.52);
                    const centerScale = heroDiameter / BASE_PROXY_SIZE;

                    const endCx = rawEndRect.left + rawEndRect.width / 2;
                    const endCy = Math.min(rawEndRect.top + rawEndRect.height / 2, window.innerHeight - 105);
                    const endScale = rawEndRect.width / BASE_PROXY_SIZE;

                    // Keep dialog & docked disc hidden initially while disc flies to center
                    gsap.set(dialog, { opacity: 0, scale: 0.94, y: 24 });
                    gsap.set(modalDockedDisc, { opacity: 0, x: -50 });

                    flyingProxy.classList.remove('hidden');
                    gsap.killTweensOf(flyingProxy);
                    gsap.set(flyingProxy, {
                        x: startCx - halfProxy,
                        y: startCy - halfProxy,
                        scale: startScale,
                        rotation: 0,
                        opacity: 1,
                        force3D: true
                    });

                    activeDiscFlightTimeline = gsap.timeline({
                        onComplete: () => {
                            flyingProxy.classList.add('hidden');
                            if (activeSourceCardDisc) {
                                activeSourceCardDisc.style.opacity = '';
                                activeSourceCardDisc = null;
                            }
                            activeDiscFlightTimeline = null;
                            mountFilmModalVideo(film);
                        }
                    });

                    // Tahap 1 (0.00s - 0.22s): Eject keluar dari sampul kartu katalog
                    activeDiscFlightTimeline.to(flyingProxy, {
                        x: ejectCx - halfProxy,
                        y: ejectCy - halfProxy,
                        scale: ejectScale,
                        rotation: 85,
                        duration: 0.22,
                        ease: 'power2.out',
                        force3D: true
                    });

                    // Tahap 2 (0.22s - 0.72s): Terbang ke TENGAH LAYAR & membesar
                    activeDiscFlightTimeline.to(flyingProxy, {
                        x: centerCx - halfProxy,
                        y: centerCy - halfProxy,
                        scale: centerScale,
                        rotation: 330,
                        duration: 0.5,
                        ease: 'power3.inOut',
                        force3D: true
                    });

                    // Tahap 3 (0.72s - 1.24s): WAKTU NAFAS — Piringan berputar anggun di tengah layar
                    // sementara Modal muncul perlahan di belakangnya
                    activeDiscFlightTimeline.to(flyingProxy, {
                        scale: centerScale * 1.05,
                        rotation: 455,
                        duration: 0.52,
                        ease: 'none',
                        force3D: true
                    });

                    activeDiscFlightTimeline.to(dialog, {
                        opacity: 1,
                        scale: 1,
                        y: 0,
                        duration: 0.48,
                        ease: 'power3.out',
                        clearProps: 'transform'
                    }, '-=0.48');

                    // Tahap 4 (1.24s - 1.76s): Meluncur mulus dari tengah layar masuk ke balik Poster Utama
                    activeDiscFlightTimeline.to(flyingProxy, {
                        x: (endCx - 28) - halfProxy,
                        y: endCy - halfProxy,
                        scale: endScale,
                        rotation: 675,
                        duration: 0.52,
                        ease: 'power3.inOut',
                        force3D: true
                    });

                    // Tahap 5 (1.76s - 1.96s): Menyelip ke balik poster & menyembul keluar berputar konstan
                    activeDiscFlightTimeline.to(flyingProxy, {
                        x: endCx - halfProxy,
                        rotation: 735,
                        opacity: 0,
                        duration: 0.18,
                        ease: 'power2.out',
                        force3D: true
                    });

                    activeDiscFlightTimeline.fromTo(modalDockedDisc,
                        { opacity: 0, x: -46 },
                        { opacity: 1, x: 0, duration: 0.4, ease: 'back.out(1.55)', clearProps: 'x' },
                        '-=0.18'
                    );
                } else {
                    gsap.fromTo(dialog,
                        { scale: 0.94, opacity: 0, y: 20 },
                        {
                            scale: 1,
                            opacity: 1,
                            y: 0,
                            duration: 0.45,
                            ease: 'expo.out',
                            clearProps: 'transform',
                            onComplete: () => mountFilmModalVideo(film)
                        }
                    );
                    if (modalDockedDisc) {
                        gsap.fromTo(modalDockedDisc,
                            { opacity: 0, x: -48 },
                            { opacity: 1, x: 0, duration: 0.48, delay: 0.15, ease: 'back.out(1.6)', clearProps: 'x' }
                        );
                    }
                }
            } else {
                mountFilmModalVideo(film);
            }
        }
        window.openFilmModal = openFilmModal;

        function navigateFilmRecord(delta) {
            if (!niskalaFilmsData || niskalaFilmsData.length === 0) return;
            if (activeDiscFlightTimeline) {
                activeDiscFlightTimeline.kill();
                activeDiscFlightTimeline = null;
            }
            const flyingProxy = document.getElementById('flyingDiscProxy');
            if (flyingProxy) flyingProxy.classList.add('hidden');
            if (activeSourceCardDisc) {
                activeSourceCardDisc.style.opacity = '';
                activeSourceCardDisc = null;
            }

            activeFilmRecordIdx = (activeFilmRecordIdx + delta + niskalaFilmsData.length) % niskalaFilmsData.length;
            const nextFilm = niskalaFilmsData[activeFilmRecordIdx];
            const modal = document.getElementById('filmModal');
            if (modal) modal.scrollTop = 0;
            const dialog = document.getElementById('filmModalDialog');
            const modalDockedDisc = document.getElementById('modalDockedDisc');
            const gsap = window.NiskalaGsap;

            if (gsap && dialog) {
                gsap.killTweensOf(dialog);
                gsap.fromTo(dialog,
                    { opacity: 0.55, x: delta > 0 ? 20 : -20, scale: 1, y: 0 },
                    { opacity: 1, x: 0, duration: 0.32, ease: 'power2.out', clearProps: 'transform' }
                );
            }
            populateFilmModalData(nextFilm, activeFilmRecordIdx, false);

            // Slide-out peeking disc animation on record change
            if (gsap && modalDockedDisc) {
                gsap.killTweensOf(modalDockedDisc);
                gsap.fromTo(modalDockedDisc,
                    { opacity: 0.25, x: -48 },
                    { opacity: 1, x: 0, duration: 0.42, ease: 'back.out(1.7)', clearProps: 'x' }
                );
            }
        }
        window.navigateFilmRecord = navigateFilmRecord;

        function closeFilmModal() {
            const modal = document.getElementById('filmModal');
            const flyingProxy = document.getElementById('flyingDiscProxy');
            if (activeDiscFlightTimeline) {
                activeDiscFlightTimeline.kill();
                activeDiscFlightTimeline = null;
            }
            if (flyingProxy) {
                if (window.NiskalaGsap) window.NiskalaGsap.killTweensOf(flyingProxy);
                flyingProxy.classList.add('hidden');
            }
            if (activeSourceCardDisc) {
                activeSourceCardDisc.style.opacity = '';
                activeSourceCardDisc = null;
            }
            if (!modal) return;
            modal.classList.add('hidden');
            const videoArea = document.getElementById('modalVideoArea');
            if (videoArea) videoArea.innerHTML = '';
            document.body.style.overflow = '';
            if (window.NiskalaLenis) {
                window.NiskalaLenis.start();
            }
        }
        window.closeFilmModal = closeFilmModal;

        // Modal Keyboard Navigation (← / →) and Dismissal (Esc)
        window.addEventListener('keydown', function (e) {
            const modal = document.getElementById('filmModal');
            if (!modal || modal.classList.contains('hidden')) return;

            if (e.key === 'Escape') {
                closeFilmModal();
            } else if (e.key === 'ArrowLeft') {
                navigateFilmRecord(-1);
            } else if (e.key === 'ArrowRight') {
                navigateFilmRecord(1);
            }
        });

        // Click outside dialog to dismiss modal
        document.getElementById('filmModal')?.addEventListener('click', function (e) {
            const dialog = document.getElementById('filmModalDialog');
            if (dialog && !dialog.contains(e.target)) {
                closeFilmModal();
            }
        });

        // ---------------------------------------------------------
        // 4. GENERATOR QR CODE, LIVE-TYPING ENGRAVING & PASSPORT PREVIEW
        // ---------------------------------------------------------
        const DEFAULT_PASSPORT_PHOTO = "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop";
        let qrcodeObj = null;

        function renderQRCode(code) {
            const container = document.getElementById("qrcodeContainer");
            if (!container) return;
            container.innerHTML = "";
            const qrDim = window.innerWidth < 640 ? 58 : 74;
            qrcodeObj = new QRCode(container, {
                text: code,
                width: qrDim,
                height: qrDim,
                colorDark: "#101A30",
                colorLight: "#F5EFE2",
                correctLevel: QRCode.CorrectLevel.H
            });
        }
        renderQRCode("KREMA-26-8812");

        // Role Tablet Selector (2x2 Grid)
        function selectVisitorRole(roleValue, privilegeText, btnEl) {
            const hiddenInput = document.getElementById('visitorTypeInput');
            if (hiddenInput) hiddenInput.value = roleValue;

            const plaques = document.querySelectorAll('#rolePlaqueGrid .niskala-stone-tablet');
            plaques.forEach(p => p.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            const badgeEl = document.getElementById('previewBadgeType');
            if (badgeEl) badgeEl.innerText = roleValue;

            const privEl = document.getElementById('previewAccessPrivilege');
            if (privEl) privEl.innerText = '✦ ' + privilegeText;

            const gsap = window.NiskalaGsap;
            if (gsap && badgeEl) {
                gsap.fromTo(badgeEl, { scale: 0.88 }, { scale: 1, duration: 0.3, ease: 'back.out(2)' });
            }
        }
        window.selectVisitorRole = selectVisitorRole;

        function formatMrzName(rawName) {
            const cleaned = (rawName || 'SATYA ADI')
                .toUpperCase()
                .replace(/[^A-Z\s]/g, '')
                .trim()
                .replace(/\s+/g, '<');
            const padded = (cleaned + '<<<<<<<<<<<<<<<<<<<<').substring(0, 18);
            return `P<IDN<<NISKALA<<${padded}KREMA26`;
        }

        // Live-Typing Name & Signature Engraving
        document.getElementById('inputFullName')?.addEventListener('input', function (e) {
            const val = e.target.value.trim();
            const displayUpper = val ? val.toUpperCase() : 'SATYA ADI';
            const displaySig = val ? val : 'Satya Adi';

            const nameEl = document.getElementById('previewName');
            if (nameEl) nameEl.innerText = displayUpper;

            const sigEl = document.getElementById('previewSignature');
            if (sigEl) sigEl.innerText = displaySig;

            const mrzEl = document.getElementById('previewMrzLine');
            if (mrzEl) mrzEl.innerText = formatMrzName(val);
        });

        // Live-Typing Institution Engraving
        document.getElementById('inputInstitution')?.addEventListener('input', function (e) {
            const val = e.target.value.trim();
            const instEl = document.getElementById('previewInstitution');
            if (instEl) {
                instEl.innerText = val || 'Institut Seni Indonesia Yogyakarta';
            }
        });

        // ---------------------------------------------------------
        // 4B. PANGOT / STYLUS PAHATAN EMAS KUNO (PER-CHARACTER CARET TRACKING)
        // ---------------------------------------------------------
        (function initNiskalaEngravingStylus() {
            const monolithEl = document.getElementById('stoneMonolithContainer');
            const stylusEl = document.getElementById('niskalaEngravingStylus');
            const pivotEl = document.getElementById('niskalaStylusPivot');
            const emberEl = document.getElementById('niskalaStylusEmber');
            const sparksLayer = document.getElementById('niskalaStylusSparks');
            if (!monolithEl || !stylusEl || !pivotEl) return;

            const measureCanvas = document.createElement('canvas');
            const measureCtx = measureCanvas.getContext('2d');
            const NIB_OFFSET_X = 6;
            const NIB_OFFSET_Y = 76;

            let activeInputEl = null;
            let isStylusVisible = false;
            let blurHideTimer = null;
            let carveStrokeTl = null;

            function computeCaretCoordinates(inputEl) {
                const monolithRect = monolithEl.getBoundingClientRect();
                const inputRect = inputEl.getBoundingClientRect();
                const style = window.getComputedStyle(inputEl);

                const paddingLeft = parseFloat(style.paddingLeft) || 16;
                const paddingRight = parseFloat(style.paddingRight) || 16;

                const rawValue = inputEl.value || '';
                let caretIndex = rawValue.length;
                try {
                    if (typeof inputEl.selectionStart === 'number') {
                        caretIndex = inputEl.selectionStart;
                    }
                } catch (_) {
                    caretIndex = rawValue.length;
                }

                const textBeforeCaret = rawValue.substring(0, caretIndex);
                let textWidth = 0;

                if (measureCtx && textBeforeCaret.length > 0) {
                    measureCtx.font = `${style.fontStyle} ${style.fontWeight} ${style.fontSize} ${style.fontFamily}`;
                    const letterSpacingPx = parseFloat(style.letterSpacing) || 0;
                    if ('letterSpacing' in measureCtx) {
                        measureCtx.letterSpacing = style.letterSpacing || '0px';
                        textWidth = measureCtx.measureText(textBeforeCaret).width;
                    } else {
                        textWidth = measureCtx.measureText(textBeforeCaret).width + Math.max(0, textBeforeCaret.length - 1) * letterSpacingPx;
                    }
                }

                const rawCaretX = paddingLeft + textWidth - (inputEl.scrollLeft || 0);
                const maxCaretX = Math.max(paddingLeft, inputRect.width - paddingRight - 4);
                const clampedCaretX = Math.max(paddingLeft, Math.min(maxCaretX, rawCaretX));

                const targetX = (inputRect.left - monolithRect.left) + clampedCaretX;
                const targetY = (inputRect.top - monolithRect.top) + (inputRect.height * 0.64);

                return { x: targetX, y: targetY };
            }

            function spawnStylusSparks(x, y) {
                const gsap = window.NiskalaGsap;
                if (!gsap || !sparksLayer) return;

                const count = 3;
                for (let i = 0; i < count; i++) {
                    const spark = document.createElement('span');
                    spark.className = i === 0 ? 'niskala-stylus-spark spark-diamond' : 'niskala-stylus-spark';
                    sparksLayer.appendChild(spark);

                    const angle = (-Math.PI * 0.85) + (Math.random() * Math.PI * 0.7);
                    const dist = 10 + Math.random() * 18;
                    const dx = Math.cos(angle) * dist;
                    const dy = Math.sin(angle) * dist - (4 + Math.random() * 8);

                    gsap.fromTo(spark,
                        {
                            x: x,
                            y: y,
                            scale: 0.9 + Math.random() * 0.5,
                            opacity: 1
                        },
                        {
                            x: x + dx,
                            y: y + dy,
                            scale: 0.1,
                            opacity: 0,
                            duration: 0.28 + Math.random() * 0.14,
                            ease: 'power2.out',
                            onComplete: () => spark.remove()
                        }
                    );
                }
            }

            function triggerCarvingMicroStroke(coords, isDeleting) {
                const gsap = window.NiskalaGsap;
                if (!gsap) return;

                if (carveStrokeTl) carveStrokeTl.kill();
                carveStrokeTl = gsap.timeline();

                const swingA = isDeleting ? 8 : -11.5;
                const swingB = isDeleting ? -5 : 7;

                carveStrokeTl
                    .to(pivotEl, {
                        rotation: swingA,
                        x: isDeleting ? 1.5 : -1.4,
                        y: 2.6,
                        scale: 0.97,
                        duration: 0.045,
                        ease: 'power2.out',
                        force3D: true
                    })
                    .to(pivotEl, {
                        rotation: swingB,
                        x: isDeleting ? -1 : 1.6,
                        y: -1.8,
                        scale: 1.02,
                        duration: 0.055,
                        ease: 'power2.inOut',
                        force3D: true
                    })
                    .to(pivotEl, {
                        rotation: 0,
                        x: 0,
                        y: 0,
                        scale: 1,
                        duration: 0.07,
                        ease: 'power2.out',
                        force3D: true
                    });

                if (emberEl) {
                    gsap.killTweensOf(emberEl);
                    gsap.fromTo(emberEl,
                        { scale: 2.15, opacity: 1 },
                        { scale: 1, opacity: 0.75, duration: 0.24, ease: 'power2.out' }
                    );
                }

                if (!isDeleting) {
                    spawnStylusSparks(coords.x, coords.y);
                }
            }

            function moveStylusToInput(inputEl, options = {}) {
                if (!inputEl) return;
                const gsap = window.NiskalaGsap;
                const coords = computeCaretCoordinates(inputEl);
                const destX = coords.x - NIB_OFFSET_X;
                const destY = coords.y - NIB_OFFSET_Y;

                if (!gsap) {
                    stylusEl.style.opacity = '1';
                    stylusEl.style.transform = `translate3d(${destX}px, ${destY}px, 0)`;
                    isStylusVisible = true;
                    return;
                }

                if (!isStylusVisible) {
                    isStylusVisible = true;
                    gsap.killTweensOf(stylusEl);
                    gsap.fromTo(stylusEl,
                        {
                            x: destX + 18,
                            y: destY - 22,
                            opacity: 0,
                            scale: 0.9
                        },
                        {
                            x: destX,
                            y: destY,
                            opacity: 1,
                            scale: 1,
                            duration: 0.34,
                            ease: 'back.out(1.6)',
                            force3D: true
                        }
                    );
                } else if (options.switchedField) {
                    gsap.killTweensOf(stylusEl);
                    gsap.to(stylusEl, {
                        x: destX,
                        y: destY,
                        opacity: 1,
                        scale: 1,
                        duration: 0.28,
                        ease: 'power3.out',
                        force3D: true
                    });
                    gsap.fromTo(pivotEl,
                        { y: -10, rotation: 8 },
                        { y: 0, rotation: 0, duration: 0.28, ease: 'back.out(1.8)', force3D: true }
                    );
                } else {
                    gsap.to(stylusEl, {
                        x: destX,
                        y: destY,
                        opacity: 1,
                        duration: options.isTyping ? 0.085 : 0.16,
                        ease: 'power2.out',
                        overwrite: 'auto',
                        force3D: true
                    });
                }

                if (options.isTyping) {
                    triggerCarvingMicroStroke(coords, Boolean(options.isDeleting));
                }
            }

            const carvedInputs = monolithEl.querySelectorAll('.niskala-carved-input');
            carvedInputs.forEach((inputEl) => {
                inputEl.addEventListener('focus', () => {
                    if (blurHideTimer) {
                        clearTimeout(blurHideTimer);
                        blurHideTimer = null;
                    }
                    const switchedField = activeInputEl !== null && activeInputEl !== inputEl;
                    activeInputEl = inputEl;
                    moveStylusToInput(inputEl, { switchedField });
                });

                inputEl.addEventListener('input', (e) => {
                    activeInputEl = inputEl;
                    const isDeleting = Boolean(e && e.inputType && e.inputType.includes('delete'));
                    moveStylusToInput(inputEl, { isTyping: true, isDeleting });
                });

                inputEl.addEventListener('click', () => {
                    if (activeInputEl === inputEl) {
                        moveStylusToInput(inputEl, { isTyping: false });
                    }
                });

                inputEl.addEventListener('keyup', (e) => {
                    if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) {
                        moveStylusToInput(inputEl, { isTyping: false });
                    }
                });

                inputEl.addEventListener('blur', () => {
                    blurHideTimer = setTimeout(() => {
                        if (!monolithEl.contains(document.activeElement) || !document.activeElement.classList.contains('niskala-carved-input')) {
                            activeInputEl = null;
                            isStylusVisible = false;
                            const gsap = window.NiskalaGsap;
                            if (gsap) {
                                gsap.to(stylusEl, {
                                    opacity: 0,
                                    y: '-=14',
                                    x: '+=10',
                                    duration: 0.26,
                                    ease: 'power2.in'
                                });
                            } else {
                                stylusEl.style.opacity = '0';
                            }
                        }
                    }, 90);
                });
            });
        })();

        // Custom Portrait Dropzone & Reset Handler
        document.getElementById('photoInput')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    const dataUrl = evt.target.result;
                    const previewPhoto = document.getElementById('previewPhoto');
                    const formThumb = document.getElementById('formPhotoThumb');
                    const labelEl = document.getElementById('formPhotoLabel');
                    const resetBtn = document.getElementById('btnResetPhoto');

                    if (previewPhoto) previewPhoto.src = dataUrl;
                    if (formThumb) formThumb.src = dataUrl;
                    if (labelEl) labelEl.innerText = 'Potret Terpilih: ' + file.name;
                    if (resetBtn) resetBtn.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        function resetPassportPhoto() {
            const photoInput = document.getElementById('photoInput');
            if (photoInput) photoInput.value = '';
            const previewPhoto = document.getElementById('previewPhoto');
            const formThumb = document.getElementById('formPhotoThumb');
            const labelEl = document.getElementById('formPhotoLabel');
            const resetBtn = document.getElementById('btnResetPhoto');

            if (previewPhoto) previewPhoto.src = DEFAULT_PASSPORT_PHOTO;
            if (formThumb) formThumb.src = DEFAULT_PASSPORT_PHOTO;
            if (labelEl) labelEl.innerText = 'Klik untuk Mengunggah Potret Wajah';
            if (resetBtn) resetBtn.classList.add('hidden');
        }
        window.resetPassportPhoto = resetPassportPhoto;

        function playPassportForgeAnimation() {
            const gsap = window.NiskalaGsap;
            const stamp = document.getElementById('passportWaxStamp');
            const shimmer = document.getElementById('passportShimmerOverlay');
            const card = document.getElementById('idCardPass');
            if (!gsap) return;

            if (shimmer) {
                gsap.fromTo(shimmer,
                    { x: '-120%' },
                    { x: '120%', duration: 0.95, ease: 'power2.inOut' }
                );
            }
            if (stamp) {
                gsap.fromTo(stamp,
                    { scale: 2.3, opacity: 0, rotation: -35 },
                    { scale: 1, opacity: 1, rotation: -12, duration: 0.55, ease: 'back.out(2.2)' }
                );
            }
            if (card) {
                gsap.fromTo(card,
                    { scale: 0.97 },
                    { scale: 1, duration: 0.45, ease: 'elastic.out(1, 0.5)', clearProps: 'transform' }
                );
            }
        }

        document.getElementById('visitorForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('btnSubmitVisitor');
            const banner = document.getElementById('passForgeSuccessBanner');
            const bannerText = document.getElementById('passForgeSuccessText');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span>✦ Menempa &amp; Menyegel Paspor...</span>`;
            if (banner) banner.classList.add('hidden');

            fetch("{{ route('visitor.register') }}", {
                method: "POST",
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;

                    if (data.success) {
                        const v = data.visitor;
                        document.getElementById('previewName').innerText = v.full_name.toUpperCase();
                        const sigEl = document.getElementById('previewSignature');
                        if (sigEl) sigEl.innerText = v.full_name;
                        const mrzEl = document.getElementById('previewMrzLine');
                        if (mrzEl) mrzEl.innerText = formatMrzName(v.full_name);

                        document.getElementById('previewInstitution').innerText = v.institution;
                        document.getElementById('previewBadgeType').innerText = v.visitor_type;
                        document.getElementById('previewTicketCode').innerText = v.ticket_code;

                        if (v.photo_url) {
                            document.getElementById('previewPhoto').src = v.photo_url;
                        }

                        renderQRCode(v.ticket_code + '|' + v.qr_token);

                        const passUrl = "/pass/" + v.ticket_code;
                        document.getElementById('btnPermalinkPass').href = passUrl;

                        if (banner && bannerText) {
                            bannerText.innerText = data.message || 'Paspor Niskala resmi disahkan! Silakan unduh di sebelah kanan.';
                            banner.classList.remove('hidden');
                        }

                        playPassportForgeAnimation();
                        document.getElementById('idCardPass').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        if (banner && bannerText) {
                            bannerText.innerText = 'Mohon periksa kembali isian formulir Anda.';
                            banner.classList.remove('hidden');
                        }
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    console.error(err);
                });
        });

        // ---------------------------------------------------------
        // 5. DOWNLOAD PASS AS HIGH-RES PNG
        // ---------------------------------------------------------
        function downloadPassAsPNG() {
            const cardElement = document.getElementById("idCardPass");
            const ticketCode = document.getElementById("previewTicketCode").innerText.trim();

            html2canvas(cardElement, {
                scale: 3,
                backgroundColor: "#0E182E",
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = `NISKALA-KREMA26-PASSPORT-${ticketCode}.png`;
                link.href = canvas.toDataURL("image/png");
                link.click();
            });
        }

        // ---------------------------------------------------------
        // 6. THE NISKALA GRIMOIRE 3D BOOK SHELF & StPageFlip READER (60 FPS)
        // ---------------------------------------------------------
        const chronicleArticles = @json($articles);
        const romanList = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII', 'XIII', 'XIV', 'XV'];

        function filterChronicleCategory(catName, btnEl) {
            const filterBtns = document.querySelectorAll('#articleCategoryFilter .niskala-filter-btn');
            filterBtns.forEach(b => b.classList.remove('active'));
            btnEl.classList.add('active');

            const bookItems = document.querySelectorAll('.grimoire-book-item');
            bookItems.forEach((el) => {
                const itemCat = el.getAttribute('data-category');
                if (catName === 'all' || itemCat === catName) {
                    el.style.display = 'block';
                } else {
                    el.style.display = 'none';
                }
            });
        }

        // Helper to split HTML / text into vintage book pages
        function splitArticleIntoBookPages(htmlContent, excerptText) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = htmlContent || `<p>${excerptText}</p>`;

            const blocks = Array.from(tempDiv.querySelectorAll('p, blockquote, ol, ul, h2, h3'));
            const rawChunks = [];

            if (blocks.length > 0) {
                blocks.forEach((b) => {
                    rawChunks.push(b.outerHTML);
                });
            } else {
                rawChunks.push(`<p>${tempDiv.innerText || excerptText}</p>`);
            }

            // Group blocks into pages (~380-420 chars per folio for clean reading)
            const pages = [];
            let currentHtml = '';
            let currentLen = 0;

            rawChunks.forEach((chunk) => {
                const plainLen = chunk.replace(/<[^>]*>/g, '').length;
                if (currentLen + plainLen > 400 && currentHtml !== '') {
                    pages.push(currentHtml);
                    currentHtml = chunk;
                    currentLen = plainLen;
                } else {
                    currentHtml += chunk;
                    currentLen += plainLen;
                }
            });
            if (currentHtml !== '') {
                pages.push(currentHtml);
            }

            return pages;
        }

        // ---------------------------------------------------------
        // 4. INTERACTIVE 3D VINTAGE GRIMOIRE OLD-BOOK READER
        //    GSAP FLIP 3D Flight + Physical Cover Hinge + StPageFlip Paper Curling Handover
        // ---------------------------------------------------------
        let activePageFlipInstance = null;
        let bookKeydownHandler = null;
        let activeShelfBookEl = null;
        let activeShelfBookRect = null;
        let isBookAnimating = false;

        function buildVintageBookPagesHtml(art, roman, dateFormatted, imgUrl, contentPages) {
            let pagesHtml = '';

            // PAGE 0 (FRONT HARDCOVER — data-density="hard")
            pagesHtml += `
                <div class="vintage-book-page vintage-book-hardcover p-7 sm:p-10 flex flex-col justify-between text-center select-none" data-density="hard">
                    <div class="flex justify-between text-[#BC8133] text-xs">
                        <span>✦</span>
                        <span class="font-mono-code text-[9px] uppercase tracking-widest text-[#DCC99D]/75">VOL. ${roman}</span>
                        <span>✦</span>
                    </div>

                    <div class="my-auto py-4">
                        <span class="font-mono-code text-[9px] sm:text-[10px] text-[#BC8133] tracking-[0.3em] uppercase block mb-1">
                            PUSTAKA GRIMOIRE NISKALA
                        </span>

                        <div class="w-14 h-14 rounded-full burgundy-wax-seal mx-auto flex items-center justify-center text-[#F5EFE2] font-display text-sm font-bold my-4">
                            ${roman}
                        </div>

                        <h2 class="font-display font-bold text-xl sm:text-2xl text-[#F5EFE2] tracking-wider leading-snug px-2">
                            ${art.title}
                        </h2>

                        <p class="font-serif-editorial italic text-xs text-[#DCC99D]/85 mt-2.5">
                            Ditulis oleh ${art.author_name}
                        </p>

                        <div class="mt-5 inline-block px-3 py-1 bg-[#18294A]/80 border border-[#BC8133]/60 text-[8px] sm:text-[9px] font-mono-code text-[#DCC99D] uppercase tracking-widest">
                            ✦ ${art.category || 'Manuskrip Seni'} ✦
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-[8px] sm:text-[9px] font-mono-code text-[#BC8133] border-t border-[#BC8133]/30 pt-3">
                        <span>KREMA ISI YOGYAKARTA</span>
                        <span>2026</span>
                    </div>
                </div>
            `;

            // PAGE 1 (INSIDE FRONT LEAF / EX-LIBRIS — LEFT SPREAD)
            pagesHtml += `
                <div class="vintage-book-page p-6 sm:p-9 flex flex-col justify-between">
                    <div class="border-b border-[#6E2531]/30 pb-2.5 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531] uppercase tracking-[0.22em]">
                        <span>EX LIBRIS · NISKALA</span>
                        <span>✦ PRAKATA ARSIP</span>
                    </div>

                    <div class="my-auto py-4 text-center px-2">
                        <svg class="w-14 h-14 mx-auto text-[#6E2531]/80 mb-3" viewBox="0 0 100 100" fill="none">
                            <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="1.2" stroke-dasharray="3 3"/>
                            <circle cx="50" cy="50" r="28" stroke="currentColor" stroke-width="1"/>
                            <polygon points="50,15 80,68 20,68" stroke="currentColor" stroke-width="1.2"/>
                            <polygon points="50,85 80,32 20,32" stroke="currentColor" stroke-width="1.2"/>
                        </svg>

                        <h3 class="font-display font-bold text-sm sm:text-base text-[#6E2531] tracking-wider uppercase">
                            Arsip Kurasi Warta
                        </h3>

                        <p class="font-serif-editorial italic text-xs sm:text-[13px] text-[#26151A]/85 mt-3 leading-relaxed">
                            "Setiap gagasan adalah benih yang mencari tanahnya. Melalui lembaran warta ini, kami mencatat dialektika antara kreator, medium sinematik, dan penonton yang menghidupkan makna karya."
                        </p>

                        <div class="mt-4 text-[8px] sm:text-[9px] font-mono-code text-[#6E2531]/75 uppercase tracking-widest">
                            DEWAN KURATOR KREMA XXVI
                        </div>
                    </div>

                    <div class="border-t border-[#6E2531]/25 pt-2 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531]/80 uppercase tracking-widest">
                        <span>LEMBAR PEMBUKA</span>
                        <span>FOLIO I</span>
                    </div>
                </div>
            `;

            // PAGE 2 (TITLE PLATE & SEPIA ARTWORK — RIGHT SPREAD)
            pagesHtml += `
                <div class="vintage-book-page p-6 sm:p-9 flex flex-col justify-between">
                    <div class="border-b border-[#6E2531]/30 pb-2.5 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531] uppercase tracking-[0.22em]">
                        <span>VOLUME ${roman} · ${art.category || 'WARTA'}</span>
                        <span>✦ FOLIO II</span>
                    </div>

                    <div class="my-auto py-2">
                        <h2 class="font-display font-bold text-base sm:text-xl text-[#6E2531] leading-snug tracking-wide">
                            ${art.title}
                        </h2>
                        <p class="font-serif-editorial italic text-[11px] text-[#26151A]/75 mt-1">
                            Penulis: <strong>${art.author_name}</strong> · ${dateFormatted}
                        </p>

                        <div class="mt-3 aspect-[16/9] w-full overflow-hidden border-2 border-[#6E2531]/40 bg-[#18294A] shadow-md">
                            <img src="${imgUrl}" alt="${art.title}" class="w-full h-full object-cover sepia-[0.28]">
                        </div>

                        <p class="font-serif-editorial italic text-xs text-[#26151A]/85 mt-3 border-l-2 border-[#6E2531] pl-3 leading-relaxed">
                            "${art.excerpt}"
                        </p>
                    </div>

                    <div class="border-t border-[#6E2531]/25 pt-2 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531]/80 uppercase tracking-widest">
                        <span>CATATAN PEMBUKA</span>
                        <span>HAL. 02</span>
                    </div>
                </div>
            `;

            // PAGES 3 .. N-2 (CONTENT FOLIOS)
            contentPages.forEach((chunkHtml, cIdx) => {
                const pageNum = cIdx + 3;
                const pageNumStr = String(pageNum).padStart(2, '0');
                const dropCapClass = cIdx === 0 ? 'illuminated-excerpt' : '';

                pagesHtml += `
                    <div class="vintage-book-page p-6 sm:p-9 flex flex-col justify-between">
                        <div class="border-b border-[#6E2531]/30 pb-2.5 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531] uppercase tracking-[0.22em]">
                            <span>PUSTAKA MANUSKRIP KREMA</span>
                            <span>✦ FOLIO ${pageNumStr}</span>
                        </div>

                        <div class="my-auto py-3 font-serif-editorial text-xs sm:text-[14px] text-[#26151A]/90 leading-relaxed space-y-3.5 ${dropCapClass}">
                            ${chunkHtml}
                        </div>

                        <div class="border-t border-[#6E2531]/25 pt-2 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531]/80 uppercase tracking-widest">
                            <span>${cIdx === contentPages.length - 1 ? '✦ AKHIR NASKAH' : 'TARIK SUDUT HALAMAN →'}</span>
                            <span>HAL. ${pageNumStr}</span>
                        </div>
                    </div>
                `;
            });

            // Ensure total count is EVEN before adding back cover
            const countBeforeBack = 3 + contentPages.length;
            if (countBeforeBack % 2 === 0) {
                const colophonNum = String(countBeforeBack + 1).padStart(2, '0');
                pagesHtml += `
                    <div class="vintage-book-page p-6 sm:p-9 flex flex-col justify-between">
                        <div class="border-b border-[#6E2531]/30 pb-2.5 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531] uppercase tracking-[0.22em]">
                            <span>KOLOFON PUSTAKA</span>
                            <span>✦ FOLIO ${colophonNum}</span>
                        </div>

                        <div class="my-auto text-center py-6 px-4">
                            <div class="burgundy-wax-seal w-12 h-12 rounded-full mx-auto flex items-center justify-center text-[#F5EFE2] text-base mb-3">
                                ✦
                            </div>
                            <h4 class="font-display font-bold text-sm sm:text-base tracking-[0.25em] text-[#6E2531] uppercase">
                                EX LIBRIS · NISKALA
                            </h4>
                            <p class="font-serif-editorial italic text-xs text-[#26151A]/80 mt-2 max-w-xs mx-auto leading-relaxed">
                                Naskah kuratorial ini merupakan bagian dari arsip resmi KREMA (Kreasi Mahasiswa) Institut Seni Indonesia Yogyakarta XXVI.
                            </p>
                            <div class="mt-4">
                                <a href="/artikel/${art.slug}" class="inline-block px-4 py-2 bg-[#6E2531] text-[#F5EFE2] font-mono-code text-[10px] uppercase tracking-widest">
                                    Buka Lembar Mandiri ↗
                                </a>
                            </div>
                        </div>

                        <div class="border-t border-[#6E2531]/25 pt-2 flex items-center justify-between text-[9px] font-mono-code text-[#6E2531]/80 uppercase tracking-widest">
                            <span>SENYAP · PRESISI · BERMAKNA</span>
                            <span>HAL. ${colophonNum}</span>
                        </div>
                    </div>
                `;
            }

            // LAST PAGE (BACK HARDCOVER)
            pagesHtml += `
                <div class="vintage-book-page vintage-book-hardcover p-7 sm:p-10 flex flex-col justify-between text-center select-none" data-density="hard">
                    <div class="flex justify-between text-[#BC8133] text-xs">
                        <span>✦</span>
                        <span class="font-mono-code text-[9px] uppercase tracking-widest text-[#DCC99D]/75">NISKALA XXVI</span>
                        <span>✦</span>
                    </div>

                    <div class="my-auto py-6">
                        <div class="w-12 h-12 rounded-full border border-[#BC8133] mx-auto flex items-center justify-center text-[#BC8133] text-lg mb-3">
                            ✦
                        </div>
                        <h3 class="font-display font-bold text-base text-[#F5EFE2] tracking-[0.25em] uppercase">
                            NISKALA · KREMA 2026
                        </h3>
                        <p class="font-serif-editorial italic text-xs text-[#DCC99D]/75 mt-2 max-w-xs mx-auto leading-relaxed">
                            Institut Seni Indonesia Yogyakarta · Pustaka Manuskrip &amp; Sinema Mahasiswa
                        </p>
                        <span class="inline-block mt-4 text-[9px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em]">
                            • AKHIR BUKU •
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-[8px] sm:text-[9px] font-mono-code text-[#BC8133] border-t border-[#BC8133]/30 pt-3">
                        <span>SAMPUL BELAKANG</span>
                        <span>VOL. ${roman}</span>
                    </div>
                </div>
            `;

            return pagesHtml;
        }

        function initPageFlipInstance(bookEl, bookWidth, bookHeight, isMobileView, onReadyCallback) {
            if (!window.NiskalaPageFlip) {
                if (typeof onReadyCallback === 'function') onReadyCallback();
                return;
            }

            activePageFlipInstance = new window.NiskalaPageFlip(bookEl, {
                width: bookWidth,
                height: bookHeight,
                size: 'fixed',
                minWidth: 280,
                maxWidth: 480,
                minHeight: 380,
                maxHeight: 600,
                maxShadowOpacity: 0.5,
                showCover: true,
                mobileScrollSupport: false,
                usePortrait: isMobileView,
                flippingTime: 850,
                startPage: 1, // Opens directly onto Spread 1 (inside cover & Folio II), perfectly matching opened proxy
            });

            activePageFlipInstance.loadFromHTML(bookEl.querySelectorAll('.vintage-book-page'));

            const totalP = activePageFlipInstance.getPageCount();

            // Populate the Interactive Folio Scrubber Timeline
            const scrubberContainer = document.getElementById('folioScrubberContainer');
            if (scrubberContainer) {
                scrubberContainer.innerHTML = '';
                const spreads = [];
                spreads.push({ label: '0', page: 0, title: 'Sampul Depan' });
                let folioCount = 1;
                for (let p = 1; p < totalP - 1; p += (isMobileView ? 1 : 2)) {
                    const rLabel = romanList[(folioCount - 1) % romanList.length] || String(folioCount);
                    spreads.push({ label: rLabel, page: p, title: `Folio ${rLabel}` });
                    folioCount++;
                }
                spreads.push({ label: '✦', page: totalP - 1, title: 'Sampul Belakang' });

                spreads.forEach((sp) => {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'folio-scrubber-dot';
                    dot.dataset.page = sp.page;
                    dot.title = sp.title;
                    dot.innerText = sp.label;
                    dot.onclick = () => {
                        if (activePageFlipInstance) {
                            activePageFlipInstance.flip(sp.page);
                        }
                    };
                    scrubberContainer.appendChild(dot);
                });
            }

            function updateIndicator(pageIdx) {
                const total = activePageFlipInstance ? activePageFlipInstance.getPageCount() : 0;
                const isFirst = (pageIdx <= 0);
                const isLast = (pageIdx >= total - 1);

                // Update floating wing buttons & bottom dock buttons
                const wingPrev = document.getElementById('bookWingPrev');
                const wingNext = document.getElementById('bookWingNext');
                const btnPrev = document.getElementById('bottomBtnPrev');
                const btnNext = document.getElementById('bottomBtnNext');
                const btnNextLabel = document.getElementById('bottomBtnNextLabel');

                if (wingPrev) wingPrev.disabled = isFirst;
                if (btnPrev) btnPrev.disabled = isFirst;
                if (wingNext) wingNext.disabled = isLast;
                if (btnNext) btnNext.disabled = isLast;
                if (btnNextLabel) {
                    btnNextLabel.innerText = isLast ? '✦ Akhir Naskah' : 'Folio Maju';
                }

                // Update active state on folio timeline scrubber dots
                const dots = document.querySelectorAll('.folio-scrubber-dot');
                dots.forEach(d => {
                    const targetP = parseInt(d.dataset.page, 10);
                    if (!isMobileView && targetP > 0 && targetP < total - 1) {
                        if (pageIdx === targetP || pageIdx === targetP + 1) {
                            d.classList.add('active');
                        } else {
                            d.classList.remove('active');
                        }
                    } else {
                        if (pageIdx === targetP) {
                            d.classList.add('active');
                        } else {
                            d.classList.remove('active');
                        }
                    }
                });
            }

            activePageFlipInstance.on('flip', (e) => {
                updateIndicator(e.data);
            });

            updateIndicator(1);

            // Keyboard navigation
            bookKeydownHandler = function (e) {
                if (!activePageFlipInstance) return;
                if (e.key === 'ArrowRight' || e.key === 'PageDown') {
                    activePageFlipInstance.flipNext();
                } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
                    activePageFlipInstance.flipPrev();
                } else if (e.key === 'Escape') {
                    closeVintageBookReader();
                }
            };
            window.addEventListener('keydown', bookKeydownHandler);

            if (typeof onReadyCallback === 'function') {
                setTimeout(onReadyCallback, 40);
            }
        }

        function openVintageBookReader(idx, clickedEl) {
            if (isBookAnimating) return;
            const art = chronicleArticles[idx];
            if (!art) return;

            isBookAnimating = true;
            activeShelfBookEl = clickedEl || document.querySelector(`.grimoire-book-item[data-idx="${idx}"]`);

            const roman = romanList[idx % romanList.length];
            const dateFormatted = art.published_at
                ? new Date(art.published_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
                : '2026';

            // Top metadata bar
            document.getElementById('openBookVolumeLabel').innerText = `VOLUME ${roman} · ${art.category || 'PUSTAKA NISKALA'}`;
            document.getElementById('openBookHeaderTitle').innerText = art.title;
            document.getElementById('openBookStandaloneLink').href = `/artikel/${art.slug}`;

            const modal = document.getElementById('vintageBookModal');
            const mount = document.getElementById('flipBookMount');
            const proxy = document.getElementById('flyingBookProxy');
            const hinge = document.getElementById('flyingBookHinge');

            // Clean up previous StPageFlip instance
            if (activePageFlipInstance) {
                try {
                    activePageFlipInstance.destroy();
                } catch (e) {}
                activePageFlipInstance = null;
            }
            if (bookKeydownHandler) {
                window.removeEventListener('keydown', bookKeydownHandler);
                bookKeydownHandler = null;
            }
            mount.innerHTML = '';

            // Calculate precise dimensions
            const isMobileView = window.innerWidth < 768;
            let singlePageWidth, bookHeight;
            if (isMobileView) {
                bookHeight = Math.min(window.innerHeight - 170, 480);
                singlePageWidth = Math.min(window.innerWidth - 32, 340);
            } else {
                const maxAvailHeight = Math.min(window.innerHeight - 180, 500);
                bookHeight = Math.max(360, maxAvailHeight);
                singlePageWidth = Math.round(bookHeight * 0.72);
            }
            mount.style.minHeight = bookHeight + 'px';

            // Build StPageFlip DOM
            const bookEl = document.createElement('div');
            bookEl.id = 'activeStFlipBook';
            mount.appendChild(bookEl);

            const contentPages = splitArticleIntoBookPages(art.content, art.excerpt);
            const imgUrl = art.thumbnail_url || 'https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=1200&auto=format&fit=crop';
            bookEl.innerHTML = buildVintageBookPagesHtml(art, roman, dateFormatted, imgUrl, contentPages);

            // Populate proxy data
            const proxyBaseTitle = document.getElementById('proxyBaseTitle');
            if (proxyBaseTitle) proxyBaseTitle.innerText = art.title;
            const proxyBaseExcerpt = document.getElementById('proxyBaseExcerpt');
            if (proxyBaseExcerpt) proxyBaseExcerpt.innerText = `"${art.excerpt}"`;
            const proxyBaseVol = document.getElementById('proxyBaseVol');
            if (proxyBaseVol) proxyBaseVol.innerText = `EX LIBRIS · VOL. ${roman}`;

            const proxyFrontTitle = document.getElementById('proxyFrontTitle');
            if (proxyFrontTitle) proxyFrontTitle.innerText = art.title;
            const proxyFrontThumb = document.getElementById('proxyFrontThumb');
            if (proxyFrontThumb) proxyFrontThumb.src = imgUrl;
            const proxyFrontVol = document.getElementById('proxyFrontVol');
            if (proxyFrontVol) proxyFrontVol.innerText = `VOLUME ${roman}`;
            const proxyFrontAuthor = document.getElementById('proxyFrontAuthor');
            if (proxyFrontAuthor) proxyFrontAuthor.innerText = art.author_name;

            // Get shelf coordinates
            let startRect;
            if (activeShelfBookEl) {
                startRect = activeShelfBookEl.getBoundingClientRect();
                activeShelfBookRect = startRect;
                activeShelfBookEl.style.transition = 'opacity 0.3s ease';
                activeShelfBookEl.style.opacity = '0.2';
            } else {
                startRect = {
                    top: window.innerHeight / 2 - bookHeight / 2,
                    left: window.innerWidth / 2 - singlePageWidth / 2,
                    width: singlePageWidth,
                    height: bookHeight
                };
            }

            // Show modal backdrop and activate reading mode
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            if (window.NiskalaLenis) {
                window.NiskalaLenis.stop();
            }
            document.body.classList.add('niskala-reading-active');

            // Initially hide StPageFlip mount during 3D flight & cover hinge
            mount.style.visibility = 'hidden';
            mount.style.opacity = '0';

            // Target positions:
            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;
            const targetLeft = isMobileView ? (centerX - singlePageWidth / 2) : centerX;
            const targetTop = centerY - bookHeight / 2;

            if (window.NiskalaGsap) {
                const gsap = window.NiskalaGsap;
                proxy.style.display = 'block';

                gsap.set(proxy, {
                    position: 'fixed',
                    top: startRect.top,
                    left: startRect.left,
                    width: startRect.width,
                    height: startRect.height,
                    rotationY: -14,
                    rotationX: 4,
                    opacity: 1,
                    zIndex: 105
                });
                gsap.set(hinge, { rotationY: 0 });

                gsap.fromTo(modal, { opacity: 0 }, { opacity: 1, duration: 0.32, ease: 'power2.out' });

                const tl = gsap.timeline({
                    onComplete: () => {
                        // Initialize StPageFlip on Spread 1 (Page 1 & 2)
                        initPageFlipInstance(bookEl, singlePageWidth, bookHeight, isMobileView, () => {
                            // Seamless handover: reveal StPageFlip and hide 3D proxy
                            mount.style.visibility = 'visible';
                            gsap.to(mount, {
                                opacity: 1,
                                duration: 0.18,
                                onComplete: () => {
                                    proxy.style.display = 'none';
                                    isBookAnimating = false;
                                }
                            });
                        });
                    }
                });

                // Phase 1: 3D flight from shelf to center stage
                tl.to(proxy, {
                    top: targetTop,
                    left: targetLeft,
                    width: singlePageWidth,
                    height: bookHeight,
                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.5,
                    ease: 'power3.out'
                });

                // Phase 2: 3D hardcover swings open 180° to the left
                tl.to(hinge, {
                    rotationY: -180,
                    duration: 0.55,
                    ease: 'power2.inOut'
                }, '-=0.05');

            } else {
                // Fallback without GSAP
                proxy.style.display = 'none';
                mount.style.visibility = 'visible';
                mount.style.opacity = '1';
                initPageFlipInstance(bookEl, singlePageWidth, bookHeight, isMobileView, () => {
                    isBookAnimating = false;
                });
            }
        }

        function turnVintagePageNext() {
            if (activePageFlipInstance) {
                activePageFlipInstance.flipNext();
            }
        }

        function turnVintagePagePrev() {
            if (activePageFlipInstance) {
                activePageFlipInstance.flipPrev();
            }
        }

        function closeVintageBookReader() {
            if (isBookAnimating) return;
            isBookAnimating = true;

            const modal = document.getElementById('vintageBookModal');
            const mount = document.getElementById('flipBookMount');
            const proxy = document.getElementById('flyingBookProxy');
            const hinge = document.getElementById('flyingBookHinge');

            if (bookKeydownHandler) {
                window.removeEventListener('keydown', bookKeydownHandler);
                bookKeydownHandler = null;
            }

            if (window.NiskalaGsap && activeShelfBookRect && activeShelfBookEl) {
                const gsap = window.NiskalaGsap;
                const startRect = activeShelfBookRect;

                // Hide StPageFlip mount and reveal proxy in open state
                mount.style.opacity = '0';
                proxy.style.display = 'block';

                const tl = gsap.timeline({
                    onComplete: () => {
                        proxy.style.display = 'none';
                        modal.classList.add('hidden');
                        document.body.style.overflow = '';
                        if (window.NiskalaLenis) {
                            window.NiskalaLenis.start();
                        }
                        document.body.classList.remove('niskala-reading-active');

                        if (activeShelfBookEl) {
                            activeShelfBookEl.style.opacity = '1';
                            activeShelfBookEl = null;
                        }
                        activeShelfBookRect = null;
                        if (activePageFlipInstance) {
                            try {
                                activePageFlipInstance.destroy();
                            } catch (e) {}
                            activePageFlipInstance = null;
                        }
                        isBookAnimating = false;
                    }
                });

                // Phase 1: Swing hardcover shut
                tl.to(hinge, {
                    rotationY: 0,
                    duration: 0.42,
                    ease: 'power2.inOut'
                });

                // Phase 2: Fly back to shelf slot
                tl.to(proxy, {
                    top: startRect.top,
                    left: startRect.left,
                    width: startRect.width,
                    height: startRect.height,
                    rotationY: -14,
                    rotationX: 4,
                    opacity: 0.7,
                    duration: 0.45,
                    ease: 'power3.inOut'
                }, '-=0.1');

                // Phase 3: Fade modal backdrop
                tl.to(modal, {
                    opacity: 0,
                    duration: 0.38,
                    ease: 'power2.in'
                }, '-=0.35');

            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
                if (window.NiskalaLenis) {
                    window.NiskalaLenis.start();
                }
                document.body.classList.remove('niskala-reading-active');

                if (activeShelfBookEl) {
                    activeShelfBookEl.style.opacity = '1';
                    activeShelfBookEl = null;
                }
                if (activePageFlipInstance) {
                    try {
                        activePageFlipInstance.destroy();
                    } catch (e) {}
                    activePageFlipInstance = null;
                }
                isBookAnimating = false;
            }
        }
    </script>
@endpush
