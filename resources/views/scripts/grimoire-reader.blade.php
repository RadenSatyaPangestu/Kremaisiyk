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
