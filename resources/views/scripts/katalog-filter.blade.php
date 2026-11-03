// 2. CATEGORY FILTER (WITH DISC SLEEVE RE-DEAL TRANSITION)
        // ---------------------------------------------------------
        function filterCategory(slug, btnElement) {
            const buttons = document.querySelectorAll('#categoryFilter .niskala-filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            const items = Array.from(document.querySelectorAll('#filmGrid .film-item'));
            const gsap = window.NiskalaGsap;

            if (gsap && items.length > 0) {
                gsap.to(items, {
                    scale: 0.94,
                    opacity: 0,
                    y: 16,
                    duration: 0.22,
                    ease: 'power2.in',
                    onComplete: () => {
                        const matchingItems = [];
                        items.forEach(item => {
                            if (slug === 'all' || item.getAttribute('data-category') === slug) {
                                item.style.display = '';
                                matchingItems.push(item);
                            } else {
                                item.style.display = 'none';
                            }
                        });

                        gsap.fromTo(matchingItems,
                            { scale: 0.88, opacity: 0, y: 28 },
                            {
                                scale: 1,
                                opacity: 1,
                                y: 0,
                                duration: 0.48,
                                stagger: 0.05,
                                ease: 'back.out(1.35)',
                                clearProps: 'scale,y,opacity'
                            }
                        );
                    }
                });
            } else {
                items.forEach(item => {
                    if (slug === 'all' || item.getAttribute('data-category') === slug) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
        }

        // ---------------------------------------------------------
