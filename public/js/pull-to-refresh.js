(function() {
    'use strict';

    let indicatorEl = null;
    let startY = 0;
    let startX = 0;
    let currentY = 0;
    let isPulling = false;
    let isRefreshing = false;
    let hasVibrated = false;
    let activeInputMode = null;

    const PULL_THRESHOLD = 68;
    const MAX_PULL = 104;
    const RING_CIRCUMFERENCE = 2 * Math.PI * 10;

    function getLang() {
        return localStorage.getItem('app_lang') || 'bn';
    }

    function getLabel(state) {
        const lang = getLang();
        if (state === 'pull') {
            return lang === 'en' ? 'Pull to refresh' : 'টেনে রিফ্রেশ করুন';
        }
        if (state === 'release') {
            return lang === 'en' ? 'Release to refresh' : 'ছেড়ে দিন';
        }
        if (state === 'refreshing') {
            return lang === 'en' ? 'Refreshing...' : 'রিফ্রেশ হচ্ছে...';
        }
        return '';
    }

    function triggerHaptic(kind = 'ready') {
        if (window.triggerHaptic && typeof window.triggerHaptic === 'function') {
            window.triggerHaptic(kind === 'refresh' ? 'medium' : 'medium');
            return;
        }
        if (localStorage.getItem('app_haptics') === 'false') return;
        if (navigator.vibrate) {
            try { navigator.vibrate(kind === 'refresh' ? 18 : 14); } catch (e) {}
        }
    }

    function showPtrSkeleton() {
        hidePtrSkeleton(true);
        const overlay = document.createElement('div');
        overlay.className = 'mobile-ptr-skeleton-overlay';
        overlay.id = 'mobilePtrSkeletonOverlay';
        const headerEl = document.getElementById('topHeader') || document.querySelector('.mobile-app-header');
        const dockEl = document.querySelector('.mobile-app-dock, .bottom-nav');
        if (headerEl) {
            const hRect = headerEl.getBoundingClientRect();
            if (hRect.height > 0) overlay.style.top = Math.round(hRect.bottom) + 'px';
        }
        if (dockEl) {
            const dRect = dockEl.getBoundingClientRect();
            if (dRect.height > 0) overlay.style.bottom = Math.max(0, Math.round(window.innerHeight - dRect.top)) + 'px';
        }
        overlay.innerHTML = `
            <div class="mobile-ptr-skel-list">
                <div class="mobile-ptr-skel-grid-2">
                    <div class="mobile-ptr-skel-card" style="min-height: 94px;">
                        <div class="mobile-ptr-shimmer mb-2" style="width: 44%; height: 20px;"></div>
                        <div class="mobile-ptr-shimmer mb-1" style="width: 78%; height: 13px;"></div>
                        <div class="mobile-ptr-shimmer" style="width: 60%; height: 10px;"></div>
                    </div>
                    <div class="mobile-ptr-skel-card" style="min-height: 94px;">
                        <div class="mobile-ptr-shimmer mb-2" style="width: 44%; height: 20px;"></div>
                        <div class="mobile-ptr-shimmer mb-1" style="width: 78%; height: 13px;"></div>
                        <div class="mobile-ptr-shimmer" style="width: 60%; height: 10px;"></div>
                    </div>
                    <div class="mobile-ptr-skel-card" style="min-height: 94px;">
                        <div class="mobile-ptr-shimmer mb-2" style="width: 44%; height: 20px;"></div>
                        <div class="mobile-ptr-shimmer mb-1" style="width: 78%; height: 13px;"></div>
                        <div class="mobile-ptr-shimmer" style="width: 60%; height: 10px;"></div>
                    </div>
                    <div class="mobile-ptr-skel-card" style="min-height: 94px;">
                        <div class="mobile-ptr-shimmer mb-2" style="width: 44%; height: 20px;"></div>
                        <div class="mobile-ptr-shimmer mb-1" style="width: 78%; height: 13px;"></div>
                        <div class="mobile-ptr-shimmer" style="width: 60%; height: 10px;"></div>
                    </div>
                </div>
                <div class="mobile-ptr-skel-card">
                    <div class="mobile-ptr-skel-row">
                        <div class="mobile-ptr-shimmer" style="width: 34px; height: 34px; border-radius: 50%;"></div>
                        <div class="mobile-ptr-shimmer flex-grow-1" style="height: 15px;"></div>
                        <div class="mobile-ptr-shimmer" style="width: 72px; height: 28px; border-radius: 999px;"></div>
                    </div>
                </div>
                <div class="mobile-ptr-skel-grid-3">
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="height: 88px; border-radius: 16px;"></div>
                </div>
                <div class="mobile-ptr-skel-card">
                    <div class="mobile-ptr-shimmer mb-2" style="width: 55%; height: 16px;"></div>
                    <div class="mobile-ptr-shimmer mb-2" style="width: 90%; height: 12px;"></div>
                    <div class="mobile-ptr-shimmer" style="width: 100%; height: 38px; border-radius: 999px;"></div>
                </div>
                <div class="mobile-ptr-skel-card">
                    <div class="mobile-ptr-shimmer mb-2" style="width: 48%; height: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="width: 82%; height: 12px;"></div>
                </div>
                <div class="mobile-ptr-skel-card">
                    <div class="mobile-ptr-shimmer mb-2" style="width: 62%; height: 16px;"></div>
                    <div class="mobile-ptr-shimmer" style="width: 88%; height: 12px;"></div>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        requestAnimationFrame(function() {
            overlay.classList.add('is-visible');
        });
    }

    function hidePtrSkeleton(immediate) {
        document.querySelectorAll('.mobile-ptr-skeleton-overlay').forEach(function(el) {
            if (immediate) {
                el.remove();
                return;
            }
            el.classList.remove('is-visible');
            setTimeout(function() {
                if (el.parentNode) el.remove();
            }, 190);
        });
    }

    function shouldIgnoreTarget(target) {
        if (!target || !target.closest) return false;
        return Boolean(target.closest('.modal, .offcanvas, .leaflet-container, input, textarea, select'));
    }

    function createIndicator(container) {
        const existing = container.querySelector('.mobile-ptr-indicator');
        if (existing) existing.remove();

        const ind = document.createElement('div');
        ind.className = 'mobile-ptr-indicator';
        ind.innerHTML = `
            <div class="mobile-ptr-pill">
                <div class="mobile-ptr-ring-wrap">
                    <svg class="mobile-ptr-svg" viewBox="0 0 26 26" width="26" height="26" aria-hidden="true">
                        <circle class="mobile-ptr-ring-bg" cx="13" cy="13" r="10"></circle>
                        <circle class="mobile-ptr-ring-fg" cx="13" cy="13" r="10"
                            stroke-dasharray="${RING_CIRCUMFERENCE}"
                            stroke-dashoffset="${RING_CIRCUMFERENCE}"></circle>
                    </svg>
                    <i class="fa-solid fa-arrow-down mobile-ptr-arrow"></i>
                    <span class="mobile-ptr-spinner d-none" aria-hidden="true"></span>
                </div>
                <span class="mobile-ptr-text">${getLabel('pull')}</span>
            </div>
        `;
        container.insertBefore(ind, container.firstChild);
        return ind;
    }

    function resetIndicator(ind, animated = true) {
        if (!ind) return;
        ind.style.transition = animated
            ? 'height 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease, margin-bottom 0.28s cubic-bezier(0.22, 1, 0.36, 1)'
            : 'none';
        ind.style.height = '0px';
        ind.style.opacity = '0';
        ind.style.marginBottom = '0px';
        ind.classList.remove('ready', 'refreshing', 'active');

        const pill = ind.querySelector('.mobile-ptr-pill');
        const arrow = ind.querySelector('.mobile-ptr-arrow');
        const spinner = ind.querySelector('.mobile-ptr-spinner');
        const ringFg = ind.querySelector('.mobile-ptr-ring-fg');
        const svg = ind.querySelector('.mobile-ptr-svg');
        const text = ind.querySelector('.mobile-ptr-text');

        if (pill) {
            pill.style.transform = 'translateY(-10px) scale(0.9)';
        }
        if (arrow) {
            arrow.style.transform = 'rotate(0deg)';
            arrow.classList.remove('d-none');
        }
        if (spinner) spinner.classList.add('d-none');
        if (svg) svg.classList.remove('d-none');
        if (ringFg) ringFg.style.strokeDashoffset = String(RING_CIRCUMFERENCE);
        if (text) text.textContent = getLabel('pull');

        isPulling = false;
        isRefreshing = false;
        hasVibrated = false;
    }

    function startGesture(e, mode) {
        if (isRefreshing) return;
        if (activeInputMode && activeInputMode !== mode) return;
        if (shouldIgnoreTarget(e.target)) return;
        if ((window.scrollY || window.pageYOffset || 0) !== 0) return;

        const container = e.currentTarget;
        if (container.classList.contains('scroll-locked') || container.scrollTop > 0) return;

        const point = e.touches ? e.touches[0] : e;
        activeInputMode = mode;
        startY = point.pageY;
        startX = point.pageX;
        currentY = startY;
        isPulling = false;
        hasVibrated = false;

        if (!indicatorEl || !container.contains(indicatorEl)) {
            indicatorEl = createIndicator(container);
        }
    }

    function moveGesture(e, mode) {
        if (isRefreshing || !startY || activeInputMode !== mode) return;
        const container = e.currentTarget;

        if (container.scrollTop > 2) {
            if (isPulling) resetIndicator(indicatorEl, true);
            startY = 0;
            activeInputMode = null;
            return;
        }

        const point = e.touches ? e.touches[0] : e;
        currentY = point.pageY;
        const deltaY = currentY - startY;
        const deltaX = point.pageX - startX;

        if (!isPulling) {
            if (deltaY > 8 && Math.abs(deltaY) > Math.abs(deltaX) * 1.5 && container.scrollTop <= 0) {
                isPulling = true;
            } else if (Math.abs(deltaX) > 12 || deltaY < -6) {
                startY = 0;
                activeInputMode = null;
                return;
            } else {
                return;
            }
        }

        if (isPulling && deltaY > 0) {
            if (e.cancelable) e.preventDefault();

            const pullDistance = Math.min(Math.pow(deltaY, 0.84) * 1.42, MAX_PULL);
            const progress = Math.min(pullDistance / PULL_THRESHOLD, 1);

            if (!indicatorEl || !container.contains(indicatorEl)) {
                indicatorEl = createIndicator(container);
            }

            indicatorEl.style.transition = 'none';
            indicatorEl.style.height = `${pullDistance}px`;
            indicatorEl.style.opacity = `${Math.min(progress * 1.35, 1)}`;
            indicatorEl.style.marginBottom = `${Math.min(pullDistance * 0.12, 10)}px`;
            indicatorEl.classList.add('active');

            const pill = indicatorEl.querySelector('.mobile-ptr-pill');
            const arrow = indicatorEl.querySelector('.mobile-ptr-arrow');
            const ringFg = indicatorEl.querySelector('.mobile-ptr-ring-fg');
            const text = indicatorEl.querySelector('.mobile-ptr-text');

            if (pill) {
                const scale = 0.9 + (progress * 0.1);
                const ty = -8 + (progress * 8);
                pill.style.transform = `translateY(${ty}px) scale(${scale})`;
            }
            if (ringFg) {
                ringFg.style.strokeDashoffset = String(RING_CIRCUMFERENCE * (1 - progress));
            }

            if (pullDistance >= PULL_THRESHOLD) {
                if (!indicatorEl.classList.contains('ready')) {
                    indicatorEl.classList.add('ready');
                    if (text) text.textContent = getLabel('release');
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                    if (!hasVibrated) {
                        triggerHaptic();
                        hasVibrated = true;
                    }
                }
            } else {
                if (indicatorEl.classList.contains('ready')) {
                    indicatorEl.classList.remove('ready');
                    if (text) text.textContent = getLabel('pull');
                }
                if (arrow) arrow.style.transform = `rotate(${progress * 180}deg)`;
            }
        }
    }

    function endGesture(mode) {
        if (activeInputMode !== mode) return;
        activeInputMode = null;

        if (!isPulling || isRefreshing) {
            startY = 0;
            isPulling = false;
            return;
        }

        const deltaY = currentY - startY;
        const pullDistance = Math.min(Math.pow(deltaY, 0.84) * 1.42, MAX_PULL);

        if (pullDistance >= PULL_THRESHOLD && indicatorEl && (window.scrollY || window.pageYOffset || 0) === 0) {
            isRefreshing = true;
            triggerHaptic('refresh');
            try { sessionStorage.setItem('proyojon_force_loc_refresh', '1'); } catch (e) {}
            indicatorEl.style.transition = 'height 0.24s cubic-bezier(0.22, 1, 0.36, 1), margin-bottom 0.24s ease';
            indicatorEl.style.height = '58px';
            indicatorEl.style.marginBottom = '10px';
            indicatorEl.classList.remove('ready');
            indicatorEl.classList.add('refreshing');

            const pill = indicatorEl.querySelector('.mobile-ptr-pill');
            const arrow = indicatorEl.querySelector('.mobile-ptr-arrow');
            const svg = indicatorEl.querySelector('.mobile-ptr-svg');
            const spinner = indicatorEl.querySelector('.mobile-ptr-spinner');
            const text = indicatorEl.querySelector('.mobile-ptr-text');

            if (pill) pill.style.transform = 'translateY(0) scale(1)';
            if (arrow) arrow.classList.add('d-none');
            if (svg) svg.classList.add('d-none');
            if (spinner) spinner.classList.remove('d-none');
            if (text) text.textContent = getLabel('refreshing');

            showPtrSkeleton();

            setTimeout(function() {
                if (window.Turbo && typeof window.Turbo.visit === 'function') {
                    window.Turbo.visit(window.location.href, { action: 'replace' });
                } else {
                    window.location.reload();
                }
            }, 220);

            setTimeout(function() {
                hidePtrSkeleton(false);
                resetIndicator(indicatorEl, true);
            }, 5000);
        } else {
            resetIndicator(indicatorEl, true);
        }

        startY = 0;
        isPulling = false;
    }

    function initPullToRefresh() {
        if (window.innerWidth >= 992) return;

        const candidates = document.querySelectorAll('.mobile-main-frame, .inner-page-container, .app-main-content > .site-main-container');
        candidates.forEach(container => {
            if (container.classList.contains('site-main-container') && container.querySelector('.mobile-main-frame')) {
                return;
            }
            if (container.dataset.ptrBound === 'true') return;
            container.dataset.ptrBound = 'true';

            container.addEventListener('touchstart', function(e) { startGesture(e, 'touch'); }, { passive: true });
            container.addEventListener('touchmove', function(e) { moveGesture(e, 'touch'); }, { passive: false });
            container.addEventListener('touchend', function() { endGesture('touch'); }, { passive: true });
            container.addEventListener('touchcancel', function() { endGesture('touch'); }, { passive: true });

            container.addEventListener('pointerdown', function(e) {
                if (e.pointerType === 'mouse' && e.buttons === 1) {
                    startGesture(e, 'mouse');
                }
            }, { passive: true });
            container.addEventListener('pointermove', function(e) {
                if (e.pointerType === 'mouse' && (isPulling || e.buttons === 1)) {
                    moveGesture(e, 'mouse');
                }
            }, { passive: false });
            container.addEventListener('pointerup', function(e) {
                if (e.pointerType === 'mouse') endGesture('mouse');
            }, { passive: true });
            container.addEventListener('pointercancel', function(e) {
                if (e.pointerType === 'mouse') endGesture('mouse');
            }, { passive: true });
        });
    }

    document.addEventListener('turbo:before-visit', function() {
        indicatorEl = null;
        isRefreshing = false;
        isPulling = false;
        activeInputMode = null;
    });

    document.addEventListener('proyojon:data-ready', function() {
        window.__proyojonDataPending = false;
        hidePtrSkeleton(false);
    });

    document.addEventListener('turbo:load', function() {
        indicatorEl = null;
        isRefreshing = false;
        activeInputMode = null;
        initPullToRefresh();
        if (!window.__proyojonDataPending) {
            hidePtrSkeleton(false);
        }
    });

    document.addEventListener('turbo:before-cache', function() {
        hidePtrSkeleton(true);
        document.querySelectorAll('.mobile-ptr-indicator').forEach(el => el.remove());
        indicatorEl = null;
        isRefreshing = false;
        isPulling = false;
        activeInputMode = null;
    });

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initPullToRefresh();
    } else {
        document.addEventListener('DOMContentLoaded', initPullToRefresh);
    }

    window.initPullToRefresh = initPullToRefresh;
})();
