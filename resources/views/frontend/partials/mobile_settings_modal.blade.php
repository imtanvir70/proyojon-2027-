<div class="offcanvas offcanvas-bottom bottom-sheet" tabindex="-1" id="mobileSettingsModal" aria-labelledby="mobileSettingsModalLabel" style="height: 82vh !important; max-height: 82vh !important; border-top-left-radius: 30px !important; border-top-right-radius: 30px !important;">
    <div class="sheet-indicator mx-auto mt-2 mb-1"></div>

    <div class="offcanvas-header pt-2 px-4 pb-3 border-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="settings-header-orb d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-sliders"></i>
            </div>
            <div>
                <h5 class="offcanvas-title fw-bold mb-0 lang" id="mobileSettingsModalLabel" data-en="App Settings" data-bn="অ্যাপ সেটিংস">অ্যাপ সেটিংস</h5>
                <p class="settings-subtitle small mb-0 lang" data-en="Preferences, alerts & legal" data-bn="থিম, ভাষা, অ্যালার্ট ও নীতিমালা">থিম, ভাষা, অ্যালার্ট ও নীতিমালা</p>
            </div>
        </div>
        <button type="button" class="settings-close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="offcanvas-body px-4 pt-1 pb-4 overflow-y-auto">
        <div class="android-settings-card mb-3 p-3 rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-primary-subtle text-primary">
                        <i class="fa-solid fa-language"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Display Language" data-bn="ভাষা নির্বাচন">ভাষা নির্বাচন</div>
                        <div class="settings-desc lang" data-en="Choose Bengali or English" data-bn="বাংলা অথবা ইংরেজি নির্বাচন করুন">বাংলা অথবা ইংরেজি নির্বাচন করুন</div>
                    </div>
                </div>
                <span class="settings-pill-badge" id="activeLangBadge">বাংলা</span>
            </div>

            <div class="android-pill-segmented p-1 rounded-3 d-flex gap-2">
                <button type="button" class="btn flex-fill py-2 rounded-3 fw-bold settings-opt-btn border-0 d-inline-flex align-items-center justify-content-center gap-2" id="btnLangBn" onclick="selectAppLang('bn')">
                    <span>🇧🇩 বাংলা</span>
                    <i class="fa-solid fa-circle-check settings-active-check"></i>
                </button>
                <button type="button" class="btn flex-fill py-2 rounded-3 fw-bold settings-opt-btn border-0 d-inline-flex align-items-center justify-content-center gap-2" id="btnLangEn" onclick="selectAppLang('en')">
                    <span>🇺🇸 English</span>
                    <i class="fa-solid fa-circle-check settings-active-check"></i>
                </button>
            </div>
        </div>

        <div class="android-settings-card mb-3 p-3 rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-warning-subtle text-warning">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Appearance" data-bn="ডিসপ্লে থিম">ডিসপ্লে থিম</div>
                        <div class="settings-desc lang" data-en="Comfortable day & night modes" data-bn="দিন ও রাতের জন্য মানানসই থিম">দিন ও রাতের জন্য মানানসই থিম</div>
                    </div>
                </div>
                <span class="settings-pill-badge" id="activeThemeBadge">লাইট</span>
            </div>

            <div class="android-pill-segmented p-1 rounded-3 d-flex gap-2">
                <button type="button" class="btn flex-fill py-2 rounded-3 fw-bold settings-opt-btn border-0 d-inline-flex align-items-center justify-content-center gap-2" id="btnThemeLight" onclick="selectAppTheme('light')">
                    <i class="fa-solid fa-sun text-warning"></i> <span class="lang" data-en="Light" data-bn="লাইট">লাইট</span>
                    <i class="fa-solid fa-circle-check settings-active-check"></i>
                </button>
                <button type="button" class="btn flex-fill py-2 rounded-3 fw-bold settings-opt-btn border-0 d-inline-flex align-items-center justify-content-center gap-2" id="btnThemeDark" onclick="selectAppTheme('dark')">
                    <i class="fa-solid fa-moon text-info"></i> <span class="lang" data-en="Dark" data-bn="ডার্ক">ডার্ক</span>
                    <i class="fa-solid fa-circle-check settings-active-check"></i>
                </button>
            </div>
        </div>

        <div class="android-settings-card mb-3 px-3 py-2 rounded-4">
            <div class="d-flex align-items-center justify-content-between py-2.5 settings-divider" style="padding-top: 10px !important; padding-bottom: 12px !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-danger-subtle text-danger">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Emergency Alert Sound" data-bn="জরুরি অ্যালার্ট সাউন্ড">জরুরি অ্যালার্ট সাউন্ড</div>
                        <div class="settings-desc lang" data-en="Critical SOS siren & alerts" data-bn="সংকটকালীন সাইরেন ও সতর্কবার্তা">সংকটকালীন সাইরেন ও সতর্কবার্তা</div>
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input settings-switch" type="checkbox" role="switch" id="switchAppSound" checked onchange="toggleAppSound(this.checked)">
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between py-2.5" style="padding-top: 12px !important; padding-bottom: 10px !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Haptic Feedback" data-bn="হ্যাপটিক ভাইব্রেশন">হ্যাপটিক ভাইব্রেশন</div>
                        <div class="settings-desc lang" data-en="Tactile response on tap" data-bn="বাটন স্পর্শে প্রিমিয়াম কম্পন">বাটন স্পর্শে প্রিমিয়াম কম্পন</div>
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input settings-switch" type="checkbox" role="switch" id="switchAppHaptics" checked onchange="toggleAppHaptics(this.checked)">
                </div>
            </div>
        </div>

        <div class="android-settings-card mb-3 px-3 py-2 rounded-4">
            <a href="{{ route('privacy.policy') }}" class="settings-nav-row settings-divider text-decoration-none">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-info-subtle text-info">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Privacy Policy" data-bn="গোপনীয়তা নীতি">গোপনীয়তা নীতি</div>
                        <div class="settings-desc lang" data-en="Data safety & permissions" data-bn="ডেটা নিরাপত্তা ও পারমিশন">ডেটা নিরাপত্তা ও পারমিশন</div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right settings-chevron"></i>
            </a>

            <a href="{{ route('terms') }}" class="settings-nav-row text-decoration-none">
                <div class="d-flex align-items-center gap-3">
                    <div class="settings-row-icon bg-secondary-subtle text-secondary">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <div>
                        <div class="fw-bold small settings-title lang" data-en="Terms & Conditions" data-bn="শর্তাবলী ও নীতিমালা">শর্তাবলী ও নীতিমালা</div>
                        <div class="settings-desc lang" data-en="Rules & emergency notice" data-bn="ব্যবহারবিধি ও নির্দেশিকা">ব্যবহারবিধি ও নির্দেশিকা</div>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right settings-chevron"></i>
            </a>
        </div>

        <a href="{{ route('delete.account') }}" id="settingsDeleteAccountRow" onclick="return confirmDeleteAccountNavigation(event, '{{ route('delete.account') }}', {{ (auth()->check() || session()->has('user_id')) ? 'true' : 'false' }});" class="android-settings-card settings-destructive-card mb-3 p-3 rounded-4 d-flex align-items-center justify-content-between text-decoration-none">
            <div class="d-flex align-items-center gap-3">
                <div class="settings-row-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>
                <div>
                    <div class="fw-bold small text-danger lang" data-en="Delete Account" data-bn="অ্যাকাউন্ট ডিলিট">অ্যাকাউন্ট ডিলিট</div>
                    <div class="settings-desc lang" data-en="Permanently remove your data" data-bn="স্থায়ীভাবে অ্যাকাউন্ট ও ডেটা মুছুন">স্থায়ীভাবে অ্যাকাউন্ট ও ডেটা মুছুন</div>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right text-danger" style="font-size: 0.78rem;"></i>
        </a>

        <div class="android-settings-card mb-3 p-3 rounded-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" style="width: 34px; height: 34px; border-radius: 10px; object-fit: cover; flex-shrink: 0;">
                <div>
                    <div class="fw-bold small settings-title lang" data-en="Proyojon Platform" data-bn="প্রয়োজন প্ল্যাটফর্ম (Proyojon)">প্রয়োজন প্ল্যাটফর্ম (Proyojon)</div>
                    <div class="settings-desc">SolveIT BD • Emergency Network</div>
                </div>
            </div>
            <span class="settings-version-pill">v{{ config('app.version', '7.4') }}</span>
        </div>

        <button type="button" class="btn settings-done-btn w-100 rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2" data-bs-dismiss="offcanvas">
            <i class="fa-solid fa-check"></i>
            <span class="lang" data-en="Done" data-bn="সম্পন্ন হয়েছে">সম্পন্ন হয়েছে</span>
        </button>
    </div>
