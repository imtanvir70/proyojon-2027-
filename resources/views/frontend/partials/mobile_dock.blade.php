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
        <div class="nav-icon-wrap">
            <i class="fa-duotone fa-solid fa-house-chimney"></i>
        </div>
        <span class="nav-label lang" data-en="Home" data-bn="হোম">হোম</span>
    </a>

    <!-- 2. [রক্তদান] -->
    <button type="button" class="nav-item {{ request()->is('blood*') ? 'active' : '' }}" data-dock-prefix="/blood" data-bs-toggle="offcanvas" data-bs-target="#bloodDockMenu" aria-label="Blood">
        <div class="nav-icon-wrap">
            <i class="fa-duotone fa-solid fa-droplet"></i>
        </div>
        <span class="nav-label lang" data-en="Blood" data-bn="রক্তদান">রক্তদান</span>
    </button>

    <!-- 3. [সেবা] -->
    <button type="button" class="nav-item {{ request()->is('services*') ? 'active' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#moreServicesMenu" aria-label="Services">
        <div class="nav-icon-wrap">
            <i class="fa-duotone fa-solid fa-grid-2"></i>
        </div>
        <span class="nav-label lang" data-en="Services" data-bn="সেবা">সেবা</span>
    </button>

    <!-- 4. [জরুরি সন্ধান] -->
    <a href="{{ url('/missing') }}" class="nav-item {{ request()->is('missing*') ? 'active' : '' }}" aria-label="Missing Trace">
        <div class="nav-icon-wrap">
            <i class="fa-duotone fa-solid fa-bullhorn"></i>
        </div>
        <span class="nav-label lang" data-en="Missing" data-bn="সন্ধান">সন্ধান</span>
    </a>

    <!-- 5. [প্রোফাইল] -->
    <a href="{{ url('/profile') }}" class="nav-item {{ (request()->is('profile*') || request()->is('login*')) ? 'active' : '' }}" aria-label="Profile">
        <div class="nav-icon-wrap">
            @if($loggedUser && !empty($loggedUser->avatar))
                <img src="{{ $loggedUser->avatar }}" alt="Profile" class="nav-profile-img" referrerpolicy="no-referrer">
            @else
                <i class="fa-duotone fa-solid fa-circle-user"></i>
            @endif
        </div>
        <span class="nav-label lang" data-en="Profile" data-bn="প্রোফাইল">প্রোফাইল</span>
    </a>
</nav>

<!-- SERVICES OFFCANVAS BOTTOM SHEET -->
<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="moreServicesMenu" aria-labelledby="moreServicesMenuLabel">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-header pt-1 px-4 pb-3 border-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <h5 class="offcanvas-title fw-bold mb-0 lang" id="moreServicesMenuLabel" data-en="All Services" data-bn="সকল সেবাসমূহ">সকল সেবাসমূহ</h5>
            <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold px-2 py-1" style="font-size: 0.72rem;">১০টি সেবা</span>
        </div>
        <button type="button" class="btn-close-sheet" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="offcanvas-body px-4 pt-0 pb-3">
        <div class="row g-3">
            <div class="col-4">
                <a href="{{ url('/services/police') }}" class="service-sheet-card {{ request()->is('services/police*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-police">
                        <i class="fa-duotone fa-solid fa-shield-halved"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Police" data-bn="পুলিশ">পুলিশ</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/ambulance') }}" class="service-sheet-card {{ request()->is('services/ambulance*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-ambulance">
                        <i class="fa-duotone fa-solid fa-truck-medical"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/fire_service') }}" class="service-sheet-card {{ request()->is('services/fire_service*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-fire">
                        <i class="fa-duotone fa-solid fa-fire-extinguisher"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Fire Service" data-bn="ফায়ার">ফায়ার</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/blood') }}" class="service-sheet-card {{ request()->is('blood*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-blood">
                        <i class="fa-duotone fa-solid fa-droplet"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Blood" data-bn="রক্ত">রক্ত</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/hospital') }}" class="service-sheet-card {{ request()->is('services/hospital*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-hospital">
                        <i class="fa-duotone fa-solid fa-hospital"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Hospitals" data-bn="হাসপাতাল">হাসপাতাল</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/pharmacy') }}" class="service-sheet-card {{ request()->is('services/pharmacy*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-pharmacy">
                        <i class="fa-duotone fa-solid fa-prescription-bottle-medical"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Pharmacy" data-bn="ফার্মেসি">ফার্মেসি</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/traffic') }}" class="service-sheet-card {{ request()->is('traffic*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-traffic">
                        <i class="fa-duotone fa-solid fa-traffic-light"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Traffic" data-bn="ট্রাফিক">ট্রাফিক</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/missing') }}" class="service-sheet-card {{ request()->is('missing*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-missing">
                        <i class="fa-duotone fa-solid fa-bullhorn"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Missing" data-bn="সন্ধান">সন্ধান</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/map') }}" class="service-sheet-card {{ request()->is('map*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-map">
                        <i class="fa-duotone fa-solid fa-map-location-dot"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Live Map" data-bn="লাইভ ম্যাপ">লাইভ ম্যাপ</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/family/members') }}" class="service-sheet-card {{ request()->is('family*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-family">
                        <i class="fa-duotone fa-solid fa-shield-heart"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Family Circle" data-bn="ফ্যামিলি">ফ্যামিলি</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- BLOOD BANK OFFCANVAS BOTTOM SHEET -->
