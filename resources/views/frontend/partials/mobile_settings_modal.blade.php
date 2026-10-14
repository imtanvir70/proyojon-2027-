<!-- MOBILE SETTINGS BOTTOM SHEET (OFFCANVAS) -->
<div class="offcanvas offcanvas-bottom bottom-sheet h-auto" tabindex="-1" id="mobileSettingsModal" aria-labelledby="mobileSettingsModalLabel">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-header pt-0 px-4 pb-2 border-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div class="settings-modal-icon-wrap">
                <i class="fa-duotone fa-solid fa-sliders text-info"></i>
            </div>
            <div>
                <h5 class="offcanvas-title fw-bold mb-0 lang" id="mobileSettingsModalLabel" data-en="Settings" data-bn="সেটিংস ও পছন্দ">সেটিংস ও পছন্দ</h5>
                <p class="text-muted small mb-0 lang" data-en="Customize language and theme" data-bn="ভাষা ও থিম পরিবর্তন করুন">ভাষা ও থিম পরিবর্তন করুন</p>
            </div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4 pt-1 pb-4">
        <!-- 1. Language Section -->
        <div class="settings-group-card mb-3 p-3 rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fw-bold small d-flex align-items-center gap-2">
                    <i class="fa-duotone fa-solid fa-language text-primary fs-5"></i>
                    <span class="lang" data-en="Display Language" data-bn="ভাষা নির্বাচন">ভাষা নির্বাচন</span>
                </span>
                <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold px-2 py-1" style="font-size: 0.72rem;" id="activeLangBadge">বাংলা</span>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <button type="button" class="btn w-100 py-2 rounded-3 fw-bold settings-opt-btn" id="btnLangBn" onclick="selectAppLang('bn')">
                        <span class="d-flex align-items-center justify-content-center gap-2">
                            <span>🇧🇩 বাংলা</span>
                        </span>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn w-100 py-2 rounded-3 fw-bold settings-opt-btn" id="btnLangEn" onclick="selectAppLang('en')">
                        <span class="d-flex align-items-center justify-content-center gap-2">
                            <span>🇺🇸 English</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Theme Section -->
        <div class="settings-group-card mb-3 p-3 rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="fw-bold small d-flex align-items-center gap-2">
                    <i class="fa-duotone fa-solid fa-circle-half-stroke text-warning fs-5"></i>
                    <span class="lang" data-en="Appearance" data-bn="থিম মোড">থিম মোড</span>
                </span>
                <span class="badge rounded-pill bg-warning-subtle text-dark fw-bold px-2 py-1" style="font-size: 0.72rem;" id="activeThemeBadge">লাইট</span>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <button type="button" class="btn w-100 py-2 rounded-3 fw-bold settings-opt-btn" id="btnThemeLight" onclick="selectAppTheme('light')">
                        <i class="fa-duotone fa-solid fa-sun-bright text-warning me-1"></i> <span class="lang" data-en="Light" data-bn="লাইট">লাইট</span>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn w-100 py-2 rounded-3 fw-bold settings-opt-btn" id="btnThemeDark" onclick="selectAppTheme('dark')">
                        <i class="fa-duotone fa-solid fa-moon-stars text-info me-1"></i> <span class="lang" data-en="Dark" data-bn="ডার্ক">ডার্ক</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Done Button -->
        <button type="button" class="btn btn-primary w-100 rounded-pill py-2 fw-bold mt-2" data-bs-dismiss="offcanvas">
            <span class="lang" data-en="Done" data-bn="ঠিক আছে">ঠিক আছে</span>
        </button>
    </div>
</div>

<script>
    window.selectAppLang = function(lang) {
        if (typeof window.changeLang === 'function') {
            window.changeLang(lang);
        } else {
            localStorage.setItem('app_lang', lang);
            document.documentElement.setAttribute('lang', lang);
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
        window.updateSettingsUI();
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
