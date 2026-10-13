<!-- FIXED TOP HEADER (MOBILE) -->
<header id="topHeader" class="mobile-app-header d-lg-none">
    <div class="mobile-header-inner d-flex align-items-center justify-content-between px-3 py-2 w-100">
        <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
            <span class="brand-title-bn">প্রয়োজন</span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <!-- Settings Button (Triggers Mobile Settings Bottom Sheet) -->
            <button type="button" class="btn-mobile-header-setting" data-bs-toggle="offcanvas" data-bs-target="#mobileSettingsModal" aria-label="Settings" title="সেটিংস">
                <i class="fa-duotone fa-solid fa-gear"></i>
            </button>
        </div>
    </div>
</header>
