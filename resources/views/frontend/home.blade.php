@extends('frontend.master')
@section('title', 'Proyojon: প্রয়োজন - বিপদের বন্ধু | জরুরি সেবা ও ব্লাড ব্যাংক')

@section('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="{{ asset('css/proyojon-home.css') }}?v={{ @filemtime(public_path('css/proyojon-home.css')) }}">
@endsection

@section('content')

<div class="d-lg-none">
    <div class="mobile-main-frame">
    
    <div class="row row-cols-2 mb-3" style="--bs-gutter-x: 10px; --bs-gutter-y: 10px; margin-top: 0;">
        <div class="col">
            <a href="tel:999" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-danger" style="font-size: 1.3rem; line-height: 1;">999</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                        <i class="fa-solid fa-phone" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">জাতীয় জরুরি সেবা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">পুলিশ • ফায়ার • অ্যাম্বুলেন্স</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:333" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-primary" style="font-size: 1.3rem; line-height: 1;">333</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="fa-solid fa-phone" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">সরকারি তথ্যসেবা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">নাগরিক সেবা ও তথ্য</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:109" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold" style="color: #d97706; font-size: 1.3rem; line-height: 1;">109</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(217, 119, 6, 0.12); color: #d97706;">
                        <i class="fa-solid fa-phone" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">নারী ও শিশু সুরক্ষা</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">সহায়তা ও প্রতিরোধ</div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="tel:16263" class="card border rounded-4 text-decoration-none h-100 shadow-2xs d-flex flex-column justify-content-between helpline-card-tile" style="padding: 14px 14px; min-height: 94px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold text-success" style="font-size: 1.3rem; line-height: 1;">16263</span>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 32px; height: 32px; background: rgba(5, 150, 105, 0.12); color: #059669;">
                        <i class="fa-solid fa-phone" style="font-size: 0.78rem;"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-main" style="font-size: 0.85rem; line-height: 1.3; margin-bottom: 2px;">স্বাস্থ্য বাতায়ন</div>
                    <div class="text-sub" style="font-size: 0.7rem; line-height: 1.3;">২৪/৭ ডাক্তারের পরামর্শ</div>
                </div>
            </a>
        </div>
    </div>

    <div class="card border mb-3 shadow-2xs d-flex flex-row align-items-center justify-content-between family-strip-card" style="padding: 13px 16px; border-radius: 18px;">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                <i class="fa-solid fa-shield-heart text-white" style="font-size: 0.82rem;"></i>
            </span>
            <span class="fw-bold text-main" style="font-size: 0.88rem;">ফ্যামিলি সার্কেল (০/৬)</span>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ route('family.members') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center justify-content-center gap-1" style="font-size: 0.74rem; min-height: 34px;">
                <i class="fa-solid fa-user-plus" style="font-size: 0.68rem;"></i> <span>ইনভাইট +</span>
            </a>
        </div>
    </div>

    <div class="row g-2 mb-4">
        <div class="col-6">
            <button type="button" data-bs-toggle="modal" data-bs-target="#appRequiredModal" onclick="if(window.getSmartLocation)window.getSmartLocation(true);" class="btn quick-sos-btn w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-xs">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span class="lang" data-en="Emergency SOS" data-bn="জরুরি SOS">জরুরি SOS</span>
            </button>
        </div>
        <div class="col-6">
            <a href="{{ url('/blood') }}" class="btn quick-blood-btn w-100 d-inline-flex align-items-center justify-content-center gap-2 text-decoration-none">
                <i class="fa-solid fa-droplet"></i>
                <span class="lang" data-en="Find Blood" data-bn="রক্ত খুঁজুন">রক্ত খুঁজুন</span>
            </a>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="Service Network" data-bn="সার্ভিস ডিরেক্টরি">সার্ভিস ডিরেক্টরি</h5>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 small fw-semibold">৬টি ক্যাটাগরি</span>
        </div>
        <div class="row g-2">
            <div class="col-4">
                <a href="{{ url('/services/ambulance') }}" class="app-card service-grid-card bg-blue-soft text-decoration-none">
                    <i class="fa-solid fa-truck-medical text-primary"></i>
                    <div class="service-grid-title text-main lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">Ambulance</div>
                    <div class="service-grid-sub text-sub">জরুরি গাড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/fire_service') }}" class="app-card service-grid-card bg-pink-soft text-decoration-none">
                    <i class="fa-solid fa-fire-extinguisher text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Fire Service" data-bn="ফায়ার">Fire</div>
                    <div class="service-grid-sub text-sub">উদ্ধার ও আগুন</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/hospital') }}" class="app-card service-grid-card bg-cyan-soft text-decoration-none">
                    <i class="fa-solid fa-hospital text-info"></i>
                    <div class="service-grid-title text-main lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospital</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ইমার্জেন্সি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/pharmacy') }}" class="app-card service-grid-card bg-green-soft text-decoration-none">
                    <i class="fa-solid fa-prescription-bottle-medical text-success"></i>
                    <div class="service-grid-title text-main lang" data-en="Pharmacy" data-bn="ফার্মেসি">Pharmacy</div>
                    <div class="service-grid-sub text-sub">২৪/৭ ঔষধ</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/services/police') }}" class="app-card service-grid-card bg-yellow-soft text-decoration-none">
                    <i class="fa-solid fa-building-shield text-warning"></i>
                    <div class="service-grid-title text-main lang" data-en="Police" data-bn="পুলিশ">Police</div>
                    <div class="service-grid-sub text-sub">থানা ও ফাঁড়ি</div>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/blood') }}" class="app-card service-grid-card bg-red-soft text-decoration-none">
                    <i class="fa-solid fa-droplet text-danger"></i>
                    <div class="service-grid-title text-main lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">Blood</div>
                    <div class="service-grid-sub text-sub">রক্তদাতা হাব</div>
                </a>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরি সেবা">নিকটস্থ জরুরি সেবা</h5>
            </div>
            <button type="button" onclick="detectUserLocation()" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; min-height: 32px;">
                <i class="fa-solid fa-location-arrow"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">জিপিএস</span>
            </button>
        </div>

        <div class="nearby-chips-scroll mb-3" id="nearbyChipsContainer">
            <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
            <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
            <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
            <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
            <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
            <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
        </div>

        @php
            $serviceIconMap = [
                'police' => ['icon' => 'fa-building-shield', 'color' => 'warning', 'name' => 'পুলিশ স্টেশন', 'en' => 'Police Station', 'url' => url('/services/police')],
                'ambulance' => ['icon' => 'fa-truck-medical', 'color' => 'primary', 'name' => 'অ্যাম্বুলেন্স', 'en' => 'Ambulance', 'url' => url('/services/ambulance')],
                'fire_service' => ['icon' => 'fa-fire-extinguisher', 'color' => 'danger', 'name' => 'ফায়ার সার্ভিস', 'en' => 'Fire Service', 'url' => url('/services/fire_service')],
                'hospital' => ['icon' => 'fa-hospital', 'color' => 'info', 'name' => 'হাসপাতাল', 'en' => 'Hospital', 'url' => url('/services/hospital')],
                'pharmacy' => ['icon' => 'fa-prescription-bottle-medical', 'color' => 'success', 'name' => '২৪/৭ ফার্মেসি', 'en' => '24/7 Pharmacy', 'url' => url('/services/pharmacy')],
            ];
        @endphp

        <div class="splide mobile-app-splide" id="mobileNearbySplide">
            <div class="splide__track">
                <ul class="splide__list" id="mobileNearbyCardsContainer">
                    @foreach(['ambulance', 'hospital', 'police'] as $stype)
                        @php
                            $sItem = $defaultNearest[$stype] ?? null;
                            $cfg = $serviceIconMap[$stype];
                        @endphp
                        <li class="splide__slide">
                            <div class="nearby-touch-card h-100" id="mobile-card-{{ $stype }}">
                                <div class="app-card p-3 nearby-card h-100 d-flex flex-column justify-content-between" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                                <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                                </div>
                                                <span class="badge bg-light text-dark small fw-bold lang text-truncate" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}">{{ $cfg['name'] }}</span>
                                            </div>
                                            <span class="nearby-dist-chip dist-chip-val flex-shrink-0" id="mobile-dist-{{ $stype }}">
                                                <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                            </span>
                                        </div>

                                        <div class="mb-2" style="min-width: 0;">
                                            <h6 class="fw-bold text-main mb-1 service-name-val" id="mobile-name-{{ $stype }}" 
                                                data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                                data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                                title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}" style="font-size: 0.9rem; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}</h6>
                                            <small class="text-sub text-truncate d-block service-addr-val" id="mobile-addr-{{ $stype }}" style="font-size: 0.74rem;" title="{{ $sItem->address ?? 'ঢাকা, বাংলাদেশ' }}"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $sItem->address ?? 'ঢাকা, বাংলাদেশ' }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                        <a href="tel:{{ $sItem->phone ?? '999' }}" class="btn mobile-nearby-call-btn btn-sm rounded-pill flex-grow-1 fw-bold d-inline-flex align-items-center justify-content-center gap-1 service-phone-val" id="mobile-phone-{{ $stype }}" style="min-height: 42px; font-size: 0.82rem; padding: 6px 12px; white-space: nowrap;">
                                            <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                        </a>
                                        <a href="{{ $cfg['url'] }}" class="btn btn-outline-secondary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; min-width: 42px; min-height: 42px;" title="সকল তালিকা দেখুন" data-en-title="View Full Directory" data-bn-title="সকল তালিকা দেখুন">
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.85rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="First Aid Quick Guide" data-bn="জরুরি প্রাথমিক চিকিৎসা নির্দেশিকা">জরুরি প্রাথমিক চিকিৎসা নির্দেশিকা</h5>
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5 small fw-bold">লাইফ সেভিং</span>
        </div>
        <div class="splide mobile-app-splide" id="mobileFirstAidSplide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('bleeding')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-droplet text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Severe Bleeding" data-bn="তীব্র রক্তপাত বন্ধ">তীব্র রক্তপাত বন্ধ</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">ক্ষতস্থানে সরাসরি চাপ দিন ও পরিষ্কার কাপড় ব্যবহার করুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('cpr')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-heart-pulse text-dark"></i></span>
                                <span class="fw-bold text-main small lang" data-en="CPR & Heart Attack" data-bn="সিপিআর ও হার্ট অ্যাটাক">সিপিআর ও হার্ট অ্যাটাক</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার চাপ দিন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('burn')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-fire text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Burn Care" data-bn="পোড়া রোগীর যত্ন">পোড়া রোগীর যত্ন</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন</p>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="app-card p-3 h-100 text-start d-flex flex-column justify-content-between" onclick="openFirstAidModal('stroke')" style="cursor: pointer; min-height: 108px; border-radius: 18px;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-info rounded-circle p-0" style="width: 30px; height: 30px; min-width: 30px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa-solid fa-brain text-white"></i></span>
                                <span class="fw-bold text-main small lang" data-en="Stroke (FAST)" data-bn="স্ট্রোক টেস্ট (FAST)">স্ট্রোক টেস্ট (FAST)</span>
                            </div>
                            <p class="text-sub small mb-0" style="font-size: 0.74rem; line-height: 1.4;">মুখ বেঁকে যাওয়া বা হাত অবশ হলে দ্রুত ৯৯৯ কল দিন</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <h5 class="section-title text-main lang mb-0" data-en="Platform Overview" data-bn="পরিসংখ্যান ওভারভিউ">পরিসংখ্যান ওভারভিউ</h5>
            <span class="badge bg-light text-muted border rounded-pill px-2 py-0.5 small fw-semibold lang" data-en="Live Data" data-bn="লাইভ তথ্য">লাইভ তথ্য</span>
        </div>
        <div class="row g-2">
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-danger">{{ $counts['donors'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Donors" data-bn="ডোনার">Donors</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-primary">{{ $counts['total_services'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Units" data-bn="সার্ভিস">Units</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-warning">{{ $counts['traffic'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Traffic" data-bn="ট্রাফিক">Traffic</div>
                </div>
            </div>
            <div class="col-3">
                <div class="app-card stat-card-box py-3">
                    <div class="stat-value text-success">{{ $counts['missing'] }}</div>
                    <div class="stat-label text-sub lang" data-en="Missing" data-bn="সন্ধান">Missing</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
            </div>
            <a href="{{ url('/blood/requests') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($bloodRequests->count() > 0)
            <div class="splide mobile-app-splide mb-4" id="mobileBloodSplide" style="margin-bottom: 24px !important;">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($bloodRequests as $req)
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold fs-6">{{ $req->blood_group }}</span>
                                            <div class="text-end">
                                                <small class="fw-bold text-danger d-block">{{ $req->bags_needed }} ব্যাগ প্রয়োজন</small>
                                                @if($req->urgency)
                                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">{{ $req->urgency }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" title="{{ $req->hospital_name }}" style="font-size: 0.95rem;">{{ $req->hospital_name }}</h6>
                                        <div class="text-sub small fw-semibold mb-3 text-truncate">
                                            <i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}
                                        </div>
                                    </div>
                                    <a href="tel:{{ $req->phone }}" class="btn btn-dark w-100 rounded-pill fw-bold py-2 mt-auto d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px; font-size: 0.85rem;">
                                        <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-3 text-center my-2">
                <i class="fa-solid fa-heart-circle-check text-success fs-3 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="No Urgent Requests" data-bn="রক্তের জরুরি আবেদন নেই">রক্তের জরুরি আবেদন নেই</div>
            </div>
        @endif

        <div class="card border-0 rounded-4 p-3 text-white shadow-2xs mt-4 mb-2" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); margin-top: 20px !important; margin-bottom: 24px !important; border-radius: 18px !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge bg-danger rounded-pill px-2.5 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                    <i class="fa-solid fa-calendar-check me-1"></i> <span class="lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                </span>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">রক্তদান</span>
            </div>
            <h6 class="fw-bold mb-1 text-white lang" style="font-size: 0.92rem; line-height: 1.35;" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h6>
            <p class="small text-white-50 mb-2.5" style="font-size: 0.72rem; line-height: 1.4;">
                <i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span>
            </p>
            <a href="{{ url('/blood') }}" class="btn btn-light btn-sm rounded-pill py-1.5 px-3 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-1.5 lang" style="font-size: 0.78rem; min-height: 40px;" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                <span>অংশগ্রহণ করুন</span> <i class="fa-solid fa-arrow-right" style="font-size: 0.7rem;"></i>
            </a>
        </div>
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Live Traffic Updates" data-bn="লাইভ ট্রাফিক আপডেট">লাইভ ট্রাফিক আপডেট</h5>
            </div>
            <a href="{{ route('traffic.index') }}" class="text-decoration-none small fw-bold lang" style="color: #d97706;" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($trafficAlerts->count() > 0)
            <div class="splide mobile-app-splide mb-2" id="mobileTrafficSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($trafficAlerts as $tAlert)
                            @php
                                $catBadge = match($tAlert->category) {
                                    'heavy_traffic' => 'bg-warning text-dark',
                                    'accident' => 'bg-danger text-white',
                                    'road_blocked' => 'bg-dark text-white',
                                    'waterlogging' => 'bg-info text-white',
                                    'vip_movement' => 'bg-primary text-white',
                                    default => 'bg-secondary text-white'
                                };
                                $catLabelBn = match($tAlert->category) {
                                    'heavy_traffic' => 'তীব্র জ্যাম',
                                    'accident' => 'দুর্ঘটনা',
                                    'road_blocked' => 'সড়ক বন্ধ',
                                    'waterlogging' => 'জলাবদ্ধতা',
                                    'vip_movement' => 'ভিআইপি মুভমেন্ট',
                                    default => $tAlert->category
                                };
                            @endphp
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge {{ $catBadge }} rounded-pill px-2.5 py-1 small fw-bold" style="font-size: 0.68rem;">
                                                {{ $catLabelBn }}
                                            </span>
                                            <span class="text-sub small fw-medium" style="font-size: 0.68rem;">
                                                <i class="fa-regular fa-clock"></i> {{ $tAlert->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">{{ $tAlert->road_name }}</h6>
                                        <small class="text-sub text-truncate d-block mb-2" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $tAlert->city }}
                                        </small>
                                        @if($tAlert->note)
                                            <p class="text-sub small mb-2 text-truncate-2" style="font-size: 0.72rem; line-height: 1.4;">{{ $tAlert->note }}</p>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                                        <span class="badge bg-light text-primary border rounded-pill px-2 py-1 small fw-bold" style="font-size: 0.7rem;">
                                            <i class="fa-solid fa-thumbs-up me-1"></i> {{ $tAlert->upvotes }}
                                        </span>
                                        <a href="{{ route('traffic.index') }}" class="small text-decoration-none fw-semibold text-warning" style="font-size: 0.75rem;">
                                            <span class="lang" data-en="Details →" data-bn="বিস্তারিত →">বিস্তারিত →</span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-3 d-flex align-items-center justify-content-between gap-3 my-2" style="background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 18px;">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-3" style="width: 38px; height: 38px; background: rgba(16, 185, 129, 0.14); color: #10b981;">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="fw-bold text-main lang" style="font-size: 0.85rem; line-height: 1.3;" data-en="Roads are clear" data-bn="সড়ক স্বাভাবিক">সড়ক স্বাভাবিক</div>
                        <small class="text-sub d-block lang" style="font-size: 0.74rem; line-height: 1.35;" data-en="No major traffic jams reported" data-bn="বর্তমানে কোনো বড় জ্যাম নেই">বর্তমানে কোনো বড় জ্যাম নেই</small>
                    </div>
                </div>
                <a href="{{ route('traffic.index') }}" class="btn btn-sm rounded-pill px-3 py-1 fw-bold text-nowrap flex-shrink-0 lang" style="background: rgba(16, 185, 129, 0.14); color: #059669; font-size: 0.76rem; border: 1px solid rgba(16, 185, 129, 0.25);" data-en="Check" data-bn="দেখুন">দেখুন</a>
            </div>
        @endif
    </div>

    <div class="mobile-section-block mb-4">
        <div class="mobile-section-header mb-3">
            <div>
                <h5 class="section-title text-main lang mb-0" data-en="Emergency Missing Trace" data-bn="জরুরি সন্ধান (Missing)">জরুরি সন্ধান (Missing)</h5>
            </div>
            <a href="{{ route('missing.index') }}" class="text-decoration-none small text-danger fw-bold lang" data-en="View All →" data-bn="সব দেখুন →">সব দেখুন →</a>
        </div>

        @if($missingAlerts->count() > 0)
            <div class="splide mobile-app-splide mb-2" id="mobileMissingSplide">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($missingAlerts as $mAlert)
                            @php
                                $isPerson = $mAlert->category === 'person';
                                $catEn = $isPerson ? 'Missing Person' : ucfirst($mAlert->category);
                                $catBn = match($mAlert->category) {
                                    'person' => 'নিখোঁজ ব্যক্তি',
                                    'vehicle' => 'যানবাহন',
                                    'pet' => 'পোষা প্রাণী',
                                    'valuable' => 'মূল্যবান বস্তু',
                                    default => $mAlert->category
                                };
                                $iconClass = match($mAlert->category) {
                                    'person' => 'fa-user',
                                    'vehicle' => 'fa-motorcycle',
                                    'pet' => 'fa-paw',
                                    'valuable' => 'fa-gem',
                                    default => 'fa-circle-question'
                                };
                            @endphp
                            <li class="splide__slide">
                                <div class="app-card p-3 h-100 d-flex flex-column justify-content-between text-start" style="border-radius: 18px;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            @if($isPerson)
                                                <span class="badge bg-danger text-white rounded-pill px-2.5 py-0.5 small fw-bold shadow-sm" style="font-size: 0.68rem;">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                                    <span class="lang" data-en="Missing Person" data-bn="নিখোঁজ ব্যক্তি">নিখোঁজ ব্যক্তি</span>
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-dark border rounded-pill px-2.5 py-0.5 small fw-bold" style="font-size: 0.68rem;">
                                                    <i class="fa-solid {{ $iconClass }} me-1"></i>
                                                    <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                                                </span>
                                            @endif
                                            @if($mAlert->reward)
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5 small fw-bold" style="font-size: 0.65rem;">
                                                    {{ $mAlert->reward }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mb-2">
                                            @if($mAlert->photo_path)
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="d-block mb-2">
                                                    <img src="{{ asset($mAlert->photo_path) }}" class="w-100 rounded-3 object-fit-cover shadow-sm" style="height: 170px; object-position: {{ $isPerson ? 'center 20%' : 'center' }};" alt="{{ $mAlert->title }}" loading="lazy">
                                                </a>
                                                <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">
                                                    <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                        {{ $mAlert->title }}
                                                    </a>
                                                </h6>
                                                <small class="text-sub text-truncate d-block" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                                </small>
                                            @else
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.78rem;">
                                                        <i class="fa-solid {{ $iconClass }}"></i>
                                                    </span>
                                                    <h6 class="fw-bold mb-0 text-main text-truncate flex-grow-1" style="font-size: 0.9rem;">
                                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                            {{ $mAlert->title }}
                                                        </a>
                                                    </h6>
                                                </div>
                                                <small class="text-sub text-truncate d-block" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 pt-2 border-top mt-auto align-items-center">
                                        <a href="tel:{{ $mAlert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 fw-bold flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1" style="min-height: 40px; font-size: 0.78rem;">
                                            <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call" data-bn="কল">কল</span>
                                        </a>
                                        <a href="{{ route('missing.show', $mAlert->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-bold text-white d-inline-flex align-items-center justify-content-center" style="min-height: 40px; font-size: 0.78rem;">
                                            <span class="lang" data-en="Details" data-bn="বিস্তারিত">বিস্তারিত</span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="app-card p-3 text-center my-2">
                <i class="fa-solid fa-shield-heart text-success fs-3 mb-1"></i>
                <div class="small fw-bold text-main lang" data-en="No Missing Reports" data-bn="নিখোঁজ রিপোর্ট নেই">নিখোঁজ রিপোর্ট নেই</div>
            </div>
        @endif
    </div>

    <div class="mobile-section-block mb-4">
        <div class="card border-0 rounded-4 p-3 mobile-info-notice-card" style="background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.05) !important;">
            <div class="d-flex align-items-start gap-2">
                <i class="fa-solid fa-shield-halved text-muted mt-1 flex-shrink-0"></i>
                <div class="text-sub small" style="font-size: 0.78rem; line-height: 1.55;">
                    <span class="lang" data-en="Information Notice: Proyojon is an open citizen information directory. All helpline numbers, including 999 and 333, are in the public domain. This platform is not a government or law enforcement agency." data-bn="তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<div class="d-none d-lg-block site-main-container py-4">

    <section class="desktop-hero-clean py-2 mb-4">
        <div class="row align-items-stretch g-4">
            <div class="col-lg-7 d-flex">
                <div class="desktop-hero-card p-4 w-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="desktop-live-badge d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3">
                            <span class="pulse-dot"></span>
                            <span class="small fw-bold lang" data-en="Verified Citizen Emergency Directory" data-bn="উন্মুক্ত নাগরিক ডিরেক্টরি ও সহায়তা নেটওয়ার্ক">উন্মুক্ত নাগরিক ডিরেক্টরি ও সহায়তা নেটওয়ার্ক</span>
                        </div>

                        <h1 class="desktop-hero-title mb-3" style="font-size: 2.3rem; line-height: 1.28;">
                            <span class="lang" data-en="Emergency Contact in Crisis, By Your Side for Everyday Needs." data-bn="বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।">বিপদে জরুরি যোগাযোগ, প্রতিদিনের প্রয়োজনে আপনার পাশে।</span>
                        </h1>

                        <p class="desktop-hero-sub text-sub mb-4" style="font-size: 0.96rem; line-height: 1.65;">
                            <span class="lang" data-en="Reliable citizen guide for nearest blood donors, ambulances, hospitals, police, and traffic updates in emergencies." data-bn="জরুরি মুহূর্তে নিকটস্থ রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।">জরুরি মুহূর্তে নিকটস্থ রক্তদাতা, অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ ও ট্রাফিক তথ্যের নির্ভরযোগ্য নাগরিক সহায়িকা।</span>
                        </p>
                    </div>

                    <div>
                        <div class="d-flex flex-wrap gap-3 align-items-center pb-3">
                            <button type="button" onclick="triggerSOS()" class="desktop-hero-sos-btn">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span class="lang" data-en="Send Emergency SOS" data-bn="জরুরী এসওএস">জরুরী এসওএস</span>
                            </button>

                            <a href="{{ route('blood.request.create') }}" class="desktop-hero-secondary-btn">
                                <i class="fa-solid fa-droplet text-danger me-2"></i>
                                <span class="lang" data-en="Request Blood" data-bn="রক্তের আবেদন">রক্তের আবেদন</span>
                            </a>

                            <a href="{{ url('/blood/donors') }}" class="desktop-hero-ghost-btn">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                <span class="lang" data-en="Find Donors" data-bn="ডোনার খুঁজুন">ডোনার খুঁজুন</span>
                            </a>
                        </div>

                        <div class="desktop-hero-trust-strip pt-3 d-flex flex-wrap align-items-center gap-4 text-sub" style="font-size: 0.78rem; font-weight: 600;">
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-circle-check text-success"></i> <span class="lang" data-en="Verified Data" data-bn="যাচাইকৃত তথ্য">যাচাইকৃত তথ্য</span></span>
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-bolt text-warning"></i> <span class="lang" data-en="24/7 Active" data-bn="২৪/৭ সক্রিয়">২৪/৭ সক্রিয়</span></span>
                            <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-shield-heart text-danger"></i> <span class="lang" data-en="100% Free Citizen Aid" data-bn="সম্পূর্ণ বিনামূল্যে সেবা">সম্পূর্ণ বিনামূল্যে সেবা</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="desktop-hotline-panel p-4 w-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <span class="small fw-bold text-sub text-uppercase tracking-wider lang" data-en="Emergency Helpline Directory (Public Service)" data-bn="জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)" style="font-size: 0.75rem;">জরুরি হেল্পলাইন ডিরেক্টরি (পাবলিক সার্ভিস)</span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 small fw-semibold lang" data-en="Direct Dial" data-bn="সরাসরি ডায়াল" style="font-size: 0.72rem;">সরাসরি ডায়াল</span>
                    </div>

                    <div class="row g-3 flex-grow-1">
                        <div class="col-6">
                            <a href="tel:999" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-danger mb-0">999</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-phone"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="National Emergency" data-bn="জাতীয় জরুরী সেবা">জাতীয় জরুরী সেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Police • Fire • Ambulance" data-bn="পুলিশ • ফায়ার • অ্যাম্বুলেন্স">পুলিশ • ফায়ার • অ্যাম্বুলেন্স</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:333" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-primary mb-0">333</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-circle-info"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="Citizen & Govt Info" data-bn="সরকারি তথ্যসেবা">সরকারি তথ্যসেবা</div>
                                <div class="hotline-desc text-sub lang" data-en="Relief & Citizen Services" data-bn="নাগরিক সেবা ও ত্রাণ">নাগরিক সেবা ও ত্রাণ</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:109" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-warning mb-0">109</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-children"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="Women & Child Helpline" data-bn="নারী ও শিশু সুরক্ষা">নারী ও শিশু সুরক্ষা</div>
                                <div class="hotline-desc text-sub lang" data-en="Legal & Emergency Aid" data-bn="আইনি ও তাৎক্ষণিক উদ্ধার">আইনি ও তাৎক্ষণিক উদ্ধার</div>
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="tel:16263" class="desktop-hotline-item text-decoration-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="hotline-num text-success mb-0">16263</div>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 30px; height: 30px; font-size: 0.8rem;"><i class="fa-solid fa-stethoscope"></i></span>
                                </div>
                                <div class="hotline-name text-main lang" data-en="National Health Desk" data-bn="স্বাস্থ্য বাতায়ন">স্বাস্থ্য বাতায়ন</div>
                                <div class="hotline-desc text-sub lang" data-en="24/7 Doctor Consult" data-bn="২৪/৭ ডাক্তার পরামর্শ">২৪/৭ ডাক্তার পরামর্শ</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <div class="family-card-wrapper">
            <div class="row align-items-stretch g-3 g-xl-4">
                <div class="col-lg-8 d-flex flex-column justify-content-between">
                    <div>
                        <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.2); color: #dc2626;">
                            <i class="fa-solid fa-shield-heart text-danger"></i>
                            <span class="fw-bold">মিউচুয়াল ফ্যামিলি SOS • মোবাইল অ্যাপ ফিচার</span>
                        </div>
                        <h3 class="fw-bold text-main mb-2" style="font-size: 1.35rem; line-height: 1.3;">পরিবারের ৬ জন সদস্যের সম্পূর্ণ ব্যক্তিগত নিরাপত্তা বলয়</h3>
                        <p class="text-sub mb-3" style="font-size: 0.9rem; line-height: 1.6;">
                            প্রয়োজন মোবাইল অ্যাপের মাধ্যমে পরিবার ও বন্ধুদের যুক্ত করুন। বিপদে ১-ট্যাপে সবার ফোনে বেজে উঠবে লাইভ সাইরেন, রিয়েল-টাইম জিপিএস ও ব্যাটারি লেভেল।
                        </p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">১</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">ইনভাইট কোড পাঠান</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">অ্যাপ থেকে ২৪ ঘণ্টার কোড শেয়ার করুন</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">২</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">একসেপ্ট করলেই যুক্ত</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">উভয় পক্ষের সম্মতিতে নিরাপদ সার্কেল</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="family-step-card d-flex align-items-start gap-3">
                                <span class="step-num-pill">৩</span>
                                <div>
                                    <div class="fw-bold text-main mb-1" style="font-size: 0.88rem; line-height: 1.35;">লাইভ সাইরেন অ্যালার্ট</div>
                                    <div class="text-sub" style="font-size: 0.78rem; line-height: 1.45;">১-ট্যাপে উচ্চ শব্দে সাইরেন ও জিপিএস</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-flex">
                    <div class="family-step-card w-100 d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode('https://play.google.com/store/apps/details?id=proyojon.solveitbd.com') }}" alt="QR Code" class="img-fluid rounded-3 border bg-white p-1 flex-shrink-0" style="width: 76px; height: 76px;" loading="lazy" decoding="async">
                            <div>
                                <h6 class="fw-bold text-main mb-1" style="font-size: 0.95rem;">প্রয়োজন অ্যান্ড্রয়েড অ্যাপ</h6>
                                <p class="text-sub mb-0" style="font-size: 0.78rem; line-height: 1.45;">লাইভ অ্যালার্ম ও তাৎক্ষণিক জিপিএস ট্র্যাকিংয়ের জন্য আবশ্যক।</p>
                            </div>
                        </div>
                        <a href="https://play.google.com/store/apps/details?id=proyojon.solveitbd.com" target="_blank" rel="noopener noreferrer" class="btn btn-dark rounded-pill py-2 px-3 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-2" style="font-size: 0.84rem; background: #0f172a; border-color: #0f172a;">
                            <i class="fa-brands fa-google-play text-warning"></i>
                            <span>Google Play স্টোর</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="nearby-section-container mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-bold text-main mb-0 lang" data-en="Nearest Emergency Units" data-bn="নিকটস্থ জরুরী সেবাসমূহ">নিকটস্থ জরুরী সেবাসমূহ</h4>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 small fw-bold lang" data-en="Live Distance" data-bn="লাইভ দূরত্ব" style="font-size: 0.75rem;">লাইভ দূরত্ব</span>
                    </div>
                    <p class="text-sub small fw-medium mb-0 lang" data-en="Top 5 verified emergency units nearest to your location:" data-bn="আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:">আপনার বর্তমান অবস্থানের সবচেয়ে কাছের ৫টি যাচাইকৃত জরুরী ইউনিট:</p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="desktop-location-badge">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i> <span class="current-location-text">{{ $defaultLocationName }}</span>
                    </span>
                    <button type="button" onclick="detectUserLocation()" class="desktop-gps-btn" title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন" data-en-title="Auto-detect nearest units via GPS" data-bn-title="জিপিএস দিয়ে স্বয়ংক্রিয়ভাবে নিকটস্থ সেবা খুঁজুন">
                        <i class="fa-solid fa-location-arrow text-danger me-1"></i> <span class="lang" data-en="GPS" data-bn="জিপিএস">জিপিএস</span>
                    </button>
                </div>
            </div>

            <div class="desktop-search-console p-2 px-3 rounded-pill mb-3">
                <form id="desktopEmergencySearchForm" onsubmit="handleDesktopSearch(event)" class="d-flex align-items-center gap-2 w-100">
                    <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 175px;">
                        <i class="fa-solid fa-layer-group text-danger ms-2" style="font-size: 0.9rem;"></i>
                        <select id="desktopServiceType" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                            <option value="ambulance" data-en="Ambulance Services" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স (Ambulance)</option>
                            <option value="fire_service" data-en="Fire Stations" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস (Fire)</option>
                            <option value="hospital" data-en="Hospitals & ICU" data-bn="হাসপাতাল">হাসপাতাল (Hospitals)</option>
                            <option value="pharmacy" data-en="24/7 Pharmacies" data-bn="ফার্মেসি (২৪/৭)">ফার্মেসি (24/7)</option>
                            <option value="police" data-en="Police Stations" data-bn="থানা ও ফাঁড়ি">থানা ও ফাঁড়ি (Police)</option>
                            <option value="blood" data-en="Blood Banks" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক (Blood)</option>
                        </select>
                    </div>

                    <div class="vr my-2 opacity-25"></div>

                    <div class="d-flex align-items-center gap-1 flex-shrink-0" style="min-width: 165px;">
                        <i class="fa-solid fa-map-pin text-primary ms-1" style="font-size: 0.9rem;"></i>
                        <select id="desktopDistrict" class="form-select border-0 bg-transparent py-2 fw-semibold text-main shadow-none" style="font-size: 0.9rem;">
                            <option value="" data-en="All Divisions" data-bn="সারাদেশ (সব বিভাগ)">সারাদেশ (সব বিভাগ)</option>
                            @php
                                $divisions = [
                                    'Dhaka' => 'ঢাকা',
                                    'Chattogram' => 'চট্টগ্রাম',
                                    'Rajshahi' => 'রাজশাহী',
                                    'Khulna' => 'খুলনা',
                                    'Barishal' => 'বরিশাল',
                                    'Sylhet' => 'সিলেট',
                                    'Rangpur' => 'রংপুর',
                                    'Mymensingh' => 'ময়মনসিংহ',
                                ];
                            @endphp
                            @foreach($divisions as $divEn => $divBn)
                                <option value="{{ $divEn }}" data-en="{{ $divEn }}" data-bn="{{ $divBn }}">{{ $divBn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="vr my-2 opacity-25"></div>

                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass text-sub ms-1" style="font-size: 0.9rem;"></i>
                        <input type="text" id="desktopQuery" class="form-control border-0 bg-transparent py-2 fw-semibold text-main shadow-none" 
                            data-en-placeholder="Search by area, station or service (e.g. Mirpur, ICU)..." 
                            data-bn-placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" 
                            placeholder="এলাকা বা নাম লিখুন (যেমন: Mirpur, Dhanmondi, ICU...)" style="font-size: 0.9rem;">
                    </div>

                    <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2 flex-shrink-0" style="font-size: 0.9rem;">
                        <span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i>
                    </button>
                </form>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="text-sub small fw-semibold me-1 lang" data-en="Area:" data-bn="এলাকা:">এলাকা:</span>
                <span class="nearby-loc-chip active" data-loc="mirpur" onclick="selectAreaLocation('mirpur', 23.8069, 90.3685, this)"><span class="lang" data-en="Mirpur" data-bn="মিরপুর">মিরপুর</span></span>
                <span class="nearby-loc-chip" data-loc="dhanmondi" onclick="selectAreaLocation('dhanmondi', 23.7461, 90.3742, this)"><span class="lang" data-en="Dhanmondi" data-bn="ধানমন্ডি">ধানমন্ডি</span></span>
                <span class="nearby-loc-chip" data-loc="gulshan" onclick="selectAreaLocation('gulshan', 23.7892, 90.4135, this)"><span class="lang" data-en="Gulshan" data-bn="গুলশান">গুলশান</span></span>
                <span class="nearby-loc-chip" data-loc="uttara" onclick="selectAreaLocation('uttara', 23.8732, 90.3957, this)"><span class="lang" data-en="Uttara" data-bn="উত্তরা">উত্তরা</span></span>
                <span class="nearby-loc-chip" data-loc="motijheel" onclick="selectAreaLocation('motijheel', 23.7330, 90.4172, this)"><span class="lang" data-en="Motijheel" data-bn="মতিঝিল">মতিঝিল</span></span>
                <span class="nearby-loc-chip" data-loc="mohammadpur" onclick="selectAreaLocation('mohammadpur', 23.7600, 90.3550, this)"><span class="lang" data-en="Mohammadpur" data-bn="মোহাম্মদপুর">মোহাম্মদপুর</span></span>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3" id="desktopNearbyCardsContainer">
                @foreach(['ambulance', 'fire_service', 'hospital', 'pharmacy', 'police'] as $stype)
                    @php
                        $sItem = $defaultNearest[$stype] ?? null;
                        $cfg = $serviceIconMap[$stype];
                    @endphp
                    <div class="col">
                        <div class="nearby-card h-100 d-flex flex-column" id="desktop-card-{{ $stype }}">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="nearby-service-icon bg-{{ $cfg['color'] }} bg-opacity-10 text-{{ $cfg['color'] }}">
                                        <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                    </div>
                                    <span class="nearby-dist-chip dist-chip-val" id="desktop-dist-{{ $stype }}">
                                        <i class="fa-solid fa-route"></i> {{ $sItem->distance_km ?? '0.5' }} কিমি
                                    </span>
                                </div>

                                <div class="text-sub fw-semibold small mb-1 lang" data-en="{{ $cfg['en'] }}" data-bn="{{ $cfg['name'] }}" style="font-size: 0.75rem; letter-spacing: 0.2px;">{{ $cfg['name'] }}</div>

                                <h6 class="fw-bold text-main mb-1 service-name-val text-truncate-2" id="desktop-name-{{ $stype }}" 
                                    data-name-bn="{{ $sItem->name_bn ?? $cfg['name'] }}" 
                                    data-name-en="{{ $sItem->name_en ?? $cfg['en'] }}" 
                                    title="{{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}" style="font-size: 0.96rem; line-height: 1.35;">
                                    {{ $sItem->name_bn ?? $sItem->name_en ?? $cfg['name'] }}
                                </h6>

                                <p class="text-sub small mb-3 service-addr-val text-truncate" id="desktop-addr-{{ $stype }}" style="font-size: 0.8rem;" title="{{ $sItem->address ?? 'Dhaka, Bangladesh' }}">
                                    <i class="fa-solid fa-map-marker-alt text-danger me-1"></i> {{ $sItem->address ?? 'Dhaka, Bangladesh' }}
                                </p>
                            </div>

                            <div class="pt-3 border-top d-flex gap-2 align-items-center mt-auto">
                                <a href="tel:{{ $sItem->phone ?? '999' }}" class="nearby-call-btn service-phone-val" id="desktop-phone-{{ $stype }}">
                                    <i class="fa-solid fa-phone"></i> <span class="lang" data-en="Call Now" data-bn="কল করুন">কল করুন</span>
                                </a>
                                <a href="{{ $cfg['url'] }}" class="nearby-more-btn" title="সকল তালিকা দেখুন" data-en-title="View Full Directory" data-bn-title="সকল তালিকা দেখুন">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="col">
                    <div class="desktop-all-services-card h-100 d-flex flex-column">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="nearby-service-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">লাইভ ম্যাপ</span>
                            </div>
                            <h6 class="fw-bold text-main mb-1" style="font-size: 0.96rem; line-height: 1.35;">সকল জরুরি সেবা ও ম্যাপ</h6>
                            <p class="text-sub small mb-3" style="font-size: 0.8rem; line-height: 1.45;">আপনার জেলার সকল হাসপাতাল, থানা, অ্যাম্বুলেন্স ও ব্লাড ব্যাংক একসাথে ম্যাপে দেখুন।</p>
                        </div>
                        <div class="pt-3 border-top d-flex gap-2 align-items-center mt-auto">
                            <a href="{{ route('map') }}" class="btn btn-primary rounded-pill w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="font-size: 0.85rem;">
                                <i class="fa-solid fa-location-crosshairs"></i>
                                <span class="lang" data-en="Open Live Map" data-bn="লাইভ ম্যাপ দেখুন">লাইভ ম্যাপ দেখুন</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); color: #2563eb;">
                    <i class="fa-solid fa-heart-pulse text-primary"></i>
                    <span class="fw-bold">জরুরী প্রাথমিক চিকিৎসা</span>
                </div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Emergency First Aid Protocols" data-bn="জরুরী প্রাথমিক চিকিৎসা নির্দেশিকা">জরুরী প্রাথমিক চিকিৎসা নির্দেশিকা</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Life-saving steps before medical help arrives" data-bn="অ্যাম্বুলেন্স পৌঁছানোর পূর্বে জীবন বাঁচাতে যা করণীয়">অ্যাম্বুলেন্স পৌঁছানোর পূর্বে জীবন বাঁচাতে যা করণীয়</p>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('bleeding')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-droplet"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Severe Bleeding" data-bn="তীব্র রক্তপাত বন্ধ">তীব্র রক্তপাত বন্ধ</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Apply firm direct pressure with a clean cloth and elevate the wound." data-bn="ক্ষতস্থানে সরাসরি পরিষ্কার কাপড় চেপে ধরুন এবং উঁচু করে রাখুন।" style="font-size: 0.8rem; line-height: 1.5;">ক্ষতস্থানে সরাসরি পরিষ্কার কাপড় চেপে ধরুন এবং উঁচু করে রাখুন।</p>
                    <span class="text-danger small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('cpr')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="CPR & Cardiac Arrest" data-bn="সিপিআর ও হার্ট অ্যাটাক">সিপিআর ও হার্ট অ্যাটাক</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Perform 100-120 continuous firm chest compressions per minute." data-bn="বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার গতিতে অবিরাম চাপ দিন।" style="font-size: 0.8rem; line-height: 1.5;">বুকে দ্রুত প্রতি মিনিটে ১০০-১২০ বার গতিতে অবিরাম চাপ দিন।</p>
                    <span class="text-warning small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('burn')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-fire"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Burn Treatment" data-bn="পোড়া রোগীর যত্ন">পোড়া রোগীর যত্ন</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="Pour cool running water for 20 minutes. Never apply ice." data-bn="পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন। বরফ নিষিদ্ধ।" style="font-size: 0.8rem; line-height: 1.5;">পোড়া জায়গায় অবিলম্বে ২০ মিনিট সাধারণ পানি ঢালুন। বরফ নিষিদ্ধ।</p>
                    <span class="text-danger small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="desktop-first-aid-card h-100" onclick="openFirstAidModal('stroke')">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="first-aid-icon bg-info bg-opacity-10 text-info">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-0 lang" data-en="Stroke Test (FAST)" data-bn="স্ট্রোক টেস্ট (FAST)">স্ট্রোক টেস্ট (FAST)</h6>
                    </div>
                    <p class="text-sub small mb-3 lang" data-en="If face droops or arm weakens, dial 999 immediately." data-bn="মুখ বেঁকে যাওয়া বা হাত অবশ হলে তৎক্ষণাৎ ৯৯৯ কল দিন।" style="font-size: 0.8rem; line-height: 1.5;">মুখ বেঁকে যাওয়া বা হাত অবশ হলে তৎক্ষণাৎ ৯৯৯ কল দিন।</p>
                    <span class="text-info small fw-semibold lang" data-en="Learn Protocol →" data-bn="বিস্তারিত দেখুন →">বিস্তারিত দেখুন →</span>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="desktop-traffic-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="eyebrow-badge traffic-status-badge d-inline-flex align-items-center gap-1 mb-2">
                        <i class="fa-solid fa-traffic-light"></i>
                        <span class="lang" data-en="Live Road Conditions" data-bn="লাইভ ট্রাফিক ও সড়ক অবস্থা">লাইভ ট্রাফিক ও সড়ক অবস্থা</span>
                    </div>
                    <h4 class="fw-bold mb-1 text-main lang" data-en="Community Traffic Updates" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h4>
                    <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Live congestion, blockades, and route alerts reported by citizens" data-bn="নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য">নাগরিকদের সরাসরি শেয়ার করা জ্যাম, সড়ক বিঘ্নতা ও বিকল্প রুটের রিয়েল-টাইম তথ্য</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ route('traffic.create') }}" class="btn desktop-traffic-alert-btn btn-sm rounded-pill px-3 py-2 fw-bold d-none d-lg-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-plus-circle"></i> <span class="lang" data-en="Post Alert" data-bn="অ্যালার্ট দিন">অ্যালার্ট দিন</span>
                    </a>
                    <a href="{{ route('traffic.index') }}" class="desktop-subtle-link lang" data-en="View All Alerts →" data-bn="সকল ট্রাফিক অ্যালার্ট →">সকল ট্রাফিক অ্যালার্ট →</a>
                </div>
            </div>

            <div class="row g-3 g-xl-4">
                @forelse($trafficAlerts as $tAlert)
                @php
                    $catBadge = match($tAlert->category) {
                        'heavy_traffic' => 'bg-warning text-dark',
                        'accident' => 'bg-danger text-white',
                        'road_blocked' => 'bg-dark text-white',
                        'waterlogging' => 'bg-info text-white',
                        'vip_movement' => 'bg-primary text-white',
                        default => 'bg-secondary text-white'
                    };
                    $catLabelBn = match($tAlert->category) {
                        'heavy_traffic' => 'তীব্র জ্যাম',
                        'accident' => 'দুর্ঘটনা',
                        'road_blocked' => 'সড়ক বন্ধ',
                        'waterlogging' => 'জলাবদ্ধতা',
                        'vip_movement' => 'ভিআইপি মুভমেন্ট',
                        default => $tAlert->category
                    };
                    $catLabelEn = ucfirst(str_replace('_', ' ', $tAlert->category));
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge {{ $catBadge }} rounded-pill px-3 py-1 small fw-bold">
                                    <span class="lang" data-en="{{ $catLabelEn }}" data-bn="{{ $catLabelBn }}">{{ $catLabelBn }}</span>
                                </span>
                                <span class="text-sub small fw-medium">
                                    <i class="fa-regular fa-clock me-1"></i> {{ $tAlert->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <h6 class="fw-bold text-main mb-1 text-truncate" style="font-size: 1rem;">{{ $tAlert->road_name }}</h6>
                            <p class="text-sub small mb-2">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $tAlert->city }}
                            </p>
                            @if($tAlert->note)
                                <div class="p-2-5 rounded-3 mb-3 small text-sub" style="background: rgba(0,0,0,0.025); font-size: 0.8rem; line-height: 1.45;">
                                    {{ $tAlert->note }}
                                </div>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                            <span class="badge bg-light text-primary border rounded-pill px-3 py-1-5 small fw-semibold">
                                <i class="fa-solid fa-thumbs-up me-1"></i> {{ $tAlert->upvotes }} <span class="lang" data-en="Verified" data-bn="ভেরিফাইড">ভেরিফাইড</span>
                            </span>
                            @if($tAlert->lat && $tAlert->lng)
                                <a href="https://www.google.com/maps?q={{ $tAlert->lat }},{{ $tAlert->lng }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-map-location-dot me-1"></i> <span class="lang" data-en="Map" data-bn="ম্যাপ">ম্যাপ</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-lg-8">
                        <div class="desktop-traffic-clear-box p-4 h-100 d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success flex-shrink-0" style="width: 46px; height: 46px; font-size: 1.25rem;">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <div>
                                    <h6 class="fw-bold text-main mb-1 lang" data-en="All Major Routes Clear" data-bn="সব সড়ক স্বাভাবিক রয়েছে">সব সড়ক স্বাভাবিক রয়েছে</h6>
                                    <p class="text-sub small mb-0 lang" data-en="No traffic blockages, waterlogging, or major accidents reported right now." data-bn="বর্তমানে কোনো সড়ক অবরোধ, দুর্ঘটনা বা তীব্র ট্রাফিকের তথ্য নেই।">বর্তমানে কোনো সড়ক অবরোধ, দুর্ঘটনা বা তীব্র ট্রাফিকের তথ্য নেই।</p>
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small flex-shrink-0 lang" data-en="Routes Normal" data-bn="পথঘাট স্বাভাবিক">পথঘাট স্বাভাবিক</span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="desktop-traffic-cta-box p-4 h-100 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="fw-bold text-main mb-1" style="font-size: 0.9rem;">রাস্তায় জ্যাম বা সমস্যা দেখছেন?</div>
                                <div class="text-sub" style="font-size: 0.78rem;">অন্যদের জানাতে তাৎক্ষণিক রিপোর্ট করুন</div>
                            </div>
                            <a href="{{ route('traffic.create') }}" class="btn btn-warning rounded-pill px-3 py-2 fw-bold text-dark flex-shrink-0" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-bullhorn me-1"></i> রিপোর্ট
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="eyebrow-badge d-inline-flex align-items-center gap-1 mb-2" style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); color: #dc2626;">
                    <i class="fa-solid fa-bullhorn text-danger"></i>
                    <span class="fw-bold text-danger lang" data-en="Citizen Emergency Search" data-bn="জরুরি সন্ধান নেটওয়ার্ক">জরুরি সন্ধান নেটওয়ার্ক</span>
                </div>
                <h4 class="fw-bold mb-1 text-main lang" data-en="Missing Persons & Vehicle Trace" data-bn="নিখোঁজ ব্যক্তি ও বস্তু সন্ধান">নিখোঁজ ব্যক্তি ও বস্তু সন্ধান</h4>
                <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Crowdsourced trace for missing persons, elderly patients, stolen vehicles, and pets" data-bn="নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন">নিখোঁজ মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া গাড়ি ও পোষা প্রাণী উদ্ধারে সাহায্য করুন</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('missing.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-bold d-none d-lg-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus-circle"></i> <span class="lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট দিন">সন্ধান রিপোর্ট দিন</span>
                </a>
                <a href="{{ route('missing.index') }}" class="desktop-subtle-link lang" data-en="View All Cases →" data-bn="সকল সন্ধান কেস →">সকল সন্ধান কেস →</a>
            </div>
        </div>

        <div class="row g-3 g-xl-4">
            @forelse($missingAlerts as $mAlert)
                @php
                    $isPerson = $mAlert->category === 'person';
                    $catEn = $isPerson ? 'Missing Person' : ucfirst($mAlert->category);
                    $catBn = match($mAlert->category) {
                        'person' => 'নিখোঁজ ব্যক্তি',
                        'vehicle' => 'যানবাহন',
                        'pet' => 'পোষা প্রাণী',
                        'valuable' => 'মূল্যবান বস্তু',
                        default => $mAlert->category
                    };
                    $iconClass = match($mAlert->category) {
                        'person' => 'fa-user',
                        'vehicle' => 'fa-motorcycle',
                        'pet' => 'fa-paw',
                        'valuable' => 'fa-gem',
                        default => 'fa-circle-question'
                    };
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                @if($isPerson)
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1.5 small fw-bold shadow-sm">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                        <span class="lang" data-en="Missing Person" data-bn="নিখোঁজ ব্যক্তি (জরুরি)">নিখোঁজ ব্যক্তি (জরুরি)</span>
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-main border rounded-pill px-3 py-1.5 small fw-bold">
                                        <i class="fa-solid {{ $iconClass }} me-1"></i>
                                        <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                                    </span>
                                @endif
                                @if($mAlert->reward)
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">
                                        <i class="fa-solid fa-award me-1"></i> {{ $mAlert->reward }}
                                    </span>
                                @endif
                            </div>

                            <div class="mb-3">
                                    @if($mAlert->photo_path)
                                    <div class="d-flex gap-3 align-items-start">
                                        <img src="{{ asset($mAlert->photo_path) }}" class="rounded-3 object-fit-cover shadow-sm flex-shrink-0" style="width: 52px; height: 52px;" alt="{{ $mAlert->title }}" loading="lazy" decoding="async">
                                        <div class="min-w-0 flex-grow-1">
                                            <h6 class="fw-bold text-main mb-1 text-truncate-2" style="font-size: 0.95rem; line-height: 1.35;">
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                    {{ $mAlert->title }}
                                                </a>
                                            </h6>
                                            <small class="text-sub text-truncate d-block">
                                                <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                            </small>
                                        </div>
                                    </div>
                                @else
                                    <div>
                                        <div class="d-flex align-items-start gap-2 mb-1">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-0.5" style="width: 32px; height: 32px; background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.85rem;">
                                                <i class="fa-solid {{ $iconClass }}"></i>
                                            </span>
                                            <h6 class="fw-bold text-main mb-0 text-truncate-2 flex-grow-1" style="font-size: 0.95rem; line-height: 1.35;">
                                                <a href="{{ route('missing.show', $mAlert->id) }}" class="text-decoration-none text-reset">
                                                    {{ $mAlert->title }}
                                                </a>
                                            </h6>
                                        </div>
                                        <small class="text-sub text-truncate d-block">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $mAlert->last_seen_location }}
                                        </small>
                                    </div>
                                @endif
                            </div>

                            @if($mAlert->identifier)
                                <p class="text-sub small mb-3 text-truncate-2" style="font-size: 0.8rem; line-height: 1.45;">
                                    {{ $mAlert->identifier }}
                                </p>
                            @endif
                        </div>

                        <div class="d-flex gap-2 pt-3 border-top mt-auto align-items-center">
                            <a href="tel:{{ $mAlert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold flex-grow-1">
                                <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল করুন">কল করুন</span>
                            </a>
                            <a href="{{ route('missing.show', $mAlert->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-semibold text-white">
                                <span class="lang" data-en="Details" data-bn="বিস্তারিত">Details</span>
                                @if($mAlert->sightings->count() > 0)
                                    <span class="badge bg-white text-danger rounded-pill ms-1">{{ $mAlert->sightings->count() }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                        <i class="fa-solid fa-shield-heart text-success fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1 lang" data-en="No Active Missing Alerts" data-bn="কোনো নিখোঁজ রিপোর্ট নেই">কোনো নিখোঁজ রিপোর্ট নেই</h6>
                        <p class="text-sub small mb-0 lang" data-en="All reported persons and valuables are currently accounted for." data-bn="সকল কেস সমাধান হয়েছে অথবা নতুন কোনো সন্ধান রিপোর্ট নেই।">সকল কেস সমাধান হয়েছে অথবা নতুন কোনো সন্ধান রিপোর্ট নেই।</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mb-5">
        
        <div class="desktop-group-bar p-3 px-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-droplet text-danger"></i>
                <span class="small fw-bold text-main lang" data-en="Find Ready Donors by Group:" data-bn="গ্রুপ অনুযায়ী রক্তদাতা খুঁজুন:">গ্রুপ অনুযায়ী রক্তদাতা খুঁজুন:</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $grp)
                    <a href="{{ url('/blood/donors?group='.urlencode($grp)) }}" class="blood-group-chip">
                        {{ $grp }}
                    </a>
                @endforeach
            </div>
        </div>

        @php
            $showTopDonors = ($counts['donors'] >= 5 && $recentDonors->count() >= 5);
        @endphp

        @if($showTopDonors)
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                        <div>
                            <h5 class="fw-bold mb-1 text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
                            <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Patients critically requiring blood right now" data-bn="বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন">বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন</p>
                        </div>
                        <a href="{{ url('/blood/requests') }}" class="desktop-subtle-link lang" data-en="View All Requests →" data-bn="সকল আবেদন →">সকল আবেদন →</a>
                    </div>

                    <div class="row g-3 g-xl-4">
                        @forelse($bloodRequests as $req)
                            <div class="col-md-6">
                                <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="desktop-blood-badge">{{ $req->blood_group }}</span>
                                            <div class="d-flex flex-wrap align-items-center justify-content-end gap-1.5">
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1 small fw-bold">
                                                    {{ $req->bags_needed }} <span class="lang" data-en="Bags" data-bn="ব্যাগ প্রয়োজন">ব্যাগ প্রয়োজন</span>
                                                </span>
                                                @if($req->urgency)
                                                    <span class="badge urgency-pill-badge rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 0.72rem;">
                                                        {{ $req->urgency }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-main mb-1 text-truncate-2" style="font-size: 0.98rem; line-height: 1.38;">{{ $req->hospital_name }}</h6>
                                        <div class="text-sub small mb-3">
                                            <div><i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}</div>
                                            <div class="mt-1"><i class="fa-regular fa-clock me-1"></i> {{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 pt-3 border-top mt-3">
                                        <a href="tel:{{ $req->phone }}" class="btn btn-dark btn-sm rounded-pill w-100 fw-semibold py-2">
                                            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল করুন">Call Contact</span>
                                        </a>
                                        <a href="{{ url('/blood/requests') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">
                                            <span class="lang" data-en="Details" data-bn="বিস্তারিত">Details</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-4 text-center">
                                <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                                    <i class="fa-solid fa-heart-circle-check text-success fs-2 mb-2"></i>
                                    <h6 class="fw-bold mb-1 lang" data-en="No Urgent Blood Requests" data-bn="বর্তমানে রক্তের জরুরি আবেদন নেই">বর্তমানে রক্তের জরুরি আবেদন নেই</h6>
                                    <p class="text-sub small mb-3 lang" data-en="All patients currently accounted for." data-bn="সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।">সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।</p>
                                    <a href="{{ route('blood.request.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                        <i class="fa-solid fa-plus-circle me-1"></i> <span class="lang" data-en="Post Request" data-bn="আবেদন পোস্ট করুন">আবেদন পোস্ট করুন</span>
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="desktop-sidebar-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-main mb-0 lang" data-en="Top Donors" data-bn="শীর্ষ রক্তদাতারা">শীর্ষ রক্তদাতারা</h6>
                            <a href="{{ url('/blood/donors') }}" class="desktop-subtle-link small lang" data-en="View All" data-bn="সকল ডোনার">View All</a>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            @foreach($recentDonors as $donor)
                                <div class="d-flex align-items-center gap-3 p-1">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($donor->name) }}&background=random" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;" loading="lazy" decoding="async">
                                    <div class="flex-grow-1 text-truncate">
                                        <div class="fw-semibold text-main small text-truncate" style="font-size: 0.88rem;">{{ $donor->name }}</div>
                                        <div class="text-sub" style="font-size: 0.75rem;">{{ $donor->address ?? 'Bangladesh' }}</div>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2-5 py-1 small fw-bold">
                                        {{ $donor->blood_group }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="desktop-sidebar-card p-4 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 text-primary">
                            <i class="fa-solid fa-shield-halved"></i>
                            <h6 class="fw-bold mb-0 lang" data-en="Emergency Safety Protocol" data-bn="জরুরী নিরাপত্তা প্রোটোকল">জরুরী নিরাপত্তা প্রোটোকল</h6>
                        </div>
                        <ul class="small text-sub mb-0 ps-3 d-flex flex-column gap-2" style="font-size: 0.8rem; line-height: 1.5;">
                            <li class="lang" data-en="Stay calm and clearly state your exact location and landmark." data-bn="শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।">শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।</li>
                            <li class="lang" data-en="For severe fire or road accident, dial 999 immediately." data-bn="মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।">মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।</li>
                            <li class="lang" data-en="Always verify the patient's hospital and cabin before donating blood." data-bn="রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।">রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।</li>
                        </ul>
                    </div>

                    <div class="desktop-sidebar-card p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <h6 class="fw-bold text-main mb-1 lang" data-en="Become a Lifesaver" data-bn="জীবন বাঁচাতে এগিয়ে আসুন">জীবন বাঁচাতে এগিয়ে আসুন</h6>
                        <p class="text-sub small mb-3" style="font-size: 0.8rem; line-height: 1.5;">জরুরি মুহূর্তে আপনার এক ব্যাগ রক্ত বাঁচাতে পারে একটি মূল্যবান প্রাণ।</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('blood.request.create') }}" class="btn btn-danger rounded-pill py-2 fw-semibold" style="font-size: 0.84rem;">
                                <i class="fa-solid fa-droplet me-1"></i> <span class="lang" data-en="Post Blood Request" data-bn="রক্তের আবেদন পোস্ট করুন">রক্তের আবেদন পোস্ট করুন</span>
                            </a>
                            <a href="{{ url('/blood/donors') }}" class="btn btn-outline-secondary rounded-pill py-2 fw-semibold" style="font-size: 0.84rem;">
                                <span class="lang" data-en="Browse All Donors" data-bn="সকল রক্তদাতা দেখুন">সকল রক্তদাতা দেখুন</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="desktop-campaign-clean p-4 px-xl-5">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <span class="badge bg-danger rounded-pill px-3 py-1 small fw-bold mb-2 lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                                <h5 class="fw-bold text-white mb-1 lang" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h5>
                                <p class="small text-white-50 mb-0"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span></p>
                            </div>
                            <a href="{{ url('/blood') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-dark text-decoration-none lang" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                                অংশগ্রহণ করুন
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div>
                    <h5 class="fw-bold mb-1 text-main lang" data-en="Urgent Blood Needs" data-bn="জরুরী রক্তের আবেদন">জরুরী রক্তের আবেদন</h5>
                    <p class="text-sub small fw-medium mt-1 mb-0 lang" data-en="Patients critically requiring blood right now" data-bn="বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন">বর্তমানে যাদের তাৎক্ষণিক রক্ত প্রয়োজন</p>
                </div>
                <a href="{{ url('/blood/requests') }}" class="desktop-subtle-link lang" data-en="View All Requests →" data-bn="সকল আবেদন →">সকল আবেদন →</a>
            </div>

            <div class="row g-3 g-xl-4 mb-4">
                @forelse($bloodRequests as $req)
                    <div class="col-lg-4 col-md-6">
                        <div class="desktop-request-clean-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="desktop-blood-badge">{{ $req->blood_group }}</span>
                                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-1.5">
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1 small fw-bold">
                                            {{ $req->bags_needed }} <span class="lang" data-en="Bags" data-bn="ব্যাগ প্রয়োজন">ব্যাগ প্রয়োজন</span>
                                        </span>
                                        @if($req->urgency)
                                            <span class="badge bg-warning bg-opacity-15 text-dark rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 0.72rem;">
                                                {{ $req->urgency }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <h6 class="fw-bold text-main mb-1 text-truncate" style="font-size: 1rem;">{{ $req->hospital_name }}</h6>
                                <div class="text-sub small mb-3">
                                    <div><i class="fa-solid fa-user me-1 text-danger"></i> {{ $req->patient_name }}</div>
                                    <div class="mt-1"><i class="fa-regular fa-clock me-1"></i> {{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="d-flex gap-2 pt-3 border-top mt-3">
                                <a href="tel:{{ $req->phone }}" class="btn btn-dark btn-sm rounded-pill w-100 fw-semibold py-2">
                                    <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল করুন">Call Contact</span>
                                </a>
                                <a href="{{ url('/blood/requests') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">
                                    <span class="lang" data-en="Details" data-bn="বিস্তারিত">Details</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-4 text-center">
                        <div class="p-4 rounded-4" style="background: rgba(0,0,0,0.02);">
                            <i class="fa-solid fa-heart-circle-check text-success fs-2 mb-2"></i>
                            <h6 class="fw-bold mb-1 lang" data-en="No Urgent Blood Requests" data-bn="বর্তমানে রক্তের জরুরি আবেদন নেই">বর্তমানে রক্তের জরুরি আবেদন নেই</h6>
                            <p class="text-sub small mb-3 lang" data-en="All patients currently accounted for." data-bn="সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।">সব রোগীর রক্তের চাহিদা আপাতত মেটানো হয়েছে।</p>
                            <a href="{{ route('blood.request.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="fa-solid fa-plus-circle me-1"></i> <span class="lang" data-en="Post Request" data-bn="আবেদন পোস্ট করুন">আবেদন পোস্ট করুন</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="desktop-campaign-clean p-4 p-xl-5 w-100 rounded-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 small fw-bold mb-2 align-self-start lang" data-en="Upcoming Campaign" data-bn="আসন্ন ক্যাম্পেইন">আসন্ন ক্যাম্পেইন</span>
                            <h5 class="fw-bold text-white mb-2 lang" data-en="Mega Blood Donation Camp 2026" data-bn="মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬">মেগা ব্লাড ডোনেশন ক্যাম্প ২০২৬</h5>
                            <p class="small text-white-50 mb-4"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <span class="lang" data-en="TSC Auditorium, University of Dhaka • 10-12 August" data-bn="টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট">টিএসসি অডিটোরিয়াম, ঢাকা বিশ্ববিদ্যালয় • ১০-১২ আগস্ট</span></p>
                        </div>
                        <a href="{{ url('/blood') }}" class="btn btn-light rounded-pill px-4 py-2.5 fw-semibold text-dark text-decoration-none align-self-start lang" data-en="Join Campaign" data-bn="অংশগ্রহণ করুন">
                            অংশগ্রহণ করুন
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-flex">
                    <div class="desktop-sidebar-card p-4 p-xl-5 w-100 rounded-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3 text-primary">
                                <i class="fa-solid fa-shield-halved"></i>
                                <h6 class="fw-bold mb-0 lang" data-en="Emergency Safety Protocol" data-bn="জরুরী নিরাপত্তা প্রোটোকল">জরুরী নিরাপত্তা প্রোটোকল</h6>
                            </div>
                            <ul class="small text-sub mb-0 ps-3 d-flex flex-column gap-2" style="font-size: 0.85rem; line-height: 1.6;">
                                <li class="lang" data-en="Stay calm and clearly state your exact location and landmark." data-bn="শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।">শান্ত থাকুন এবং আপনার সঠিক লোকেশন ও ল্যান্ডমার্ক জানান।</li>
                                <li class="lang" data-en="For severe fire or road accident, dial 999 immediately." data-bn="মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।">মারাত্মক অগ্নিকাণ্ড বা দুর্ঘটনায় অবিলম্বে ৯৯৯ কল দিন।</li>
                                <li class="lang" data-en="Always verify the patient's hospital and cabin before donating blood." data-bn="রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।">রক্তদানের পূর্বে রোগীর হসপিটাল ও কেবিন নিশ্চিত করুন।</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

</div>

<div class="modal fade bottom-sheet-mobile" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 pt-2" style="background: var(--nav-bg); color: var(--text-main); border-top-left-radius: 28px !important; border-top-right-radius: 28px !important; height: 80vh !important; max-height: 80vh !important;">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="rounded-circle p-0 d-inline-flex align-items-center justify-content-center shadow-2xs" style="width: 36px; height: 36px; background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%); color: #dc2626;">
                        <i class="fa-solid fa-location-dot" style="font-size: 0.95rem;"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 lang" data-en="Select Your Location" data-bn="আপনার এলাকা নির্বাচন করুন" style="font-size: 1.02rem; letter-spacing: -0.2px;">আপনার এলাকা নির্বাচন করুন</h6>
                        <div class="text-sub mt-0.5" style="font-size: 0.7rem;">বাংলাদেশের যেকোনো জেলা বা এলাকা বেছে নিন</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem; padding: 6px;"></button>
            </div>

            <div class="gps-hero-card mb-2.5 p-3 rounded-4 d-flex align-items-center justify-content-between touch-press cursor-pointer" onclick="bootstrap.Modal.getInstance(document.getElementById('locationModal')).hide(); setTimeout(detectUserLocation, 300);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="gps-icon-wrapper rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0">
                        <i class="fa-solid fa-location-crosshairs fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-main" style="font-size: 0.88rem; line-height: 1.25;">
                            <span class="lang" data-en="Live GPS Auto-Detect" data-bn="লাইভ জিপিএস অটো-ডিটেক্ট">লাইভ জিপিএস অটো-ডিটেক্ট</span>
                        </div>
                        <div class="text-sub mt-0.5" style="font-size: 0.7rem;">
                            <span class="lang" data-en="Accurate distance to nearest services" data-bn="নিকটস্থ জরুরি সেবার সঠিক দূরত্ব মাপুন">নিকটস্থ জরুরি সেবার সঠিক দূরত্ব মাপুন</span>
                        </div>
                    </div>
                </div>
                <span class="badge rounded-pill bg-danger text-white px-2.5 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-2xs flex-shrink-0" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-bolt" style="font-size: 0.65rem;"></i>
                    <span class="lang" data-en="Locate" data-bn="সনাক্ত">সনাক্ত</span>
                </span>
            </div>

            <div class="position-relative mb-2">
                <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.8rem; pointer-events: none;"></i>
                <input type="text" id="areaModalSearch" class="form-control rounded-pill ps-5 pe-3 py-2 border shadow-none" placeholder="জেলা বা এলাকা খুঁজুন (যেমন: বগুড়া, কুমিল্লা, মিরপুর)..." style="font-size: 0.82rem;" oninput="filterAreaCards(this.value)">
            </div>

            <div class="d-flex gap-1.5 overflow-x-auto pb-1.5 mb-2" style="scrollbar-width: none;">
                <button type="button" class="btn btn-sm btn-danger rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn active" data-div="all" onclick="filterByDivision('all', this)" style="font-size: 0.72rem; white-space: nowrap;">সব এলাকা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Dhaka" onclick="filterByDivision('Dhaka', this)" style="font-size: 0.72rem; white-space: nowrap;">ঢাকা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Chattogram" onclick="filterByDivision('Chattogram', this)" style="font-size: 0.72rem; white-space: nowrap;">চট্টগ্রাম</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Rajshahi" onclick="filterByDivision('Rajshahi', this)" style="font-size: 0.72rem; white-space: nowrap;">রাজশাহী</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Khulna" onclick="filterByDivision('Khulna', this)" style="font-size: 0.72rem; white-space: nowrap;">খুলনা</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Barishal" onclick="filterByDivision('Barishal', this)" style="font-size: 0.72rem; white-space: nowrap;">বরিশাল</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Sylhet" onclick="filterByDivision('Sylhet', this)" style="font-size: 0.72rem; white-space: nowrap;">সিলেট</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Rangpur" onclick="filterByDivision('Rangpur', this)" style="font-size: 0.72rem; white-space: nowrap;">রংপুর</button>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold div-filter-btn" data-div="Mymensingh" onclick="filterByDivision('Mymensingh', this)" style="font-size: 0.72rem; white-space: nowrap;">ময়মনসিংহ</button>
            </div>

            <div class="row row-cols-2 g-2 mb-2" id="areaCardsGrid" style="max-height: calc(80vh - 270px); overflow-y: auto; scrollbar-width: thin;"></div>

            <div id="noAreaResult" class="text-center py-4 d-none">
                <i class="fa-solid fa-map-location-dot text-muted fs-3 mb-2"></i>
                <div class="text-sub small">কোনো জেলা বা এলাকা পাওয়া যায়নি</div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<script src="{{ asset('js/proyojon-districts.js') }}?v={{ @filemtime(public_path('js/proyojon-districts.js')) }}" defer></script>
<script src="{{ asset('js/proyojon-home.js') }}?v={{ @filemtime(public_path('js/proyojon-home.js')) }}" defer></script>
@endsection