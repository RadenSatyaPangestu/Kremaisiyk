<!-- =========================================================================
     MODAL: DENAH TEATER BIOSKOP REAL-TIME (CINEMA SEATING CHART VISUALIZER)
     Ultra-Sleek Luxury Art-House Festival Interface (A24 / Sundance Aesthetic)
========================================================================= -->
<div id="cinemaSeatingModal"
    class="fixed inset-0 z-50 hidden flex items-center justify-center p-3 sm:p-6 bg-[#03060E]/92 backdrop-blur-md overflow-y-auto transition-opacity duration-300">

    <!-- Modal Card Frame -->
    <div class="relative w-full max-w-3xl bg-[#080E1C] border border-[#BC8133]/60 rounded-2xl shadow-[0_25px_90px_rgba(0,0,0,0.95)] overflow-hidden my-auto text-[#DCC99D] flex flex-col max-h-[94vh]">

        <!-- Subtle Inner Perimeter Filigree -->
        <div class="absolute inset-2 border border-[#BC8133]/20 rounded-xl pointer-events-none z-0"></div>

        <!-- Corner Rivet Accents -->
        <span class="absolute top-3 left-3 text-[#BC8133]/70 text-[10px] pointer-events-none z-10">✦</span>
        <span class="absolute top-3 right-3 text-[#BC8133]/70 text-[10px] pointer-events-none z-10">✦</span>
        <span class="absolute bottom-3 left-3 text-[#BC8133]/70 text-[10px] pointer-events-none z-10">✦</span>
        <span class="absolute bottom-3 right-3 text-[#BC8133]/70 text-[10px] pointer-events-none z-10">✦</span>

        <!-- =====================================================================
             1. ULTRA-MINIMALIST MODAL HEADER
        ====================================================================== -->
        <div class="relative z-10 px-6 pt-5 pb-4 border-b border-[#BC8133]/25 flex items-center justify-between gap-4 bg-[#0A1224]/80">
            <!-- Left: Title & Venue Switcher -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#2ECC71] animate-pulse"></span>
                    <h3 class="font-display font-bold text-sm sm:text-base text-[#FFF8E7] tracking-[0.16em] uppercase">
                        DENAH TEATER
                    </h3>
                </div>

                <div class="flex items-center gap-1.5 p-1 rounded-lg bg-[#050914] border border-[#BC8133]/30" id="venueTabButtons">
                    <button type="button" id="tabMainVenueBtn" onclick="switchVenueTab('main')"
                        class="px-3 py-1 rounded-md bg-[#6E2531] text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider font-semibold shadow-sm transition-all cursor-pointer">
                        Studio Utama (80)
                    </button>
                    <button type="button" id="tabOverflowVenueBtn" onclick="switchVenueTab('overflow')"
                        class="px-3 py-1 rounded-md text-[#DCC99D]/60 hover:text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider transition-all cursor-pointer">
                        Panggung Terbuka (150)
                    </button>
                </div>
            </div>

            <!-- Right: Refresh & Close -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="refreshSeatingMap(true)" title="Segarkan Data Kursi"
                    class="w-7 h-7 rounded-lg bg-[#0F1A30] border border-[#BC8133]/30 hover:border-[#F5B041] text-[#DCC99D] hover:text-[#FFF8E7] flex items-center justify-center text-xs transition-all cursor-pointer">
                    <span id="btnRefreshIcon">↻</span>
                </button>
                <button type="button" onclick="closeCinemaSeatingModal()" title="Tutup Denah"
                    class="w-7 h-7 rounded-lg bg-[#141F38] border border-[#BC8133]/40 hover:bg-[#6E2531] text-[#FFF8E7] flex items-center justify-center text-xs font-bold transition-all cursor-pointer">
                    ✕
                </button>
            </div>
        </div>

        <!-- =====================================================================
             2. MODAL BODY (SEATING VISUALIZER)
        ====================================================================== -->
        <div class="relative z-10 px-5 sm:px-8 py-5 overflow-y-auto flex-1">

            <!-- TAB 1: STUDIO UTAMA (80 SEATS TEATER CINEMA) -->
            <div id="viewMainVenue" class="space-y-4">

                <!-- User Highlighted Seat Banner (Only visible when passenger views their seat) -->
                <div id="mySeatHighlightBanner" class="hidden py-2 px-3.5 rounded-lg bg-[#6E2531]/90 border border-[#F5B041] shadow-[0_0_20px_rgba(245,176,65,0.25)] flex items-center justify-between gap-3 text-left">
                    <div class="flex items-center gap-2">
                        <span class="text-sm">🌟</span>
                        <span id="mySeatHighlightText" class="font-display font-bold text-xs text-[#FFF8E7] uppercase tracking-wider">
                            Kursi Anda: Studio Utama · Kursi #--
                        </span>
                    </div>
                    <span class="text-[9px] font-mono-code px-2 py-0.5 rounded bg-[#F5B041] text-[#0A1224] font-bold uppercase tracking-wider">
                        Terverifikasi
                    </span>
                </div>

                <!-- Sleek Curved Projection Screen Arc -->
                <div class="relative w-full max-w-md mx-auto text-center pt-1 pb-4">
                    <!-- Conical Light Beam Gradient -->
                    <div class="absolute inset-x-12 top-0 h-16 bg-gradient-to-b from-[#F5B041]/12 to-transparent pointer-events-none blur-sm"></div>

                    <!-- Glowing Screen Arc -->
                    <div class="relative z-10 w-full h-7 rounded-t-[55px] border-t-2 border-x border-[#F5B041]/80 bg-gradient-to-b from-[#F5B041]/20 to-transparent flex items-center justify-center shadow-[0_-8px_20px_rgba(245,176,65,0.25)]">
                        <span class="text-[8px] sm:text-[9px] font-mono-code uppercase tracking-[0.35em] text-[#FFF8E7] font-bold">
                            ✦ LAYAR PROYEKTOR ✦
                        </span>
                    </div>
                </div>

                <!-- 80-Seat Cinema Grid (8 Rows × 10 Seats with Walkway Aisle) -->
                <div class="overflow-x-auto pb-2 flex justify-center">
                    <div class="inline-block min-w-[500px] max-w-lg space-y-2" id="cinemaGridRows">
                        <!-- Rows A through H rendered by JavaScript -->
                    </div>
                </div>

                <!-- Ultra-Clean Floating Seat Inspector Pill -->
                <div id="seatInspectorPlaque" class="py-1.5 px-3 rounded-full bg-[#050914] border border-[#BC8133]/30 text-center text-[10.5px] font-mono-code text-[#DCC99D]/90 max-w-sm mx-auto shadow-inner">
                    <span id="inspectSeatTitle">Sorot atau sentuh kursi untuk melihat status</span>
                </div>

            </div>

            <!-- TAB 2: RUANG ALTERNATIF (PANGGUNG TERBUKA ARCHITECTURAL AMFITEATER) -->
            <div id="viewOverflowVenue" class="hidden py-4 space-y-5">
                <div class="max-w-md mx-auto text-center space-y-1">
                    <span class="text-[9px] font-mono-code text-[#38bdf8] uppercase tracking-[0.25em] font-semibold">
                        KAPASITAS KOMUNAL LUAR RUANG
                    </span>
                    <h4 class="font-display font-bold text-base text-[#FFF8E7] tracking-wider uppercase">
                        Amfiteater Panggung Terbuka
                    </h4>
                </div>

                <!-- Minimalist Architectural Seating Tiers -->
                <div class="max-w-md mx-auto space-y-2.5">
                    <!-- Tier 1: Front Mat Zone -->
                    <div class="p-3 rounded-xl bg-[#0B1426] border border-[#38bdf8]/30 flex items-center justify-between text-left">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#38bdf8] uppercase font-bold block">
                                Sektor I · Depan
                            </span>
                            <span class="font-display text-xs text-[#FFF8E7] font-semibold">
                                Matras &amp; Lesahan Santai
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-[#38bdf8]/15 text-[#38bdf8] font-mono-code text-[10.5px] font-bold">
                            50 Kapasitas
                        </span>
                    </div>

                    <!-- Tier 2: Wooden Benches -->
                    <div class="p-3 rounded-xl bg-[#0B1426] border border-[#BC8133]/30 flex items-center justify-between text-left">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#F5B041] uppercase font-bold block">
                                Sektor II · Tengah
                            </span>
                            <span class="font-display text-xs text-[#FFF8E7] font-semibold">
                                Bangku Kayu Berundak
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-[#F5B041]/15 text-[#F5B041] font-mono-code text-[10.5px] font-bold">
                            60 Kapasitas
                        </span>
                    </div>

                    <!-- Tier 3: Perimeter Standing -->
                    <div class="p-3 rounded-xl bg-[#0B1426] border border-[#BC8133]/30 flex items-center justify-between text-left">
                        <div>
                            <span class="text-[10px] font-mono-code text-[#DCC99D]/70 uppercase font-bold block">
                                Sektor III · Belakang
                            </span>
                            <span class="font-display text-xs text-[#FFF8E7] font-semibold">
                                Area Berdiri &amp; Komunal
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-[#DCC99D]/15 text-[#DCC99D] font-mono-code text-[10.5px] font-bold">
                            40 Kapasitas
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- =====================================================================
             3. ULTRA-CLEAN 1-LINE MICRO LEGEND FOOTER
        ====================================================================== -->
        <div class="relative z-10 px-6 py-3.5 bg-[#050914] border-t border-[#BC8133]/25 flex items-center justify-between text-[10px] font-mono-code text-[#DCC99D]/80">
            <!-- 3 Clean Micro-Indicators -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#0E172A] border border-[#BC8133]/60 inline-block"></span>
                    <span>Kosong</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#220F14] border border-[#E74C3C]/60 text-[#E74C3C] inline-flex items-center justify-center text-[7px] leading-none font-bold">✕</span>
                    <span>Terisi</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#F5B041] border border-[#FFF8E7] text-[#0A1224] inline-flex items-center justify-center text-[7px] leading-none font-black">✦</span>
                    <span class="text-[#F5B041] font-semibold">Kursi Anda</span>
                </div>
            </div>

            <!-- Live Availability Counter -->
            <div class="flex items-center gap-1 font-bold text-[#FFF8E7]">
                <span id="statSummaryText">Memuat...</span>
            </div>
        </div>

    </div>
</div>

<!-- COMPACT JAVASCRIPT ENGINE FOR CINEMA SEATING -->
<script>
    let seatingDataCache = null;
    let targetHighlightSeat = null;

    function openCinemaSeatingModal(highlightSeat = null) {
        targetHighlightSeat = highlightSeat;
        const modal = document.getElementById('cinemaSeatingModal');
        if (!modal) return;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        refreshSeatingMap();
    }
    window.openCinemaSeatingModal = openCinemaSeatingModal;

    function closeCinemaSeatingModal() {
        const modal = document.getElementById('cinemaSeatingModal');
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
    window.closeCinemaSeatingModal = closeCinemaSeatingModal;

    // Close on ESC key or clicking outside
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCinemaSeatingModal();
    });
    document.getElementById('cinemaSeatingModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'cinemaSeatingModal') closeCinemaSeatingModal();
    });

    function switchVenueTab(tab) {
        const mainTabBtn = document.getElementById('tabMainVenueBtn');
        const overTabBtn = document.getElementById('tabOverflowVenueBtn');
        const mainView = document.getElementById('viewMainVenue');
        const overView = document.getElementById('viewOverflowVenue');

        if (tab === 'main') {
            mainTabBtn.className = "px-3 py-1 rounded-md bg-[#6E2531] text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider font-semibold shadow-sm transition-all cursor-pointer";
            overTabBtn.className = "px-3 py-1 rounded-md text-[#DCC99D]/60 hover:text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider transition-all cursor-pointer";
            mainView.classList.remove('hidden');
            overView.classList.add('hidden');
        } else {
            overTabBtn.className = "px-3 py-1 rounded-md bg-[#6E2531] text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider font-semibold shadow-sm transition-all cursor-pointer";
            mainTabBtn.className = "px-3 py-1 rounded-md text-[#DCC99D]/60 hover:text-[#FFF8E7] text-[11px] font-mono-code uppercase tracking-wider transition-all cursor-pointer";
            overView.classList.remove('hidden');
            mainView.classList.add('hidden');
        }
    }
    window.switchVenueTab = switchVenueTab;

    function refreshSeatingMap(animateIcon = false) {
        const refreshIcon = document.getElementById('btnRefreshIcon');
        if (animateIcon && refreshIcon) refreshIcon.classList.add('animate-spin');

        fetch("{{ route('api.seating.map') }}")
            .then(res => res.json())
            .then(data => {
                if (refreshIcon) refreshIcon.classList.remove('animate-spin');
                if (data.success) {
                    seatingDataCache = data;
                    renderCinemaGrid(data);
                }
            })
            .catch(err => {
                if (refreshIcon) refreshIcon.classList.remove('animate-spin');
                console.error("Seating map error:", err);
            });
    }
    window.refreshSeatingMap = refreshSeatingMap;

    function renderCinemaGrid(data) {
        const main = data.venues.main;
        const summaryText = document.getElementById('statSummaryText');
        if (summaryText) {
            summaryText.innerHTML = `<span class="text-[#2ECC71]">${main.available}</span> / ${main.capacity} Kursi Tersedia`;
        }

        // Group 80 seats into rows A-H
        const rows = {};
        main.seats.forEach(seat => {
            if (!rows[seat.row]) rows[seat.row] = [];
            rows[seat.row].push(seat);
        });

        const gridContainer = document.getElementById('cinemaGridRows');
        if (!gridContainer) return;
        gridContainer.innerHTML = '';

        // Match highlight seat
        let matchedSeatCode = null;
        if (targetHighlightSeat) {
            const numMatch = targetHighlightSeat.match(/\d+/);
            if (numMatch) {
                const targetIdx = parseInt(numMatch[0]);
                const found = main.seats.find(s => s.index === targetIdx);
                if (found) matchedSeatCode = found.code;
            } else {
                matchedSeatCode = targetHighlightSeat.toUpperCase().replace(/\s+/g, '');
            }
        }

        const banner = document.getElementById('mySeatHighlightBanner');
        const bannerText = document.getElementById('mySeatHighlightText');
        if (matchedSeatCode && banner && bannerText) {
            bannerText.innerText = `Kursi Anda: Studio Utama · ${matchedSeatCode} (${targetHighlightSeat})`;
            banner.classList.remove('hidden');
        } else if (banner) {
            banner.classList.add('hidden');
        }

        Object.keys(rows).sort().forEach(rowLetter => {
            const rowSeats = rows[rowLetter];
            const rowWrapper = document.createElement('div');
            rowWrapper.className = "flex items-center justify-center gap-1 sm:gap-1.5";

            // Left Row Label
            const leftLabel = document.createElement('span');
            leftLabel.className = "w-4 text-center text-[9.5px] font-mono-code font-bold text-[#F5B041]/70 select-none";
            leftLabel.innerText = rowLetter;
            rowWrapper.appendChild(leftLabel);

            // Left Block (Seats 1-5)
            const leftBlock = document.createElement('div');
            leftBlock.className = "flex items-center gap-1";
            rowSeats.filter(s => s.col <= 5).forEach(seat => {
                leftBlock.appendChild(createSeatElement(seat, matchedSeatCode));
            });
            rowWrapper.appendChild(leftBlock);

            // Center Walkway Aisle
            const aisle = document.createElement('div');
            aisle.className = "w-4 sm:w-6 flex items-center justify-center";
            aisle.innerHTML = `<span class="w-1 h-3 border-l border-dashed border-[#BC8133]/30"></span>`;
            rowWrapper.appendChild(aisle);

            // Right Block (Seats 6-10)
            const rightBlock = document.createElement('div');
            rightBlock.className = "flex items-center gap-1";
            rowSeats.filter(s => s.col > 5).forEach(seat => {
                rightBlock.appendChild(createSeatElement(seat, matchedSeatCode));
            });
            rowWrapper.appendChild(rightBlock);

            // Right Row Label
            const rightLabel = document.createElement('span');
            rightLabel.className = "w-4 text-center text-[9.5px] font-mono-code font-bold text-[#F5B041]/70 select-none";
            rightLabel.innerText = rowLetter;
            rowWrapper.appendChild(rightLabel);

            gridContainer.appendChild(rowWrapper);
        });
    }

    function createSeatElement(seat, matchedSeatCode) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.dataset.seatCode = seat.code;
        btn.dataset.seatIndex = seat.index;

        const isUserSeat = (matchedSeatCode && seat.code === matchedSeatCode);

        if (isUserSeat) {
            // YOUR SEAT (Radiant Gold Bloom)
            btn.className = "w-7 h-7 sm:w-8 sm:h-8 rounded-[4px] bg-[#F5B041] border border-[#FFF8E7] text-[#050811] font-display font-black text-[9px] flex flex-col items-center justify-center shadow-[0_0_15px_#F5B041] animate-pulse z-20 scale-105 cursor-pointer";
            btn.innerHTML = `<span class="text-[6.5px] leading-none">✦</span><span>${seat.code}</span>`;
        } else if (seat.is_occupied) {
            // OCCUPIED (Muted Obsidian / Dim Red Cross)
            btn.className = "w-7 h-7 sm:w-8 sm:h-8 rounded-[4px] bg-[#180C10] border border-[#E74C3C]/30 text-[#E74C3C]/60 font-mono-code text-[8.5px] flex flex-col items-center justify-center opacity-75 cursor-pointer";
            btn.innerHTML = `<span class="text-[6px] text-[#E74C3C] leading-none">✕</span><span class="opacity-80">${seat.code}</span>`;
        } else {
            // AVAILABLE (Clean Navy Slate with Subtle Brass Stroke)
            btn.className = "w-7 h-7 sm:w-8 sm:h-8 rounded-[4px] bg-[#0E172A] border border-[#BC8133]/45 hover:border-[#F5B041] hover:bg-[#192742] hover:scale-105 text-[#DCC99D] hover:text-[#FFF8E7] font-mono-code text-[8.5px] flex items-center justify-center transition-all cursor-pointer shadow-sm";
            btn.innerHTML = `<span>${seat.code}</span>`;
        }

        btn.addEventListener('mouseenter', () => inspectSeat(seat, isUserSeat));
        btn.addEventListener('click', () => inspectSeat(seat, isUserSeat));

        return btn;
    }

    function inspectSeat(seat, isUserSeat) {
        const titleEl = document.getElementById('inspectSeatTitle');
        if (!titleEl) return;

        if (isUserSeat) {
            titleEl.innerHTML = `<span class="text-[#F5B041] font-bold">🌟 Kursi #${String(seat.index).padStart(2, '0')} (${seat.code}) — KURSI RESMI ANDA</span>`;
        } else if (seat.is_occupied) {
            const occupant = seat.occupant || "Hadir di Lokasi";
            titleEl.innerHTML = `Kursi #${String(seat.index).padStart(2, '0')} (${seat.code}) · <span class="text-[#E74C3C] font-semibold">Terisi</span> (${occupant})`;
        } else {
            titleEl.innerHTML = `Kursi #${String(seat.index).padStart(2, '0')} (${seat.code}) · <span class="text-[#2ECC71] font-semibold">Tersedia</span> (Dialokasikan saat scan gerbang)`;
        }
    }
</script>