</div>

<style>
    #mobileSettingsModal {
        background: #f4f6f9 !important;
        color: #0f172a;
    }
    #mobileSettingsModal .sheet-indicator {
        width: 44px;
        height: 4px;
        background: #cbd5e1;
        border-radius: 99px;
    }
    #mobileSettingsModal .settings-header-orb {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #ffffff;
        font-size: 1.05rem;
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
    }
    #mobileSettingsModal .settings-subtitle {
        color: #64748b;
        font-size: 0.76rem;
    }
    #mobileSettingsModal .settings-close-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }
    #mobileSettingsModal .android-settings-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }
    #mobileSettingsModal .settings-row-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    #mobileSettingsModal .settings-title {
        color: #0f172a;
    }
    #mobileSettingsModal .settings-desc {
        color: #64748b;
        font-size: 0.72rem;
    }
    #mobileSettingsModal .settings-pill-badge {
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 0.71rem;
        font-weight: 700;
    }
    #mobileSettingsModal .android-pill-segmented {
        background: #f1f5f9;
    }
    #mobileSettingsModal .settings-opt-btn {
        background: rgba(15, 23, 42, 0.04);
        color: #475569;
        font-size: 0.84rem;
        transition: all 0.2s ease;
    }
    #mobileSettingsModal .settings-active-check {
        display: none;
        font-size: 0.78rem;
    }
    #mobileSettingsModal .settings-opt-btn.active {
        background: #dc2626 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.28);
    }
    #mobileSettingsModal .settings-opt-btn.active .settings-active-check {
        display: inline-block;
    }
    #mobileSettingsModal .settings-opt-btn.active i.text-warning,
    #mobileSettingsModal .settings-opt-btn.active i.text-info {
        color: #ffffff !important;
    }
    #mobileSettingsModal .settings-destructive-card {
        background: #fff5f5 !important;
        border: 1px solid rgba(220, 38, 38, 0.2) !important;
    }
    #mobileSettingsModal .settings-divider {
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }
    #mobileSettingsModal .settings-switch {
        width: 2.35rem;
        height: 1.3rem;
        cursor: pointer;
    }
    #mobileSettingsModal .settings-switch:checked {
        background-color: #dc2626;
        border-color: #dc2626;
    }
    #mobileSettingsModal .settings-nav-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 0;
        transition: opacity 0.15s ease;
    }
    #mobileSettingsModal .settings-nav-row:active {
        opacity: 0.7;
    }
    #mobileSettingsModal .settings-chevron {
        color: #94a3b8;
        font-size: 0.76rem;
    }
    #mobileSettingsModal .settings-version-pill {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    #mobileSettingsModal .settings-done-btn {
        background: #0f172a;
        color: #ffffff;
        font-size: 0.92rem;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.18);
    }
    [data-theme="dark"] #mobileSettingsModal {
        background: #0b0e14 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] #mobileSettingsModal .sheet-indicator {
        background: #334155 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-close-btn {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }
    [data-theme="dark"] #mobileSettingsModal .android-settings-card {
        background: #151922 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-title {
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-desc,
    [data-theme="dark"] #mobileSettingsModal .settings-subtitle {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .android-pill-segmented {
        background: #0b0e14 !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-opt-btn {
        background: rgba(255, 255, 255, 0.04);
        color: #94a3b8;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-destructive-card {
        background: rgba(220, 38, 38, 0.1) !important;
        border-color: rgba(248, 113, 113, 0.24) !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-divider {
        border-bottom-color: rgba(255, 255, 255, 0.07) !important;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-version-pill {
        background: #1e2433;
        border-color: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }
    [data-theme="dark"] #mobileSettingsModal .settings-done-btn {
        background: #dc2626;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.3);
    }
</style>
