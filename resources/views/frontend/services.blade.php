@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .top-back-btn {
        width: 42px; height: 42px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.06);
        display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: 0.2s;
    }
    .top-back-btn:hover { background: #f8fafc; color: #0f172a; }
    [data-theme="dark"] .top-back-btn { background: #18181b; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); }
    [data-theme="dark"] .top-back-btn:hover { background: #27272a; }

    /* Modern Glass Search Bar */
    .search-box-wrapper {
        background: var(--nav-bg, #ffffff);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.08);
        transition: all 0.25s ease;
        position: relative;
    }
    .search-box-wrapper:focus-within {
        border-color: #3b82f6 !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.12);
    }
    [data-theme="dark"] .search-box-wrapper {
        background: #18181b;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .search-box-wrapper:focus-within {
        border-color: #60a5fa !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.25);
    }
    [data-theme="dark"] .search-box-wrapper input {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .search-box-wrapper input::placeholder {
        color: #94a3b8 !important;
    }

    .search-shortcut-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.05);
        color: #64748b;
        border: 1px solid rgba(0, 0, 0, 0.06);
        pointer-events: none;
    }
    [data-theme="dark"] .search-shortcut-badge {
        background: rgba(255, 255, 255, 0.08);
        color: #94a3b8;
        border-color: rgba(255, 255, 255, 0.1);
    }

    .search-clear-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        display: none;
        padding: 6px 10px;
        font-size: 1rem;
        cursor: pointer;
        transition: color 0.2s;
    }
    .search-clear-btn:hover { color: #ef4444; }

    /* Filter Chips */
    .service-chip {
        background: var(--nav-bg, #ffffff);
        border: 1px solid rgba(0, 0, 0, 0.08);
        color: #475569;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .service-chip:hover {
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.3);
        color: #2563eb;
    }
    .service-chip.active {
        background: #0f172a !important;
        border-color: #0f172a !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.18);
    }
    .service-chip .chip-count {
        background: rgba(0, 0, 0, 0.06);
        color: #475569;
        font-size: 0.72rem;
        padding: 2px 7px;
    }
    .service-chip.active .chip-count {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .service-chip {
        background: #18181b;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .service-chip:hover {
        background: rgba(96, 165, 250, 0.15);
        color: #93c5fd;
    }
    [data-theme="dark"] .service-chip.active {
        background: #3b82f6 !important;
        border-color: #3b82f6 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.3);
    }
    [data-theme="dark"] .service-chip .chip-count {
        background: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }

    /* Modern Card Layout */
    .common-service-card {
        background: var(--nav-bg, #ffffff);
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.06);
        transition: transform 0.25s cubic-bezier(0.2, 0, 0.1, 1), border-color 0.25s, box-shadow 0.25s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }
    .common-service-card:hover {
        transform: translateY(-3px);
        border-color: rgba(59, 130, 246, 0.35) !important;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
    }
    [data-theme="dark"] .common-service-card {
        background: #18181b;
        border: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    [data-theme="dark"] .common-service-card:hover {
        border-color: rgba(96, 165, 250, 0.4) !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
    }

    /* Status & Type Chips */
    .service-type-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        letter-spacing: -0.1px;
    }
    .govt-badge {
        background: rgba(37, 99, 235, 0.08);
        color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.2);
    }
    [data-theme="dark"] .govt-badge {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border-color: rgba(59, 130, 246, 0.3);
    }
    .private-badge {
        background: rgba(16, 185, 129, 0.08);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    [data-theme="dark"] .private-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
        border-color: rgba(16, 185, 129, 0.3);
    }
    .hours-badge {
        background: rgba(245, 158, 11, 0.1);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.25);
    }
    [data-theme="dark"] .hours-badge {
        background: rgba(245, 158, 11, 0.15);
        color: #fde047;
        border-color: rgba(245, 158, 11, 0.3);
    }

    .service-title { color: #0f172a; font-weight: 800; font-size: 1.15rem; margin-bottom: 6px; line-height: 1.35; }
    [data-theme="dark"] .service-title { color: #f8fafc; }

    .service-address { font-size: 0.88rem; color: #64748b; display: flex; align-items: flex-start; gap: 8px; line-height: 1.45; }
    [data-theme="dark"] .service-address { color: #94a3b8; }

    .service-divider { border-top: 1px solid rgba(0, 0, 0, 0.05); margin: 18px 0 14px 0; }
    [data-theme="dark"] .service-divider { border-top: 1px solid rgba(255, 255, 255, 0.06); }

    .phone-text { color: #0f172a; font-weight: 700; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; }
    [data-theme="dark"] .phone-text { color: #f8fafc; }
    [data-theme="dark"] .phone-text i { color: #94a3b8 !important; }

    /* Map Pin Action */
    .map-btn {
        width: 44px; height: 44px; border-radius: 14px;
        background: rgba(37, 99, 235, 0.08); color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.18);
        display: flex; justify-content: center; align-items: center;
        transition: all 0.2s ease;
    }
    .map-btn:hover {
        background: #2563eb; color: #ffffff;
        transform: scale(1.05);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
    }
    [data-theme="dark"] .map-btn {
        background: rgba(59, 130, 246, 0.15); color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.3);
    }
    [data-theme="dark"] .map-btn:hover {
        background: #3b82f6; color: #ffffff;
    }
    
    /* 48px Call Action Button */
    .call-btn {
        width: 48px; height: 48px; border-radius: 50%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff; border: none;
        display: flex; justify-content: center; align-items: center;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        font-size: 1.15rem;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s;
    }
    .call-btn:hover {
        transform: scale(1.06); color: #ffffff;
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
    }
    .call-btn:active { transform: scale(0.95); }
    [data-theme="dark"] .call-btn {
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    }
    
    /* Clean Slate/Neutral Distance Badge */
    .distance-badge {
        font-size: 0.75rem;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 3px 10px;
        border-radius: 9999px;
        font-weight: 700;
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: -0.2px;
    }
    [data-theme="dark"] .distance-badge {
        background: rgba(148, 163, 184, 0.12);
        color: #cbd5e1;
        border-color: rgba(148, 163, 184, 0.2);
    }

    .map-modal-content { background: #ffffff; }
    [data-theme="dark"] .map-modal-content { background: #18181b; color: #fff; border: 1px solid rgba(255,255,255,0.08) !important; }
    .map-modal-header { background: #f8fafc; border-bottom: 1px solid rgba(0,0,0,0.05); }
    [data-theme="dark"] .map-modal-header { background: #27272a; border-bottom: 1px solid rgba(255,255,255,0.05); }
    [data-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    .custom-map-pin { background: transparent; border: none; }
    .custom-user-pin { background: transparent; border: none; }
    .leaflet-control-attribution { display: none !important; }
    [data-theme="dark"] #serviceLeafletMap .leaflet-tile { filter: invert(90%) hue-rotate(180deg) contrast(85%); }

    .user-pulse-marker { position: relative; width: 26px; height: 26px; }
    .user-pulse-dot { position: absolute; top: 5px; left: 5px; width: 16px; height: 16px; border-radius: 50%; background: #2563eb; border: 2.5px solid #ffffff; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.45); z-index: 2; }
    .user-pulse-ring { position: absolute; top: 0; left: 0; width: 26px; height: 26px; border-radius: 50%; background: rgba(37, 99, 235, 0.35); animation: user-marker-pulse 2s infinite ease-out; z-index: 1; }
    @keyframes user-marker-pulse { 0% { transform: scale(0.6); opacity: 1; } 100% { transform: scale(2.2); opacity: 0; } }

    .map-route-badge {
        position: absolute; top: 12px; left: 12px; z-index: 1000;
        background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(8px);
        color: #ffffff; padding: 6px 14px; border-radius: 9999px;
        font-size: 0.8rem; font-weight: 700; display: none;
        align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.15); pointer-events: none;
    }
    
    .list-divider-text { font-size: 0.85rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    [data-theme="dark"] .list-divider-text { background: #18181b !important; color: #cbd5e1 !important; border-color: #27272a !important; }

    @media (max-width: 767.98px) {
        #serviceLeafletMap {
            height: 240px !important;
        }
        .modal-action-buttons {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .modal-action-buttons .btn {
            padding: 11px 8px !important;
            font-size: 0.86rem !important;
        }
        .common-service-card {
            padding: 16px !important;
            border-radius: 20px !important;
        }
        .service-title {
            font-size: 1.08rem !important;
        }
        .map-btn {
            width: 40px !important;
            height: 40px !important;
        }
        .call-btn {
            width: 42px !important;
            height: 42px !important;
        }
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}" style="max-width: 180px;">{{ $titleEn }}</h6>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.85rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <!-- Desktop Page Header & Breadcrumbs (Only on Desktop) -->
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-sub">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub"><i class="fa-solid fa-house me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub">Services</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">{{ $titleEn }}</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleEn }}</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Home" data-bn="হোমে ফিরে যান">হোমে ফিরে যান</span>
            </a>
        </div>
    </div>

    <!-- Modern Search Bar -->
    <div class="mb-3 mt-1">
        <div class="search-box-wrapper d-flex align-items-center px-3 py-1">
            <i class="fa-solid fa-magnifying-glass text-muted me-2 fs-5"></i>
            <input type="text" id="realtimeSearch" class="form-control border-0 py-3 shadow-none bg-transparent lang" placeholder="Search by name or location..." data-en="Search by name or location..." data-bn="নাম বা ঠিকানা দিয়ে খুঁজুন..." style="font-size: 0.95rem;">
            <button type="button" id="clearSearchBtn" class="search-clear-btn" title="Clear search">
                <i class="fa-solid fa-circle-xmark"></i>
            </button>
            <span class="search-shortcut-badge d-none d-md-inline-block ms-2">Ctrl K</span>
        </div>
    </div>

    <!-- Quick Filter Chips (Scrollable on Mobile, Wrap on Desktop) -->
    <div class="filter-pills-scroll mb-4">
        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-bold service-chip active flex-shrink-0" data-filter="all">
            <i class="fa-solid fa-list-check me-1"></i>
            <span class="lang" data-en="All Services" data-bn="সব সেবা">সব সেবা</span>
            <span class="badge rounded-pill ms-1 chip-count" id="countAll">{{ count($services) }}</span>
        </button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold service-chip flex-shrink-0" data-filter="govt">
            <i class="fa-solid fa-building-columns text-primary me-1"></i>
            <span class="lang" data-en="Govt / Public" data-bn="🏛️ সরকারি">🏛️ সরকারি</span>
            <span class="badge rounded-pill ms-1 chip-count" id="countGovt">0</span>
        </button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold service-chip flex-shrink-0" data-filter="private">
            <i class="fa-solid fa-hospital-user text-success me-1"></i>
            <span class="lang" data-en="Private / Verified" data-bn="🏥 বেসরকারি">🏥 বেসরকারি</span>
            <span class="badge rounded-pill ms-1 chip-count" id="countPrivate">0</span>
        </button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold service-chip flex-shrink-0" data-filter="247">
            <i class="fa-solid fa-bolt text-warning me-1"></i>
            <span class="lang" data-en="24/7 Available" data-bn="⚡ ২৪/৭ খোলা">⚡ ২৪/৭ খোলা</span>
            <span class="badge rounded-pill ms-1 chip-count" id="count247">0</span>
        </button>
    </div>

    <!-- Services Grid List -->
    <div class="row g-3 pb-5" id="serviceListContainer">
        @if($type != 'blood_donor')
            @foreach($services as $service)
            @php
                $isGovt = in_array($service->type, ['police', 'fire_service']) 
                    || preg_match('/(medical college|govt|government|general hospital|suhrawardy|kurmitola|bsmmu|dhaka medical|national|shishu|institute)/i', $service->name_en);
                $sector = $isGovt ? 'govt' : 'private';
                $is247 = in_array($service->type, ['police', 'fire_service', 'ambulance']) 
                    || preg_match('/(emergency|hospital|icu|ambulance|24\/7|central)/i', $service->name_en);
            @endphp
            <div class="col-12 col-md-6 col-lg-4 service-card-item" 
                 data-lat="{{ $service->lat }}" 
                 data-lng="{{ $service->lng }}" 
                 data-name="{{ strtolower($service->name_en) }}"
                 data-sector="{{ $sector }}"
                 data-is-247="{{ $is247 ? 'true' : 'false' }}">
                <div class="common-service-card">
                    <div>
                        <!-- Status Chip & Map Action -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                @if($isGovt)
                                    <span class="service-type-badge govt-badge">
                                        <i class="fa-solid fa-building-columns me-1"></i>
                                        <span class="lang" data-en="Govt" data-bn="সরকারি">সরকারি</span>
                                    </span>
                                @else
                                    <span class="service-type-badge private-badge">
                                        <i class="fa-solid fa-shield-check me-1"></i>
                                        <span class="lang" data-en="Private / Verified" data-bn="বেসরকারি / ভেরিফাইড">বেসরকারি / ভেরিফাইড</span>
                                    </span>
                                @endif

                                @if($is247)
                                    <span class="service-type-badge hours-badge">
                                        <i class="fa-solid fa-bolt me-1 text-warning"></i> 24/7
                                    </span>
                                @endif
                            </div>

                            @if($service->lat && $service->lng)
                            <button type="button" class="map-btn flex-shrink-0" 
                                data-bs-toggle="tooltip" 
                                data-bs-placement="top" 
                                title="গুগল ম্যাপে দেখুন"
                                data-en-title="View on Google Maps" 
                                data-bn-title="গুগল ম্যাপে দেখুন"
                                onclick="openMapModal('{{ $service->lat }}', '{{ $service->lng }}', '{{ addslashes($service->name_en) }}', '{{ addslashes($service->name_bn ?? $service->name_en) }}', '{{ addslashes($service->address ?? '') }}', '{{ addslashes($service->phone ?? '') }}', '{{ $sector }}', this)">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </button>
                            @endif
                        </div>

                        <!-- Service Details -->
                        <div class="search-content">
                            <h5 class="service-title lang" data-en="{{ $service->name_en }}" data-bn="{{ $service->name_bn ?? $service->name_en }}">{{ $service->name_en }}</h5>
                            
                            @if($service->address)
                            <div class="service-address mt-1">
                                <i class="fa-solid fa-location-dot text-muted mt-1 flex-shrink-0"></i>
                                <span>{{ $service->address }}</span>
                            </div>
                            @endif
                            
                            <!-- Slate/Neutral Distance Badge -->
                            <div class="distance-badge" style="display: none;"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="service-divider"></div>
                        
                        <div class="d-flex align-items-center justify-content-between search-phone">
                            <div class="phone-text">
                                <i class="fa-solid fa-phone-volume text-muted"></i> <span>{{ $service->phone }}</span>
                            </div>
                            
                            <a href="tel:{{ $service->phone }}" class="call-btn" title="Call Now">
                                <i class="fa-solid fa-phone"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
        <div class="col-12 text-center py-4">
            <p>Blood Donor UI Goes Here</p>
        </div>
        @endif

        <div class="col-12 text-center py-5" id="noResultFound" style="display: none;">
            <div class="p-4 rounded-4 mx-auto" style="max-width: 380px; background: rgba(0,0,0,0.02);">
                <i class="fa-solid fa-magnifying-glass fs-2 text-muted mb-2"></i>
                <h5 class="fw-bold mb-1 lang" data-en="No matching services found" data-bn="কোনো সেবা পাওয়া যায়নি">No matching services found</h5>
                <p class="text-sub small mb-0 lang" data-en="Try searching with a different name, district, or filter." data-bn="ভিন্ন নাম, এলাকা বা ফিল্টার নির্বাচন করে পুনরায় চেষ্টা করুন।">ভিন্ন নাম, এলাকা বা ফিল্টার নির্বাচন করে পুনরায় চেষ্টা করুন।</p>
            </div>
        </div>
    </div>

    <!-- Interactive Map Modal (Native Bottom Sheet on Mobile, Modal on Desktop) -->
    <div class="modal fade bottom-sheet-mobile" id="mapPopupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg map-modal-content">
                <span class="sheet-drag-handle d-md-none"></span>
                <div class="modal-header border-0 map-modal-header py-2.5 px-3 px-md-4 d-flex align-items-center justify-content-between">
                    <div style="min-width: 0; flex: 1;" class="pe-2">
                        <div class="d-flex align-items-center gap-1.5 mb-1 flex-wrap">
                            <span class="badge rounded-pill px-2 py-0.5 text-uppercase fw-bold" id="mapModalSectorBadge" style="font-size: 0.68rem; background: rgba(59, 130, 246, 0.1); color: #2563eb;">Service</span>
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0.5 fw-bold" id="mapModalDistanceBadge" style="font-size: 0.68rem; display: none;"></span>
                        </div>
                        <h5 class="modal-title fw-bold mb-0 text-truncate" id="mapModalTitle" style="font-size: 1.05rem;">Location Details</h5>
                    </div>
                    <div class="d-flex align-items-center gap-1.5 flex-shrink-0">
                        <button type="button" id="modalToggleRouteBtn" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-bold d-flex align-items-center gap-1" style="font-size: 0.78rem;" onclick="toggleRouteInModal()">
                            <i class="fa-solid fa-route"></i>
                            <span id="modalToggleRouteText" class="lang" data-en="Hide Route" data-bn="রুট লুকান">রুট লুকান</span>
                        </button>
                        <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                
                <div class="modal-body p-0 position-relative">
                    <!-- Floating Route Information Badge on Map -->
                    <div id="mapRouteBadge" class="map-route-badge">
                        <i class="fa-solid fa-car text-primary"></i>
                        <span id="mapRouteBadgeText">রুট তৈরি হচ্ছে...</span>
                    </div>

                    <!-- Interactive Leaflet Map -->
                    <div id="serviceLeafletMap" style="height: 350px; width: 100%; z-index: 1;"></div>
                    
                    <!-- Service Meta Details Box -->
                    <div class="p-3 p-md-4 border-top" style="background: var(--nav-bg, #ffffff);">
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-md-7">
                                <div class="d-flex align-items-start gap-2 mb-1.5">
                                    <i class="fa-solid fa-location-dot text-danger mt-1 fs-5 flex-shrink-0"></i>
                                    <div>
                                        <div class="fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px; font-size: 0.7rem;">Address / ঠিকানা</div>
                                        <div class="fw-semibold text-break" id="mapModalAddress" style="font-size: 0.92rem;">-</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small mt-1">
                                    <i class="fa-solid fa-compass text-primary"></i>
                                    <span id="mapModalCoords" class="font-monospace" style="font-size: 0.78rem;">Lat: 0.000, Lng: 0.000</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-5">
                                <div class="modal-action-buttons d-grid gap-2">
                                    <a href="#" id="mapModalCallBtn" class="btn btn-success rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                        <i class="fa-solid fa-phone-volume"></i>
                                        <span id="mapModalPhoneText">Call Service</span>
                                    </a>
                                    <a href="#" id="getDirectionBtn" target="_blank" class="btn btn-primary rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                        <i class="fa-solid fa-diamond-turn-right"></i>
                                        <span class="lang" data-en="Navigate in Maps" data-bn="গুগল ম্যাপে দিকনির্দেশনা">গুগল ম্যাপে দিকনির্দেশনা</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    let mapModalInstance = null;
    let leafletMap = null;
    let leafletMarker = null;
    let currentUserMarker = null;
    let currentRouteLayer = null;
    let currentRouteOutline = null;
    let currentServiceCoords = null;
    let isRouteActive = false;
    let currentChipFilter = 'all';

    function initOrUpdateServiceMap(lat, lng, title, address) {
        let mapContainer = document.getElementById('serviceLeafletMap');
        if (!mapContainer || typeof L === 'undefined') return;

        if (!leafletMap) {
            leafletMap = L.map('serviceLeafletMap', {
                zoomControl: true,
                scrollWheelZoom: true,
                attributionControl: false
            }).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(leafletMap);
        } else {
            leafletMap.setView([lat, lng], 15);
        }

        if (leafletMarker) {
            leafletMap.removeLayer(leafletMarker);
        }

        let customIcon = L.divIcon({
            className: 'custom-map-pin',
            html: `<div style="background: #ef4444; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.5); border: 2.5px solid white; font-size: 14px;"><i class="fa-solid fa-location-dot"></i></div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -34]
        });

        leafletMarker = L.marker([lat, lng], { icon: customIcon }).addTo(leafletMap);
        
        let popupContent = `
            <div style="font-family: inherit; min-width: 170px; padding: 4px;">
                <h6 style="font-weight: 800; margin-bottom: 4px; font-size: 0.95rem; color: #0f172a;">${title}</h6>
                <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 0;">${address || ''}</p>
            </div>
        `;
        leafletMarker.bindPopup(popupContent).openPopup();

        leafletMap.invalidateSize();
    }

    function openMapModal(lat, lng, nameEn, nameBn, address, phone, sector, btnEl) {
        let nLat = parseFloat(lat);
        let nLng = parseFloat(lng);
        let isBn = localStorage.getItem('app_lang') === 'bn';

        if (isNaN(nLat) || isNaN(nLng)) {
            alert(isBn ? 'এই সেবার কোনো লোকেশন স্থানাঙ্ক পাওয়া যায়নি।' : 'No GPS coordinates found for this service.');
            return;
        }

        let title = isBn ? (nameBn || nameEn) : nameEn;
        currentServiceCoords = { lat: nLat, lng: nLng, title: title, address: address };

        $('#mapModalTitle').text(title);
        $('#mapModalAddress').text(address || (isBn ? 'ঠিকানা উপলব্ধ নেই' : 'Address not specified'));
        $('#mapModalCoords').text(`GPS: ${nLat.toFixed(5)}, ${nLng.toFixed(5)}`);

        // Prepare auto route UI state
        isRouteActive = true;
        $('#mapRouteBadge').hide();
        $('#modalToggleRouteText').text(isBn ? 'রুট লুকান' : 'Hide Route');

        // Sector Badge
        let isGovt = sector === 'govt';
        let sectorBadge = $('#mapModalSectorBadge');
        if (isGovt) {
            sectorBadge.text(isBn ? '🏛️ সরকারি' : 'Govt').css({background: 'rgba(59, 130, 246, 0.1)', color: '#2563eb'});
        } else {
            sectorBadge.text(isBn ? '🏥 বেসরকারি' : 'Private / Verified').css({background: 'rgba(16, 185, 129, 0.1)', color: '#059669'});
        }

        // Card distance badge if available
        let distBadge = btnEl ? $(btnEl).closest('.service-card-item').find('.distance-badge').text().trim() : '';
        if (distBadge) {
            $('#mapModalDistanceBadge').text(distBadge).show();
        } else {
            $('#mapModalDistanceBadge').hide();
        }

        // Direct Call Button
        if (phone) {
            $('#mapModalCallBtn').attr('href', 'tel:' + phone).show();
            $('#mapModalPhoneText').text((isBn ? 'কল দিন: ' : 'Call: ') + phone);
        } else {
            $('#mapModalCallBtn').hide();
        }

        // Google Maps Navigation URL
        let originParam = window.currentUserCoords ? `&origin=${window.currentUserCoords.lat},${window.currentUserCoords.lng}` : '';
        let directionUrl = `https://www.google.com/maps/dir/?api=1${originParam}&destination=${nLat},${nLng}&travelmode=driving`;
        $('#getDirectionBtn').attr('href', directionUrl);

        if (!mapModalInstance) {
            mapModalInstance = new bootstrap.Modal(document.getElementById('mapPopupModal'));
        }
        mapModalInstance.show();

        setTimeout(function() {
            // Clean old route layers from map if any
            if (leafletMap) {
                if (currentRouteLayer) { leafletMap.removeLayer(currentRouteLayer); currentRouteLayer = null; }
                if (currentRouteOutline) { leafletMap.removeLayer(currentRouteOutline); currentRouteOutline = null; }
                if (currentUserMarker) { leafletMap.removeLayer(currentUserMarker); currentUserMarker = null; }
            }

            initOrUpdateServiceMap(nLat, nLng, title, address);

            // AUTO-RENDER DIRECTION DIRECTLY ON MAP OPEN (NO MANUAL CLICK REQUIRED)
            drawRouteFromCurrentLocation(true);
        }, 180);
    }

    function drawRouteFromCurrentLocation(focusOnRoute = true) {
        let isBn = localStorage.getItem('app_lang') === 'bn';

        if (!window.currentUserCoords) {
            try {
                let saved = sessionStorage.getItem('user_coords');
                if (saved) window.currentUserCoords = JSON.parse(saved);
            } catch(e) {}
        }

        if (!window.currentUserCoords) {
            if (navigator.geolocation) {
                $('#mapRouteBadgeText').html('<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (isBn ? 'আপনার অবস্থান খোঁজা হচ্ছে...' : 'Locating you...'));
                $('#mapRouteBadge').css('display', 'flex');

                navigator.geolocation.getCurrentPosition(function(position) {
                    window.currentUserCoords = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    try {
                        sessionStorage.setItem('user_coords', JSON.stringify(window.currentUserCoords));
                    } catch(e) {}
                    drawRouteFromCurrentLocation(true);
                }, function(err) {
                    $('#mapRouteBadge').hide();
                    $('#modalToggleRouteText').text(isBn ? 'রুট দেখুন' : 'Show Route');
                }, {
                    enableHighAccuracy: false,
                    timeout: 8000,
                    maximumAge: 60000
                });
            } else {
                $('#mapRouteBadge').hide();
                $('#modalToggleRouteText').text(isBn ? 'রুট দেখুন' : 'Show Route');
            }
            return;
        }

        if (!currentServiceCoords || !leafletMap) return;

        let uLat = window.currentUserCoords.lat;
        let uLng = window.currentUserCoords.lng;
        let sLat = currentServiceCoords.lat;
        let sLng = currentServiceCoords.lng;

        // 1. Add / Update User Pulsing Marker
        if (currentUserMarker) {
            leafletMap.removeLayer(currentUserMarker);
        }
        let userIcon = L.divIcon({
            className: 'custom-user-pin',
            html: `<div class="user-pulse-marker" title="Your Location"><div class="user-pulse-dot"></div><div class="user-pulse-ring"></div></div>`,
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });
        currentUserMarker = L.marker([uLat, uLng], { icon: userIcon }).addTo(leafletMap);
        currentUserMarker.bindPopup(`<div class="p-1 fw-bold text-primary small">${isBn ? '📍 আপনার বর্তমান অবস্থান' : '📍 Your Current Location'}</div>`);

        // 2. Update Google Maps URL with exact origin & destination
        let directionUrl = `https://www.google.com/maps/dir/?api=1&origin=${uLat},${uLng}&destination=${sLat},${sLng}&travelmode=driving`;
        $('#getDirectionBtn').attr('href', directionUrl);

        // 3. Clear existing route layers
        if (currentRouteLayer) leafletMap.removeLayer(currentRouteLayer);
        if (currentRouteOutline) leafletMap.removeLayer(currentRouteOutline);

        // Show badge loader
        $('#mapRouteBadgeText').html('<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (isBn ? 'রুট তৈরি হচ্ছে...' : 'Calculating road route...'));
        $('#mapRouteBadge').css('display', 'flex');

        // 4. Fetch real road geometry from OSRM
        let osrmUrl = `https://router.project-osrm.org/route/v1/driving/${uLng},${uLat};${sLng},${sLat}?overview=full&geometries=geojson`;

        fetch(osrmUrl)
            .then(res => res.json())
            .then(data => {
                if (data && data.routes && data.routes.length > 0) {
                    let route = data.routes[0];
                    let coords = route.geometry.coordinates.map(c => [c[1], c[0]]);
                    let distKm = (route.distance / 1000).toFixed(1);
                    let durationMin = Math.round(route.duration / 60);

                    // Outline shadow
                    currentRouteOutline = L.polyline(coords, {
                        color: '#1d4ed8',
                        weight: 8,
                        opacity: 0.35,
                        lineJoin: 'round'
                    }).addTo(leafletMap);

                    // Main route line
                    currentRouteLayer = L.polyline(coords, {
                        color: '#2563eb',
                        weight: 5,
                        opacity: 0.95,
                        lineJoin: 'round'
                    }).addTo(leafletMap);

                    let infoText = isBn 
                        ? `🚗 দূরত্ব: ${distKm} কিমি • প্রায় ${durationMin} মিনিট ড্রাইভ`
                        : `🚗 Distance: ${distKm} km • ~${durationMin} mins drive`;
                    $('#mapRouteBadgeText').text(infoText);

                    $('#modalToggleRouteText').text(isBn ? 'রুট লুকান' : 'Hide Route');
                    isRouteActive = true;

                    if (focusOnRoute) {
                        leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
                    }
                } else {
                    fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn);
                }
            })
            .catch(err => {
                console.warn("OSRM Route Error, falling back to direct line:", err);
                fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn);
            });
    }

    function fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn) {
        let latlngs = [[uLat, uLng], [sLat, sLng]];
        currentRouteLayer = L.polyline(latlngs, {
            color: '#2563eb',
            weight: 4,
            dashArray: '8, 8',
            opacity: 0.85
        }).addTo(leafletMap);

        let straightDist = calculateDistance(uLat, uLng, sLat, sLng);
        let infoText = isBn 
            ? `📍 সরলরেখা দূরত্ব: ${straightDist.toFixed(1)} কিমি`
            : `📍 Direct Distance: ${straightDist.toFixed(1)} km`;
        $('#mapRouteBadgeText').text(infoText);
        $('#modalToggleRouteText').text(isBn ? 'রুট লুকান' : 'Hide Route');
        isRouteActive = true;

        leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
    }

    function toggleRouteInModal() {
        let isBn = localStorage.getItem('app_lang') === 'bn';
        if (isRouteActive) {
            // Hide route
            if (currentRouteLayer) { leafletMap.removeLayer(currentRouteLayer); currentRouteLayer = null; }
            if (currentRouteOutline) { leafletMap.removeLayer(currentRouteOutline); currentRouteOutline = null; }
            if (currentUserMarker) { leafletMap.removeLayer(currentUserMarker); currentUserMarker = null; }
            $('#mapRouteBadge').hide();
            $('#modalToggleRouteText').text(isBn ? 'রুট দেখুন' : 'Show Route');
            isRouteActive = false;

            if (currentServiceCoords) {
                leafletMap.setView([currentServiceCoords.lat, currentServiceCoords.lng], 16);
                if (leafletMarker) leafletMarker.openPopup();
            }
        } else {
            drawRouteFromCurrentLocation(true);
        }
    }

    $(document).off('shown.bs.modal', '#mapPopupModal').on('shown.bs.modal', '#mapPopupModal', function() {
        if (leafletMap) {
            leafletMap.invalidateSize();
            if (isRouteActive && currentRouteLayer) {
                leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
            }
        }
    });

    function calculateDistance(lat1, lon1, lat2, lon2) {
        let R = 6371; 
        let dLat = (lat2 - lat1) * Math.PI / 180;
        let dLon = (lon2 - lon1) * Math.PI / 180;
        let a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
        let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        let straightDist = R * c;
        let roadDist = straightDist * 1.35; 
        return roadDist;
    }

    function updateChipCounters() {
        let countAll = $('.service-card-item').length;
        let countGovt = $('.service-card-item[data-sector="govt"]').length;
        let countPrivate = $('.service-card-item[data-sector="private"]').length;
        let count247 = $('.service-card-item[data-is-247="true"]').length;

        $('#countAll').text(countAll);
        $('#countGovt').text(countGovt);
        $('#countPrivate').text(countPrivate);
        $('#count247').text(count247);
    }

    function applyServiceFilters() {
        let searchValue = ($('#realtimeSearch').val() || '').toLowerCase().trim();
        let visibleCount = 0;

        $('.service-card-item').each(function() {
            let card = $(this);
            let sector = card.data('sector');
            let is247 = card.data('is-247') === true || card.data('is-247') === 'true';

            // Filter Chip Check
            let chipMatch = true;
            if (currentChipFilter === 'govt') {
                chipMatch = (sector === 'govt');
            } else if (currentChipFilter === 'private') {
                chipMatch = (sector === 'private');
            } else if (currentChipFilter === '247') {
                chipMatch = is247;
            }

            // Search Keyword Check
            let text = card.find('.search-content').text().toLowerCase() + " " + card.find('.search-phone').text().toLowerCase();
            let searchMatch = searchValue === '' || text.indexOf(searchValue) > -1;

            let isVisible = chipMatch && searchMatch;
            card.toggle(isVisible);
            if (isVisible) visibleCount++;
        });

        if (searchValue.length > 0 || currentChipFilter !== 'all') {
            $('.list-divider-wrapper').hide();
        } else {
            $('.list-divider-wrapper').show();
        }

        if (visibleCount === 0) {
            $('#noResultFound').show();
        } else {
            $('#noResultFound').hide();
        }

        if (searchValue.length > 0) {
            $('#clearSearchBtn').show();
        } else {
            $('#clearSearchBtn').hide();
        }
    }

    function initServicesView() {
        let savedLang = localStorage.getItem('app_lang') || 'bn';
        if (typeof changeLang === 'function') changeLang(savedLang);
        
        let isBn = savedLang === 'bn';
        let searchInput = $('#realtimeSearch');
        if (searchInput.length) {
            searchInput.attr('placeholder', isBn ? searchInput.attr('data-bn') : searchInput.attr('data-en'));
        }

        // Initialize tooltips
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                let title = isBn ? el.getAttribute('data-bn-title') : el.getAttribute('data-en-title');
                if (title) el.setAttribute('title', title);
                new bootstrap.Tooltip(el);
            });
        }

        updateChipCounters();

        // Recalculate Distance & Re-order closest services
        if (navigator.geolocation && $('.service-card-item').length > 0) {
            navigator.geolocation.getCurrentPosition(function(position) {
                let userLat = position.coords.latitude;
                let userLng = position.coords.longitude;
                window.currentUserCoords = { lat: userLat, lng: userLng };
                let cards = $('.service-card-item').get();
                let withLocation = [];
                let withoutLocation = [];

                cards.forEach(card => {
                    let cLat = parseFloat($(card).data('lat'));
                    let cLng = parseFloat($(card).data('lng'));
                    if (cLat && cLng && !isNaN(cLat) && !isNaN(cLng)) {
                        let dist = calculateDistance(userLat, userLng, cLat, cLng);
                        $(card).data('distance', dist);
                        let distText = isBn ? `${dist.toFixed(1)} km দূরে` : `${dist.toFixed(1)} km away`;
                        $(card).find('.distance-badge').html('<i class="fa-solid fa-location-dot me-1 text-primary"></i> ' + distText).show();
                        withLocation.push(card);
                    } else {
                        withoutLocation.push(card);
                    }
                });

                withLocation.sort((a, b) => $(a).data('distance') - $(b).data('distance'));
                withoutLocation.sort((a, b) => $(a).data('name').localeCompare($(b).data('name')));

                let container = $('#serviceListContainer');
                if (container.length) {
                    $('.list-divider-wrapper').remove();
                    $('.service-card-item').detach();

                    withLocation.forEach(card => container.append(card));

                    if (withLocation.length > 0 && withoutLocation.length > 0) {
                        let dividerText = isBn ? 'অন্যান্য সেবাসমূহ' : 'Other Services';
                        let dividerHTML = `<div class="col-12 my-2 text-center list-divider-wrapper"><span class="list-divider-text bg-light px-3 py-1 rounded-pill border">${dividerText}</span></div>`;
                        container.append(dividerHTML);
                    }

                    withoutLocation.forEach(card => container.append(card));
                }

                applyServiceFilters();
            });
        }
    }

    // Filter Chips Click
    $(document).off('click.serviceChip', '.service-chip').on('click.serviceChip', '.service-chip', function() {
        $('.service-chip').removeClass('active');
        $(this).addClass('active');
        currentChipFilter = $(this).data('filter');
        applyServiceFilters();
    });

    // Realtime Search Keyup
    $(document).off('keyup.servicesSearch', '#realtimeSearch').on('keyup.servicesSearch', '#realtimeSearch', function() {
        applyServiceFilters();
    });

    // Clear Search Button
    $(document).off('click.clearSearch', '#clearSearchBtn').on('click.clearSearch', '#clearSearchBtn', function() {
        $('#realtimeSearch').val('').focus();
        applyServiceFilters();
    });

    // Shortcut Key (Ctrl+K or Cmd+K)
    $(document).off('keydown.servicesShortcut').on('keydown.servicesShortcut', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            $('#realtimeSearch').focus();
        }
    });

    document.addEventListener('turbo:load', initServicesView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initServicesView();
    }
</script>
@endsection