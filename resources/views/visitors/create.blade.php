@extends('layouts.app')

@section('title', 'Bilik Artefak Pass — NISKALA KREMA ISI Yogyakarta 2026')

@section('content')
    <section id="daftar-pass-sanctum" class="pt-24 sm:pt-32 pb-28 sm:pb-36 relative overflow-hidden min-h-screen">
        <!-- Rotating Celestial Ring Behind Sanctum -->
        <div class="absolute right-[-150px] top-1/2 -translate-y-1/2 w-[600px] h-[600px] pointer-events-none opacity-15">
            <svg class="w-full h-full text-[#BC8133] orbit-ccw" viewBox="0 0 500 500" fill="none">
                <circle cx="250" cy="250" r="230" stroke="currentColor" stroke-width="1" stroke-dasharray="6 6" />
                <circle cx="250" cy="250" r="180" stroke="currentColor" stroke-width="0.8" />
            </svg>
        </div>

        <div class="absolute left-[-180px] top-1/3 -translate-y-1/2 w-[520px] h-[520px] pointer-events-none opacity-10">
            <svg class="w-full h-full text-[#BC8133] orbit-cw" viewBox="0 0 500 500" fill="none">
                <circle cx="250" cy="250" r="220" stroke="currentColor" stroke-width="0.8" stroke-dasharray="4 8" />
                <circle cx="250" cy="250" r="150" stroke="currentColor" stroke-width="0.6" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 sm:px-12 relative z-10">

            <!-- Back to Main Stage Link -->
            <div class="text-center mb-8">
                <a href="{{ route('home') }}#daftar-pass"
                    class="btn-niskala-secondary px-4 py-2 text-[10px] sm:text-xs font-mono-code uppercase tracking-[0.2em] inline-flex items-center gap-2">
                    <span>← Kembali ke Panggung Utama Niskala</span>
                </a>
            </div>

            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
                <div class="inline-flex items-center gap-3 text-[#BC8133] text-xs font-mono-code uppercase tracking-[0.3em] mb-3">
                    <span>•───</span>
                    <span>BABAK V · ARTEFAK KEHADIRAN</span>
                    <span>───•</span>
                </div>
                <h1 class="font-display font-normal text-3xl sm:text-6xl text-[#F5EFE2] tracking-[0.18em] uppercase">
                    ARTEFAK PASS NISKALA
                </h1>
                <p class="font-serif-editorial italic text-base sm:text-xl text-[#DCC99D]/80 mt-3">
                    Pahat data diri Anda untuk mencetak paspor pameran kolektibel resmi bertabur rasi bintang Niskala.
                </p>
            </div>

            <div class="max-w-2xl mx-auto space-y-16 sm:space-y-20">

                <!-- =============================================================
                     1. LOH BATU / PRASASTI PENDAFTARAN NISKALA (CENTERED & FOCUSED)
                ============================================================= -->
                <div id="stoneMonolithContainer" class="niskala-stone-monolith p-7 sm:p-11 relative">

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
                    <div class="text-center border-b border-[#BC8133]/25 pb-6 mb-7 relative z-10">
                        <div class="inline-flex items-center gap-2.5 text-[#BC8133] text-[10px] font-mono-code uppercase tracking-[0.28em] mb-1.5">
                            <span>───</span>
                            <span>✦</span>
                            <span>───</span>
                        </div>
                        <h3 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-[0.16em] uppercase">
                            PASPOR KENANG-KENANGAN
                        </h3>
                        <p class="font-serif-editorial italic text-xs sm:text-sm text-[#DCC99D]/70 mt-1">
                            Pahat nama &amp; afiliasi Anda untuk membuat kenang-kenangan kolektibel Paspor Niskala.
                        </p>
                    </div>

                    <!-- Luxury Marquee Auditorium HUD (Sleek Cinema Status) -->
                    <div class="mb-7 p-3.5 sm:p-4 rounded-xl bg-[#070D1A] border border-[#BC8133]/50 shadow-[0_12px_35px_rgba(0,0,0,0.9)] relative overflow-hidden z-10">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <!-- Cinema Projector SVG Insignia -->
                                <div class="w-9 h-9 rounded-lg bg-[#0F1B30] border border-[#BC8133]/40 flex items-center justify-center shrink-0 text-[#F5B041] shadow-inner">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <rect x="2" y="4" width="20" height="13" rx="2.5" />
                                        <path d="M8 21h8M12 17v4" />
                                        <circle cx="8" cy="10" r="1.5" fill="currentColor" stroke="none" />
                                        <circle cx="16" cy="10" r="1.5" fill="currentColor" stroke="none" />
                                        <path d="M12 8.5v3" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-display font-bold text-xs sm:text-sm text-[#FFF8E7] uppercase tracking-wider truncate">
                                            Studio Utama: 80 Kursi Teater
                                        </span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#2ECC71] animate-pulse shrink-0"></span>
                                    </div>
                                    <span class="block text-[9.5px] font-mono-code text-[#DCC99D]/70 uppercase tracking-wider mt-0.5 truncate">
                                        Paspor digital ini khusus sebagai kenang-kenangan kolektibel (tanpa pemindaian gerbang)
                                    </span>
                                </div>
                            </div>

                            <button type="button" onclick="openCinemaSeatingModal()"
                                class="w-full sm:w-auto px-4 py-2 rounded-lg bg-[#14223D] hover:bg-[#1D325A] border border-[#BC8133]/60 hover:border-[#F5B041] text-[#FFF8E7] font-mono-code text-[11px] uppercase tracking-wider transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer shadow-md hover:scale-[1.02]">
                                <span class="text-[#F5B041]">✦</span>
                                <span>Lihat Denah Kursi ↗</span>
                            </button>
                        </div>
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
                                <button type="button" onclick="selectVisitorRole('Pengunjung Umum', 'Koleksi Resmi Pameran Niskala', this)"
                                    class="niskala-stone-tablet active">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Apresiator Umum</span>
                                    <span class="tablet-star">✦</span>
                                </button>

                                <button type="button" onclick="selectVisitorRole('Mahasiswa ISI', 'Sivitas Akademika & Kreator', this)"
                                    class="niskala-stone-tablet">
                                    <span class="font-display font-semibold text-xs tracking-wider truncate">Mahasiswa ISI</span>
                                    <span class="tablet-star">✦</span>
                                </button>

                                <button type="button" onclick="selectVisitorRole('Media & Pers', 'Kenang-Kenangan Media & Pers', this)"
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
                            <span id="passForgeSuccessText">Paspor Niskala resmi disahkan! Kartu Anda telah ditempa di bawah.</span>
                        </div>
                    </form>
                </div>

                <!-- =============================================================
                     2. HASIL PENEMPAAN KARTU PASPOR KOLEKTIBEL (BELOW THE FORM)
                ============================================================= -->
                <div id="passportResultSection" class="pt-10 sm:pt-14 border-t border-[#BC8133]/25 flex flex-col items-center text-center">

                    <div class="max-w-md mx-auto mb-6">
                        <div class="inline-flex items-center gap-2 text-[#BC8133] text-[10px] font-mono-code uppercase tracking-[0.25em] mb-1.5">
                            <span>✦</span>
                            <span>ARTEFAK PASPOR KENANG-KENANGAN</span>
                            <span>✦</span>
                        </div>
                        <h3 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-wider uppercase">
                            Kartu Paspor Kolektibel
                        </h3>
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
                                            ✦ Koleksi Resmi Pameran Niskala
                                        </p>

                                        <!-- Collectible Keepsake Status Pill -->
                                        <div class="mt-2.5 px-2.5 py-1.5 rounded bg-[#070C18] border border-[#BC8133]/40 flex items-center justify-between text-[7.5px] sm:text-[8px] font-mono-code">
                                            <div class="flex items-center gap-1.5 text-[#F5B041]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B041]"></span>
                                                <span id="previewGateStatusText">EDISI KENANG-KENANGAN · KOLEKTIBEL</span>
                                            </div>
                                            <button type="button" onclick="openCinemaSeatingModal()" class="text-[#BC8133] hover:text-[#FFF8E7] uppercase tracking-wider cursor-pointer underline">
                                                Denah Kursi ↗
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Row: Constellation Serial Number (No QR — Collectible Keepsake) -->
                                <div class="mt-5 pt-3.5 border-t border-[#BC8133]/30 flex flex-wrap items-center justify-between gap-3">
                                    <div class="space-y-1 min-w-0 text-left">
                                        <span class="text-[6.5px] font-mono-code text-[#DCC99D]/60 block uppercase tracking-[0.2em]">
                                            NOMOR SERI RASI
                                        </span>
                                        <span id="previewTicketCode"
                                            class="font-mono-code font-bold text-sm sm:text-lg text-[#FFF8E7] tracking-[0.18em] block">
                                            KREMA-26-8812
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[7px] font-mono-code text-[#BC8133] uppercase tracking-[0.18em] block">
                                            KENANG-KENANGAN
                                        </span>
                                        <span class="text-[7.5px] font-mono-code text-[#DCC99D]/75 uppercase tracking-[0.14em] block pt-0.5">
                                            12–14 JAN 2027
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Animated Collectible Download Action -->
                    <style>
                        @keyframes passDownloadShimmer {
                            0% { transform: translateX(-120%) skewX(-18deg); }
                            100% { transform: translateX(220%) skewX(-18deg); }
                        }
                        @keyframes passDownloadFloat {
                            0%, 100% { transform: translateY(0); }
                            50% { transform: translateY(-3px); }
                        }
                        .niskala-dl-btn {
                            position: relative;
                            overflow: hidden;
                            transition: transform 0.28s ease, box-shadow 0.28s ease, filter 0.28s ease;
                        }
                        .niskala-dl-btn::after {
                            content: "";
                            position: absolute;
                            inset: 0;
                            width: 45%;
                            background: linear-gradient(90deg, transparent, rgba(255, 243, 209, 0.35), transparent);
                            transform: translateX(-120%) skewX(-18deg);
                            animation: passDownloadShimmer 3.2s ease-in-out infinite;
                            pointer-events: none;
                        }
                        .niskala-dl-btn:hover {
                            transform: translateY(-3px) scale(1.03);
                            box-shadow: 0 14px 36px rgba(110, 37, 49, 0.65), 0 0 22px rgba(245, 176, 65, 0.35);
                            filter: brightness(1.08);
                        }
                        .niskala-dl-btn:active {
                            transform: translateY(0) scale(0.98);
                        }
                        .niskala-dl-btn .dl-icon-bob {
                            animation: passDownloadFloat 1.8s ease-in-out infinite;
                        }
                    </style>
                    <div class="mt-8 flex justify-center w-full max-w-[560px]">
                        <button id="btnDownloadCard" onclick="downloadPassAsPNG()"
                            class="niskala-dl-btn px-9 py-4 burgundy-seal font-display font-semibold text-xs sm:text-sm tracking-[0.2em] uppercase flex items-center justify-center gap-3 cursor-pointer shadow-xl rounded-full">
                            <svg class="dl-icon-bob w-4 h-4 text-[#F5B041]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v12" />
                                <path d="m7 10 5 5 5-5" />
                                <path d="M5 21h14" />
                            </svg>
                            <span>Unduh Paspor (PNG)</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('modals')
    @include('modals.cinema-seating')
@endpush

@push('scripts')
    <script>
        @include('scripts.passport-engraver')
    </script>
@endpush

