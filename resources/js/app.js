import './bootstrap';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import VanillaTilt from 'vanilla-tilt';
import { PageFlip } from 'page-flip';

gsap.registerPlugin(ScrollTrigger);
window.NiskalaPageFlip = PageFlip;
window.NiskalaGsap = gsap;

document.addEventListener('DOMContentLoaded', () => {
    // =========================================================================
    // 1. LENIS LUXURY SMOOTH INERTIAL SCROLLING + GSAP TICKER SYNC
    // =========================================================================
    const lenis = new Lenis({
        duration: 1.35,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 0.9,
        touchMultiplier: 1.5,
    });

    window.NiskalaLenis = lenis;

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = anchor.getAttribute('href');
            const hashIndex = href.indexOf('#');
            if (hashIndex !== -1) {
                const targetId = href.substring(hashIndex);
                if (targetId.length > 1) {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        lenis.scrollTo(targetEl, { offset: -20, duration: 1.6 });
                    }
                }
            }
        });
    });

    // =========================================================================
    // 2. CANDLELIGHT SPOTLIGHT FOLLOWER
    // =========================================================================
    const spotlight = document.getElementById('candleSpotlight');
    if (spotlight && window.matchMedia('(pointer: fine)').matches) {
        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let spotX = mouseX;
        let spotY = mouseY;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        }, { passive: true });

        gsap.ticker.add(() => {
            spotX += (mouseX - spotX) * 0.06;
            spotY += (mouseY - spotY) * 0.06;
            spotlight.style.transform = `translate3d(${spotX - 350}px, ${spotY - 350}px, 0)`;
        });
    }

    // =========================================================================
    // 3. QUIET CONSTELLATION CANVAS (BACKGROUND RASI BINTANG)
    // =========================================================================
    const canvas = document.getElementById('constellationCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let width = (canvas.width = window.innerWidth);
        let height = (canvas.height = window.innerHeight);

        const pointer = { x: -9999, y: -9999 };
        window.addEventListener('mousemove', (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
        }, { passive: true });

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        const starCount = window.innerWidth < 768 ? 18 : 38;
        const stars = Array.from({ length: starCount }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.12,
            vy: (Math.random() - 0.5) * 0.12,
            radius: Math.random() * 1.4 + 0.5,
            alpha: Math.random() * 0.4 + 0.15,
        }));

        const renderConstellation = () => {
            ctx.clearRect(0, 0, width, height);

            for (let i = 0; i < stars.length; i++) {
                const s = stars[i];
                s.x += s.vx;
                s.y += s.vy;

                if (s.x < 0) s.x = width;
                if (s.x > width) s.x = 0;
                if (s.y < 0) s.y = height;
                if (s.y > height) s.y = 0;

                ctx.beginPath();
                ctx.arc(s.x, s.y, s.radius, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(220, 201, 157, ${s.alpha})`;
                ctx.fill();

                for (let j = i + 1; j < stars.length; j++) {
                    const s2 = stars[j];
                    const dx = s.x - s2.x;
                    const dy = s.y - s2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 140) {
                        const cdx = s.x - pointer.x;
                        const cdy = s.y - pointer.y;
                        const cDist = Math.sqrt(cdx * cdx + cdy * cdy);
                        const cursorBoost = cDist < 240 ? (1 - cDist / 240) * 0.25 : 0;

                        const lineAlpha = (1 - dist / 140) * 0.07 + cursorBoost;
                        ctx.beginPath();
                        ctx.moveTo(s.x, s.y);
                        ctx.lineTo(s2.x, s2.y);
                        ctx.strokeStyle = `rgba(188, 129, 51, ${lineAlpha})`;
                        ctx.lineWidth = 0.7;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(renderConstellation);
        };

        renderConstellation();
    }

    // =========================================================================
    // 4. HERO "NISKALA COVER AWAKENING" — 7 TAROT CARDS FANNING SPREAD
    //    (Matches PDF Page 1 Cover: cards fan out over glowing orb on load & scroll)
    // =========================================================================
    const heroCards = document.querySelectorAll('.js-hero-tarot');
    if (heroCards.length === 7) {
        // Responsive Fanning Arc Calculation so cards NEVER clip on mobile phones
        const vw = window.innerWidth;
        const isMobile = vw < 640;
        const isTablet = vw >= 640 && vw < 1024;

        // Calculate safe horizontal reach based on actual screen width
        const maxSafeReach = isMobile ? Math.min(vw * 0.30, 112) : isTablet ? 185 : 245;
        const xRatio = maxSafeReach / 240;
        const angleMulti = isMobile ? 0.68 : isTablet ? 0.85 : 1;

        const targetAngles = [-38, -25, -12, 0, 12, 25, 38].map((a) => a * angleMulti);
        const targetX = [-240, -162, -82, 0, 82, 162, 240].map((x) => x * xRatio);
        const targetY = [42, 16, 4, -6, 4, 16, 42].map((y) => y * (isMobile ? 0.55 : 1));

        // Initial entrance: cards start stacked tightly and fan out gracefully
        gsap.set(heroCards, {
            rotation: 0,
            x: 0,
            y: isMobile ? 50 : 90,
            scale: 0.82,
            opacity: 0,
        });

        gsap.to(heroCards, {
            rotation: (i) => targetAngles[i],
            x: (i) => targetX[i],
            y: (i) => targetY[i],
            scale: 1,
            opacity: 1,
            duration: 1.7,
            stagger: {
                each: 0.07,
                from: 'center',
            },
            ease: 'expo.out',
            delay: 0.2,
        });

        // Scroll-Scrubbing: As user scrolls down, the 7 Tarot cards widen their arc early
        // so full spread is achieved while the cards are still centered in the viewport
        const heroStage = document.getElementById('heroCoverStage');
        if (heroStage) {
            const scrubTl = gsap.timeline({
                scrollTrigger: {
                    trigger: heroStage,
                    start: 'top top',
                    end: isMobile ? '+=320' : '+=460',
                    scrub: 1,
                },
            });

            scrubTl.to(
                heroCards,
                {
                    rotation: (i) => targetAngles[i] * (isMobile ? 1.35 : 1.55),
                    x: (i) => targetX[i] * (isMobile ? 1.28 : 1.52),
                    y: (i) => targetY[i] - (isMobile ? 40 : 75),
                    scale: isMobile ? 1.05 : 1.1,
                    ease: 'power1.out',
                },
                0
            );

            const orbEl = document.getElementById('heroCelestialOrb');
            if (orbEl) {
                scrubTl.to(
                    orbEl,
                    {
                        scale: isMobile ? 1.25 : 1.45,
                        y: isMobile ? -35 : -65,
                        opacity: 0.98,
                        ease: 'power1.out',
                    },
                    0
                );
            }

            const heroTitleCluster = document.getElementById('heroTitleCluster');
            if (heroTitleCluster) {
                scrubTl.to(
                    heroTitleCluster,
                    {
                        y: isMobile ? -55 : -100,
                        opacity: 0.15,
                        ease: 'power1.out',
                    },
                    0
                );
            }

            // Scroll Emergence for Mystic Hands of Destiny (Portal emergence from masked horizon seam)
            const handLeftWrap = document.getElementById('heroHandLeftWrap');
            const handRightWrap = document.getElementById('heroHandRightWrap');
            if (handLeftWrap && handRightWrap) {
                const submergeY = isMobile ? 70 : 280;
                gsap.set([handLeftWrap, handRightWrap], {
                    y: submergeY,
                    opacity: 0.9,
                });

                scrubTl.to(
                    [handLeftWrap, handRightWrap],
                    {
                        y: 0,
                        opacity: 1,
                        ease: 'power1.out',
                    },
                    0
                );
            }
        }

        // Continuous Idle Levitating & Sway for Mystic Hands
        // (Expressive 2D amplitude, wrist pivot, luxurious slow tempo)
        const handLeftInner = document.getElementById('heroHandLeftInner');
        const handRightInner = document.getElementById('heroHandRightInner');
        if (handLeftInner && handRightInner) {
            // Set pivot at the wrist base (near the bottom horizon)
            gsap.set([handLeftInner, handRightInner], {
                transformOrigin: '50% 95%',
            });

            // Left Hand: 2D Sway (Y float + X drift toward orb + graceful tilt)
            gsap.to(handLeftInner, {
                y: isMobile ? '-=15' : '-=26',
                x: isMobile ? '+=4' : '+=8',
                rotation: isMobile ? '-=1.6' : '-=2.8',
                duration: isMobile ? 3.8 : 4.4,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });

            // Right Hand: Asynchronous Polyrhythmic Float (slightly different period & offset)
            gsap.to(handRightInner, {
                y: isMobile ? '-=18' : '-=28',
                x: isMobile ? '-=4' : '-=8',
                rotation: isMobile ? '+=1.6' : '+=2.8',
                duration: isMobile ? 4.2 : 4.9,
                delay: 0.5,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });
        }

        // Continuous Subtle Floating / Levitation Wave for Tarot Cards
        // (Uses inner .hero-tarot-float element to avoid matrix conflict with ScrollTrigger)
        const tarotFloatWrappers = document.querySelectorAll('.js-hero-tarot-float');
        if (tarotFloatWrappers.length > 0) {
            tarotFloatWrappers.forEach((cardInner, idx) => {
                // Distance from center card (idx 3 is Card 4 The Star)
                const distFromCenter = Math.abs(idx - 3);
                const sideSign = idx < 3 ? -1 : (idx > 3 ? 1 : 0);

                // Tuned amplitude: clearly visible floating levitation while maintaining elegance
                const floatY = isMobile ? (6.5 + distFromCenter * 0.8) : (10.5 + distFromCenter * 1.2);
                const tiltAngle = sideSign * (isMobile ? 0.8 : 1.5);
                const animDuration = (isMobile ? 3.0 : 3.4) + (distFromCenter * 0.2);
                const phaseDelay = 0.25 + (distFromCenter * 0.15);

                gsap.to(cardInner, {
                    y: -floatY,
                    rotation: tiltAngle,
                    duration: animDuration,
                    delay: phaseDelay,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                });
            });
        }
    }

    // =========================================================================
    // 4B. BABAK I — THREE PILLARS PHILOSOPHY TAROT DECK SHUFFLE & FAN OUT
    //     (ARKANA XVII · THE STAR, ARKANA IX · THE HERMIT, ARKANA 0 · THE FOOL)
    // =========================================================================
    const philosophyAltar = document.getElementById('philosophyAltar');
    const philosophyDeck = document.getElementById('philosophyDeck');
    const philosophyCards = Array.from(document.querySelectorAll('#philosophyDeck .philosophy-card'));
    const philosophyCurve = document.getElementById('philosophyCurve');

    if (philosophyAltar && philosophyDeck && philosophyCards.length === 3) {
        const isMobile = window.innerWidth < 1024;

        // -------------------------------------------------------------
        // MOBILE & TABLET (< 1024px): TACTILE 1-DECK TAROT SHUFFLE & SWIPE
        // -------------------------------------------------------------
        let mobileActiveCardIdx = 0; // 0: Star (XVII), 1: Hermit (IX), 2: Fool (0)
        let isMobileShuffling = false;

        const updateMobileTarotLayout = (animDirection = 0, targetIdx = null) => {
            if (window.innerWidth >= 1024) return;

            const total = philosophyCards.length;
            if (targetIdx !== null) {
                mobileActiveCardIdx = (targetIdx + total) % total;
            } else if (animDirection !== 0) {
                mobileActiveCardIdx = (mobileActiveCardIdx + animDirection + total) % total;
            }

            const activeIdx = mobileActiveCardIdx;
            const nextIdx = (activeIdx + 1) % total;
            const prevIdx = (activeIdx + 2) % total;

            const cardActive = philosophyCards[activeIdx];
            const cardNext = philosophyCards[nextIdx];
            const cardPrev = philosophyCards[prevIdx];

            // Update Roman Numeral Pills
            const pills = document.querySelectorAll('#mobileTarotPills .mobile-tarot-pill');
            pills.forEach((p, pIdx) => {
                if (pIdx === activeIdx) {
                    p.classList.add('active');
                } else {
                    p.classList.remove('active');
                }
            });

            if (animDirection !== 0 && !isMobileShuffling) {
                isMobileShuffling = true;
                const outX = animDirection > 0 ? 90 : -90;
                const outRot = animDirection > 0 ? 10 : -10;

                // Animate outgoing card
                gsap.to(cardActive, {
                    x: 0,
                    y: 0,
                    rotation: 0,
                    scale: 1,
                    zIndex: 30,
                    opacity: 1,
                    duration: 0.45,
                    ease: 'expo.out',
                    force3D: true,
                    onComplete: () => {
                        isMobileShuffling = false;
                    }
                });

                gsap.to(cardNext, {
                    x: 8,
                    y: 14,
                    rotation: 4,
                    scale: 0.94,
                    zIndex: 20,
                    opacity: 0.82,
                    duration: 0.45,
                    ease: 'expo.out',
                    force3D: true
                });

                gsap.to(cardPrev, {
                    x: -8,
                    y: 24,
                    rotation: -4,
                    scale: 0.88,
                    zIndex: 10,
                    opacity: 0.65,
                    duration: 0.45,
                    ease: 'expo.out',
                    force3D: true
                });
            } else {
                // Static initialization
                gsap.set(cardActive, { x: 0, y: 0, rotation: 0, scale: 1, zIndex: 30, opacity: 1, force3D: true });
                gsap.set(cardNext, { x: 8, y: 14, rotation: 4, scale: 0.94, zIndex: 20, opacity: 0.82, force3D: true });
                gsap.set(cardPrev, { x: -8, y: 24, rotation: -4, scale: 0.88, zIndex: 10, opacity: 0.65, force3D: true });
            }
        };

        const shuffleMobileTarot = (delta = 1) => {
            if (window.innerWidth >= 1024) return;
            updateMobileTarotLayout(delta);
        };

        const jumpToMobileTarot = (idx) => {
            if (window.innerWidth >= 1024) return;
            if (idx === mobileActiveCardIdx) return;
            const delta = idx > mobileActiveCardIdx ? 1 : -1;
            updateMobileTarotLayout(delta, idx);
        };

        window.shuffleMobileTarot = shuffleMobileTarot;
        window.jumpToMobileTarot = jumpToMobileTarot;

        if (isMobile) {
            updateMobileTarotLayout(0);

            // Touch swipe gestures on mobile deck
            let touchStartX = 0;
            let touchStartY = 0;
            let touchMoved = false;

            philosophyDeck.addEventListener('touchstart', (e) => {
                if (window.innerWidth >= 1024 || !e.touches || e.touches.length === 0) return;
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                touchMoved = false;
            }, { passive: true });

            philosophyDeck.addEventListener('touchmove', (e) => {
                if (window.innerWidth >= 1024 || !e.touches || e.touches.length === 0) return;
                const dx = e.touches[0].clientX - touchStartX;
                const dy = e.touches[0].clientY - touchStartY;
                if (Math.abs(dx) > 10 || Math.abs(dy) > 10) {
                    touchMoved = true;
                }
            }, { passive: true });

            philosophyDeck.addEventListener('touchend', (e) => {
                if (window.innerWidth >= 1024 || !e.changedTouches || e.changedTouches.length === 0) return;
                const endX = e.changedTouches[0].clientX;
                const endY = e.changedTouches[0].clientY;
                const diffX = endX - touchStartX;
                const diffY = endY - touchStartY;

                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 36) {
                    if (diffX < 0) {
                        shuffleMobileTarot(1); // Swipe left -> next card
                    } else {
                        shuffleMobileTarot(-1); // Swipe right -> prev card
                    }
                }
            }, { passive: true });

            // Tap on card to advance
            philosophyDeck.addEventListener('click', (e) => {
                if (window.innerWidth >= 1024) return;
                if (touchMoved) return;
                if (e.target.closest('button, a')) return;
                shuffleMobileTarot(1);
            });
        } else {
            // Desktop: Native GPU Sticky Camera Track with Zero-Snap Scrub
            const scrollTrack = document.getElementById('philosophyScrollTrack');
            const cardStar = philosophyCards[0];   // Arkana XVII (Left)
            const cardHermit = philosophyCards[1]; // Arkana IX (Center Crown)
            const cardFool = philosophyCards[2];   // Arkana 0 (Right)

            let deltaLeft = 0;
            let deltaRight = 0;

            const calcPhilosophyDeltas = () => {
                const centerLeft = cardHermit.offsetLeft;
                deltaLeft = centerLeft - cardStar.offsetLeft;   // Positive: moves Star right to center
                deltaRight = centerLeft - cardFool.offsetLeft;  // Negative: moves Fool left to center
            };

            calcPhilosophyDeltas();

            // Native Sticky Timeline: Camera is held rock-solid by CSS sticky (GPU Compositor),
            // NO pin: true, NO pin-spacer, NO layout snapping!
            const altarTl = gsap.timeline({
                scrollTrigger: {
                    trigger: scrollTrack || philosophyAltar,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.35,            // Instant, tactile 1:1 bidirectional response (scroll forward/backward)
                    invalidateOnRefresh: true,
                    onRefresh: calcPhilosophyDeltas,
                },
            });

            // Initial Stacked Tarot Deck state at center (Scrub Progress 0):
            // Hermit in front crown (zIndex 30), Star & Fool tucked behind with subtle tilt
            gsap.set(cardHermit, { x: 0, y: 0, rotation: 0, scale: 0.95, zIndex: 30 });
            gsap.set(cardStar, { x: deltaLeft, y: 8, rotation: -6, scale: 0.91, zIndex: 10 });
            gsap.set(cardFool, { x: deltaRight, y: 8, rotation: 6, scale: 0.91, zIndex: 10 });

            if (philosophyCurve) {
                gsap.set(philosophyCurve, { opacity: 0, scaleX: 0.35, transformOrigin: 'center center' });
            }

            // Phase 1 (0 to 0.20): Quick crisp snap riffle (immediate tactile cut)
            altarTl.to(
                cardStar,
                {
                    x: () => deltaLeft - 45,
                    y: 4,
                    rotation: -12,
                    scale: 0.93,
                    duration: 0.20,
                    ease: 'power1.out',
                },
                0
            );

            altarTl.to(
                cardFool,
                {
                    x: () => deltaRight + 45,
                    y: 4,
                    rotation: 12,
                    scale: 0.93,
                    duration: 0.20,
                    ease: 'power1.out',
                },
                0
            );

            altarTl.to(
                cardHermit,
                {
                    y: -10,
                    scale: 0.97,
                    duration: 0.20,
                    ease: 'power1.out',
                },
                0
            );

            // Phase 2 (0.20 to 0.85): Swift direct fan-out straight to the 3 Pillars
            altarTl.to(
                cardStar,
                {
                    x: 0,
                    y: 24, // Sits naturally as Pillar I
                    rotation: 0,
                    scale: 1,
                    duration: 0.65,
                    ease: 'power2.out',
                },
                0.20
            );

            altarTl.to(
                cardFool,
                {
                    x: 0,
                    y: 24, // Sits naturally as Pillar III
                    rotation: 0,
                    scale: 1,
                    duration: 0.65,
                    ease: 'power2.out',
                },
                0.20
            );

            altarTl.to(
                cardHermit,
                {
                    x: 0,
                    y: -16, // Elevated Center Crown as Pillar II
                    rotation: 0,
                    scale: 1,
                    duration: 0.65,
                    ease: 'power2.out',
                },
                0.20
            );

            // Golden Constellation Arc illuminates and expands as pillars form
            if (philosophyCurve) {
                altarTl.to(
                    philosophyCurve,
                    {
                        opacity: 0.75,
                        scaleX: 1,
                        duration: 0.50,
                        ease: 'power2.out',
                    },
                    0.35
                );
            }
        }
    }

    // =========================================================================
    // 5. PARALLAX FLOATING ELEMENTS & CONTEMPLATIVE REVEALS
    // =========================================================================
    document.querySelectorAll('[data-parallax-speed]').forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax-speed') || '-40');
        gsap.to(el, {
            y: speed,
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1.2,
            },
        });
    });

    document.querySelectorAll('.js-niskala-reveal').forEach((el) => {
        gsap.fromTo(
            el,
            { y: 40, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 1.25,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    toggleActions: 'play none none none',
                },
            }
        );
    });

    // =========================================================================
    // 6. SELF-DRAWING SVG CONSTELLATION PATH (JADWAL PENAYANGAN)
    // =========================================================================
    const constellationPath = document.getElementById('constellationSvgPath');
    if (constellationPath) {
        const pathLength = constellationPath.getTotalLength ? constellationPath.getTotalLength() : 1400;
        gsap.set(constellationPath, {
            strokeDasharray: pathLength,
            strokeDashoffset: pathLength,
        });

        gsap.to(constellationPath, {
            strokeDashoffset: 0,
            ease: 'none',
            scrollTrigger: {
                trigger: '#jadwal',
                start: 'top 75%',
                end: 'bottom 65%',
                scrub: 1.2,
            },
        });
    }

    // =========================================================================
    // 7. VANILLA-TILT 3D TAROT & ARTIFACT PASS PHYSICS
    // =========================================================================
    const tiltCards = document.querySelectorAll('.js-tilt-card');
    if (tiltCards.length > 0 && window.matchMedia('(pointer: fine)').matches) {
        VanillaTilt.init(Array.from(tiltCards), {
            max: 6,
            speed: 1000,
            glare: true,
            'max-glare': 0.14,
            scale: 1.015,
            perspective: 1100,
        });
    }

    // =========================================================================
    // 8. SCROLLSPY FOR BOTTOM COMPASS NAV DOCK
    // =========================================================================
    const navItems = document.querySelectorAll('.nav-compass-item');
    if (navItems.length > 0) {
        const sections = [
            'heroCoverStage',
            'tentang',
            'katalog',
            'artikel',
            'jadwal',
            'daftar-pass'
        ];

        sections.forEach((secId) => {
            const sectionEl = document.getElementById(secId);
            if (sectionEl) {
                ScrollTrigger.create({
                    trigger: sectionEl,
                    start: 'top 45%',
                    end: 'bottom 45%',
                    onToggle: (self) => {
                        if (self.isActive) {
                            navItems.forEach((item) => {
                                if (item.getAttribute('data-nav-target') === secId) {
                                    item.classList.add('is-active');
                                } else {
                                    item.classList.remove('is-active');
                                }
                            });
                        }
                    },
                });
            }
        });
    }

    // =========================================================================
    // 9. THE ASTROLABE KEYHOLE & ANTIQUE BRASS CARTOUCHE (BABAK V)
    // =========================================================================
    const astrolabeSanctum = document.getElementById('astrolabeKeyholeSanctum');
    const cartoucheBtn = document.getElementById('btnAstrolabeCartouche');
    const statusText = document.getElementById('astrolabeStatusText');
    const statusDot = document.getElementById('astrolabeStatusDot');
    const statusBadge = document.getElementById('astrolabeStatusBadge');

    if (astrolabeSanctum && cartoucheBtn) {
        let isUnlocking = false;

        const alignMechanism = () => {
            if (isUnlocking) return;
            astrolabeSanctum.classList.add('is-aligned');
            if (statusText) {
                statusText.textContent = 'POROS SEJAJAR · GERBANG PRASASTI TERBUKA';
                statusText.classList.add('text-[#FFF8E7]');
            }
            if (statusDot) {
                statusDot.classList.remove('bg-[#BC8133]');
                statusDot.classList.add('bg-[#FFE082]', 'shadow-[0_0_10px_#FFE082]');
            }
            if (statusBadge) {
                statusBadge.classList.add('border-[#F5B041]');
            }
        };

        const unalignMechanism = () => {
            if (isUnlocking) return;
            astrolabeSanctum.classList.remove('is-aligned');
            if (statusText) {
                statusText.textContent = 'GEMBOK LANGIT · MENUNGGU KESEJAJARAN POROS';
                statusText.classList.remove('text-[#FFF8E7]');
            }
            if (statusDot) {
                statusDot.classList.add('bg-[#BC8133]');
                statusDot.classList.remove('bg-[#FFE082]', 'shadow-[0_0_10px_#FFE082]');
            }
            if (statusBadge) {
                statusBadge.classList.remove('border-[#F5B041]');
            }
        };

        cartoucheBtn.addEventListener('mouseenter', alignMechanism);
        cartoucheBtn.addEventListener('focus', alignMechanism);
        cartoucheBtn.addEventListener('mouseleave', unalignMechanism);
        cartoucheBtn.addEventListener('blur', unalignMechanism);

        cartoucheBtn.addEventListener('click', (e) => {
            const targetHref = cartoucheBtn.getAttribute('href');
            if (!targetHref || isUnlocking) return;

            e.preventDefault();
            isUnlocking = true;
            astrolabeSanctum.classList.add('is-aligned', 'is-unlocking');

            if (statusText) {
                statusText.textContent = 'MEMUTAR KUNCI HOROLOGIUM · MEMBUKA BILIK...';
            }

            setTimeout(() => {
                window.location.href = targetHref;
            }, 480);
        });
    }
});
