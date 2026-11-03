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
