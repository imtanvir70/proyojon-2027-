@php
    $loggedUser = $loggedUser ?? null;
    if(!$loggedUser && session()->has('user_id')){
        $loggedUser = \Illuminate\Support\Facades\DB::table('users')->where('id', session('user_id'))->first();
    }
@endphp

<!-- FIXED BOTTOM DOCK (MOBILE) -->
<nav class="bottom-nav mobile-app-dock">
    <!-- 1. [হোম] -->
    <a href="{{ url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}" aria-label="Home">
        <i class="fa-duotone fa-solid fa-house-chimney {{ request()->is('/') ? 'fa-bounce' : '' }}"></i>
        <span class="nav-label lang" data-en="Home" data-bn="হোম">হোম</span>
    </a>

    <!-- 2. [ট্রাফিক] -->
    <a href="{{ url('/traffic') }}" class="nav-item {{ request()->is('traffic*') ? 'active' : '' }}" aria-label="Traffic">
        <i class="fa-duotone fa-solid fa-traffic-light {{ request()->is('traffic*') ? 'fa-fade' : '' }}"></i>
        <span class="nav-label lang" data-en="Traffic" data-bn="ট্রাফিক">ট্রাফিক</span>
    </a>

    <!-- 3. [সেবা] -->
    <button type="button" class="nav-item {{ request()->is('services*') ? 'active' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#moreServicesMenu" aria-label="Services">
        <i class="fa-duotone fa-solid fa-grid-2"></i>
        <span class="nav-label lang" data-en="Services" data-bn="সেবা">সেবা</span>
    </button>

    <!-- 4. [রক্তদান] -->
    <a href="{{ url('/blood') }}" class="nav-item {{ request()->is('blood*') ? 'active' : '' }}" aria-label="Blood">
        <i class="fa-duotone fa-solid fa-droplet text-danger {{ request()->is('blood*') ? 'fa-beat' : '' }}"></i>
        <span class="nav-label lang" data-en="Blood" data-bn="রক্তদান">রক্তদান</span>
    </a>

    <!-- 5. [প্রোফাইল] -->
    <a href="{{ url('/profile') }}" class="nav-item {{ (request()->is('profile*') || request()->is('login*')) ? 'active' : '' }}" aria-label="Profile">
        @if($loggedUser && !empty($loggedUser->avatar))
            <img src="{{ $loggedUser->avatar }}" alt="Profile" class="nav-profile-img" referrerpolicy="no-referrer">
        @else
            <i class="fa-duotone fa-solid fa-circle-user {{ (request()->is('profile*') || request()->is('login*')) ? 'fa-beat-fade' : '' }}"></i>
        @endif
        <span class="nav-label lang" data-en="Profile" data-bn="প্রোফাইল">প্রোফাইল</span>
    </a>
</nav>

<!-- SERVICES OFFCANVAS BOTTOM SHEET -->
<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="moreServicesMenu">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-body px-4 pt-0">
        <h5 class="fw-bold mb-4 lang" data-en="All Services" data-bn="সকল সেবাসমূহ">All Services</h5>
        <div class="row g-3">
            <div class="col-4">
                <a href="{{ url('/services/police') }}" class="service-grid-item text-warning {{ request()->is('services/police*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-light fa-building-shield fa-jello"></i>
                    <span class="small fw-bold text-dark lang" data-en="Police" data-bn="পুলিশ">Police</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/ambulance') }}" class="service-grid-item text-primary {{ request()->is('services/ambulance*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-light fa-truck-medical fa-buzz"></i>
                    <span class="small fw-bold text-dark lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">Ambulance</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/fire_service') }}" class="service-grid-item text-danger {{ request()->is('services/fire_service*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-thin fa-fire-extinguisher fa-wag"></i>
                    <span class="small fw-bold text-dark lang" data-en="Fire Service" data-bn="ফায়ার">Fire Service</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/blood') }}" class="service-grid-item text-danger {{ request()->is('blood*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-thin fa-droplet fa-float"></i>
                    <span class="small fw-bold text-dark lang" data-en="Blood" data-bn="রক্ত">Blood</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/hospital') }}" class="service-grid-item text-info {{ request()->is('services/hospital*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-solid fa-hospital fa-fade"></i>
                    <span class="small fw-bold text-dark lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospitals</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/pharmacy') }}" class="service-grid-item text-success {{ request()->is('services/pharmacy*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-solid fa-prescription-bottle-medical fa-flip"></i>
                    <span class="small fw-bold text-dark lang" data-en="Pharmacy" data-bn="ফার্মেসি">Pharmacy</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/sos/feed') }}" class="service-grid-item text-danger {{ request()->is('sos/feed*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-solid fa-tower-broadcast fa-wag"></i>
                    <span class="small fw-bold text-dark lang" data-en="SOS Feed" data-bn="এসওএস ফিড">SOS Feed</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/hotlines') }}" class="service-grid-item text-primary {{ request()->is('hotlines*') ? 'active' : '' }}">
                    <i class="fa-duotone fa-solid fa-phone-volume fa-shake"></i>
                    <span class="small fw-bold text-dark lang" data-en="Hotlines" data-bn="হটলাইন">Hotlines</span>
                </a>
            </div>

            <div class="col-4">
                <a href="{{ url('/traffic') }}" class="service-grid-item text-warning {{ request()->is('traffic*') ? 'active' : '' }}">
                    <i class="fa-solid fa-traffic-light fa-fade"></i>
                    <span class="small fw-bold text-dark lang" data-en="Traffic" data-bn="ট্রাফিক">Traffic</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/missing') }}" class="service-grid-item text-danger {{ request()->is('missing*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bullhorn fa-shake"></i>
                    <span class="small fw-bold text-dark lang" data-en="Missing" data-bn="সন্ধান">Missing</span>
                </a>
            </div>
        </div>
    </div>
</div>

