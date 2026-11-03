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