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
