<div class="offcanvas offcanvas-bottom bottom-sheet" tabindex="-1" id="mobileSettingsModal" aria-labelledby="mobileSettingsModalLabel" style="height: 80vh !important; max-height: 80vh !important; border-top-left-radius: 28px !important; border-top-right-radius: 28px !important; background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);">
    <div class="sheet-indicator mx-auto my-2" style="width: 44px; height: 4px; background: #cbd5e1; border-radius: 99px;"></div>
    
    <div class="offcanvas-header pt-1 px-4 pb-2 border-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2.5">
            <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                <i class="fa-solid fa-gear fs-5"></i>
            </div>
            <div>
                <h5 class="offcanvas-title fw-bold mb-0 lang" id="mobileSettingsModalLabel" data-en="Settings" data-bn="অ্যাপ সেটিংস">অ্যাপ সেটিংস</h5>
                <p class="text-muted small mb-0 lang" data-en="System & preference options" data-bn="পছন্দসই কনফিগারেশন ও নিয়ন্ত্রণ">পছন্দসই কনফিগারেশন ও নিয়ন্ত্রণ</p>
            </div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body px-4 pt-2 pb-4 overflow-y-auto">
        
        <div class="android-settings-card mb-3 p-3 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center justify-content-between mb-2.5">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-language" style="font-size: 0.95rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-dark lang" data-en="Display Language" data-bn="ভাষা নির্বাচন">ভাষা নির্বাচন</div>
                        <div class="text-muted" style="font-size: 0.72rem;">বাংলা অথবা ইংরেজি নির্বাচন করুন</div>
                    </div>
                </div>
                <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold px-2 py-1" style="font-size: 0.72rem;" id="activeLangBadge">বাংলা</span>
            </div>

            <div class="android-pill-segmented p-1 rounded-3 d-flex gap-1" style="background: #f1f5f9;">
                <button type="button" class="btn flex-fill py-1.5 rounded-3 fw-bold settings-opt-btn border-0" id="btnLangBn" onclick="selectAppLang('bn')" style="font-size: 0.85rem; transition: all 0.2s ease;">
                    🇧🇩 বাংলা
                </button>
                <button type="button" class="btn flex-fill py-1.5 rounded-3 fw-bold settings-opt-btn border-0" id="btnLangEn" onclick="selectAppLang('en')" style="font-size: 0.85rem; transition: all 0.2s ease;">
                    🇺🇸 English
                </button>
            </div>
        </div>

        <div class="android-settings-card mb-3 p-3 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center justify-content-between mb-2.5">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-palette" style="font-size: 0.95rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-dark lang" data-en="Appearance" data-bn="ডিসপ্লে থিম">ডিসপ্লে থিম</div>
                        <div class="text-muted" style="font-size: 0.72rem;">দিন ও রাতের জন্য মানানসই থিম</div>
                    </div>
                </div>
                <span class="badge rounded-pill bg-warning-subtle text-dark fw-bold px-2 py-1" style="font-size: 0.72rem;" id="activeThemeBadge">লাইট</span>
            </div>

            <div class="android-pill-segmented p-1 rounded-3 d-flex gap-1" style="background: #f1f5f9;">
                <button type="button" class="btn flex-fill py-1.5 rounded-3 fw-bold settings-opt-btn border-0" id="btnThemeLight" onclick="selectAppTheme('light')" style="font-size: 0.85rem; transition: all 0.2s ease;">
                    <i class="fa-solid fa-sun text-warning me-1"></i> <span class="lang" data-en="Light" data-bn="লাইট">লাইট</span>
                </button>
                <button type="button" class="btn flex-fill py-1.5 rounded-3 fw-bold settings-opt-btn border-0" id="btnThemeDark" onclick="selectAppTheme('dark')" style="font-size: 0.85rem; transition: all 0.2s ease;">
                    <i class="fa-solid fa-moon text-info me-1"></i> <span class="lang" data-en="Dark" data-bn="ডার্ক">ডার্ক</span>
                </button>
            </div>
        </div>

        <div class="android-settings-card mb-3 p-3 rounded-4 bg-white border" style="box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-bell" style="font-size: 0.9rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-dark lang" data-en="Emergency Alert Sound" data-bn="জরুরি অ্যালার্ট সাউন্ড">জরুরি অ্যালার্ট সাউন্ড</div>
                        <div class="text-muted" style="font-size: 0.72rem;">সংকটকালীন সাইরেন ও সতর্কবার্তা</div>
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="switchAppSound" checked onchange="toggleAppSound(this.checked)" style="width: 2.2rem; height: 1.25rem; cursor: pointer;">
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between py-2 pt-2.5">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-mobile-screen-button" style="font-size: 0.9rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-dark lang" data-en="Haptic Feedback" data-bn="হ্যাপটিক ভাইব্রেশন">হ্যাপটিক ভাইব্রেশন</div>
                        <div class="text-muted" style="font-size: 0.72rem;">বাটন স্পর্শে মৃদু কম্পন</div>
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="switchAppHaptics" checked onchange="toggleAppHaptics(this.checked)" style="width: 2.2rem; height: 1.25rem; cursor: pointer;">
                </div>
            </div>
        </div>

        <div class="android-settings-card mb-3 p-3 rounded-4 bg-white border d-flex align-items-center justify-content-between" style="box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center gap-2.5">
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-secondary-subtle text-secondary" style="width: 30px; height: 30px;">
                    <i class="fa-solid fa-circle-info" style="font-size: 0.9rem;"></i>
                </div>
                <div>
                    <div class="fw-bold small text-dark">প্রয়োজন প্ল্যাটফর্ম (Proyojon)</div>
                    <div class="text-muted" style="font-size: 0.72rem;">সংস্করণ ২.৪.০ • অ্যান্ড্রয়েড ইঞ্জিন</div>
                </div>
            </div>
            <span class="badge rounded-pill bg-light text-secondary border fw-normal px-2 py-1" style="font-size: 0.72rem;">v2.4.0</span>
        </div>

        <button type="button" class="btn btn-primary w-100 rounded-pill py-2.5 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" data-bs-dismiss="offcanvas" style="font-size: 0.95rem;">
            <i class="fa-solid fa-check"></i>
            <span class="lang" data-en="Done" data-bn="সম্পন্ন হয়েছে">সম্পন্ন হয়েছে</span>
        </button>
    </div>
</div>

<style>
    #mobileSettingsModal .settings-opt-btn {
        background: transparent;
        color: #64748b;
    }
    #mobileSettingsModal .settings-opt-btn.active {
        background: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
    }
    [data-theme="dark"] #mobileSettingsModal {
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%) !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] #mobileSettingsModal .android-settings-card {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] #mobileSettingsModal .text-dark {
        color: #f8fafc !important;
    }
    [data-theme="dark"] #mobileSettingsModal .text-muted {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .android-pill-segmented {
        background: #0f172a !important;
    }
    [data-theme="dark"] #mobileSettingsModal .border-bottom {
        border-color: #334155 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .sheet-indicator {
        background: #475569 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
</style>

<script>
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
</script>
