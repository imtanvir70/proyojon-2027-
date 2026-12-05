    window.selectAppLang = function(lang) {
        if (typeof window.changeLang === 'function') {
            window.changeLang(lang);
        } else {
            localStorage.setItem('app_lang', lang);
            document.documentElement.setAttribute('lang', lang);
        }
        window.triggerHaptic('medium');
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
        } else if (window.Android && typeof window.Android.setSystemBarTheme === 'function') {
            try { window.Android.setSystemBarTheme(theme === 'dark'); } catch (e) {}
        }
        window.triggerHaptic('medium');
        window.updateSettingsUI();
    };

    window.isEmergencySoundEnabled = function() {
        return localStorage.getItem('app_sound_alert') !== 'false';
    };

    window.toggleAppSound = function(checked) {
        localStorage.setItem('app_sound_alert', checked ? 'true' : 'false');
        window.triggerHaptic('light');
    };

    window.toggleAppHaptics = function(checked) {
        localStorage.setItem('app_haptics', checked ? 'true' : 'false');
        if (checked) {
            window.triggerHaptic('medium');
        }
    };

    window.isHapticsEnabled = function() {
        return localStorage.getItem('app_haptics') !== 'false';
    };

    window.triggerHaptic = function(type) {
        if (!window.isHapticsEnabled()) return;
        var mode = type || 'light';
        if (window.AndroidBridge && typeof window.AndroidBridge.triggerHaptic === 'function') {
            try { window.AndroidBridge.triggerHaptic(mode); return; } catch (e) {}
        }
        if (window.Android && typeof window.Android.triggerHaptic === 'function') {
            try { window.Android.triggerHaptic(mode); return; } catch (e) {}
        }
        if (window.Android && typeof window.Android.performHaptic === 'function') {
            try { window.Android.performHaptic(mode); return; } catch (e) {}
        }
        var pattern = 6;
        if (mode === 'medium') pattern = [8, 18, 6];
        else if (mode === 'heavy') pattern = [12, 22, 16];
        if ('vibrate' in navigator) {
            try { navigator.vibrate(pattern); } catch (e) {}
        }
    };

    window.confirmDeleteAccountNavigation = function(event, targetUrl, isAuthenticated) {
        if (event) event.preventDefault();
        window.triggerHaptic('heavy');
        var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (typeof window.hideAllBottomSheets === 'function') {
            window.hideAllBottomSheets(true);
        }
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: isBn ? 'অ্যাকাউন্ট ডিলিট করবেন?' : 'Delete Account?',
                text: isAuthenticated
                    ? (isBn ? 'এটি আপনার অ্যাকাউন্ট, প্রোফাইল ও সকল ব্যক্তিগত তথ্য স্থায়ীভাবে মুছে ফেলার পেজে নিয়ে যাবে।' : 'This will take you to permanently delete your account and all personal data.')
                    : (isBn ? 'অ্যাকাউন্ট ডিলিট করতে লগইন করতে হবে অথবা ওয়েব অনুরোধ পাঠাতে হবে। এগোতে চান?' : 'You will need to sign in or submit a verified deletion request. Continue?'),
                showCancelButton: true,
                confirmButtonText: isBn ? 'এগিয়ে যান' : 'Continue',
                cancelButtonText: isBn ? 'বাতিল' : 'Cancel',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: isDark ? '#334155' : '#64748b',
                background: isDark ? '#151922' : '#ffffff',
                color: isDark ? '#f1f5f9' : '#0f172a',
                customClass: { popup: 'rounded-4 border-0 shadow-lg' }
            }).then(function(result) {
                if (result.isConfirmed) {
                    if (window.Turbo && typeof window.Turbo.visit === 'function') {
                        window.Turbo.visit(targetUrl);
                    } else {
                        window.location.href = targetUrl;
                    }
                }
            });
            return false;
        }
        if (window.confirm(isBn ? 'আপনি কি অ্যাকাউন্ট ডিলিট পেজে যেতে চান?' : 'Proceed to Account Deletion page?')) {
            window.location.href = targetUrl;
        }
        return false;
    };

    window.showAppLocationToast = function(title, text, icon) {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: text,
                icon: icon || 'warning',
                confirmButtonColor: '#DC2626',
                background: isDark ? '#18191f' : '#ffffff',
                color: isDark ? '#f1f5f9' : '#0f172a',
                customClass: { popup: 'rounded-4 border-0 shadow-lg' }
            });
            return;
        }
        var existing = document.getElementById('proyojonAppToast');
        if (existing) existing.remove();
        var toast = document.createElement('div');
        toast.id = 'proyojonAppToast';
        toast.style.cssText = 'position:fixed;bottom:74px;left:16px;right:16px;z-index:2050;padding:12px 16px;border-radius:14px;background:' + (isDark ? '#1e2433' : '#0f172a') + ';color:#fff;font-size:0.84rem;box-shadow:0 10px 28px rgba(0,0,0,0.28);display:flex;align-items:center;justify-content:space-between;gap:10px;';
        toast.innerHTML = '<div><div style="font-weight:700;">' + title + '</div><div style="opacity:0.88;font-size:0.78rem;">' + text + '</div></div><button type="button" style="background:#DC2626;color:#fff;border:none;border-radius:8px;padding:4px 10px;font-size:0.75rem;font-weight:700;">OK</button>';
        toast.querySelector('button').onclick = function() { toast.remove(); };
        document.body.appendChild(toast);
        setTimeout(function() { if (toast.parentNode) toast.remove(); }, 4000);
    };

    window.isValidGeoCoords = function(lat, lng, requireBangladesh) {
        var nLat = Number(lat);
        var nLng = Number(lng);
        if (!isFinite(nLat) || !isFinite(nLng) || isNaN(nLat) || isNaN(nLng)) return false;
        if (nLat < -90 || nLat > 90 || nLng < -180 || nLng > 180) return false;
        if (nLat === 0 && nLng === 0) return false;
        if (requireBangladesh) {
            return nLat >= 20.0 && nLat <= 27.0 && nLng >= 88.0 && nLng <= 93.0;
        }
        return true;
    };

    function calcMetersBetween(lat1, lng1, lat2, lng2) {
        var R = 6371000;
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    window.saveSmartLocationRegion = function(division, district) {
        try {
            var raw = localStorage.getItem('proyojon_user_location');
            if (!raw) return;
            var parsed = JSON.parse(raw);
            if (!parsed) return;
            parsed.division = division || 'all';
            parsed.district = district || 'all';
            localStorage.setItem('proyojon_user_location', JSON.stringify(parsed));
        } catch (e) {}
    };

    window.getSmartLocation = function(forceRefresh) {
        var TTL_MS = 300000;
        var STORAGE_KEY = 'proyojon_user_location';
        var shouldForce = Boolean(forceRefresh);
        try {
            if (sessionStorage.getItem('proyojon_force_loc_refresh') === '1') {
                shouldForce = true;
                sessionStorage.removeItem('proyojon_force_loc_refresh');
            }
        } catch (e) {}

        var cached = null;
        try {
            var raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                var parsed = JSON.parse(raw);
                if (parsed && typeof parsed.lat === 'number' && typeof parsed.lng === 'number') {
                    cached = parsed;
                }
            }
        } catch (e) {}

        if (!shouldForce && cached) {
            return Promise.resolve({
                lat: cached.lat,
                lng: cached.lng,
                division: cached.division || null,
                district: cached.district || null,
                fromCache: true
            });
        }

        if (!navigator.geolocation) {
            return Promise.resolve(cached ? {
                lat: cached.lat,
                lng: cached.lng,
                division: cached.division || null,
                district: cached.district || null,
                fromCache: true,
                stale: true
            } : null);
        }

        return new Promise(function(resolve) {
            var settled = false;
            var timeoutMs = shouldForce ? 10000 : 3500;
            var timer = setTimeout(function() {
                if (settled) return;
                settled = true;
                resolve(cached ? {
                    lat: cached.lat,
                    lng: cached.lng,
                    division: cached.division || null,
                    district: cached.district || null,
                    fromCache: true,
                    stale: true
                } : null);
            }, timeoutMs);

            function handlePositionSuccess(pos) {
                var nLat = pos.coords.latitude;
                var nLng = pos.coords.longitude;
                if (!window.isValidGeoCoords(nLat, nLng)) {
                    if (!settled) {
                        settled = true;
                        clearTimeout(timer);
                        resolve(cached ? {
                            lat: cached.lat,
                            lng: cached.lng,
                            division: cached.division || null,
                            district: cached.district || null,
                            fromCache: true,
                            stale: true
                        } : null);
                    }
                    return;
                }
                var movedMeters = cached ? calcMetersBetween(cached.lat, cached.lng, nLat, nLng) : 999999;

                if (cached && movedMeters <= 150 && !shouldForce) {
                    cached.timestamp = Date.now();
                    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(cached)); } catch (e) {}
                    if (!settled) {
                        settled = true;
                        clearTimeout(timer);
                        resolve({
                            lat: cached.lat,
                            lng: cached.lng,
                            division: cached.division || null,
                            district: cached.district || null,
                            fromCache: true
                        });
                    }
                    return;
                }

                var fresh = {
                    lat: nLat,
                    lng: nLng,
                    division: (cached && movedMeters <= 150) ? (cached.division || null) : null,
                    district: (cached && movedMeters <= 150) ? (cached.district || null) : null,
                    timestamp: Date.now()
                };
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(fresh));
                    var legacyStr = JSON.stringify({ lat: fresh.lat, lng: fresh.lng });
                    sessionStorage.setItem('user_coords', legacyStr);
                    localStorage.setItem('user_coords', legacyStr);
                } catch (e) {}

                if (!settled) {
                    settled = true;
                    clearTimeout(timer);
                    resolve({
                        lat: fresh.lat,
                        lng: fresh.lng,
                        division: fresh.division,
                        district: fresh.district,
                        fromCache: false
                    });
                } else if (movedMeters > 150) {
                    document.dispatchEvent(new CustomEvent('proyojon:gps-updated', { detail: fresh }));
                }
            }

            function handleFinalError() {
                if (settled) return;
                settled = true;
                clearTimeout(timer);
                resolve(cached ? {
                    lat: cached.lat,
                    lng: cached.lng,
                    division: cached.division || null,
                    district: cached.district || null,
                    fromCache: true,
                    stale: true
                } : null);
            }

            navigator.geolocation.getCurrentPosition(
                handlePositionSuccess,
                function(err) {
                    if (settled) return;
                    if (err && err.code === 1) {
                        handleFinalError();
                        return;
                    }
                    navigator.geolocation.getCurrentPosition(
                        handlePositionSuccess,
                        handleFinalError,
                        {
                            enableHighAccuracy: false,
                            timeout: 5000,
                            maximumAge: 60000
                        }
                    );
                },
                {
                    enableHighAccuracy: true,
                    timeout: shouldForce ? 7500 : 3000,
                    maximumAge: shouldForce ? 30000 : 60000
                }
            );
        });
    };

    (function() {
        var FOREGROUND_INTERVAL_MS = 300000;
        var STORAGE_KEY = 'proyojon_user_location';

        function checkForegroundLocationShift() {
            if (document.visibilityState !== 'visible' || !navigator.geolocation) return;
            var cached = null;
            try {
                var raw = localStorage.getItem(STORAGE_KEY);
                if (raw) cached = JSON.parse(raw);
            } catch (e) {}
            if (!cached || typeof cached.lat !== 'number' || typeof cached.lng !== 'number') return;
            if (cached.timestamp && (Date.now() - cached.timestamp) < FOREGROUND_INTERVAL_MS) return;

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    if (document.visibilityState !== 'visible') return;
                    var nLat = pos.coords.latitude;
                    var nLng = pos.coords.longitude;
                    if (!window.isValidGeoCoords(nLat, nLng)) return;
                    var movedMeters = calcMetersBetween(cached.lat, cached.lng, nLat, nLng);
                    if (movedMeters <= 150) {
                        cached.timestamp = Date.now();
                        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(cached)); } catch (e) {}
                        return;
                    }
                    var updated = {
                        lat: nLat,
                        lng: nLng,
                        division: null,
                        district: null,
                        timestamp: Date.now()
                    };
                    try {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify(updated));
                        var legacyStr = JSON.stringify({ lat: nLat, lng: nLng });
                        sessionStorage.setItem('user_coords', legacyStr);
                        localStorage.setItem('user_coords', legacyStr);
                        Object.keys(sessionStorage).forEach(function(k) {
                            if (k.indexOf('proyojon_svc_cache_') === 0) sessionStorage.removeItem(k);
                        });
                    } catch (e) {}
                    document.dispatchEvent(new CustomEvent('proyojon:gps-updated', { detail: updated }));
                },
                function() {},
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 30000 }
            );
        }

        if (!window._proyojonFgLocInterval) {
            window._proyojonFgLocInterval = setInterval(checkForegroundLocationShift, FOREGROUND_INTERVAL_MS);
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    checkForegroundLocationShift();
                }
            });
        }
    })();

    window.hideAllBottomSheets = function(immediate) {
        document.querySelectorAll('.offcanvas.show').forEach(function(el) {
            if (window.bootstrap && window.bootstrap.Offcanvas) {
                var inst = window.bootstrap.Offcanvas.getInstance(el);
                if (inst) {
                    try { inst.hide(); } catch (e) {}
                }
            }
            if (immediate) {
                el.classList.remove('show', 'showing', 'hiding');
                el.style.visibility = 'hidden';
                el.removeAttribute('aria-modal');
                el.removeAttribute('role');
            }
        });
        if (immediate) {
            document.querySelectorAll('.offcanvas-backdrop').forEach(function(b) { b.remove(); });
            document.body.classList.remove('sheet-open');
            document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(function(el) {
                el.classList.remove('scroll-locked');
            });
        }
    };

    window.closeTopOverlayIfOpen = function() {
        if (typeof Swal !== 'undefined' && typeof Swal.isVisible === 'function' && Swal.isVisible()) {
            Swal.close();
            if (window.triggerHaptic) window.triggerHaptic('light');
            return true;
        }
        var openModals = document.querySelectorAll('.modal.show');
        if (openModals.length > 0) {
            var topModal = openModals[openModals.length - 1];
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(topModal).hide();
            } else {
                topModal.classList.remove('show');
            }
            if (window.triggerHaptic) window.triggerHaptic('light');
            return true;
        }
        var openSheets = document.querySelectorAll('.offcanvas.show');
        if (openSheets.length > 0) {
            var topSheet = openSheets[openSheets.length - 1];
            if (window.bootstrap && window.bootstrap.Offcanvas) {
                window.bootstrap.Offcanvas.getOrCreateInstance(topSheet).hide();
            } else {
                window.hideAllBottomSheets(true);
            }
            if (window.triggerHaptic) window.triggerHaptic('light');
            return true;
        }
        return false;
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

            document.addEventListener('click', function(e) {
                var sheetLink = e.target.closest('.offcanvas a[href], .offcanvas .service-sheet-card[href]');
                if (sheetLink) {
                    var href = sheetLink.getAttribute('href') || '';
                    if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                        window.triggerHaptic('medium');
                        window.hideAllBottomSheets(true);
                        return;
                    }
                }

                var sosTarget = e.target.closest('a[href^="tel:"], .helpline-card-tile, .btn-sos, .quick-sos-btn, [data-bs-target="#appRequiredModal"]');
                if (sosTarget) {
                    window.triggerHaptic('heavy');
                    return;
                }

                var gpsOrSheetToggle = e.target.closest('#autoDetectLocationBtn, .quick-gps-btn, [data-bs-toggle="offcanvas"], .quick-blood-btn, .service-grid-card');
                if (gpsOrSheetToggle) {
                    window.triggerHaptic('medium');
                    return;
                }

                var navTab = e.target.closest('.bottom-nav .nav-item, .mobile-app-dock .nav-item, .mobile-nav-icon-btn, .btn-mobile-header-setting, .btn-danger, #loadMoreServicesBtn, .nearby-loc-chip, .division-pill, .service-chip');
                if (navTab) {
                    window.triggerHaptic('light');
                }
            }, true);

            document.addEventListener('turbo:before-visit', function() {
                window.hideAllBottomSheets(true);
            });
            document.addEventListener('turbo:before-cache', function() {
                window.hideAllBottomSheets(true);
            });
            window.addEventListener('popstate', function() {
                window.hideAllBottomSheets(true);
            });
        })();
