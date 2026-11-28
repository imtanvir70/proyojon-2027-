/**
 * Proyojon Turbo-Bootstrap Bridge Engine
 * Handles Turbo lifecycle events, bulletproof cache hygiene, idempotent plugin initialization,
 * and global event delegation.
 */
(function(window, document) {
    'use strict';

    // -------------------------------------------------------------
    // 1. GLOBAL HELPERS (THEME, LANGUAGE, SHELL)
    // -------------------------------------------------------------
    window.syncSystemBars = function(theme) {
        const activeTheme = theme || document.documentElement.getAttribute('data-theme') || 'light';
        const isDark = activeTheme === 'dark';
        const barColor = isDark ? '#171C26' : '#FFFFFF';
        const metaTheme = document.querySelector('meta[name="theme-color"]');
        if (metaTheme) metaTheme.setAttribute('content', barColor);
        if (window.Android && typeof window.Android.setSystemBarTheme === 'function') {
            try { window.Android.setSystemBarTheme(isDark); } catch (e) {}
        }
    };

    window.toggleTheme = function() {
        const root = document.documentElement;
        const currentTheme = root.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        root.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        window.updateOffcanvasTextColor(newTheme);
        window.syncSystemBars(newTheme);
        
        const themeIcons = document.querySelectorAll('button[onclick*="toggleTheme"] i, .theme-toggle-btn i, .theme-toggle-icon');
        themeIcons.forEach(icon => {
            if (newTheme === 'dark') {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });
    };

    window.toggleLang = function() {
        const cur = localStorage.getItem('app_lang') || 'bn';
        const next = cur === 'en' ? 'bn' : 'en';
        window.changeLang(next);
    };

    window.changeLang = function(lang) {
        if (!lang) lang = localStorage.getItem('app_lang') || 'bn';
        localStorage.setItem('app_lang', lang);
        document.documentElement.setAttribute('lang', lang);

        // 1. Text translations
        document.querySelectorAll('.lang').forEach(el => {
            const val = el.getAttribute('data-' + lang);
            if (val !== null && val !== undefined) el.textContent = val;
        });

        // 2. HTML translations
        document.querySelectorAll('.lang-html').forEach(el => {
            const val = el.getAttribute('data-' + lang + '-html');
            if (val !== null && val !== undefined) el.innerHTML = val;
        });

        // 3. Placeholders
        document.querySelectorAll('input[data-en-placeholder], textarea[data-en-placeholder]').forEach(el => {
            const val = el.getAttribute('data-' + lang + '-placeholder');
            if (val) el.setAttribute('placeholder', val);
        });

        // 4. Titles / Tooltips
        document.querySelectorAll('[data-en-title]').forEach(el => {
            const val = el.getAttribute('data-' + lang + '-title');
            if (val) el.setAttribute('title', val);
        });

        // 5. Select options
        document.querySelectorAll('option[data-en]').forEach(el => {
            const val = el.getAttribute('data-' + lang);
            if (val) el.textContent = val;
        });

        // 6. Switcher button labels
        const mobileLang = document.getElementById('currentLang');
        if (mobileLang) mobileLang.textContent = (lang === 'en' ? 'বাং' : 'EN');

        const langIndicator = document.getElementById('langIndicator');
        if (langIndicator) langIndicator.textContent = (lang === 'en' ? 'EN' : 'বাং');
        
        const desktopLang = document.getElementById('currentLangDesktop');
        const desktopLangText = document.getElementById('desktopLangText');
        if (desktopLangText) {
            desktopLangText.textContent = (lang === 'en' ? 'বাংলা' : 'English');
        } else if (desktopLang) {
            desktopLang.textContent = (lang === 'en' ? 'বাংলা' : 'English');
        }

        document.dispatchEvent(new CustomEvent('appLangChanged', { detail: { lang: lang } }));
    };

    window.updateOffcanvasTextColor = function(theme) {
        document.querySelectorAll('.service-grid-item span').forEach(el => {
            if (theme === 'dark') {
                el.classList.remove('text-dark');
                el.classList.add('text-white');
            } else {
                el.classList.remove('text-white');
                el.classList.add('text-dark');
            }
        });
    };

    window.initApp = function() {
        const savedLang = localStorage.getItem('app_lang') || 'bn';
        const savedTheme = localStorage.getItem('theme') || 'light';
        
        window.changeLang(savedLang);
        window.updateOffcanvasTextColor(savedTheme);
        
        const themeIcons = document.querySelectorAll('button[onclick*="toggleTheme"] i, .theme-toggle-btn i, .theme-toggle-icon');
        themeIcons.forEach(icon => {
            if (savedTheme === 'dark') {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });

        // Re-hydrate Bootstrap 5 Dropdowns idempotently
        document.querySelectorAll('[data-bs-toggle="dropdown"], .dropdown-toggle').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                bootstrap.Dropdown.getOrCreateInstance(el);
            }
        });

        // Re-hydrate Bootstrap 5 Tooltips idempotently
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                bootstrap.Tooltip.getOrCreateInstance(el);
            }
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken && typeof axios !== 'undefined') {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
            if (!window._proyojonAxiosLoaderBound) {
                window._proyojonAxiosLoaderBound = true;
                axios.interceptors.request.use(function(config) {
                    if (!config.skipGlobalLoader) {
                        window.ProyojonLoader.start({ skeleton: false });
                    }
                    return config;
                }, function(error) {
                    window.ProyojonLoader.done();
                    return Promise.reject(error);
                });
                axios.interceptors.response.use(function(response) {
                    window.ProyojonLoader.done();
                    return response;
                }, function(error) {
                    window.ProyojonLoader.done();
                    return Promise.reject(error);
                });
            }
        }

        window.syncMobileDock();
    };

    // -------------------------------------------------------------
    // 1B. GLOBAL SITE-WIDE PROGRESS BAR & SKELETON LOADER
    // -------------------------------------------------------------
    window.ProyojonLoader = (function() {
        let activeCount = 0;
        let progressTimer = null;
        let skeletonTimer = null;
        let hideTimer = null;
        let currentWidth = 0;

        function getEls() {
            return {
                bar: document.getElementById('globalProgressBar'),
                fill: document.getElementById('globalProgressFill'),
                skeleton: document.getElementById('globalPageSkeleton')
            };
        }

        function start(opts) {
            const options = opts || {};
            activeCount++;
            clearTimeout(hideTimer);

            const { bar, fill, skeleton } = getEls();
            if (bar && fill) {
                bar.classList.add('is-active');
                if (currentWidth < 18) currentWidth = 18;
                fill.style.width = currentWidth + '%';
                clearInterval(progressTimer);
                progressTimer = setInterval(function() {
                    if (currentWidth < 88) {
                        currentWidth += (90 - currentWidth) * 0.14;
                        fill.style.width = Math.min(88, currentWidth).toFixed(1) + '%';
                    }
                }, 160);
            }

            if (options.skeleton && skeleton) {
                clearTimeout(skeletonTimer);
                const delay = typeof options.delay === 'number' ? options.delay : 80;
                if (delay <= 0) {
                    skeleton.classList.add('is-visible');
                } else {
                    skeletonTimer = setTimeout(function() {
                        if (activeCount > 0) {
                            const sk = document.getElementById('globalPageSkeleton');
                            if (sk) sk.classList.add('is-visible');
                        }
                    }, delay);
                }
            }
        }

        function done(force) {
            if (force) {
                activeCount = 0;
            } else {
                activeCount = Math.max(0, activeCount - 1);
            }
            if (activeCount > 0) return;

            clearInterval(progressTimer);
            clearTimeout(skeletonTimer);

            const { bar, fill, skeleton } = getEls();
            if (skeleton) {
                skeleton.classList.remove('is-visible');
            }
            if (bar && fill) {
                currentWidth = 100;
                fill.style.width = '100%';
                clearTimeout(hideTimer);
                hideTimer = setTimeout(function() {
                    bar.classList.remove('is-active');
                    setTimeout(function() {
                        if (activeCount === 0) {
                            currentWidth = 0;
                            fill.style.width = '0%';
                        }
                    }, 200);
                }, 160);
            }
        }

        function hideImmediate() {
            activeCount = 0;
            clearInterval(progressTimer);
            clearTimeout(skeletonTimer);
            clearTimeout(hideTimer);
            currentWidth = 0;
            const { bar, fill, skeleton } = getEls();
            if (skeleton) skeleton.classList.remove('is-visible');
            if (bar) bar.classList.remove('is-active');
            if (fill) fill.style.width = '0%';
        }

        return { start: start, done: done, hideImmediate: hideImmediate };
    })();

    window.syncMobileDock = function() {
        const path = window.location.pathname;
        document.querySelectorAll('.mobile-app-dock .nav-item').forEach(el => {
            const prefix = el.getAttribute('data-dock-prefix');
            if (prefix) {
                el.classList.toggle('active', path.startsWith(prefix));
                return;
            }
            const href = el.getAttribute('href');
            if (!href) return;
            try {
                const urlPath = new URL(href, window.location.origin).pathname;
                if (urlPath === '/' && path === '/') {
                    el.classList.add('active');
                } else if (urlPath !== '/' && path.startsWith(urlPath)) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            } catch(e) {}
        });
    };

    window.triggerSOS = function() {
        if (window.ProyojonAndroidApp && typeof window.ProyojonAndroidApp.triggerSOS === 'function') {
            window.ProyojonAndroidApp.triggerSOS();
            return;
        }
        const modalEl = document.getElementById('appRequiredModal');
        if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    };

    let lastKnownHref = window.location.href;

    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.turbo) {
            lastKnownHref = window.location.href;
            return;
        }
        if (window.location.href !== lastKnownHref) {
            lastKnownHref = window.location.href;
            if (typeof window.Turbo !== 'undefined' && typeof window.Turbo.visit === 'function') {
                window.Turbo.visit(window.location.href, { action: 'replace' });
            } else {
                window.location.reload();
            }
        }
    });

    window.addEventListener('scroll', function() {
        const header = document.getElementById('topHeader');
        const bottomNav = document.querySelector('.bottom-nav, .mobile-app-dock');
        if (window.scrollY > 10) {
            if (header) header.classList.add('scrolled');
            if (bottomNav) bottomNav.classList.add('snapped');
        } else {
            if (header) header.classList.remove('scrolled');
            if (bottomNav) bottomNav.classList.remove('snapped');
        }
    }, { passive: true });

    // -------------------------------------------------------------
    // 3. BULLETPROOF PRE-CACHE HYGIENE (`turbo:before-cache`)
    // -------------------------------------------------------------
    document.addEventListener('turbo:visit', function() {
        window.ProyojonLoader.start({ skeleton: true, delay: 0 });
    });

    document.addEventListener('turbo:submit-start', function() {
        window.ProyojonLoader.start({ skeleton: false });
    });

    document.addEventListener('turbo:submit-end', function() {
        window.ProyojonLoader.done();
    });

    document.addEventListener('turbo:fetch-request-error', function() {
        window.ProyojonLoader.done(true);
    });

    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const href = link.getAttribute('href') || '';
        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('tel:') ||
            href.startsWith('mailto:') ||
            href.startsWith('javascript:') ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }
        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;
            window.ProyojonLoader.start({ skeleton: true, delay: 0 });
        } catch (err) {}
    });

    window.addEventListener('pageshow', function() {
        window.ProyojonLoader.hideImmediate();
        window.initApp();
    });

    document.addEventListener('turbo:before-cache', function() {
        window.ProyojonLoader.hideImmediate();
        // 1. Hide and dispose all active Bootstrap Modals
        document.querySelectorAll('.modal.show').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(el);
                if (modal) {
                    modal.hide();
                    modal.dispose();
                }
            }
        });

        // 2. Hide and dispose all active Offcanvas drawers
        document.querySelectorAll('.offcanvas.show').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                const offcanvas = bootstrap.Offcanvas.getInstance(el);
                if (offcanvas) {
                    offcanvas.hide();
                    offcanvas.dispose();
                }
            }
        });

        // 3. Hide and dispose all Dropdowns & Popper instances
        document.querySelectorAll('[data-bs-toggle="dropdown"], .dropdown-toggle').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                const dd = bootstrap.Dropdown.getInstance(el);
                if (dd) {
                    dd.hide();
                    dd.dispose();
                }
            }
        });

        // Dispose all active Tooltips & Popovers to prevent detached nodes
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tip = bootstrap.Tooltip.getInstance(el);
                if (tip) tip.dispose();
            }
        });
        document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
                const pop = bootstrap.Popover.getInstance(el);
                if (pop) pop.dispose();
            }
        });

        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open', 'sheet-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
        document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(el => {
            el.classList.remove('scroll-locked');
        });
        document.querySelectorAll('.ts-dropdown').forEach(el => {
            el.style.display = 'none';
        });
        document.querySelectorAll('button[disabled]').forEach(btn => {
            if (btn.querySelector('.spinner-border, .fa-spin')) {
                btn.disabled = false;
            }
        });

        if (typeof Swal !== 'undefined' && Swal.isVisible && Swal.isVisible()) {
            Swal.close();
        }
    });

    document.addEventListener('turbo:before-render', function() {
        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open', 'sheet-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    });

    document.addEventListener('turbo:load', function() {
        window.ProyojonLoader.done(true);
        lastKnownHref = window.location.href;
        window.initApp();
        if (window.Android && typeof window.Android.getFcmToken === 'function' && typeof axios !== 'undefined') {
            try {
                const fcmToken = window.Android.getFcmToken();
                if (fcmToken && !sessionStorage.getItem('fcm_synced_' + fcmToken)) {
                    axios.post('/fcm-token', { fcm_token: fcmToken })
                        .then(() => sessionStorage.setItem('fcm_synced_' + fcmToken, '1'))
                        .catch(() => {});
                }
            } catch (e) {}
        }
        window.scrollTo(0, 0);
        const mobileFrame = document.querySelector('.mobile-main-frame, .inner-page-container');
        if (mobileFrame) {
            mobileFrame.scrollTop = 0;
        }
    });

    // Fallback for initial non-Turbo DOMContentLoaded
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        window.initApp();
    } else {
        document.addEventListener('DOMContentLoaded', function() {
            window.initApp();
            document.dispatchEvent(new CustomEvent('turbo:load'));
        });
    }

    // Replace native browser alert() with in-app SweetAlert2 so domain URL never leaks in WebView
    window.alert = function(message) {
        const isEn = localStorage.getItem('app_lang') === 'en';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                text: String(message || ''),
                confirmButtonColor: '#ef4444',
                confirmButtonText: isEn ? 'OK' : 'ঠিক আছে'
            });
        }
    };

    // Ensure external Maps / WhatsApp links with target="_blank" or window.open() route through WebView shouldOverrideUrlLoading
    const isExternalAppUrl = (url) => {
        if (!url) return false;
        return /^(whatsapp:|tel:|mailto:|geo:|intent:)/i.test(url)
            || /^https?:\/\/(wa\.me|api\.whatsapp\.com|maps\.google\.com|www\.google\.com\/maps|maps\.app\.goo\.gl)/i.test(url);
    };

    document.addEventListener('click', function(e) {
        const anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!anchor) return;
        const href = anchor.getAttribute('href');
        if (window.Android && isExternalAppUrl(href)) {
            e.preventDefault();
            window.location.href = href;
        }
    }, true);

    if (window.Android) {
        const origOpen = window.open;
        window.open = function(url) {
            if (isExternalAppUrl(url)) {
                window.location.href = url;
                return null;
            }
            return origOpen ? origOpen.apply(window, arguments) : null;
        };
    }

})(window, document);

