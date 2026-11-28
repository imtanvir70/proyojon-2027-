    window.selectAppLang = function(lang) {
        if (typeof window.changeLang === 'function') {
            window.changeLang(lang);
        } else {
            localStorage.setItem('app_lang', lang);
            document.documentElement.setAttribute('lang', lang);
        }
        if (window.isHapticsEnabled && window.isHapticsEnabled()) {
            if ('vibrate' in navigator) navigator.vibrate(25);
        }
        window.updateSettingsUI();
    };

    window.selectAppTheme = function(theme) {
        var root = document.documentElement;
        root.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        if (typeof window.updateOffcanvasTextColor === 'function') {
            window.updateOffcanvasTextColor(theme);
        }
        if (typeof window.syncSystemBars === 'function') {
            window.syncSystemBars(theme);
        }
        if (window.isHapticsEnabled && window.isHapticsEnabled()) {
            if ('vibrate' in navigator) navigator.vibrate(25);
        }
        window.updateSettingsUI();
    };

    window.toggleAppSound = function(checked) {
        localStorage.setItem('app_sound_alert', checked ? 'true' : 'false');
    };

    window.toggleAppHaptics = function(checked) {
        localStorage.setItem('app_haptics', checked ? 'true' : 'false');
        if (checked && 'vibrate' in navigator) {
            navigator.vibrate(40);
        }
    };

    window.isHapticsEnabled = function() {
        return localStorage.getItem('app_haptics') !== 'false';
    };

    window.updateSettingsUI = function() {
        var curLang = localStorage.getItem('app_lang') || 'bn';
        var curTheme = document.documentElement.getAttribute('data-theme') || localStorage.getItem('theme') || 'light';
        
        var badgeLang = document.getElementById('activeLangBadge');
        if (badgeLang) badgeLang.textContent = curLang === 'en' ? 'English' : 'বাংলা';
        
        var btnBn = document.getElementById('btnLangBn');
        var btnEn = document.getElementById('btnLangEn');
        if (btnBn && btnEn) {
            if (curLang === 'bn') {
                btnBn.classList.add('active');
                btnEn.classList.remove('active');
            } else {
                btnEn.classList.add('active');
                btnBn.classList.remove('active');
            }
        }
        
        var badgeTheme = document.getElementById('activeThemeBadge');
        if (badgeTheme) badgeTheme.textContent = curTheme === 'dark' ? 'ডার্ক' : 'লাইট';
        
        var btnLight = document.getElementById('btnThemeLight');
        var btnDark = document.getElementById('btnThemeDark');
        if (btnLight && btnDark) {
            if (curTheme === 'dark') {
                btnDark.classList.add('active');
                btnLight.classList.remove('active');
            } else {
                btnLight.classList.add('active');
                btnDark.classList.remove('active');
            }
        }

        var soundSw = document.getElementById('switchAppSound');
        if (soundSw) {
            soundSw.checked = localStorage.getItem('app_sound_alert') !== 'false';
        }

        var hapticSw = document.getElementById('switchAppHaptics');
        if (hapticSw) {
            hapticSw.checked = localStorage.getItem('app_haptics') !== 'false';
        }
    };

    (function() {
        var drawer = document.getElementById('mobileSettingsModal');
        if (drawer && !drawer._turboBound) {
            drawer._turboBound = true;
            drawer.addEventListener('show.bs.offcanvas', window.updateSettingsUI);
        }
    })();

    document.addEventListener('DOMContentLoaded', window.updateSettingsUI);
    document.addEventListener('turbo:load', window.updateSettingsUI);

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').catch(function() {});
            });
        }

        (function() {
            let preservedScrollTop = 0;
            let preservedContainer = null;
            function lockScrolling() {
                document.body.classList.add('sheet-open');
                document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(function(el) {
                    el.classList.add('scroll-locked');
                });
            }
            function unlockScrolling() {
                if (!document.querySelector('.offcanvas.show, .modal.show')) {
                    document.body.classList.remove('sheet-open');
                    document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(function(el) {
                        el.classList.remove('scroll-locked');
                    });
                }
            }
            document.addEventListener('show.bs.offcanvas', function() {
                preservedContainer = document.querySelector('.mobile-main-frame, .inner-page-container');
                if (preservedContainer) {
                    preservedScrollTop = preservedContainer.scrollTop;
                }
                lockScrolling();
            });
            document.addEventListener('shown.bs.offcanvas', function() {
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
            document.addEventListener('hidden.bs.offcanvas', function() {
                unlockScrolling();
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
            document.addEventListener('show.bs.modal', function(e) {
                if (e.target && e.target.parentElement !== document.body) {
                    document.body.appendChild(e.target);
                }
                preservedContainer = document.querySelector('.mobile-main-frame, .inner-page-container');
                if (preservedContainer) {
                    preservedScrollTop = preservedContainer.scrollTop;
                }
                lockScrolling();
            });
            document.addEventListener('hidden.bs.modal', function() {
                unlockScrolling();
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
        })();
