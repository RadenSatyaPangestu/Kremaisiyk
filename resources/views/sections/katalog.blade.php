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