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