<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="bloodDockMenu" aria-labelledby="bloodDockMenuLabel">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-header pt-1 px-4 pb-3 border-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <h5 class="offcanvas-title fw-bold mb-0 lang" id="bloodDockMenuLabel" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক</h5>
            <span class="badge rounded-pill bg-danger-subtle text-danger fw-bold px-2 py-1" style="font-size: 0.72rem;">৫টি অপশন</span>
        </div>
        <button type="button" class="btn-close-sheet" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="offcanvas-body px-4 pt-0 pb-3">
        <div class="row g-3">
            <div class="col-12">
                <a href="{{ route('blood.donor.profile') }}" class="service-sheet-card flex-row justify-content-between px-3 py-2 {{ request()->is('blood/donor-profile*') ? 'active' : '' }}" style="min-height: 64px; text-align: left !important; background: linear-gradient(135deg, rgba(220, 38, 38, 0.08), rgba(239, 68, 68, 0.03)); border: 1px solid rgba(220, 38, 38, 0.22);">
                    <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                        <div class="service-icon-box bg-blood mb-0 flex-shrink-0">
                            <i class="fa-solid fa-hand-holding-droplet"></i>
                        </div>
                        <div class="min-w-0 flex-grow-1" style="text-align: left !important;">
                            <span class="service-card-title d-block fw-bold lang" style="text-align: left !important;" data-en="I am a Donor" data-bn="আমি ডোনার">আমি ডোনার</span>
                            <small class="text-sub d-block text-truncate lang" style="font-size: 0.74rem; text-align: left !important;" data-en="Blood group, last donation & health info" data-bn="ব্লাড গ্রুপ, শেষ রক্তদান ও স্বাস্থ্য তথ্য">ব্লাড গ্রুপ, শেষ রক্তদান ও স্বাস্থ্য তথ্য</small>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-danger opacity-75 flex-shrink-0 ms-2"></i>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ url('/blood') }}" class="service-sheet-card {{ request()->is('blood') ? 'active' : '' }}">
                    <div class="service-icon-box bg-blood">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Blood Bank Hub" data-bn="ব্লাড ব্যাংক হাব">ব্লাড ব্যাংক হাব</span>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ url('/blood/donors') }}" class="service-sheet-card {{ request()->is('blood/donors*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-ambulance">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Find Ready Donors" data-bn="রক্তদাতা খুঁজুন">রক্তদাতা খুঁজুন</span>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ url('/blood/requests') }}" class="service-sheet-card {{ request()->is('blood/requests') ? 'active' : '' }}">
                    <div class="service-icon-box bg-fire">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Urgent Requests" data-bn="জরুরি রক্তের আবেদন">জরুরি রক্তের আবেদন</span>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ route('blood.request.create') }}" class="service-sheet-card {{ request()->is('blood/request/create*') ? 'active' : '' }}">
                    <div class="service-icon-box bg-pharmacy">
                        <i class="fa-solid fa-plus-circle"></i>
                    </div>
                    <span class="service-card-title lang" data-en="Post Request" data-bn="আবেদন পোস্ট করুন">আবেদন পোস্ট করুন</span>
                </a>
            </div>
        </div>
    </div>
</div>

