(function () {
    'use strict';

    /* ============================================================
       1. HEADER SCROLL & OFF-CANVAS SIDE PANEL
    ============================================================ */
    var header = document.getElementById('main-header');
    var burgerBtn = document.getElementById('burger-btn');
    var sidepanel = document.getElementById('sidepanel');
    var backdrop = document.getElementById('sidepanel-backdrop');
    var burgerLines = document.querySelectorAll('.burger-line');
    var navUnderlines = document.querySelectorAll('.nav-underline');
    var brandLogo = document.getElementById('brand-logo');
    var panelItems = document.querySelectorAll('.panel-item');

    var panelOpen = false;
    var scrollThreshold = 40;

    function updateHeaderOnScroll() {
        if (!header) return;
        var scrolled = window.scrollY > scrollThreshold;

        if (scrolled) {
            header.classList.remove('bg-transparent', 'text-white', 'py-5');
            header.classList.add('bg-white/95', 'backdrop-blur-md', 'text-black', 'shadow-md', 'py-3.5');
            navUnderlines.forEach(function (el) {
                el.classList.remove('bg-white');
                el.classList.add('bg-black');
            });
        } else {
            header.classList.add('bg-transparent', 'text-white', 'py-5');
            header.classList.remove('bg-white/95', 'backdrop-blur-md', 'text-black', 'shadow-md', 'py-3.5');
            navUnderlines.forEach(function (el) {
                el.classList.add('bg-white');
                el.classList.remove('bg-black');
            });
        }

        if (brandLogo) {
            if (scrolled || panelOpen) {
                brandLogo.classList.remove('brightness-0', 'invert');
            } else {
                brandLogo.classList.add('brightness-0', 'invert');
            }
        }

        var darkLines = scrolled || panelOpen;
        burgerLines.forEach(function (line) {
            if (darkLines) {
                line.classList.remove('bg-white');
                line.classList.add('bg-black');
            } else {
                line.classList.add('bg-white');
                line.classList.remove('bg-black');
            }
        });
    }

    function toggleSidepanel() {
        if (!sidepanel || !burgerBtn || !backdrop) return;
        var isRtl = document.documentElement.dir === 'rtl';
        panelOpen = !panelOpen;

        burgerBtn.setAttribute('aria-expanded', String(panelOpen));
        burgerBtn.setAttribute(
            'aria-label',
            panelOpen
                ? (isRtl ? 'إغلاق القائمة الجانبية' : 'Close Side Panel')
                : (isRtl ? 'فتح القائمة الجانبية' : 'Toggle Side Panel')
        );
        sidepanel.setAttribute('aria-hidden', String(!panelOpen));

        if (panelOpen) {
            sidepanel.classList.remove('translate-x-full', '-translate-x-full');
            sidepanel.classList.add('translate-x-0');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            document.body.classList.add('overflow-hidden');
            if (burgerLines[0]) burgerLines[0].classList.add('translate-y-[6px]', 'rotate-45');
            if (burgerLines[1]) burgerLines[1].classList.add('-translate-y-[6px]', '-rotate-45');
            panelItems.forEach(function (item) {
                item.classList.remove('opacity-0', 'translate-x-6', '-translate-x-6', 'translate-y-4');
                item.classList.add('opacity-100', 'translate-x-0', 'translate-y-0');
            });
        } else {
            sidepanel.classList.add(isRtl ? '-translate-x-full' : 'translate-x-full');
            sidepanel.classList.remove('translate-x-0');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            document.body.classList.remove('overflow-hidden');
            if (burgerLines[0]) burgerLines[0].classList.remove('translate-y-[6px]', 'rotate-45');
            if (burgerLines[1]) burgerLines[1].classList.remove('-translate-y-[6px]', '-rotate-45');
            panelItems.forEach(function (item) {
                item.classList.add('opacity-0');
                item.classList.remove('opacity-100', 'translate-x-0', 'translate-y-0');
                if (item.closest('#desktop-custom-section')) {
                    item.classList.add('translate-y-4');
                } else {
                    item.classList.add(isRtl ? '-translate-x-6' : 'translate-x-6');
                }
            });
        }

        updateHeaderOnScroll();
    }

    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
    if (burgerBtn) burgerBtn.addEventListener('click', toggleSidepanel);
    if (backdrop) backdrop.addEventListener('click', toggleSidepanel);
    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && panelOpen) toggleSidepanel();
    });
    if (sidepanel) {
        sidepanel.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (panelOpen) toggleSidepanel();
            });
        });
    }
    updateHeaderOnScroll();

    /* ============================================================
       2. ABOUT SECTION ANIMATED SVG PATTERN
    ============================================================ */
    var aboutSection = document.getElementById('about');
    if (aboutSection) {
        var cols = aboutSection.querySelectorAll('.pattern-col');
        var colStates = [];
        cols.forEach(function (el, idx) {
            var tf = el.getAttribute('transform') || '';
            var match = /matrix\([^,]+,[^,]+,[^,]+,[^,]+,[^,]+,\s*([^)]+)\)/.exec(tf);
            var initY = match ? parseFloat(match[1]) : 0;
            el.style.opacity = '0.58';
            colStates.push({
                el: el,
                initialY: initY,
                currentY: initY,
                currentOpacity: 0.58,
                normX: cols.length > 1 ? idx / (cols.length - 1) : 0.5
            });
        });

        var baseOpacity = 0.58;
        var rafId = null;
        var isHovering = false;
        var phase = 0;
        var targetX = 0.5;
        var smoothX = 0.5;
        var hoverWeight = 0;

        function animatePattern() {
            hoverWeight += ((isHovering ? 1 : 0) - hoverWeight) * 0.05;
            smoothX += (targetX - smoothX) * 0.06;
            phase += 0.012;

            var sigma = 0.14;
            var keepGoing = hoverWeight > 0.002;

            colStates.forEach(function (item) {
                var dist = Math.abs(item.normX - smoothX);
                var influence = Math.exp(-(dist * dist) / (2 * sigma * sigma));
                var targetOpacity = baseOpacity + influence * hoverWeight * 0.42;
                item.currentOpacity += (targetOpacity - item.currentOpacity) * 0.08;
                item.el.style.opacity = item.currentOpacity.toFixed(3);

                var waveY = Math.sin(phase + item.normX * 10) * 12 * influence;
                var liftY = -6 * influence * Math.cos(phase * 0.8);
                var targetY = item.initialY + (waveY + liftY) * hoverWeight;
                item.currentY += (targetY - item.currentY) * 0.07;

                if (Math.abs(item.currentY - item.initialY) > 0.02 || Math.abs(item.currentOpacity - baseOpacity) > 0.01) {
                    keepGoing = true;
                }

                item.el.setAttribute('transform', 'matrix(1,0,0,1,0,' + item.currentY.toFixed(2) + ')');
            });

            if (keepGoing || isHovering) {
                rafId = requestAnimationFrame(animatePattern);
            } else {
                colStates.forEach(function (item) {
                    item.currentY = item.initialY;
                    item.currentOpacity = baseOpacity;
                    item.el.style.opacity = '0.58';
                    item.el.setAttribute('transform', 'matrix(1,0,0,1,0,' + item.initialY.toFixed(2) + ')');
                });
                rafId = null;
            }
        }

        function triggerPatternRaf() {
            if (!rafId) rafId = requestAnimationFrame(animatePattern);
        }

        aboutSection.addEventListener('mouseenter', function (e) {
            isHovering = true;
            var rect = aboutSection.getBoundingClientRect();
            if (rect.width > 0) {
                var norm = Math.min(Math.max((e.clientX - rect.left) / rect.width, 0), 1);
                targetX = document.documentElement.dir === 'rtl' ? 1 - norm : norm;
                smoothX = targetX;
            }
            triggerPatternRaf();
        });

        aboutSection.addEventListener('mousemove', function (e) {
            var rect = aboutSection.getBoundingClientRect();
            if (rect.width > 0) {
                var norm = Math.min(Math.max((e.clientX - rect.left) / rect.width, 0), 1);
                targetX = document.documentElement.dir === 'rtl' ? 1 - norm : norm;
            }
            triggerPatternRaf();
        });

        aboutSection.addEventListener('mouseleave', function () {
            isHovering = false;
            triggerPatternRaf();
        });
    }

    /* ============================================================
       3. MISSION, VISION & VALUES TABS
    ============================================================ */
    var tabBtns = document.querySelectorAll('.tab-btn');
    var tabPanels = document.querySelectorAll('.tab-panel');
    if (tabBtns.length > 0 && tabPanels.length > 0) {
        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-target');
                tabBtns.forEach(function (b) {
                    var active = b === btn;
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                    if (active) {
                        b.classList.remove('bg-[#9E9E9E]', 'hover:bg-[#8f8f8f]', 'text-white/90');
                        b.classList.add('bg-primary', 'bg-[#BD9D54]', 'text-white');
                    } else {
                        b.classList.remove('bg-primary', 'bg-[#BD9D54]', 'text-white');
                        b.classList.add('bg-[#9E9E9E]', 'hover:bg-[#8f8f8f]', 'text-white/90');
                    }
                });

                tabPanels.forEach(function (panel) {
                    if (panel.id === targetId) {
                        panel.classList.remove('hidden');
                        panel.classList.add('opacity-0', 'translate-y-2');
                        requestAnimationFrame(function () {
                            panel.classList.remove('opacity-0', 'translate-y-2');
                            panel.classList.add('opacity-100', 'translate-y-0', 'transition-all', 'duration-300');
                        });
                    } else {
                        panel.classList.add('hidden');
                        panel.classList.remove('opacity-100', 'translate-y-0', 'transition-all', 'duration-300');
                    }
                });
            });
        });
    }

    /* ============================================================
       4. ANIMATED STATISTIC COUNTERS
    ============================================================ */
    var statsIntro = document.getElementById('stats-intro');
    var statNumbers = document.querySelectorAll('.stat-number');
    if (statsIntro && statNumbers.length > 0) {
        var counted = false;

        function runStatsCountUp() {
            if (counted) return;
            counted = true;
            var startTime = performance.now();

            function step(now) {
                var elapsed = now - startTime;
                var progress = Math.min(elapsed / 2200, 1);
                var ease = 1 - Math.pow(1 - progress, 4);

                statNumbers.forEach(function (el) {
                    var target = parseFloat(el.getAttribute('data-target')) || 0;
                    var pad = el.getAttribute('data-pad');
                    var current = Math.round(target * ease);
                    el.textContent = pad ? String(current).padStart(parseInt(pad, 10), '0') : current.toLocaleString();
                });

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    statNumbers.forEach(function (el) {
                        var target = el.getAttribute('data-target');
                        var pad = el.getAttribute('data-pad');
                        el.textContent = pad
                            ? String(target).padStart(parseInt(pad, 10), '0')
                            : (parseFloat(target) || 0).toLocaleString();
                    });
                }
            }

            requestAnimationFrame(step);
        }

        var statsObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    runStatsCountUp();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.25, rootMargin: '0px 0px -40px 0px' });
        statsObserver.observe(statsIntro);
    }

    /* ============================================================
       5. CAROUSEL SLIDER (SERVICES & GOALS)
    ============================================================ */
    function initCarousel(opts) {
        var track = document.getElementById(opts.trackId);
        var prevBtn = document.getElementById(opts.prevId);
        var nextBtn = document.getElementById(opts.nextId);
        if (!track || !prevBtn || !nextBtn) return;

        var totalCards = track.querySelectorAll(opts.cardSelector).length;
        var currentIndex = 0;
        var timer = null;
        var dragging = false;
        var startX = 0;
        var deltaX = 0;
        var trackWidth = 0;
        var moved = false;

        function visibleCount() {
            return window.innerWidth >= 1024 ? (opts.desktopCards || 4) : (window.innerWidth >= 640 ? (opts.tabletCards || 2) : (opts.mobileCards || 1));
        }

        function maxIndex() {
            return Math.max(0, totalCards - visibleCount());
        }

        function updatePosition(animate) {
            if (animate === undefined) animate = true;
            var vis = visibleCount();
            var max = maxIndex();
            if (currentIndex > max) currentIndex = max;
            if (currentIndex < 0) currentIndex = 0;

            track.style.transition = animate ? 'transform 500ms cubic-bezier(0.25, 1, 0.5, 1)' : 'none';
            var pct = 100 / vis;
            var isRtl = document.documentElement.dir === 'rtl';
            track.style.transform = 'translateX(' + (isRtl ? '' : '-') + (currentIndex * pct) + '%)';
            prevBtn.disabled = currentIndex === 0;
            nextBtn.disabled = currentIndex >= max;
        }

        function goNext() {
            var max = maxIndex();
            currentIndex = currentIndex >= max ? 0 : currentIndex + 1;
            updatePosition(true);
        }

        function goPrev() {
            currentIndex = currentIndex > 0 ? currentIndex - 1 : maxIndex();
            updatePosition(true);
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startAutoplay() {
            stopAutoplay();
            timer = setInterval(goNext, opts.autoplayInterval || 3500);
        }

        startAutoplay();
        track.parentElement.addEventListener('mouseenter', stopAutoplay);
        track.parentElement.addEventListener('mouseleave', function () {
            if (!dragging) startAutoplay();
        });
        prevBtn.addEventListener('mouseenter', stopAutoplay);
        prevBtn.addEventListener('mouseleave', startAutoplay);
        nextBtn.addEventListener('mouseenter', stopAutoplay);
        nextBtn.addEventListener('mouseleave', startAutoplay);
        prevBtn.addEventListener('click', function () {
            stopAutoplay();
            goPrev();
            startAutoplay();
        });
        nextBtn.addEventListener('click', function () {
            stopAutoplay();
            goNext();
            startAutoplay();
        });

        function onDragStart(clientX) {
            stopAutoplay();
            dragging = true;
            moved = false;
            startX = clientX;
            deltaX = 0;
            trackWidth = track.offsetWidth;
            track.style.transition = 'none';
            track.classList.add('cursor-grabbing');
            track.classList.remove('cursor-grab');
        }

        function onDragMove(clientX) {
            if (!dragging) return;
            deltaX = clientX - startX;
            if (Math.abs(deltaX) > 5) moved = true;
            var vis = visibleCount();
            var baseOffset = (document.documentElement.dir === 'rtl' ? 1 : -1) * (100 / vis * currentIndex);
            var dragOffset = deltaX / (trackWidth || 1) * 100;
            track.style.transform = 'translateX(' + (baseOffset + dragOffset) + '%)';
        }

        function onDragEnd() {
            if (!dragging) return;
            dragging = false;
            track.classList.remove('cursor-grabbing');
            track.classList.add('cursor-grab');
            var max = maxIndex();
            if (document.documentElement.dir === 'rtl') {
                if (deltaX > 50 && currentIndex < max) currentIndex++;
                else if (deltaX < -50 && currentIndex > 0) currentIndex--;
            } else {
                if (deltaX < -50 && currentIndex < max) currentIndex++;
                else if (deltaX > 50 && currentIndex > 0) currentIndex--;
            }
            updatePosition(true);
            startAutoplay();
        }

        track.addEventListener('mousedown', function (e) {
            e.preventDefault();
            onDragStart(e.clientX);
        });
        window.addEventListener('mousemove', function (e) {
            if (dragging) onDragMove(e.clientX);
        });
        window.addEventListener('mouseup', function () {
            if (dragging) onDragEnd();
        });
        track.addEventListener('click', function (e) {
            if (moved) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
        track.querySelectorAll('img').forEach(function (img) {
            img.setAttribute('draggable', 'false');
        });
        track.addEventListener('touchstart', function (e) {
            onDragStart(e.touches[0].clientX);
        }, { passive: true });
        track.addEventListener('touchmove', function (e) {
            if (dragging) onDragMove(e.touches[0].clientX);
        }, { passive: true });
        track.addEventListener('touchend', onDragEnd);
        track.addEventListener('touchcancel', onDragEnd);
        window.addEventListener('resize', function () {
            updatePosition(false);
        }, { passive: true });
        updatePosition(false);
    }

    initCarousel({
        trackId: 'services-track',
        prevId: 'services-prev',
        nextId: 'services-next',
        cardSelector: '.service-card',
        desktopCards: 4,
        tabletCards: 2,
        mobileCards: 1,
        autoplayInterval: 3500
    });

    initCarousel({
        trackId: 'goals-track',
        prevId: 'goals-prev',
        nextId: 'goals-next',
        cardSelector: '.goal-card',
        desktopCards: 3,
        tabletCards: 2,
        mobileCards: 1,
        autoplayInterval: 5000
    });

    /* ============================================================
       6. STRATEGIC VISION PARALLAX & TAB SWITCHING
    ============================================================ */
    var visionContainer = document.getElementById('vision-parallax-container');
    var visionBtns = document.querySelectorAll('.vision-tab-btn');
    var visionPanels = document.querySelectorAll('.vision-tab-panel');
    var visionLayers = document.querySelectorAll('.vision-bg-layer');

    if (visionContainer) {
        var activePhase = 0;
        var parallaxY = 0;

        visionLayers.forEach(function (layer, idx) {
            layer.style.transition = 'transform 900ms cubic-bezier(0.25, 1, 0.5, 1), clip-path 900ms cubic-bezier(0.25, 1, 0.5, 1)';
            if (idx === 0) {
                layer.style.clipPath = 'inset(0 0 0 0)';
                layer.style.zIndex = '10';
            } else {
                layer.style.clipPath = 'inset(0 0 100% 0)';
                layer.style.zIndex = '0';
            }
        });

        function applyParallax() {
            visionLayers.forEach(function (layer, idx) {
                var offset = parallaxY;
                if (idx !== activePhase) {
                    offset += idx > activePhase ? 40 : -40;
                }
                layer.style.transform = 'translate3d(0, ' + offset + 'px, 0)';
            });
        }

        visionBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var nextPhase = parseInt(btn.getAttribute('data-phase'), 10) - 1;
                if (nextPhase === activePhase) return;
                var prevPhase = activePhase;
                activePhase = nextPhase;

                visionBtns.forEach(function (b) {
                    var selected = b === btn;
                    b.setAttribute('aria-selected', selected ? 'true' : 'false');
                    if (selected) {
                        b.classList.remove('bg-[#0B1528]', 'text-white/70');
                        b.classList.add('bg-primary', 'text-white');
                    } else {
                        b.classList.remove('bg-primary', 'text-white');
                        b.classList.add('bg-[#0B1528]', 'text-white/70');
                    }
                });

                visionPanels.forEach(function (panel, idx) {
                    if (idx === activePhase) {
                        panel.classList.remove('hidden');
                        panel.classList.add('flex');
                    } else {
                        panel.classList.remove('flex');
                        panel.classList.add('hidden');
                    }
                });

                var forward = activePhase > prevPhase;
                visionLayers.forEach(function (layer, idx) {
                    if (idx === activePhase) {
                        layer.style.zIndex = '10';
                        layer.style.transition = 'none';
                        layer.style.clipPath = forward ? 'inset(100% 0 0 0)' : 'inset(0 0 100% 0)';
                        layer.style.transform = 'translate3d(0, ' + (parallaxY + (forward ? 60 : -60)) + 'px, 0) scale(1.04)';
                        requestAnimationFrame(function () {
                            requestAnimationFrame(function () {
                                layer.style.transition = 'clip-path 950ms cubic-bezier(0.22, 1, 0.36, 1), transform 1100ms cubic-bezier(0.22, 1, 0.36, 1)';
                                layer.style.clipPath = 'inset(0 0 0 0)';
                                layer.style.transform = 'translate3d(0, ' + parallaxY + 'px, 0) scale(1)';
                            });
                        });
                    } else if (idx === prevPhase) {
                        layer.style.zIndex = '5';
                        layer.style.transition = 'clip-path 950ms cubic-bezier(0.22, 1, 0.36, 1), transform 1100ms cubic-bezier(0.22, 1, 0.36, 1)';
                        layer.style.transform = 'translate3d(0, ' + (parallaxY + (forward ? -40 : 40)) + 'px, 0) scale(0.97)';
                    } else {
                        layer.style.zIndex = '0';
                        layer.style.clipPath = 'inset(100% 0 0 0)';
                    }
                });
            });
        });

        var parallaxTicking = false;
        function updateParallax() {
            var rect = visionContainer.getBoundingClientRect();
            var vh = window.innerHeight;
            if (rect.top <= vh && rect.bottom >= 0) {
                parallaxY = (rect.top + rect.height / 2 - vh / 2) * 0.18;
                applyParallax();
            }
            parallaxTicking = false;
        }

        window.addEventListener('scroll', function () {
            if (!parallaxTicking) {
                window.requestAnimationFrame(updateParallax);
                parallaxTicking = true;
            }
        }, { passive: true });
        updateParallax();
    }

    /* ============================================================
       7. FAQ ACCORDION
    ============================================================ */
    var faqItems = document.querySelectorAll('.faq-item');
    if (faqItems.length > 0) {
        faqItems.forEach(function (item) {
            var btn = item.querySelector('.faq-btn');
            var content = item.querySelector('.faq-content');
            var icon = item.querySelector('.faq-icon');
            if (!btn || !content || !icon) return;

            btn.addEventListener('click', function () {
                var expanded = btn.getAttribute('aria-expanded') === 'true';

                faqItems.forEach(function (other) {
                    if (other !== item) {
                        var ob = other.querySelector('.faq-btn');
                        var oc = other.querySelector('.faq-content');
                        var oi = other.querySelector('.faq-icon');
                        if (ob && oc && oi) {
                            ob.setAttribute('aria-expanded', 'false');
                            oc.style.maxHeight = '0px';
                            oi.classList.remove('rotate-45');
                        }
                    }
                });

                if (expanded) {
                    btn.setAttribute('aria-expanded', 'false');
                    content.style.maxHeight = '0px';
                    icon.classList.remove('rotate-45');
                } else {
                    btn.setAttribute('aria-expanded', 'true');
                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.classList.add('rotate-45');
                }
            });
        });

        faqItems.forEach(function (item) {
            var btn = item.querySelector('.faq-btn');
            var content = item.querySelector('.faq-content');
            var icon = item.querySelector('.faq-icon');
            if (btn && content && btn.getAttribute('aria-expanded') === 'true') {
                content.style.maxHeight = content.scrollHeight + 'px';
                if (icon) icon.classList.add('rotate-45');
            }
        });

        window.addEventListener('resize', function () {
            faqItems.forEach(function (item) {
                var btn = item.querySelector('.faq-btn');
                var content = item.querySelector('.faq-content');
                if (btn && content && btn.getAttribute('aria-expanded') === 'true') {
                    content.style.maxHeight = content.scrollHeight + 'px';
                }
            });
        }, { passive: true });
    }

    /* ============================================================
       8. CHAIRMAN MESSAGE READ MORE / READ LESS TOGGLE
    ============================================================ */
    var chairmanBtn = document.getElementById('chairman-read-more-btn');
    var chairmanMore = document.getElementById('chairman-more-content');
    var chairmanLabel = document.getElementById('chairman-read-more-label');
    var chairmanIcon = document.getElementById('chairman-read-more-icon');

    if (chairmanBtn && chairmanMore && chairmanLabel && chairmanIcon) {
        var readMoreText = chairmanBtn.getAttribute('data-read-more') || 'READ MORE';
        var readLessText = chairmanBtn.getAttribute('data-read-less') || 'READ LESS';

        chairmanBtn.addEventListener('click', function () {
            var expanded = chairmanBtn.getAttribute('aria-expanded') === 'true';
            if (expanded) {
                chairmanBtn.setAttribute('aria-expanded', 'false');
                chairmanMore.setAttribute('aria-hidden', 'true');
                chairmanMore.style.maxHeight = '0px';
                chairmanMore.classList.remove('opacity-100');
                chairmanMore.classList.add('opacity-0');
                chairmanLabel.textContent = readMoreText;
                chairmanIcon.classList.remove('rotate-180');
            } else {
                chairmanBtn.setAttribute('aria-expanded', 'true');
                chairmanMore.setAttribute('aria-hidden', 'false');
                chairmanMore.style.maxHeight = chairmanMore.scrollHeight + 'px';
                chairmanMore.classList.remove('opacity-0');
                chairmanMore.classList.add('opacity-100');
                chairmanLabel.textContent = readLessText;
                chairmanIcon.classList.add('rotate-180');
            }
        });

        window.addEventListener('resize', function () {
            if (chairmanBtn.getAttribute('aria-expanded') === 'true') {
                chairmanMore.style.maxHeight = chairmanMore.scrollHeight + 'px';
            }
        }, { passive: true });
    }

    /* ============================================================
       9. HISTORY TIMELINE IMAGE PREVIEW ON HOVER
    ============================================================ */
    var historyItems = document.querySelectorAll('.history-item');
    var historyImgs = document.querySelectorAll('.history-preview-img');
    if (historyItems.length > 0 && historyImgs.length > 0) {
        historyItems.forEach(function (item) {
            item.addEventListener('mouseenter', function () {
                var targetIndex = item.getAttribute('data-index');
                var hasMatch = Array.prototype.some.call(historyImgs, function (img) {
                    return img.getAttribute('data-index') === targetIndex;
                });
                if (!hasMatch) return;

                historyImgs.forEach(function (img) {
                    if (img.getAttribute('data-index') === targetIndex) {
                        img.classList.remove('opacity-0', 'scale-105', 'pointer-events-none');
                        img.classList.add('opacity-100', 'scale-100');
                    } else {
                        img.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
                        img.classList.remove('opacity-100', 'scale-100');
                    }
                });
            });
        });
    }

    /* ============================================================
       10. HORIZONTAL SCROLL GALLERY PARALLAX
    ============================================================ */
    var gallerySection = document.getElementById('scroll-gallery-section');
    var galleryTrack = document.getElementById('scroll-gallery-track');
    if (gallerySection && galleryTrack) {
        var galleryTicking = false;
        function updateGalleryScroll() {
            var rect = gallerySection.getBoundingClientRect();
            var vh = window.innerHeight;
            if (rect.top <= vh && rect.bottom >= 0) {
                var progress = Math.max(0, Math.min(1, (vh - rect.top) / (vh + rect.height)));
                var overflow = Math.max(0, galleryTrack.scrollWidth - galleryTrack.parentElement.clientWidth);
                var shift = overflow * progress;
                var dirSign = document.documentElement.dir === 'rtl' ? 1 : -1;
                galleryTrack.style.transform = 'translate3d(' + (dirSign * shift) + 'px, 0, 0)';
            }
            galleryTicking = false;
        }
        window.addEventListener('scroll', function () {
            if (!galleryTicking) {
                window.requestAnimationFrame(updateGalleryScroll);
                galleryTicking = true;
            }
        }, { passive: true });
        window.addEventListener('resize', updateGalleryScroll, { passive: true });
        updateGalleryScroll();
    }

    /* ============================================================
       11. SERVICE LIST CARDS SCROLL REVEAL
    ============================================================ */
    var serviceListCards = document.querySelectorAll('.service-list-card');
    if (serviceListCards.length > 0) {
        if ('IntersectionObserver' in window) {
            var slObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', 'translate-y-8');
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        slObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            serviceListCards.forEach(function (card) {
                slObserver.observe(card);
            });
        } else {
            serviceListCards.forEach(function (card) {
                card.classList.remove('opacity-0', 'translate-y-8');
                card.classList.add('opacity-100', 'translate-y-0');
            });
        }
    }

    /* ============================================================
       12. CAREERS ACCORDION & CUSTOM POSITION DROPDOWN
    ============================================================ */
    var careerItems = document.querySelectorAll('.career-item');
    if (careerItems.length > 0) {
        careerItems.forEach(function (item) {
            var trigger = item.querySelector('.career-trigger');
            if (!trigger) return;

            trigger.addEventListener('click', function () {
                var isOpen = item.getAttribute('data-open') === 'true';

                careerItems.forEach(function (other) {
                    other.setAttribute('data-open', 'false');
                    other.classList.remove('bg-gray');
                    other.classList.add('bg-white');
                    var oc = other.querySelector('.career-content');
                    var oi = other.querySelector('.career-icon');
                    if (oc) {
                        oc.classList.remove('max-h-[2500px]', 'opacity-100');
                        oc.classList.add('max-h-0', 'opacity-0');
                    }
                    if (oi) oi.classList.remove('rotate-90');
                });

                if (!isOpen) {
                    item.setAttribute('data-open', 'true');
                    item.classList.remove('bg-white');
                    item.classList.add('bg-gray');
                    var content = item.querySelector('.career-content');
                    var icon = item.querySelector('.career-icon');
                    if (content) {
                        content.classList.remove('max-h-0', 'opacity-0');
                        content.classList.add('max-h-[2500px]', 'opacity-100');
                    }
                    if (icon) icon.classList.add('rotate-90');
                }
            });
        });
    }

    var customDropdown = document.getElementById('custom-dropdown');
    var dropdownTrigger = document.getElementById('dropdown-trigger');
    var dropdownMenu = document.getElementById('dropdown-menu');
    var dropdownChevron = document.getElementById('dropdown-chevron');
    var dropdownSelectedText = document.getElementById('dropdown-selected-text');
    var positionInput = document.getElementById('position-input');

    if (customDropdown && dropdownTrigger && dropdownMenu && positionInput) {
        function closeDropdown() {
            dropdownMenu.classList.add('opacity-0', 'translate-y-2', 'pointer-events-none');
            dropdownMenu.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
            if (dropdownChevron) dropdownChevron.classList.remove('rotate-180');
        }

        dropdownTrigger.addEventListener('click', function (e) {
            e.stopPropagation();
            var isClosed = dropdownMenu.classList.contains('pointer-events-none');
            if (isClosed) {
                dropdownMenu.classList.remove('opacity-0', 'translate-y-2', 'pointer-events-none');
                dropdownMenu.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                if (dropdownChevron) dropdownChevron.classList.add('rotate-180');
            } else {
                closeDropdown();
            }
        });

        customDropdown.querySelectorAll('.dropdown-option').forEach(function (opt) {
            opt.addEventListener('click', function () {
                var val = opt.getAttribute('data-value') || '';
                positionInput.value = val;
                if (dropdownSelectedText) {
                    dropdownSelectedText.textContent = opt.textContent.trim();
                    dropdownSelectedText.classList.remove('text-secondary');
                    dropdownSelectedText.classList.add('text-black');
                }
                if (window.jQuery && window.jQuery(positionInput).closest('form').data('validator')) {
                    window.jQuery(positionInput).valid();
                }
                closeDropdown();
            });
        });

        document.addEventListener('click', function (e) {
            if (!customDropdown.contains(e.target)) {
                closeDropdown();
            }
        });
    }
})();
