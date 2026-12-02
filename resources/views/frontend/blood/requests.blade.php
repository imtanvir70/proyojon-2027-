@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .blood-hero-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 60%, #fff5f5 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        padding: 16px 20px;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07);
    }
    [data-theme="dark"] .blood-hero-header {
        background: linear-gradient(135deg, #151922 0%, #191e29 65%, #23161b 100%);
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }
    .blood-hero-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 8px 18px -4px rgba(239, 68, 68, 0.42);
        flex-shrink: 0;
    }
    .blood-page-title {
        font-size: 1.38rem;
        line-height: 1.35;
        letter-spacing: -0.01em;
    }

    .blood-sticky-header {
        position: sticky;
        top: 66px;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        margin: 0 0 22px 0;
        padding: 12px 18px;
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.07);
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .blood-sticky-header {
        background: rgba(21, 25, 34, 0.94);
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45);
    }

    .blood-cat-pill {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #334155;
        height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 11px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .blood-cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .blood-cat-pill.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
        box-shadow: none;
    }
    .blood-cat-pill .badge {
        font-size: 0.7rem;
        padding: 2px 7px;
    }
    .blood-cat-pill.active .badge {
        background: #ffffff !important;
        color: #dc2626 !important;
    }
    [data-theme="dark"] .blood-cat-pill {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.07);
        color: #cbd5e1;
    }
    [data-theme="dark"] .blood-cat-pill:hover {
        background: #252c3b;
        color: #ffffff;
    }
    [data-theme="dark"] .blood-cat-pill.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .toolbar-control-38 {
        height: 38px !important;
        border-radius: 999px !important;
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
    }
    [data-theme="dark"] .toolbar-control-38 {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.07);
        color: #e2e8f0;
    }
    .toolbar-control-38 select,
    .toolbar-control-38 input {
        border: 0;
        background: transparent;
        font-size: 0.82rem;
        font-weight: 600;
        color: inherit;
        outline: none;
        box-shadow: none !important;
    }
    .toolbar-control-38 select {
        padding-right: 6px;
        cursor: pointer;
    }
    [data-theme="dark"] .toolbar-control-38 select option {
        background: #151922;
        color: #f8fafc;
    }

    .common-blood-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .common-blood-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.11);
        border-color: rgba(239, 68, 68, 0.24);
    }
    [data-theme="dark"] .common-blood-card {
        background: #151922 !important;
        border: 1px solid rgba(255, 255, 255, 0.07) !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .common-blood-card:hover {
        border-color: rgba(239, 68, 68, 0.36) !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.48);
    }
    .blood-card-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
        min-height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }
    .blood-card-note {
        font-size: 0.81rem;
        line-height: 1.55;
        color: #64748b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.5em;
    }
    [data-theme="dark"] .blood-card-note {
        color: #94a3b8;
    }
    .blood-bag-pill {
        background: #f1f5f9;
        color: #334155 !important;
        border: 1px solid rgba(15, 23, 42, 0.08);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    [data-theme="dark"] .blood-bag-pill {
        background: rgba(255, 255, 255, 0.08);
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, 0.1);
    }

    .card-call-pill {
        height: 38px;
        border-radius: 999px;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        border: 0;
        transition: background 0.18s ease;
    }
    .card-call-pill:hover {
        background: #dc2626;
        color: #ffffff;
    }
    [data-theme="dark"] .card-call-pill {
        background: #dc2626;
        color: #ffffff;
    }
    [data-theme="dark"] .card-call-pill:hover {
        background: #b91c1c;
    }
    .card-icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .card-icon-circle:hover {
        background: #fee2e2;
        border-color: rgba(220, 38, 38, 0.3);
        color: #dc2626;
    }
    [data-theme="dark"] .card-icon-circle {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }

    .blood-empty-state {
        background: #ffffff;
        border: 1px dashed rgba(15, 23, 42, 0.14);
        border-radius: 18px;
        padding: 40px 20px;
        text-align: center;
    }
    [data-theme="dark"] .blood-empty-state {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.1);
    }

    @media (max-width: 991.98px) {
        .blood-hero-header {
            padding: 11px 12px !important;
            border-radius: 16px !important;
            gap: 9px !important;
            margin-bottom: 10px !important;
        }
        .blood-page-title {
            font-size: 1.14rem !important;
        }
        .blood-sticky-header {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            top: auto !important;
            margin: 0 !important;
            padding: 12px 16px calc(22px + env(safe-area-inset-bottom, 0px)) 16px !important;
            border-radius: 26px 26px 0 0 !important;
            min-height: 58dvh;
            max-height: 86dvh;
            overflow-y: auto;
            z-index: 1060 !important;
            background: #ffffff !important;
            box-shadow: 0 -12px 40px rgba(15, 23, 42, 0.18) !important;
            transform: translateY(105%);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, visibility 0.2s ease;
        }
        .blood-sticky-header.mobile-sheet-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        [data-theme="dark"] .blood-sticky-header {
            background: #171C26 !important;
            box-shadow: 0 -14px 44px rgba(0, 0, 0, 0.65) !important;
        }
        .inner-page-container.has-mobile-sheet {
            z-index: 1060 !important;
        }
        #mobileReqBackdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(3px);
            z-index: 1055;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }
        #mobileReqBackdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .mobile-sheet-handle {
            width: 42px;
            height: 4px;
            border-radius: 999px;
            background: rgba(100, 116, 139, 0.35);
            margin: 0 auto 12px auto;
        }
        .blood-sticky-header #reqGroupPills {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 8px !important;
            overflow: visible !important;
        }
        .blood-sticky-header .blood-cat-pill {
            width: 100% !important;
            height: 40px !important;
            border-radius: 12px !important;
            padding: 0 10px !important;
            justify-content: space-between !important;
            font-size: 0.78rem !important;
        }
        #mobileReqFloatingBtn {
            position: fixed;
            right: 16px;
            bottom: calc(66px + env(safe-area-inset-bottom, 0px));
            z-index: 1035;
            height: 44px;
            padding: 0 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.28);
        }
        [data-theme="dark"] #mobileReqFloatingBtn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.38);
        }
        #mobileReqFloatingBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #ffffff;
            display: none;
        }
        #mobileReqFloatingBtn.has-active-filters .floating-filter-dot {
            display: inline-block;
        }
        .common-blood-card {
            padding: 14px !important;
            border-radius: 16px !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $reqGroupCounts = [];
    foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g) {
        $reqGroupCounts[$g] = $requests->where('blood_group', $g)->count();
    }
