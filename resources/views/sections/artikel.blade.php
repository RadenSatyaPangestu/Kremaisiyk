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