@php
    $loggedUser = $loggedUser ?? null;
    if(!$loggedUser && session()->has('user_id')){
        $loggedUser = \Illuminate\Support\Facades\DB::table('users')->where('id', session('user_id'))->first();
    }
@endphp


<header class="desktop-navbar d-none d-lg-block">
    <div class="site-main-container h-100 d-flex align-items-center justify-content-between gap-3">
        
        <a href="{{ url('/') }}" class="desktop-brand text-decoration-none d-flex align-items-center gap-1 flex-shrink-0" style="margin-top: -5px;">
            <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" class="desktop-brand-badge">
            <span class="desktop-brand-title lang" data-en="Proyojon" data-bn="প্রয়োজন">প্রয়োজন</span>
        </a>

        <nav class="desktop-nav-pill-group d-flex align-items-center">
            <a href="{{ url('/') }}" class="nav-minimal-link {{ request()->is('/') ? 'active' : '' }}">
                <i class="fa-solid fa-house text-danger me-1"></i> <span class="lang" data-en="Home" data-bn="হোম">হোম</span>
            </a>
            
            <div class="dropdown">
                <a href="#" class="nav-minimal-link dropdown-toggle {{ request()->is('services*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-layer-group text-primary me-1"></i> <span class="lang" data-en="Services" data-bn="জরুরি সেবা">জরুরি সেবা</span>
                </a>
                <ul class="dropdown-menu desktop-dropdown-menu p-2 shadow-lg">
                    <li>
                        <a class="dropdown-item" href="{{ url('/services') }}">
                            <span class="dd-icon-pill dd-blue"><i class="fa-solid fa-layer-group"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="All Services" data-bn="সকল সেবা">সকল সেবা</span>
                                <span class="dd-sub d-block lang" data-en="64-district verified directory" data-bn="৬৪ জেলার ভেরিফাইড ডিরেক্টরি">৬৪ জেলার ভেরিফাইড ডিরেক্টরি</span>
                            </span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1.5 opacity-25"></li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/services/ambulance') }}">
                            <span class="dd-icon-pill dd-blue"><i class="fa-solid fa-truck-medical"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Ambulances" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স</span>
                                <span class="dd-sub d-block lang" data-en="24/7 emergency transport" data-bn="২৪/৭ জরুরি গাড়ি সেবা">২৪/৭ জরুরি গাড়ি সেবা</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/services/fire_service') }}">
                            <span class="dd-icon-pill dd-red"><i class="fa-solid fa-fire-extinguisher"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Fire Services" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস</span>
                                <span class="dd-sub d-block lang" data-en="Fire & rescue stations" data-bn="ফায়ার স্টেশন ও উদ্ধার">ফায়ার স্টেশন ও উদ্ধার</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/services/hospital') }}">
                            <span class="dd-icon-pill dd-cyan"><i class="fa-solid fa-hospital"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Hospitals & ICU" data-bn="হাসপাতাল ও আইসিইউ">হাসপাতাল ও আইসিইউ</span>
                                <span class="dd-sub d-block lang" data-en="Emergency & critical care" data-bn="জরুরি বিভাগ ও চিকিৎসা">জরুরি বিভাগ ও চিকিৎসা</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/services/pharmacy') }}">
                            <span class="dd-icon-pill dd-green"><i class="fa-solid fa-prescription-bottle-medical"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="24/7 Pharmacies" data-bn="২৪/৭ ফার্মেসি">২৪/৭ ফার্মেসি</span>
                                <span class="dd-sub d-block lang" data-en="Round-the-clock medicine" data-bn="সবসময় খোলা ঔষধের দোকান">সবসময় খোলা ঔষধের দোকান</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/services/police') }}">
                            <span class="dd-icon-pill dd-amber"><i class="fa-solid fa-building-shield"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Police Stations" data-bn="থানা ও পুলিশ ফাঁড়ি">থানা ও পুলিশ ফাঁড়ি</span>
                                <span class="dd-sub d-block lang" data-en="Nearby law enforcement" data-bn="নিকটস্থ থানা ও সহায়তা">নিকটস্থ থানা ও সহায়তা</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="dropdown">
                <a href="{{ url('/blood') }}" class="nav-minimal-link dropdown-toggle {{ request()->is('blood*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-droplet text-danger me-1"></i> <span class="lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক</span>
                </a>
                <ul class="dropdown-menu desktop-dropdown-menu p-2 shadow-lg">
                    <li>
                        <a class="dropdown-item" href="{{ route('blood.donor.profile') }}">
                            <span class="dd-icon-pill dd-red"><i class="fa-solid fa-hand-holding-droplet"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="I am a Donor" data-bn="আমি ডোনার">আমি ডোনার</span>
                                <span class="dd-sub d-block lang" data-en="Blood group, history & health" data-bn="ব্লাড গ্রুপ, শেষ রক্তদান ও স্বাস্থ্য">ব্লাড গ্রুপ, শেষ রক্তদান ও স্বাস্থ্য</span>
                            </span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1 opacity-25"></li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/blood') }}">
                            <span class="dd-icon-pill dd-red"><i class="fa-solid fa-heart-pulse"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Blood Bank Hub" data-bn="ব্লাড ব্যাংক হাব">ব্লাড ব্যাংক হাব</span>
                                <span class="dd-sub d-block lang" data-en="Live requests & donors" data-bn="লাইভ আবেদন ও ডোনার">লাইভ আবেদন ও ডোনার</span>
                            </span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1.5 opacity-25"></li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/blood/donors') }}">
                            <span class="dd-icon-pill dd-blue"><i class="fa-solid fa-users"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Find Ready Donors" data-bn="রক্তদাতা খুঁজুন">রক্তদাতা খুঁজুন</span>
                                <span class="dd-sub d-block lang" data-en="Search by group & district" data-bn="গ্রুপ ও জেলা অনুযায়ী খুঁজুন">গ্রুপ ও জেলা অনুযায়ী খুঁজুন</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/blood/requests') }}">
                            <span class="dd-icon-pill dd-red"><i class="fa-solid fa-hand-holding-heart"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Urgent Blood Requests" data-bn="জরুরি রক্তের আবেদন">জরুরি রক্তের আবেদন</span>
                                <span class="dd-sub d-block lang" data-en="Active hospital needs" data-bn="চলমান জরুরি রক্তের চাহিদা">চলমান জরুরি রক্তের চাহিদা</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('blood.request.create') }}">
                            <span class="dd-icon-pill dd-green"><i class="fa-solid fa-plus-circle"></i></span>
                            <span>
                                <span class="dd-title d-block lang" data-en="Post Request" data-bn="আবেদন পোস্ট করুন">আবেদন পোস্ট করুন</span>
                                <span class="dd-sub d-block lang" data-en="Request blood urgently" data-bn="নতুন রক্তের আবেদন তৈরি করুন">নতুন রক্তের আবেদন তৈরি করুন</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <a href="{{ url('/traffic') }}" class="nav-minimal-link {{ request()->is('traffic*') ? 'active' : '' }}" title="ট্রাফিক">
                <i class="fa-solid fa-traffic-light text-warning me-1"></i> <span class="lang" data-en="Traffic" data-bn="ট্রাফিক">ট্রাফিক</span>
            </a>

            <a href="{{ url('/missing') }}" class="nav-minimal-link {{ request()->is('missing*') ? 'active' : '' }}" title="জরুরি সন্ধান">
                <i class="fa-solid fa-bullhorn text-danger me-1"></i> <span class="lang" data-en="Missing Trace" data-bn="জরুরি সন্ধান">জরুরি সন্ধান</span>
            </a>

            <a href="{{ route('map') }}" class="nav-minimal-link {{ request()->is('map*') ? 'active' : '' }}" title="লাইভ ম্যাপ">
                <i class="fa-solid fa-map-location-dot text-primary me-1"></i> <span class="lang" data-en="Live Map" data-bn="লাইভ ম্যাপ">লাইভ ম্যাপ</span>
            </a>
        </nav>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <a href="tel:999" class="desktop-nav-999-pill text-decoration-none d-inline-flex align-items-center gap-2" title="৯৯৯ জাতীয় জরুরি">
                <span class="nav-999-dot"></span>
                <span class="lang" data-en="999" data-bn="৯৯৯ হটলাইন">৯৯৯ হটলাইন</span>
            </a>

            <button type="button" class="nav-minimal-btn d-inline-flex align-items-center gap-1" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLangDesktop" title="Switch Language / ভাষা পরিবর্তন">
                <i class="fa-solid fa-globe"></i> <span id="desktopLangText">English</span>
            </button>

            <button type="button" class="nav-minimal-btn theme-toggle-btn d-inline-flex align-items-center justify-content-center" onclick="toggleTheme()" title="Toggle Theme" style="width: 36px; height: 36px; padding: 0;">
                <i class="fa-solid fa-moon"></i>
            </button>

            @if($loggedUser)
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle nav-user-chip" data-bs-toggle="dropdown">
                        <img src="{{ $loggedUser->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($loggedUser->name).'&background=random' }}" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                        <span class="small fw-semibold text-truncate" style="max-width: 110px;">{{ $loggedUser->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end desktop-dropdown-menu p-2 shadow-lg">
                        <li><a class="dropdown-item rounded-3 py-2 small fw-semibold" href="{{ url('/profile') }}"><i class="fa-regular fa-user me-2"></i> <span class="lang" data-en="My Profile" data-bn="আমার প্রোফাইল">আমার প্রোফাইল</span></a></li>
                        <li><hr class="dropdown-divider my-1 opacity-25"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 py-2 small fw-semibold text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> <span class="lang" data-en="Logout" data-bn="লগআউট">লগআউট</span></button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ url('/login') }}" class="btn-minimal-login d-inline-flex align-items-center gap-2">
                    <i class="fa-regular fa-circle-user"></i>
                    <span class="lang" data-en="Sign In" data-bn="লগইন">লগইন</span>
                </a>
            @endif
        </div>
    </div>
</header>
