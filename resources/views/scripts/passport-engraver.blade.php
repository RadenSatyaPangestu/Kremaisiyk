// 4. GENERATOR QR CODE, LIVE-TYPING ENGRAVING & PASSPORT PREVIEW
        // ---------------------------------------------------------
        const DEFAULT_PASSPORT_PHOTO = "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=300&auto=format&fit=crop";
        let qrcodeObj = null;

        function renderQRCode(code) {
            const container = document.getElementById("qrcodeContainer");
            if (!container) return;
            container.innerHTML = "";
            const qrDim = window.innerWidth < 640 ? 58 : 74;
            qrcodeObj = new QRCode(container, {
                text: code,
                width: qrDim,
                height: qrDim,
                colorDark: "#101A30",
                colorLight: "#F5EFE2",
                correctLevel: QRCode.CorrectLevel.H
            });
        }
        renderQRCode("KREMA-26-8812");

        // Role Tablet Selector (2x2 Grid)
        function selectVisitorRole(roleValue, privilegeText, btnEl) {
            const hiddenInput = document.getElementById('visitorTypeInput');
            if (hiddenInput) hiddenInput.value = roleValue;

            const plaques = document.querySelectorAll('#rolePlaqueGrid .niskala-stone-tablet');
            plaques.forEach(p => p.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            const badgeEl = document.getElementById('previewBadgeType');
            if (badgeEl) badgeEl.innerText = roleValue;

            const privEl = document.getElementById('previewAccessPrivilege');
            if (privEl) privEl.innerText = '✦ ' + privilegeText;

            const gsap = window.NiskalaGsap;
            if (gsap && badgeEl) {
                gsap.fromTo(badgeEl, { scale: 0.88 }, { scale: 1, duration: 0.3, ease: 'back.out(2)' });
            }
        }
        window.selectVisitorRole = selectVisitorRole;

        function formatMrzName(rawName) {
            const cleaned = (rawName || 'SATYA ADI')
                .toUpperCase()
                .replace(/[^A-Z\s]/g, '')
                .trim()
                .replace(/\s+/g, '<');
            const padded = (cleaned + '<<<<<<<<<<<<<<<<<<<<').substring(0, 18);
            return `P<IDN<<NISKALA<<${padded}KREMA26`;
        }

        // Live-Typing Name & Signature Engraving
        document.getElementById('inputFullName')?.addEventListener('input', function (e) {
            const val = e.target.value.trim();
            const displayUpper = val ? val.toUpperCase() : 'SATYA ADI';
            const displaySig = val ? val : 'Satya Adi';

            const nameEl = document.getElementById('previewName');
            if (nameEl) nameEl.innerText = displayUpper;

            const sigEl = document.getElementById('previewSignature');
            if (sigEl) sigEl.innerText = displaySig;

            const mrzEl = document.getElementById('previewMrzLine');
            if (mrzEl) mrzEl.innerText = formatMrzName(val);
        });

        // Live-Typing Institution Engraving
        document.getElementById('inputInstitution')?.addEventListener('input', function (e) {
            const val = e.target.value.trim();
            const instEl = document.getElementById('previewInstitution');
            if (instEl) {
                instEl.innerText = val || 'Institut Seni Indonesia Yogyakarta';
            }
        });

        // ---------------------------------------------------------
        // 4B. PANGOT / STYLUS PAHATAN EMAS KUNO (PER-CHARACTER CARET TRACKING)
        // ---------------------------------------------------------
        (function initNiskalaEngravingStylus() {
            const monolithEl = document.getElementById('stoneMonolithContainer');
            const stylusEl = document.getElementById('niskalaEngravingStylus');
            const pivotEl = document.getElementById('niskalaStylusPivot');
            const emberEl = document.getElementById('niskalaStylusEmber');
            const sparksLayer = document.getElementById('niskalaStylusSparks');
            if (!monolithEl || !stylusEl || !pivotEl) return;

            const measureCanvas = document.createElement('canvas');
            const measureCtx = measureCanvas.getContext('2d');
            const NIB_OFFSET_X = 6;
            const NIB_OFFSET_Y = 76;

            let activeInputEl = null;
            let isStylusVisible = false;
            let blurHideTimer = null;
            let carveStrokeTl = null;

            function computeCaretCoordinates(inputEl) {
                const monolithRect = monolithEl.getBoundingClientRect();
                const inputRect = inputEl.getBoundingClientRect();
                const style = window.getComputedStyle(inputEl);

                const paddingLeft = parseFloat(style.paddingLeft) || 16;
                const paddingRight = parseFloat(style.paddingRight) || 16;

                const rawValue = inputEl.value || '';
                let caretIndex = rawValue.length;
                try {
                    if (typeof inputEl.selectionStart === 'number') {
                        caretIndex = inputEl.selectionStart;
                    }
                } catch (_) {
                    caretIndex = rawValue.length;
                }

                const textBeforeCaret = rawValue.substring(0, caretIndex);
                let textWidth = 0;

                if (measureCtx && textBeforeCaret.length > 0) {
                    measureCtx.font = `${style.fontStyle} ${style.fontWeight} ${style.fontSize} ${style.fontFamily}`;
                    const letterSpacingPx = parseFloat(style.letterSpacing) || 0;
                    if ('letterSpacing' in measureCtx) {
                        measureCtx.letterSpacing = style.letterSpacing || '0px';
                        textWidth = measureCtx.measureText(textBeforeCaret).width;
                    } else {
                        textWidth = measureCtx.measureText(textBeforeCaret).width + Math.max(0, textBeforeCaret.length - 1) * letterSpacingPx;
                    }
                }

                const rawCaretX = paddingLeft + textWidth - (inputEl.scrollLeft || 0);
                const maxCaretX = Math.max(paddingLeft, inputRect.width - paddingRight - 4);
                const clampedCaretX = Math.max(paddingLeft, Math.min(maxCaretX, rawCaretX));

                const targetX = (inputRect.left - monolithRect.left) + clampedCaretX;
                const targetY = (inputRect.top - monolithRect.top) + (inputRect.height * 0.64);

                return { x: targetX, y: targetY };
            }

            function spawnStylusSparks(x, y) {
                const gsap = window.NiskalaGsap;
                if (!gsap || !sparksLayer) return;

                const count = 3;
                for (let i = 0; i < count; i++) {
                    const spark = document.createElement('span');
                    spark.className = i === 0 ? 'niskala-stylus-spark spark-diamond' : 'niskala-stylus-spark';
                    sparksLayer.appendChild(spark);

                    const angle = (-Math.PI * 0.85) + (Math.random() * Math.PI * 0.7);
                    const dist = 10 + Math.random() * 18;
                    const dx = Math.cos(angle) * dist;
                    const dy = Math.sin(angle) * dist - (4 + Math.random() * 8);

                    gsap.fromTo(spark,
                        {
                            x: x,
                            y: y,
                            scale: 0.9 + Math.random() * 0.5,
                            opacity: 1
                        },
                        {
                            x: x + dx,
                            y: y + dy,
                            scale: 0.1,
                            opacity: 0,
                            duration: 0.28 + Math.random() * 0.14,
                            ease: 'power2.out',
                            onComplete: () => spark.remove()
                        }
                    );
                }
            }

            function triggerCarvingMicroStroke(coords, isDeleting) {
                const gsap = window.NiskalaGsap;
                if (!gsap) return;

                if (carveStrokeTl) carveStrokeTl.kill();
                carveStrokeTl = gsap.timeline();

                const swingA = isDeleting ? 8 : -11.5;
                const swingB = isDeleting ? -5 : 7;

                carveStrokeTl
                    .to(pivotEl, {
                        rotation: swingA,
                        x: isDeleting ? 1.5 : -1.4,
                        y: 2.6,
                        scale: 0.97,
                        duration: 0.045,
                        ease: 'power2.out',
                        force3D: true
                    })
                    .to(pivotEl, {
                        rotation: swingB,
                        x: isDeleting ? -1 : 1.6,
                        y: -1.8,
                        scale: 1.02,
                        duration: 0.055,
                        ease: 'power2.inOut',
                        force3D: true
                    })
                    .to(pivotEl, {
                        rotation: 0,
                        x: 0,
                        y: 0,
                        scale: 1,
                        duration: 0.07,
                        ease: 'power2.out',
                        force3D: true
                    });

                if (emberEl) {
                    gsap.killTweensOf(emberEl);
                    gsap.fromTo(emberEl,
                        { scale: 2.15, opacity: 1 },
                        { scale: 1, opacity: 0.75, duration: 0.24, ease: 'power2.out' }
                    );
                }

                if (!isDeleting) {
                    spawnStylusSparks(coords.x, coords.y);
                }
            }

            function moveStylusToInput(inputEl, options = {}) {
                if (!inputEl) return;
                const gsap = window.NiskalaGsap;
                const coords = computeCaretCoordinates(inputEl);
                const destX = coords.x - NIB_OFFSET_X;
                const destY = coords.y - NIB_OFFSET_Y;

                if (!gsap) {
                    stylusEl.style.opacity = '1';
                    stylusEl.style.transform = `translate3d(${destX}px, ${destY}px, 0)`;
                    isStylusVisible = true;
                    return;
                }

                if (!isStylusVisible) {
                    isStylusVisible = true;
                    gsap.killTweensOf(stylusEl);
                    gsap.fromTo(stylusEl,
                        {
                            x: destX + 18,
                            y: destY - 22,
                            opacity: 0,
                            scale: 0.9
                        },
                        {
                            x: destX,
                            y: destY,
                            opacity: 1,
                            scale: 1,
                            duration: 0.34,
                            ease: 'back.out(1.6)',
                            force3D: true
                        }
                    );
                } else if (options.switchedField) {
                    gsap.killTweensOf(stylusEl);
                    gsap.to(stylusEl, {
                        x: destX,
                        y: destY,
                        opacity: 1,
                        scale: 1,
                        duration: 0.28,
                        ease: 'power3.out',
                        force3D: true
                    });
                    gsap.fromTo(pivotEl,
                        { y: -10, rotation: 8 },
                        { y: 0, rotation: 0, duration: 0.28, ease: 'back.out(1.8)', force3D: true }
                    );
                } else {
                    gsap.to(stylusEl, {
                        x: destX,
                        y: destY,
                        opacity: 1,
                        duration: options.isTyping ? 0.085 : 0.16,
                        ease: 'power2.out',
                        overwrite: 'auto',
                        force3D: true
                    });
                }

                if (options.isTyping) {
                    triggerCarvingMicroStroke(coords, Boolean(options.isDeleting));
                }
            }

            const carvedInputs = monolithEl.querySelectorAll('.niskala-carved-input');
            carvedInputs.forEach((inputEl) => {
                inputEl.addEventListener('focus', () => {
                    if (blurHideTimer) {
                        clearTimeout(blurHideTimer);
                        blurHideTimer = null;
                    }
                    const switchedField = activeInputEl !== null && activeInputEl !== inputEl;
                    activeInputEl = inputEl;
                    moveStylusToInput(inputEl, { switchedField });
                });

                inputEl.addEventListener('input', (e) => {
                    activeInputEl = inputEl;
                    const isDeleting = Boolean(e && e.inputType && e.inputType.includes('delete'));
                    moveStylusToInput(inputEl, { isTyping: true, isDeleting });
                });

                inputEl.addEventListener('click', () => {
                    if (activeInputEl === inputEl) {
                        moveStylusToInput(inputEl, { isTyping: false });
                    }
                });

                inputEl.addEventListener('keyup', (e) => {
                    if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) {
                        moveStylusToInput(inputEl, { isTyping: false });
                    }
                });

                inputEl.addEventListener('blur', () => {
                    blurHideTimer = setTimeout(() => {
                        if (!monolithEl.contains(document.activeElement) || !document.activeElement.classList.contains('niskala-carved-input')) {
                            activeInputEl = null;
                            isStylusVisible = false;
                            const gsap = window.NiskalaGsap;
                            if (gsap) {
                                gsap.to(stylusEl, {
                                    opacity: 0,
                                    y: '-=14',
                                    x: '+=10',
                                    duration: 0.26,
                                    ease: 'power2.in'
                                });
                            } else {
                                stylusEl.style.opacity = '0';
                            }
                        }
                    }, 90);
                });
            });
        })();

        // Custom Portrait Dropzone & Reset Handler
        document.getElementById('photoInput')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    const dataUrl = evt.target.result;
                    const previewPhoto = document.getElementById('previewPhoto');
                    const formThumb = document.getElementById('formPhotoThumb');
                    const labelEl = document.getElementById('formPhotoLabel');
                    const resetBtn = document.getElementById('btnResetPhoto');

                    if (previewPhoto) previewPhoto.src = dataUrl;
                    if (formThumb) formThumb.src = dataUrl;
                    if (labelEl) labelEl.innerText = 'Potret Terpilih: ' + file.name;
                    if (resetBtn) resetBtn.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        function resetPassportPhoto() {
            const photoInput = document.getElementById('photoInput');
            if (photoInput) photoInput.value = '';
            const previewPhoto = document.getElementById('previewPhoto');
            const formThumb = document.getElementById('formPhotoThumb');
            const labelEl = document.getElementById('formPhotoLabel');
            const resetBtn = document.getElementById('btnResetPhoto');

            if (previewPhoto) previewPhoto.src = DEFAULT_PASSPORT_PHOTO;
            if (formThumb) formThumb.src = DEFAULT_PASSPORT_PHOTO;
            if (labelEl) labelEl.innerText = 'Klik untuk Mengunggah Potret Wajah';
            if (resetBtn) resetBtn.classList.add('hidden');
        }
        window.resetPassportPhoto = resetPassportPhoto;

        function playPassportForgeAnimation() {
            const gsap = window.NiskalaGsap;
            const stamp = document.getElementById('passportWaxStamp');
            const shimmer = document.getElementById('passportShimmerOverlay');
            const card = document.getElementById('idCardPass');
            if (!gsap) return;

            if (shimmer) {
                gsap.fromTo(shimmer,
                    { x: '-120%' },
                    { x: '120%', duration: 0.95, ease: 'power2.inOut' }
                );
            }
            if (stamp) {
                gsap.fromTo(stamp,
                    { scale: 2.3, opacity: 0, rotation: -35 },
                    { scale: 1, opacity: 1, rotation: -12, duration: 0.55, ease: 'back.out(2.2)' }
                );
            }
            if (card) {
                gsap.fromTo(card,
                    { scale: 0.97 },
                    { scale: 1, duration: 0.45, ease: 'elastic.out(1, 0.5)', clearProps: 'transform' }
                );
            }
        }

        document.getElementById('visitorForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('btnSubmitVisitor');
            const banner = document.getElementById('passForgeSuccessBanner');
            const bannerText = document.getElementById('passForgeSuccessText');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span>✦ Menempa &amp; Menyegel Paspor...</span>`;
            if (banner) banner.classList.add('hidden');

            fetch("{{ route('visitor.register') }}", {
                method: "POST",
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;

                    if (data.success) {
                        const v = data.visitor;
                        document.getElementById('previewName').innerText = v.full_name.toUpperCase();
                        const sigEl = document.getElementById('previewSignature');
                        if (sigEl) sigEl.innerText = v.full_name;
                        const mrzEl = document.getElementById('previewMrzLine');
                        if (mrzEl) mrzEl.innerText = formatMrzName(v.full_name);

                        document.getElementById('previewInstitution').innerText = v.institution;
                        document.getElementById('previewBadgeType').innerText = v.visitor_type;
                        document.getElementById('previewTicketCode').innerText = v.ticket_code;

                        if (v.photo_url) {
                            document.getElementById('previewPhoto').src = v.photo_url;
                        }

                        renderQRCode(v.ticket_code + '|' + v.qr_token);

                        const passUrl = "/pass/" + v.ticket_code;
                        const permalinkBtn = document.getElementById('btnPermalinkPass');
                        if (permalinkBtn) permalinkBtn.href = passUrl;

                        if (banner && bannerText) {
                            bannerText.innerText = data.message || 'Paspor Niskala resmi disahkan! Kartu Anda telah ditempa di bawah.';
                            banner.classList.remove('hidden');
                        }

                        playPassportForgeAnimation();

                        // Smoothly scroll down to the forged passport card beneath the form
                        const targetScroll = document.getElementById('passportResultSection') || document.getElementById('idCardPass');
                        if (targetScroll) {
                            setTimeout(() => {
                                targetScroll.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }, 200);
                        }
                    } else {
                        if (banner && bannerText) {
                            bannerText.innerText = 'Mohon periksa kembali isian formulir Anda.';
                            banner.classList.remove('hidden');
                        }
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    console.error(err);
                });
        });

        // ---------------------------------------------------------
        // 5. DOWNLOAD PASS AS HIGH-RES PNG (ANTI-CLIP & PORTRAIT-SAFE)
        // ---------------------------------------------------------
        function buildCroppedArchDataUrl(imgEl, targetW, targetH) {
            return new Promise((resolve) => {
                if (!imgEl || !imgEl.src) return resolve(null);

                const drawCover = (sourceImg) => {
                    try {
                        const scale = 3;
                        const cw = Math.max(1, Math.round(targetW * scale));
                        const ch = Math.max(1, Math.round(targetH * scale));
                        const off = document.createElement('canvas');
                        off.width = cw;
                        off.height = ch;
                        const ctx = off.getContext('2d');

                        // Draw arched top clip (matching rounded-t-full)
                        const r = cw / 2;
                        ctx.beginPath();
                        ctx.moveTo(0, ch);
                        ctx.lineTo(0, r);
                        ctx.arc(r, r, r, Math.PI, 0, false);
                        ctx.lineTo(cw, ch);
                        ctx.closePath();
                        ctx.clip();

                        // Object-fit: cover math
                        const sw = sourceImg.naturalWidth || sourceImg.width;
                        const sh = sourceImg.naturalHeight || sourceImg.height;
                        if (!sw || !sh) return resolve(null);

                        const srcRatio = sw / sh;
                        const dstRatio = cw / ch;
                        let drawW, drawH, dx, dy;
                        if (srcRatio > dstRatio) {
                            drawH = ch;
                            drawW = ch * srcRatio;
                            dx = (cw - drawW) / 2;
                            dy = 0;
                        } else {
                            drawW = cw;
                            drawH = cw / srcRatio;
                            dx = 0;
                            dy = (ch - drawH) / 2;
                        }
                        ctx.drawImage(sourceImg, dx, dy, drawW, drawH);
                        resolve(off.toDataURL('image/png'));
                    } catch (e) {
                        resolve(null);
                    }
                };

                // Local data:/blob: URLs draw immediately without CORS issues
                if (imgEl.src.startsWith('data:') || imgEl.src.startsWith('blob:')) {
                    if (imgEl.complete && imgEl.naturalWidth > 0) return drawCover(imgEl);
                }

                // Re-fetch with crossOrigin="anonymous" for crisp, untainted canvas export
                const temp = new Image();
                temp.crossOrigin = 'anonymous';
                temp.onload = () => drawCover(temp);
                temp.onerror = () => {
                    // Fallback: try original element if same-origin
                    if (imgEl.complete && imgEl.naturalWidth > 0) {
                        drawCover(imgEl);
                    } else {
                        resolve(null);
                    }
                };
                temp.src = imgEl.src;
            });
        }

        async function downloadPassAsPNG() {
            const cardElement = document.getElementById("idCardPass");
            if (!cardElement) return;
            const ticketCode = (document.getElementById("previewTicketCode")?.innerText || 'NISKALA').trim();
            const btn = document.getElementById("btnDownloadCard");
            const originalHtml = btn ? btn.innerHTML : null;
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span>Menyiapkan PNG...</span>';
            }

            try {
                // Ensure custom webfonts are loaded before measuring text
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }

                // Pre-crop portrait into an arch-masked PNG data URL so html2canvas never leaves it blank
                const photoEl = document.getElementById("previewPhoto");
                const photoRect = photoEl ? photoEl.getBoundingClientRect() : { width: 104, height: 128 };
                const croppedPortrait = await buildCroppedArchDataUrl(
                    photoEl,
                    photoRect.width || 104,
                    photoRect.height || 128
                );

                // Reset live tilt briefly before snapshot
                const prevTransform = cardElement.style.transform;
                cardElement.style.transform = 'none';

                // Render inside html2canvas with generous padding and anti-clip text overrides
                const canvas = await html2canvas(cardElement, {
                    scale: 3,
                    backgroundColor: "#0B1222",
                    useCORS: true,
                    allowTaint: false,
                    logging: false,
                    scrollX: 0,
                    scrollY: -window.scrollY,
                    onclone: (clonedDoc) => {
                        const clonedCard = clonedDoc.getElementById("idCardPass");
                        if (!clonedCard) return;

                        // Clear 3D tilt, transitions, filters & shimmer overlay
                        clonedCard.style.transform = "none";
                        clonedCard.style.transition = "none";
                        clonedCard.style.animation = "none";
                        clonedCard.style.filter = "none";
                        clonedCard.style.overflow = "visible";
                        clonedCard.style.boxShadow = "none";

                        // Add clean outer breathing margin by wrapping in container
                        const wrapper = clonedDoc.createElement('div');
                        wrapper.style.padding = "22px";
                        wrapper.style.backgroundColor = "#0B1222";
                        wrapper.style.display = "inline-block";
                        clonedCard.parentNode.insertBefore(wrapper, clonedCard);
                        wrapper.appendChild(clonedCard);

                        const shimmer = clonedDoc.getElementById("passportShimmerOverlay");
                        if (shimmer) shimmer.style.display = "none";

                        // Hide interactive-only link button on exported souvenir PNG
                        clonedCard.querySelectorAll('button').forEach(b => {
                            if ((b.innerText || '').toLowerCase().includes('denah kursi')) {
                                b.style.display = 'none';
                            }
                        });

                        // Fix html2canvas vertical text clipping & baseline shifts on every text element
                        clonedCard.querySelectorAll('.truncate, h4, p, span').forEach(el => {
                            el.classList.remove('truncate');
                            const cs = clonedDoc.defaultView.getComputedStyle(el);
                            if (cs.overflow === 'hidden' || cs.overflowY === 'hidden' || cs.overflowX === 'hidden') {
                                el.style.overflow = 'visible';
                            }
                            if (el.id === 'previewName' || el.id === 'previewInstitution' || el.id === 'previewAccessPrivilege' || el.id === 'previewSignature') {
                                el.style.whiteSpace = 'normal';
                                el.style.lineHeight = '1.45';
                                el.style.paddingTop = '2px';
                                el.style.paddingBottom = '6px';
                                el.style.overflow = 'visible';
                                el.style.textOverflow = 'clip';
                            }
                        });

                        // Center role badge text precisely inside html2canvas (compensate Space Mono baseline shift)
                        const badge = clonedDoc.getElementById("previewBadgeType");
                        if (badge) {
                            const badgeText = badge.textContent.trim();
                            badge.textContent = '';
                            badge.style.display = 'inline-flex';
                            badge.style.alignItems = 'center';
                            badge.style.justifyContent = 'center';
                            badge.style.padding = '7px 14px';
                            badge.style.lineHeight = '1';
                            const inner = clonedDoc.createElement('span');
                            inner.textContent = badgeText;
                            inner.style.display = 'inline-block';
                            inner.style.lineHeight = '1';
                            inner.style.position = 'relative';
                            inner.style.top = '-5px';
                            badge.appendChild(inner);

                            // Align vertical ink-center of badge with the NISKALA + KREMA ISI YOGYAKARTA text block
                            const headerRow = badge.parentElement;
                            if (headerRow) {
                                headerRow.style.display = 'flex';
                                headerRow.style.alignItems = 'center';
                                headerRow.style.justifyContent = 'space-between';
                                const leftTitle = headerRow.firstElementChild;
                                if (leftTitle && leftTitle !== badge) {
                                    leftTitle.style.position = 'relative';
                                    leftTitle.style.top = '-5px';
                                }
                                badge.style.position = 'relative';
                                badge.style.top = '5px';
                            }
                        }

                        // Align dot and text precisely on the same vertical midline in the collectible status pill
                        const statusText = clonedDoc.getElementById("previewGateStatusText");
                        if (statusText) {
                            statusText.style.display = 'inline-block';
                            statusText.style.lineHeight = '1';
                            statusText.style.padding = '0';
                            statusText.style.margin = '0';
                            statusText.style.position = 'relative';
                            statusText.style.top = '-4px';

                            const dotRow = statusText.parentElement;
                            if (dotRow) {
                                dotRow.style.display = 'flex';
                                dotRow.style.alignItems = 'center';
                                dotRow.style.gap = '7px';
                                dotRow.style.lineHeight = '1';
                                const dot = dotRow.querySelector('span:first-child');
                                if (dot && dot !== statusText) {
                                    dot.style.display = 'inline-block';
                                    dot.style.position = 'relative';
                                    dot.style.top = '0px';
                                    dot.style.flexShrink = '0';
                                }
                                const pillBox = dotRow.parentElement;
                                if (pillBox) {
                                    pillBox.style.display = 'flex';
                                    pillBox.style.alignItems = 'center';
                                    pillBox.style.height = '32px';
                                    pillBox.style.paddingTop = '0px';
                                    pillBox.style.paddingBottom = '0px';
                                    pillBox.style.paddingLeft = '12px';
                                    pillBox.style.paddingRight = '12px';
                                }
                            }
                        }

                        // Keep portrait arch frame cleanly clipped & swap in pre-cropped data URL
                        const clonedPhoto = clonedDoc.getElementById("previewPhoto");
                        if (clonedPhoto && croppedPortrait) {
                            clonedPhoto.src = croppedPortrait;
                            clonedPhoto.style.objectFit = 'fill';
                            clonedPhoto.style.width = '100%';
                            clonedPhoto.style.height = '100%';
                            clonedPhoto.style.display = 'block';
                            clonedPhoto.style.borderRadius = '0';
                            const frame = clonedPhoto.parentElement;
                            if (frame) {
                                frame.style.overflow = 'hidden';
                                frame.style.borderRadius = '9999px 9999px 0 0';
                            }
                        }

                        // Keep wax stamp text centered
                        const stamp = clonedDoc.getElementById("passportWaxStamp");
                        if (stamp) {
                            stamp.style.transform = 'rotate(-12deg)';
                            stamp.style.paddingBottom = '3px';
                        }
                    }
                });

                cardElement.style.transform = prevTransform;

                // Crop cleanly only if wrapper margin isn't preferred? Actually 22px dark border frames it cleanly!
                const link = document.createElement('a');
                link.download = `NISKALA-KREMA26-PASSPORT-${ticketCode}.png`;
                link.href = canvas.toDataURL("image/png");
                link.click();
            } catch (err) {
                console.error("Passport PNG export error:", err);
                alert("Maaf, gagal mengunduh paspor. Silakan coba lagi.");
            } finally {
                if (btn && originalHtml) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }

        // ---------------------------------------------------------