@endphp
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    <div class="blood-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="blood-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0 lang blood-page-title" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleBn }}</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Live urgent blood requests across hospitals in Bangladesh" data-bn="সারা বাংলাদেশের হাসপাতালের জরুরি রক্তের আবেদন ও সরাসরি যোগাযোগ">সারা বাংলাদেশের হাসপাতালের জরুরি রক্তের আবেদন ও সরাসরি যোগাযোগ</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0 d-flex align-items-center gap-2">
                <a href="{{ route('blood.request.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-plus"></i>
                    <span>পোস্ট</span>
                </a>
                <a href="{{ route('blood.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-2.5 fw-bold d-inline-flex align-items-center gap-1" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        </div>

        <div class="d-none d-lg-inline-flex align-items-center gap-2">
            <a href="{{ route('blood.request.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                <i class="fa-solid fa-plus-circle"></i>
                <span>রক্তের আবেদন করুন</span>
            </a>
            <a href="{{ route('blood.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" style="height: 38px;">
                <i class="fa-solid fa-arrow-left"></i>
                <span>ব্লাড ব্যাংক ওভারভিউ</span>
            </a>
        </div>
    </div>

    <div id="mobileReqBackdrop" class="d-lg-none" onclick="closeMobileReqSheet()"></div>

    <div class="blood-sticky-header" id="reqFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-danger"></i>
                    <span>রক্তের গ্রুপ ও জরুরি ফিল্টার</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileReqSheet()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-xl" style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 px-1" id="reqGroupPills" style="scrollbar-width: none;">
                    <button type="button" class="blood-cat-pill req-group-pill active" data-group="all">
                        <span>সব গ্রুপ</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $requests->count() }}</span>
                    </button>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $grp)
                    <button type="button" class="blood-cat-pill req-group-pill" data-group="{{ $grp }}">
                        <span>{{ $grp }}</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $reqGroupCounts[$grp] ?? 0 }}</span>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-xl-auto">
                <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                    <div class="toolbar-control-38 flex-grow-1" style="min-width: 245px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" id="reqSearchInput" class="w-100" placeholder="হাসপাতাল, রোগী বা নম্বর খুঁজুন...">
                        <button type="button" id="clearReqSearch" class="btn btn-sm p-0 border-0 text-muted" style="display: none;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    </div>
                    <div class="toolbar-control-38 flex-shrink-0" style="min-width: 165px;">
                        <i class="fa-solid fa-triangle-exclamation text-danger flex-shrink-0"></i>
                        <select id="reqUrgencySelect" class="w-100">
                            <option value="all">সব অবস্থা</option>
                            <option value="জরুরি">জরুরি</option>
                            <option value="সাধারণ">সাধারণ</option>
                        </select>
                    </div>
                    <button type="button" id="resetReqFiltersBtn" onclick="resetReqFilters()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold flex-shrink-0" style="height: 38px; display: none;">
                        <i class="fa-solid fa-rotate-left me-1"></i> রিসেট
                    </button>
                </div>
            </div>
        </div>

        <div class="d-lg-none mt-3">
            <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileReqSheet()">
                <i class="fa-solid fa-check me-1"></i> ফলাফল দেখুন
            </button>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold text-main mb-0 text-truncate" style="line-height: 1.35; font-size: 1rem;">
            <i class="fa-solid fa-droplet text-danger me-2"></i><span class="d-none d-lg-inline">সক্রিয় </span>রক্তের আবেদন<span class="d-none d-lg-inline">সমূহ</span>
        </h5>
        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1.5 fw-bold flex-shrink-0" id="visibleRequestsListCount">{{ $requests->count() }}টি সক্রিয়</span>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="requestsDirectoryGrid">
        @forelse($requests as $req)
        <div class="col req-directory-item"
             id="blood-req-{{ $req->id }}"
             data-group="{{ $req->blood_group }}"
             data-urgency="{{ $req->urgency ?? 'জরুরি' }}"
             data-hospital="{{ strtolower($req->hospital_name) }}"
             data-patient="{{ strtolower($req->patient_name) }}"
             data-phone="{{ $req->phone }}">
            <div class="common-blood-card h-100 d-flex flex-column p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.76rem;">
                            <i class="fa-solid fa-droplet" style="font-size: 0.68rem;"></i>{{ $req->blood_group }}
                        </span>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.7rem;">{{ $req->urgency ?? 'জরুরি' }}</span>
                    </div>
                    <div class="ms-auto d-flex align-items-center gap-2">
                        <span class="blood-bag-pill">{{ $req->bags_needed }} ব্যাগ</span>
                        <span class="small text-sub text-nowrap" style="font-size: 0.72rem;"><i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</span>
                    </div>
                </div>

                <h5 class="blood-card-title text-main mb-2">{{ $req->hospital_name }}</h5>

                <div class="small text-sub mb-2.5" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-user text-danger me-1"></i> রোগী: <strong class="text-main">{{ $req->patient_name }}</strong>
                </div>

                <p class="blood-card-note mb-3 pb-1">
                    {{ !empty($req->note) ? $req->note : 'রক্তদানের পূর্বে রোগীর স্বজনের সাথে কথা বলে নিশ্চিত হোন' }}
                </p>

                <div class="d-flex align-items-center gap-2 mt-auto pt-3 border-top" style="border-color: rgba(148, 163, 184, 0.14) !important;">
                    <a href="tel:{{ $req->phone }}" class="card-call-pill flex-grow-1">
                        <i class="fa-solid fa-phone"></i>
                        <span>কল করুন</span>
                    </a>
                    <button type="button" class="card-icon-circle" onclick="copyReqPhone('{{ $req->phone }}', this)" title="নম্বর কপি করুন">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                    <button type="button" class="card-icon-circle" onclick="shareReqItem('{{ $req->blood_group }}', '{{ addslashes($req->hospital_name) }}', '{{ addslashes($req->patient_name) }}', '{{ $req->phone }}')" title="শেয়ার করুন">
                        <i class="fa-solid fa-share-nodes"></i>
                    </button>
                    <a href="https://wa.me/?text={{ urlencode('রক্তের জরুরি আবেদন: ' . $req->blood_group . ' রক্ত প্রয়োজন ' . $req->hospital_name . '-এ। রোগী: ' . $req->patient_name . '। যোগাযোগ: ' . $req->phone) }}" target="_blank" rel="noopener noreferrer" class="card-icon-circle" title="হোয়াটসঅ্যাপ">
                        <i class="fa-brands fa-whatsapp text-success"></i>
                    </a>
                    @if($req->lat && $req->lng)
                    <a href="https://maps.google.com/maps?q={{ $req->lat }},{{ $req->lng }}" target="_blank" rel="noopener noreferrer" class="card-icon-circle" title="গুগল ম্যাপ">
                        <i class="fa-solid fa-location-arrow"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="blood-empty-state">
                <i class="fa-solid fa-file-circle-xmark text-muted fs-1 mb-2 opacity-50"></i>
                <h6 class="fw-bold text-main mb-1">কোনো সক্রিয় রক্তের আবেদন নেই</h6>
                <p class="text-sub small mb-0">বর্তমানে কোনো জরুরি আবেদন উন্মুক্ত নেই।</p>
            </div>
        </div>
        @endforelse
    </div>

    <div id="reqEmptyFilterState" class="blood-empty-state mt-3 d-none">
        <i class="fa-solid fa-droplet-slash text-danger fs-2 mb-2 opacity-50"></i>
        <h6 class="fw-bold text-main mb-1">এই ফিল্টারে কোনো সক্রিয় আবেদন পাওয়া যায়নি</h6>
        <p class="text-sub small mb-3">অন্য রক্তের গ্রুপ বা সার্চ দিয়ে চেষ্টা করুন।</p>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="resetReqFilters()">
            <i class="fa-solid fa-rotate-left me-1"></i> সব ফিল্টার রিসেট
        </button>
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileReqFloatingBtn" class="d-lg-none" onclick="openMobileReqSheet()">
    <i class="fa-solid fa-sliders"></i>
    <span>ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>
