    <section id="heroCoverStage"
        class="niskala-cover-stage relative min-h-[100svh] sm:min-h-[130svh] lg:min-h-[140svh] w-full overflow-hidden flex flex-col items-center justify-between pt-12 sm:pt-24 pb-0 select-none">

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
        <div id="heroTitleCluster" class="relative z-20 text-center px-4 sm:px-6 mt-2 sm:mt-6">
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
             THE UNIFIED CELESTIAL ALTAR STAGE (EXACT FIGMA 1:1 REFERENCE)
             Cards + Orb + Mystic Hands locked, Transition Divider extended downwards
        ===================================================================== -->
        <div id="heroAltarStage" class="relative w-full flex flex-col items-center justify-end mt-auto pointer-events-none">

            <!-- Fanned Tarot Cards & Glowing Celestial Orb Stage (Position fixed in place) -->
            <div class="relative w-full max-w-5xl h-[260px] sm:h-[400px] lg:h-[460px] mx-auto flex items-end justify-center pointer-events-auto mb-8 sm:mb-40 lg:mb-72">

                <!-- Floating 4-Pointed Dark & Gold Stars Around the Fan (Exact PDF Page 1 detail) -->
                <span class="absolute bottom-44 sm:bottom-64 left-[12%] sm:left-[22%] text-[#1A1116] text-lg sm:text-3xl pointer-events-none z-10">✦</span>
                <span class="absolute bottom-44 sm:bottom-64 right-[12%] sm:right-[22%] text-[#1A1116] text-lg sm:text-3xl pointer-events-none z-10">✦</span>
                <span class="absolute bottom-56 sm:bottom-80 left-[28%] sm:left-[33%] text-[#DCC99D] text-[10px] sm:text-xs pointer-events-none z-10">✦</span>
                <span class="absolute bottom-56 sm:bottom-80 right-[28%] sm:right-[33%] text-[#DCC99D] text-[10px] sm:text-xs pointer-events-none z-10">✦</span>

                <!-- CARD 1 (Far Left — Sunburst Ring Mirrored) -->
                <div class="hero-tarot-card js-hero-tarot z-10 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_01_left.png') }}"
                             alt="Arkana Cincin Rasi Kiri"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 2 (Mid-Left — Crescent Moon & Whale Mirrored) -->
                <div class="hero-tarot-card js-hero-tarot z-15 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_02_left.png') }}"
                             alt="Arkana Paus Rembulan Kiri"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 3 (Inner-Left — Radiant Sun Sphere Mirrored) -->
                <div class="hero-tarot-card js-hero-tarot z-20 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_03_left.png') }}"
                             alt="Arkana Surya Kemilau Kiri"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 4 (Center Crown — The Star / Mystic Arcana) -->
                <div class="hero-tarot-card js-hero-tarot z-25 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_04.png') }}"
                             alt="Arkana XVII The Star"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-xl"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 5 (Inner-Right — Radiant Sun Sphere) -->
                <div class="hero-tarot-card js-hero-tarot z-20 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_03.png') }}"
                             alt="Arkana Surya Kemilau"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 6 (Mid-Right — Crescent Moon & Whale) -->
                <div class="hero-tarot-card js-hero-tarot z-15 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_02.png') }}"
                             alt="Arkana Paus Rembulan"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- CARD 7 (Far Right — Sunburst Ring) -->
                <div class="hero-tarot-card js-hero-tarot z-10 flex items-center justify-center">
                    <div class="hero-tarot-float js-hero-tarot-float w-full h-full flex items-center justify-center">
                        <img src="{{ asset('images/tarot/tarot_card_01.png') }}"
                             alt="Arkana Cincin Rasi"
                             class="w-full h-full object-contain pointer-events-none select-none drop-shadow-md"
                             loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- =================================================================
                     THE GLOWING CELESTIAL CLOUD ORB & COUNTDOWN (PDF PAGE 1)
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

                <!-- =================================================================
                     THE MYSTIC HANDS OF DESTINY: Locked to the Orb & Cards
                     Position stays 100% constant, while arms reach down into horizon
                ================================================================= -->
                <!-- LEFT HAND: Large Scale Framing Left Side of Orb -->
                <div id="heroHandLeftWrap"
                    class="absolute z-35 pointer-events-none left-1/2 -translate-x-[92%] sm:-translate-x-[95%] lg:-translate-x-[98%] top-[90px] sm:top-[125px] lg:top-[152px] w-[185px] sm:w-[320px] lg:w-[460px] h-auto will-change-transform">
                    <div id="heroHandLeftInner" class="w-full h-full transform-gpu will-change-transform">
                        <img src="{{ asset('images/hero/HandLeft.png') }}"
                            alt="Tangan Arkana Kiri"
                            class="w-full h-auto object-contain filter drop-shadow-[0_25px_45px_rgba(0,0,0,0.92)] select-none pointer-events-none"
                            loading="eager" draggable="false" />
                    </div>
                </div>

                <!-- RIGHT HAND: Large Scale Framing Right Side of Orb -->
                <div id="heroHandRightWrap"
                    class="absolute z-35 pointer-events-none left-1/2 -translate-x-[8%] sm:-translate-x-[5%] lg:-translate-x-[2%] top-[90px] sm:top-[125px] lg:top-[152px] w-[185px] sm:w-[320px] lg:w-[460px] h-auto will-change-transform">
                    <div id="heroHandRightInner" class="w-full h-full transform-gpu will-change-transform">
                        <img src="{{ asset('images/hero/HandRight.png') }}"
                            alt="Tangan Arkana Kanan"
                            class="w-full h-auto object-contain filter drop-shadow-[0_25px_45px_rgba(0,0,0,0.92)] select-none pointer-events-none"
                            loading="eager" draggable="false" />
                    </div>
                </div>

            </div>

            <!-- =====================================================================
                 THE CELESTIAL HORIZON ARC (ORNAMENTAL CONTINUOUS BRIDGE TO BABAK I)
                 Extended lower down, z-40 overlay masks any hand parts extending below
            ===================================================================== -->
            <div class="relative w-full overflow-hidden z-40 pointer-events-none -mb-[1px]">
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

        </div> <!-- END heroAltarStage -->
    </section>
