<header id="topHeader" class="mobile-app-header d-lg-none">
    <div class="mobile-header-inner d-flex align-items-center justify-content-between w-100 h-100">
        <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-1">
            <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" class="mobile-brand-badge">
            <span class="brand-title-bn lang" data-en="Proyojon" data-bn="প্রয়োজন">প্রয়োজন</span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('map') }}" class="mobile-nav-icon-btn text-decoration-none d-inline-flex align-items-center justify-content-center" aria-label="Live Map" title="লাইভ ম্যাপ">
                <i class="fa-solid fa-map-location-dot"></i>
            </a>
            <button type="button" class="btn-mobile-header-setting" data-bs-toggle="offcanvas" data-bs-target="#mobileSettingsModal" aria-label="Settings" title="সেটিংস">
                <i class="fa-solid fa-gear"></i>
            </button>
        </div>
    </div>
</header>