@endsection

@section('js')
<script>
    window.openMobileReqSheet = function() {
        const sheet = document.getElementById('reqFilterBar');
        const backdrop = document.getElementById('mobileReqBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
    };

    window.closeMobileReqSheet = function() {
        const sheet = document.getElementById('reqFilterBar');
        const backdrop = document.getElementById('mobileReqBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
    };

    window.copyReqPhone = function(phone, btnEl) {
        if (!phone) return;
        const onCopied = () => {
            if (!btnEl) return;
            const prevHtml = btnEl.innerHTML;
            btnEl.innerHTML = '<i class="fa-solid fa-check text-success"></i>';
            setTimeout(() => { btnEl.innerHTML = prevHtml; }, 1400);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(phone).then(onCopied).catch(() => {});
        } else {
            const ta = document.createElement('textarea');
            ta.value = phone;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
            onCopied();
        }
    };

    window.shareReqItem = function(group, hospital, patient, phone) {
        const text = `জরুরি রক্তের আবেদন: ${group} রক্ত প্রয়োজন ${hospital}-এ। রোগী: ${patient}। যোগাযোগ: ${phone}`;
        if (navigator.share) {
            navigator.share({ title: `${group} রক্তের আবেদন`, text: text, url: window.location.href }).catch(() => {});
        } else {
            window.copyReqPhone(text, null);
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'কপি হয়েছে', text: 'আবেদনের তথ্য ক্লিপবোর্ডে কপি করা হয়েছে।', timer: 1500, showConfirmButton: false });
            }
        }
    };

    function initRequestsView() {
        const grid = document.getElementById('requestsDirectoryGrid');
        if (!grid) return;

        let activeGroup = 'all';
        let activeUrgency = 'all';
        let activeSearch = '';

        const pills = document.querySelectorAll('.req-group-pill');
        const searchInput = document.getElementById('reqSearchInput');
        const clearBtn = document.getElementById('clearReqSearch');
        const urgencySelect = document.getElementById('reqUrgencySelect');
        const resetBtn = document.getElementById('resetReqFiltersBtn');
        const floatingBtn = document.getElementById('mobileReqFloatingBtn');
        const countBadge = document.getElementById('visibleRequestsListCount');
        const emptyState = document.getElementById('reqEmptyFilterState');

        function applyReqFilters() {
            let visibleCount = 0;
            const cards = document.querySelectorAll('.req-directory-item');
            cards.forEach((card) => {
                const grp = card.getAttribute('data-group');
                const urg = card.getAttribute('data-urgency') || '';
                const hosp = card.getAttribute('data-hospital') || '';
                const pat = card.getAttribute('data-patient') || '';
                const ph = card.getAttribute('data-phone') || '';

                const matchesGroup = (activeGroup === 'all' || grp === activeGroup);
                const matchesUrgency = (activeUrgency === 'all' || urg.includes(activeUrgency));
                const matchesSearch = !activeSearch || hosp.includes(activeSearch) || pat.includes(activeSearch) || ph.includes(activeSearch);

                if (matchesGroup && matchesUrgency && matchesSearch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countBadge) countBadge.textContent = visibleCount + 'টি সক্রিয়';
            if (emptyState) emptyState.classList.toggle('d-none', !(cards.length > 0 && visibleCount === 0));

            const hasFilters = activeGroup !== 'all' || activeUrgency !== 'all' || activeSearch !== '';
            if (resetBtn) resetBtn.style.display = hasFilters ? 'inline-flex' : 'none';
            if (floatingBtn) floatingBtn.classList.toggle('has-active-filters', hasFilters);
        }

        const highlightId = new URLSearchParams(window.location.search).get('highlight');
        if (highlightId) {
            const targetCard = document.getElementById('blood-req-' + highlightId);
            if (targetCard) {
                const innerCard = targetCard.querySelector('.common-blood-card');
                setTimeout(function() {
                    targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (innerCard) {
                        innerCard.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
                        innerCard.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.55)';
                        innerCard.style.borderColor = '#dc2626';
                        setTimeout(function() {
                            innerCard.style.boxShadow = '';
                            innerCard.style.borderColor = '';
                        }, 4500);
                    }
                }, 250);
            }
        }

        window.resetReqFilters = function() {
            activeGroup = 'all';
            activeUrgency = 'all';
            activeSearch = '';
            pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === 'all'));
            if (searchInput) searchInput.value = '';
            if (clearBtn) clearBtn.style.display = 'none';
            if (urgencySelect) urgencySelect.value = 'all';
            applyReqFilters();
        };

        pills.forEach((pill) => {
            pill.onclick = (e) => {
                e.preventDefault();
                activeGroup = pill.getAttribute('data-group');
                pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === activeGroup));
                applyReqFilters();
            };
        });

        if (searchInput) {
            searchInput.oninput = () => {
                activeSearch = searchInput.value.trim().toLowerCase();
                if (clearBtn) clearBtn.style.display = activeSearch.length > 0 ? 'inline-block' : 'none';
                applyReqFilters();
            };
        }

        if (clearBtn) {
            clearBtn.onclick = () => {
                if (searchInput) searchInput.value = '';
                activeSearch = '';
                clearBtn.style.display = 'none';
                applyReqFilters();
            };
        }

        if (urgencySelect) {
            urgencySelect.onchange = () => {
                activeUrgency = urgencySelect.value;
                applyReqFilters();
            };
        }

        applyReqFilters();
    }

    document.removeEventListener('turbo:load', initRequestsView);
    document.addEventListener('turbo:load', initRequestsView);
    document.addEventListener('turbo:before-cache', () => {
        if (typeof window.closeMobileReqSheet === 'function') window.closeMobileReqSheet();
    });
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initRequestsView();
    } else {
        document.addEventListener('DOMContentLoaded', initRequestsView);
    }
</script>
@endsection
