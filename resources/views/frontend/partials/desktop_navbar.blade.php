@php
    $loggedUser = $loggedUser ?? null;
    if(!$loggedUser && session()->has('user_id')){
        $loggedUser = \Illuminate\Support\Facades\DB::table('users')->where('id', session('user_id'))->first();
    }
@endphp

<!-- FIXED DESKTOP NAVBAR -->
<header class="desktop-navbar d-none d-lg-block">
    <div class="desktop-nav-inner">
        <!-- Brand -->
        <a href="{{ url('/') }}" class="desktop-brand text-decoration-none d-flex align-items-center gap-2">
            <span class="desktop-brand-badge"><i class="fa-solid fa-heart-pulse"></i></span>
            <span class="desktop-brand-title">Proyojon</span>
        </a>

        <!-- Minimal Nav Links -->
        <nav class="d-flex align-items-center gap-2">
            <a href="{{ url('/') }}" class="nav-minimal-link {{ request()->is('/') ? 'active' : '' }}">
                <span class="lang" data-en="Home" data-bn="হোম">Home</span>
            </a>
            
            <div class="dropdown">
                <a href="#" class="nav-minimal-link dropdown-toggle {{ request()->is('services*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="lang" data-en="Services" data-bn="সেবাসমূহ">Services</span>
                </a>
                <ul class="dropdown-menu desktop-dropdown-menu p-2">
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/services/police') }}"><i class="fa-solid fa-building-shield text-warning me-2"></i> <span class="lang" data-en="Police Stations" data-bn="পুলিশ স্টেশন">Police Stations</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/services/ambulance') }}"><i class="fa-solid fa-truck-medical text-primary me-2"></i> <span class="lang" data-en="Ambulances" data-bn="অ্যাম্বুলেন্স">Ambulances</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/services/fire_service') }}"><i class="fa-solid fa-fire-extinguisher text-danger me-2"></i> <span class="lang" data-en="Fire Services" data-bn="ফায়ার সার্ভিস">Fire Services</span></a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/services/hospital') }}"><i class="fa-solid fa-hospital text-info me-2"></i> <span class="lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospitals</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/services/pharmacy') }}"><i class="fa-solid fa-prescription-bottle-medical text-success me-2"></i> <span class="lang" data-en="Pharmacies" data-bn="ফার্মেসি">Pharmacies</span></a></li>
                </ul>
            </div>

            <div class="dropdown">
                <a href="{{ url('/blood') }}" class="nav-minimal-link dropdown-toggle {{ request()->is('blood*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">Blood Bank</span>
                </a>
                <ul class="dropdown-menu desktop-dropdown-menu p-2">
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/blood') }}"><i class="fa-solid fa-heart-pulse text-danger me-2"></i> <span class="lang" data-en="Blood Bank Hub" data-bn="ব্লাড ব্যাংক হাব">Blood Bank Hub</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/blood/donors') }}"><i class="fa-solid fa-users text-primary me-2"></i> <span class="lang" data-en="Find Donors" data-bn="রক্তদাতা খুঁজুন">Find Donors</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/blood/requests') }}"><i class="fa-solid fa-hand-holding-heart text-danger me-2"></i> <span class="lang" data-en="Blood Requests" data-bn="রক্তের আবেদন">Blood Requests</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ route('blood.request.create') }}"><i class="fa-solid fa-plus-circle text-success me-2"></i> <span class="lang" data-en="Create Request" data-bn="আবেদন করুন">Create Request</span></a></li>
                </ul>
            </div>

            <a href="{{ url('/traffic') }}" class="nav-minimal-link {{ request()->is('traffic*') ? 'active' : '' }}">
                <i class="fa-solid fa-traffic-light text-warning me-1"></i> <span class="lang" data-en="Traffic" data-bn="ট্রাফিক">Traffic</span>
            </a>

            <a href="{{ url('/missing') }}" class="nav-minimal-link {{ request()->is('missing*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn text-danger me-1"></i> <span class="lang" data-en="Missing" data-bn="সন্ধান">Missing</span>
            </a>

            <a href="tel:999" class="nav-minimal-link text-danger fw-bold">
                <span class="lang" data-en="999 Hotline" data-bn="৯৯৯ হটলাইন">999 Hotline</span>
            </a>
        </nav>

        <!-- Minimal Utilities & Auth -->
        <div class="d-flex align-items-center gap-2">
            <!-- Clean Text Lang Toggle -->
            <button class="nav-minimal-btn" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLangDesktop" title="Switch Language">
                BN
            </button>

            <!-- Clean Icon Theme Toggle -->
            <button class="nav-minimal-btn theme-toggle-btn" onclick="toggleTheme()" title="Toggle Theme" style="width: 34px; height: 34px; padding: 0; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-moon"></i>
            </button>

            <!-- Clean Auth -->
            @if($loggedUser)
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle nav-user-chip" data-bs-toggle="dropdown">
                        <img src="{{ $loggedUser->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($loggedUser->name).'&background=random' }}" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                        <span class="small fw-semibold text-truncate" style="max-width: 100px;">{{ $loggedUser->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end desktop-dropdown-menu p-2">
                        <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/profile') }}"><i class="fa-regular fa-user me-2"></i> <span class="lang" data-en="My Profile" data-bn="আমার প্রোফাইল">My Profile</span></a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 py-2 small fw-semibold text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> <span class="lang" data-en="Logout" data-bn="লগআউট">Logout</span></button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ url('/login') }}" class="btn-minimal-login ms-1">
                    <span class="lang" data-en="Sign In" data-bn="লগিন">Sign In</span>
                </a>
            @endif
        </div>
    </div>
</header>

