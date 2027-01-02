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
        // 5. DOWNLOAD PASS AS HIGH-RES PNG
        // ---------------------------------------------------------
        function downloadPassAsPNG() {
            const cardElement = document.getElementById("idCardPass");
            const ticketCode = document.getElementById("previewTicketCode").innerText.trim();

            html2canvas(cardElement, {
                scale: 3,
                backgroundColor: "#0E182E",
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = `NISKALA-KREMA26-PASSPORT-${ticketCode}.png`;
                link.href = canvas.toDataURL("image/png");
                link.click();
            });
        }

        // ---------------------------------------------------------
