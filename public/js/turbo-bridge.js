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
    window.toggleTheme = function() {
        const root = document.documentElement;
        const currentTheme = root.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        root.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        window.updateOffcanvasTextColor(newTheme);
        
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
        if (desktopLang) desktopLang.textContent = (lang === 'en' ? 'বাংলা' : 'English');

        // 7. Fire custom event for view-specific updates (e.g. proximity cards)
        if (typeof $ !== 'undefined') {
            $(document).trigger('appLangChanged', [lang]);
        } else {
            document.dispatchEvent(new CustomEvent('appLangChanged', { detail: { lang: lang } }));
        }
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

        // CSRF Token synchronization for jQuery Ajax
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken && typeof $ !== 'undefined' && $.ajaxSetup) {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
        }
    };

    // -------------------------------------------------------------
    // 2. GLOBAL EVENT DELEGATION (BOUND ONCE TO WINDOW / DOCUMENT)
    // -------------------------------------------------------------
    // Scroll navbar sync bound ONCE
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
    document.addEventListener('turbo:before-cache', function() {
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

        // 4. Wipe dangling backdrops and restore body scrolling
        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');

        // 5. Remove lingering ephemeral toasts or SweetAlert overlays
        if (typeof Swal !== 'undefined' && Swal.isVisible && Swal.isVisible()) {
            Swal.close();
        }
    });

    // -------------------------------------------------------------
    // 4. BEFORE-RENDER CLEANUP (`turbo:before-render`)
    // -------------------------------------------------------------
    document.addEventListener('turbo:before-render', function() {
        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    });

    // -------------------------------------------------------------
    // 5. TURBO LOAD DISPATCHER (`turbo:load`)
    // -------------------------------------------------------------
    document.addEventListener('turbo:load', function() {
        window.initApp();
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
        });
    }

})(window, document);

