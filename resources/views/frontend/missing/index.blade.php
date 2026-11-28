@extends('frontend.master')
@section('title', 'Emergency Missing Network (জরুরি সন্ধান) | Proyojon')

@section('css')
<style>
    .missing-hero-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 60%, #fff5f5 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        padding: 16px 20px;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07);
    }
    [data-theme="dark"] .missing-hero-header {
        background: linear-gradient(135deg, #151922 0%, #191e29 65%, #23161b 100%);
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }
    .missing-hero-icon {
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
    .missing-page-title {
        font-size: 1.38rem;
        line-height: 1.35;
        letter-spacing: -0.01em;
    }

    .missing-sticky-header {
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
    [data-theme="dark"] .missing-sticky-header {
        background: rgba(21, 25, 34, 0.94);
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45);
    }

    .missing-cat-pill {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #334155;
        height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .missing-cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .missing-cat-pill.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
        box-shadow: none;
    }
    .missing-cat-pill .badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        background: rgba(15, 23, 42, 0.08) !important;
        color: #334155 !important;
    }
    .missing-cat-pill.active .badge {
        background: #ffffff !important;
        color: #dc2626 !important;
    }
    [data-theme="dark"] .missing-cat-pill {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.1);
        color: #e2e8f0;
    }
    [data-theme="dark"] .missing-cat-pill .badge {
        background: rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .missing-cat-pill:hover {
        background: #252c3b;
        color: #ffffff;
    }
    [data-theme="dark"] .missing-cat-pill.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    [data-theme="dark"] .missing-cat-pill.active .badge {
        background: #ffffff !important;
        color: #dc2626 !important;
    }
    [data-theme="dark"] .missing-hero-header h2 {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .missing-hero-header .text-sub {
        color: #cbd5e1 !important;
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
        border-color: rgba(255, 255, 255, 0.12);
        color: #f8fafc;
    }
    [data-theme="dark"] .toolbar-control-38 i {
        color: #cbd5e1 !important;
    }
    .toolbar-control-38 input {
        border: 0;
        background: transparent;
        font-size: 0.82rem;
        font-weight: 600;
        color: inherit;
        outline: none;
        box-shadow: none !important;
    }
    [data-theme="dark"] .toolbar-control-38 input::placeholder {
        color: #94a3b8;
    }

    .common-missing-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .common-missing-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.11);
        border-color: rgba(239, 68, 68, 0.24);
    }
    [data-theme="dark"] .common-missing-card {
        background: #151922 !important;
        border: 1px solid rgba(255, 255, 255, 0.07) !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .common-missing-card:hover {
        border-color: rgba(239, 68, 68, 0.36) !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.48);
    }
    .missing-card-title {
        font-size: 1.02rem;
        font-weight: 700;
        line-height: 1.38;
        min-height: 2.76em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
        color: #0f172a;
    }
    [data-theme="dark"] .missing-card-title {
        color: #f8fafc !important;
    }
    .missing-card-desc {
        font-size: 0.82rem;
        line-height: 1.55;
        color: #475569;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.5em;
    }
    [data-theme="dark"] .missing-card-desc {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .missing-card-desc strong {
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .common-missing-card .text-sub {
        color: #cbd5e1 !important;
    }
    .missing-cover-wrap {
        position: relative;
        width: 100%;
        height: 205px;
        border-radius: 14px;
        overflow: hidden;
        background: #f1f5f9;
        border: 1px solid rgba(15, 23, 42, 0.08);
        display: block;
    }
    [data-theme="dark"] .missing-cover-wrap {
        background: #0f131c;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .missing-cover-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.32s ease;
    }
    .common-missing-card:hover .missing-cover-img {
        transform: scale(1.03);
    }
    .missing-cover-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.45) 0%, rgba(15, 23, 42, 0) 45%, rgba(15, 23, 42, 0.28) 100%);
        pointer-events: none;
    }
    .missing-cover-overlay-top {
        position: absolute;
        top: 10px;
        left: 10px;
        right: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        z-index: 2;
    }
    .missing-time-pill {
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .missing-call-btn {
        height: 36px;
        display: inline-flex;
        align-items: center;
    }
    [data-theme="dark"] .missing-call-btn {
        background: #252c3b !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .missing-call-btn:hover {
        background: #334155 !important;
    }
    .missing-detail-btn {
        height: 36px;
    }
    [data-theme="dark"] .missing-detail-btn {
        color: #fca5a5 !important;
        border-color: rgba(248, 113, 113, 0.5) !important;
        background: rgba(239, 68, 68, 0.1) !important;
    }
    [data-theme="dark"] .missing-detail-btn:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }
    .missing-cat-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    .missing-cat-badge.cat-person {
        background: #dc2626;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.35);
    }
    .missing-cat-badge.cat-vehicle {
        background: rgba(29, 78, 216, 0.88);
        color: #ffffff;
        border: 1px solid rgba(147, 197, 253, 0.35);
    }
    .missing-cat-badge.cat-pet {
        background: rgba(180, 83, 9, 0.9);
        color: #ffffff;
        border: 1px solid rgba(252, 211, 77, 0.35);
    }
    .missing-cat-badge.cat-valuable {
        background: rgba(14, 116, 144, 0.9);
        color: #ffffff;
        border: 1px solid rgba(103, 232, 249, 0.35);
    }
    .missing-reward-pill {
        background: rgba(245, 158, 11, 0.92);
        color: #1e293b;
        border: 1px solid rgba(254, 243, 199, 0.5);
        font-size: 0.7rem;
        font-weight: 800;
        padding: 4px 9px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .missing-empty-state {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        padding: 44px 24px;
        text-align: center;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .missing-empty-state {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.07);
    }

    @media (max-width: 991.98px) {
        .missing-hero-header {
            padding: 11px 12px !important;
            border-radius: 16px !important;
            gap: 9px !important;
            margin-bottom: 12px !important;
        }
        .missing-page-title {
            font-size: 1.14rem !important;
        }
        .missing-sticky-header {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            top: auto !important;
            margin: 0 !important;
            padding: 12px 16px calc(22px + env(safe-area-inset-bottom, 0px)) 16px !important;
            border-radius: 26px 26px 0 0 !important;
            min-height: 52dvh;
            max-height: 84dvh;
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
        .missing-sticky-header.mobile-sheet-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        [data-theme="dark"] .missing-sticky-header {
            background: #171C26 !important;
            box-shadow: 0 -14px 44px rgba(0, 0, 0, 0.65) !important;
        }
        .inner-page-container.has-mobile-sheet {
            z-index: 1060 !important;
        }
        #mobileMissingBackdrop {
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
        #mobileMissingBackdrop.is-open {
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
        .missing-sticky-header #missingCatPills {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            overflow: visible !important;
        }
        .missing-sticky-header .missing-cat-pill {
            width: 100% !important;
            height: 42px !important;
            border-radius: 12px !important;
            padding: 0 10px !important;
            justify-content: space-between !important;
            font-size: 0.78rem !important;
        }
        #mobileMissingFloatingBtn {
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
        [data-theme="dark"] #mobileMissingFloatingBtn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.38);
        }
        #mobileMissingFloatingBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #ffffff;
            display: none;
        }
        #mobileMissingFloatingBtn.has-active-filters .floating-filter-dot {
            display: inline-block;
        }
        .common-missing-card {
            padding: 12px !important;
            border-radius: 16px !important;
        }
        .missing-cover-wrap {
            height: 185px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    <div class="missing-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="missing-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0 lang missing-page-title d-none d-lg-block" data-en="Missing Persons & Vehicle Trace" data-bn="হারিয়ে যাওয়া ব্যক্তি ও বস্তু সন্ধান">হারিয়ে যাওয়া ব্যক্তি ও বস্তু সন্ধান</h2>
                    <h2 class="fw-bold mb-0 lang missing-page-title d-lg-none" data-en="Missing Radar" data-bn="জরুরি সন্ধান">জরুরি সন্ধান</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Crowdsourced emergency search for missing persons, vehicles, pets, and valuables" data-bn="হারিয়ে যাওয়া মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া যানবাহন এবং পোষা প্রাণীর সন্ধানে নাগরিক প্ল্যাটফর্ম">হারিয়ে যাওয়া মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া যানবাহন এবং পোষা প্রাণীর সন্ধানে নাগরিক প্ল্যাটফর্ম</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0">
                <a href="{{ route('missing.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-plus"></i>
                    <span>রিপোর্ট দিন</span>
                </a>
            </div>
        </div>

        <div class="d-none d-lg-inline-flex align-items-center gap-2">
            <a href="{{ route('missing.create') }}" class="btn btn-danger btn-sm rounded-pill px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট দিন">সন্ধান রিপোর্ট দিন</span>
            </a>
        </div>
    </div>

    <div id="mobileMissingBackdrop" class="d-lg-none" onclick="closeMobileMissingSheet()"></div>

    <div class="missing-sticky-header" id="missingFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-danger"></i>
                    <span>ক্যাটাগরি ও সন্ধান খুঁজুন</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileMissingSheet()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-xl" style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 px-1" id="missingCatPills" style="scrollbar-width: none;">
                    <a href="{{ route('missing.index') }}" class="missing-cat-pill {{ !$category ? 'active' : '' }}">
                        <span class="lang" data-en="All" data-bn="সবগুলো">সবগুলো</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['all'] }}</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'person']) }}" class="missing-cat-pill {{ $category == 'person' ? 'active' : '' }}">
                        <i class="fa-solid fa-user text-danger"></i>
                        <span class="lang" data-en="Person" data-bn="ব্যক্তি">ব্যক্তি</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['person'] }}</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'vehicle']) }}" class="missing-cat-pill {{ $category == 'vehicle' ? 'active' : '' }}">
                        <i class="fa-solid fa-motorcycle text-primary"></i>
                        <span class="lang" data-en="Vehicle" data-bn="যানবাহন">যানবাহন</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['vehicle'] }}</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'pet']) }}" class="missing-cat-pill {{ $category == 'pet' ? 'active' : '' }}">
                        <i class="fa-solid fa-paw text-warning"></i>
                        <span class="lang" data-en="Pet" data-bn="পোষা প্রাণী">পোষা প্রাণী</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['pet'] }}</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'valuable']) }}" class="missing-cat-pill {{ $category == 'valuable' ? 'active' : '' }}">
                        <i class="fa-solid fa-gem text-info"></i>
                        <span class="lang" data-en="Valuable" data-bn="মূল্যবান বস্তু">মূল্যবান বস্তু</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['valuable'] }}</span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-xl-auto">
                <form action="{{ route('missing.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    @if($category) <input type="hidden" name="category" value="{{ $category }}"> @endif
                    <div class="toolbar-control-38 flex-grow-1" style="min-width: 240px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" name="search" value="{{ $search }}" class="w-100" placeholder="নাম, রেজিঃ বা এলাকা..." data-en-placeholder="Name, reg no, or location...">
                    </div>
                    <button class="btn btn-danger rounded-pill px-3 fw-bold flex-shrink-0" type="submit" style="height: 38px;">
                        <span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="d-lg-none mt-3">
            <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileMissingSheet()">
                <i class="fa-solid fa-check me-1"></i> বন্ধ করুন
            </button>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-2 g-md-3">
        @forelse($alerts as $alert)
            @php
                $isPerson = $alert->category === 'person';
                $catEn = $isPerson ? 'Missing Person' : ucfirst($alert->category);
                $catBn = match($alert->category) {
                    'person' => 'নিখোঁজ ব্যক্তি',
                    'vehicle' => 'যানবাহন',
                    'pet' => 'পোষা প্রাণী',
                    'valuable' => 'মূল্যবান বস্তু',
                    default => $alert->category
                };
                $iconClass = match($alert->category) {
                    'person' => 'fa-user text-danger',
                    'vehicle' => 'fa-motorcycle text-primary',
                    'pet' => 'fa-paw text-warning',
                    'valuable' => 'fa-gem text-info',
                    default => 'fa-circle-question text-secondary'
                };
            @endphp
            <div class="col">
                <div class="common-missing-card h-100 p-3 d-flex flex-column justify-content-between">
                    <div>
                        <a href="{{ route('missing.show', $alert->id) }}" class="missing-cover-wrap mb-3 text-decoration-none">
                            @if($alert->photo_path)
                                <img src="{{ asset($alert->photo_path) }}" class="missing-cover-img" alt="{{ $alert->title }}" loading="lazy">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(239, 68, 68, 0.08); color: #dc2626; font-size: 2rem;">
                                    <i class="fa-solid {{ str_replace(['text-danger', 'text-primary', 'text-warning', 'text-info'], '', $iconClass) }}"></i>
                                </div>
                            @endif
                            <div class="missing-cover-scrim"></div>
                            <div class="missing-cover-overlay-top">
                                @if($isPerson)
                                    <span class="missing-cat-badge cat-person">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span class="lang" data-en="Missing Person" data-bn="নিখোঁজ ব্যক্তি">নিখোঁজ ব্যক্তি</span>
                                    </span>
                                @else
                                    <span class="missing-cat-badge cat-{{ $alert->category }}">
                                        <i class="fa-solid {{ str_replace(['text-danger', 'text-primary', 'text-warning', 'text-info'], '', $iconClass) }}"></i>
                                        <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                                    </span>
                                @endif

                                <span class="missing-time-pill">
                                    <i class="fa-regular fa-clock me-1"></i>{{ $alert->created_at->diffForHumans() }}
                                </span>
                            </div>
                            @if($alert->reward)
                                <div style="position: absolute; bottom: 10px; right: 10px; z-index: 2;">
                                    <span class="missing-reward-pill">
                                        <i class="fa-solid fa-award"></i> {{ $alert->reward }}
                                    </span>
                                </div>
                            @endif
                        </a>

                        <h5 class="missing-card-title mb-2">
                            <a href="{{ route('missing.show', $alert->id) }}" class="text-decoration-none text-reset">
                                {{ $alert->title }}
                            </a>
                        </h5>

                        @if($alert->identifier)
                            <p class="missing-card-desc mb-2">
                                <strong><span class="lang" data-en="Marks:" data-bn="চিহ্ন:">চিহ্ন:</span></strong> {{ $alert->identifier }}
                            </p>
                        @endif

                        <p class="text-sub small mb-3" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $alert->last_seen_location }}
                        </p>
                    </div>

                    <div class="pt-3 border-top d-flex gap-2 align-items-center" style="border-color: rgba(148, 163, 184, 0.16) !important;">
                        <a href="tel:{{ $alert->contact_phone }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold missing-call-btn">
                            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call" data-bn="কল দিন">কল দিন</span>
                        </a>

                        <a href="{{ route('missing.show', $alert->id) }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold flex-grow-1 text-center d-inline-flex align-items-center justify-content-center gap-1 missing-detail-btn">
                            <span class="lang" data-en="Details & Sightings" data-bn="বিস্তারিত ও সন্ধান">বিস্তারিত ও সন্ধান</span>
                            @if($alert->sightings->count() > 0)
                                <span class="badge bg-danger text-white rounded-pill ms-1">{{ $alert->sightings->count() }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="missing-empty-state mx-auto" style="max-width: 520px;">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width: 68px; height: 68px;">
                        <i class="fa-solid fa-shield-heart fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-main mb-1 lang" data-en="No Active Missing Reports" data-bn="কোনো নিখোঁজ রিপোর্ট নেই">কোনো নিখোঁজ রিপোর্ট নেই</h5>
                    <p class="text-sub small mb-4 lang" data-en="All reported persons and valuables under this category are resolved." data-bn="এই ক্যাটাগরিতে বর্তমানে কোনো সক্রিয় নিখোঁজ রিপোর্ট নেই।">এই ক্যাটাগরিতে বর্তমানে কোনো সক্রিয় নিখোঁজ রিপোর্ট নেই।</p>
                    <a href="{{ route('missing.create') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="fa-solid fa-plus-circle me-1"></i>
                        <span class="lang" data-en="Post Missing Report" data-bn="জরুরি সন্ধান পোস্ট করুন">জরুরি সন্ধান পোস্ট করুন</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $alerts->links() }}
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileMissingFloatingBtn" class="d-lg-none {{ ($category || $search) ? 'has-active-filters' : '' }}" onclick="openMobileMissingSheet()">
    <i class="fa-solid fa-sliders"></i>
    <span>ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>
@endsection

@section('js')
<script>
    window.openMobileMissingSheet = function() {
        const sheet = document.getElementById('missingFilterBar');
        const backdrop = document.getElementById('mobileMissingBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
    };

    window.closeMobileMissingSheet = function() {
        const sheet = document.getElementById('missingFilterBar');
        const backdrop = document.getElementById('mobileMissingBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
    };

    document.addEventListener('turbo:before-cache', () => {
        if (typeof window.closeMobileMissingSheet === 'function') window.closeMobileMissingSheet();
    });
</script>
@endsection
