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

    .view-mode-toggle {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .view-mode-toggle {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.06);
    }
    .view-mode-btn {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 7px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        cursor: pointer;
        white-space: nowrap;
    }
    .view-mode-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .view-mode-btn {
        color: #94a3b8;
    }
    [data-theme="dark"] .view-mode-btn.active {
        background: #272f40;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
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
    .toolbar-control-38 select {
        border: 0;
        background: transparent;
        font-size: 0.82rem;
        font-weight: 600;
        color: inherit;
        outline: none;
        box-shadow: none !important;
        padding-right: 6px;
        cursor: pointer;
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
    .blood-section-panel {
        background: rgba(248, 250, 252, 0.9);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 22px;
        padding: 20px 22px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }
    .blood-section-header {
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .blood-section-panel {
        background: rgba(21, 25, 34, 0.65);
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.25);
    }
    [data-theme="dark"] .blood-section-header {
        border-bottom-color: rgba(255, 255, 255, 0.07);
    }
    @media (max-width: 767.98px) {
        .blood-section-panel {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
        }
        .blood-section-header {
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .inner-page-container.has-mobile-sheet {
            padding-bottom: 84px !important;
        }
    }
    .donor-card-name {
        font-size: 0.96rem;
        font-weight: 700;
        line-height: 1.35;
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
        white-space: nowrap;
        flex-shrink: 0;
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

    .donor-avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        font-size: 0.96rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    [data-theme="dark"] .donor-avatar-circle {
        background: rgba(239, 68, 68, 0.16);
        color: #f87171;
    }

    .active-filter-chip {
        height: 29px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        border: 1px solid rgba(220, 38, 38, 0.24);
        background: rgba(220, 38, 38, 0.08);
        color: #dc2626;
    }
    .active-filter-chip .chip-close-x {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.08);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.62rem;
    }
    [data-theme="dark"] .active-filter-chip {
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(248, 113, 113, 0.3);
        color: #fca5a5;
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

    .blood-modal-content {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 22px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    }
    [data-theme="dark"] .blood-modal-content {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
    }
    [data-theme="light"] .blood-modal-content .btn-close-white {
        filter: invert(1) grayscale(100%) brightness(20%);
    }
    [data-theme="dark"] .blood-modal-content input,
    [data-theme="dark"] .blood-modal-content select {
        background: #1D222E !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }
    [data-theme="light"] .blood-modal-content input,
    [data-theme="light"] .blood-modal-content select {
        background: #f8fafc !important;
        border: 1px solid rgba(15, 23, 42, 0.1) !important;
        color: #0f172a !important;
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
        .blood-hero-header .view-mode-toggle {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 3px;
        }
        .blood-hero-header .view-mode-btn {
            justify-content: center;
            padding: 6px 8px !important;
            font-size: 0.76rem !important;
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
            min-height: 62dvh;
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
        #mobileBloodBackdrop {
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
        #mobileBloodBackdrop.is-open {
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
        .blood-sticky-header #bloodGroupPills {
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
        #mobileBloodFloatingBtn {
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
        [data-theme="dark"] #mobileBloodFloatingBtn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.38);
        }
        #mobileBloodFloatingBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #ffffff;
            display: none;
        }
        #mobileBloodFloatingBtn.has-active-filters .floating-filter-dot {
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
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    <div class="blood-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="blood-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid fa-droplet"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0 lang blood-page-title d-none d-lg-block" data-en="Emergency Blood Network" data-bn="জরুরি রক্তদান নেটওয়ার্ক">জরুরি রক্তদান নেটওয়ার্ক</h2>
                    <h2 class="fw-bold mb-0 lang blood-page-title d-lg-none" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Verified live blood requests & ready donors across all 64 districts" data-bn="বাংলাদেশের ৬৪ জেলার লাইভ রক্তের আবেদন ও প্রস্তুত রক্তদাতা ডিরেক্টরি">বাংলাদেশের ৬৪ জেলার লাইভ রক্তের আবেদন ও প্রস্তুত রক্তদাতা ডিরেক্টরি</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0 d-flex align-items-center gap-2">
                <a href="{{ route('blood.request.create') }}" class="btn btn-danger btn-sm rounded-pill px-2.5 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-plus"></i>
                    <span>আবেদন</span>
                </a>
                <button type="button" onclick="openBeDonorModal()" class="btn btn-dark btn-sm rounded-pill px-2.5 fw-bold d-inline-flex align-items-center gap-1" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-heart text-danger"></i>
                    <span>ডোনার</span>
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="view-mode-toggle" role="group" aria-label="View mode">
                <button type="button" class="view-mode-btn active" data-view="all">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>সব ({{ $totalRequestsCount + $readyDonorsCount }})</span>
                </button>
                <button type="button" class="view-mode-btn" data-view="requests">
                    <i class="fa-solid fa-truck-medical text-danger"></i>
                    <span>আবেদন ({{ $totalRequestsCount }})</span>
                </button>
                <button type="button" class="view-mode-btn" data-view="donors">
                    <i class="fa-solid fa-user-check text-success"></i>
                    <span>রক্তদাতা ({{ $readyDonorsCount }})</span>
                </button>
            </div>

            <div class="d-none d-lg-inline-flex align-items-center gap-2">
                <a href="{{ route('blood.request.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>রক্তের আবেদন</span>
                </a>
                <button type="button" onclick="openBeDonorModal()" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" style="height: 38px;">
                    <i class="fa-solid fa-hand-holding-heart text-danger"></i>
                    <span>রক্তদাতা নিবন্ধন</span>
                </button>
            </div>
        </div>
    </div>

    <div id="mobileBloodBackdrop" class="d-lg-none" onclick="closeMobileBloodSheet()"></div>

    <div class="blood-sticky-header" id="bloodFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-danger"></i>
                    <span>রক্তের গ্রুপ ও জেলা ফিল্টার</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileBloodSheet()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-xl" style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 px-1" id="bloodGroupPills" style="scrollbar-width: none;">
                    <button type="button" class="blood-cat-pill group-filter-pill active" data-group="all">
                        <span>সব গ্রুপ</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $totalDonorsCount }}</span>
                    </button>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $grp)
                    <button type="button" class="blood-cat-pill group-filter-pill" data-group="{{ $grp }}">
                        <span>{{ $grp }}</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $groupCounts[$grp] ?? 0 }}</span>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-xl-auto">
                <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                    <div class="toolbar-control-38 flex-grow-1" style="min-width: 265px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" id="bloodSearchInput" class="w-100" placeholder="হাসপাতাল বা ডোনার খুঁজুন...">
                        <button type="button" id="clearBloodSearch" class="btn btn-sm p-0 border-0 text-muted" style="display: none;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    </div>
                    <div class="toolbar-control-38 flex-shrink-0" style="min-width: 185px;">
                        <i class="fa-solid fa-location-dot text-danger flex-shrink-0"></i>
                        <select id="districtFilterSelect" class="w-100">
                            <option value="all">সকল জেলা</option>
                            @foreach($districts as $dst)
                                <option value="{{ $dst }}">{{ $dst }} জেলা</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="resetBloodFiltersBtn" onclick="resetBloodFilters()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold flex-shrink-0" style="height: 38px; display: none;">
                        <i class="fa-solid fa-rotate-left me-1"></i> রিসেট
                    </button>
                </div>
            </div>
        </div>

        <div class="d-lg-none mt-3">
            <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileBloodSheet()">
                <i class="fa-solid fa-check me-1"></i> ফলাফল দেখুন
            </button>
        </div>
    </div>

    <div id="activeBloodFiltersBar" class="d-flex flex-wrap align-items-center gap-2 mb-3 d-none"></div>

    <div id="requestsSectionWrapper" class="blood-section-panel mb-4">
        <div class="d-flex align-items-center justify-content-between gap-2 blood-section-header">
            <h5 class="fw-bold text-main mb-0 text-truncate" style="line-height: 1.35; font-size: 1rem;">
                <i class="fa-solid fa-truck-medical text-danger me-2"></i><span class="d-none d-lg-inline">জরুরি লাইভ </span>রক্তের আবেদন
            </h5>
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold flex-shrink-0" id="visibleRequestsCount">{{ $totalRequestsCount }}টি সক্রিয়</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="requestsGridContainer">
            @forelse($recentRequests as $req)
            <div class="col blood-item-card blood-req-item"
                 data-group="{{ $req->blood_group }}"
                 data-hospital="{{ strtolower($req->hospital_name) }}"
                 data-patient="{{ strtolower($req->patient_name) }}"
                 data-phone="{{ $req->phone }}">
                <div class="common-blood-card h-100 d-flex flex-column p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
                            <span class="badge bg-danger text-white rounded-pill px-2 py-1 fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-droplet" style="font-size: 0.66rem;"></i>{{ $req->blood_group }}
                            </span>
                            <span class="blood-bag-pill">{{ $req->bags_needed }} ব্যাগ</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">{{ $req->urgency ?? 'জরুরি' }}</span>
                        </div>
                        <span class="small text-sub text-nowrap flex-shrink-0 mt-1" style="font-size: 0.7rem;"><i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</span>
                    </div>

                    <h5 class="blood-card-title text-main mb-1">{{ $req->hospital_name }}</h5>

                    <div class="small text-sub mb-2" style="font-size: 0.8rem;">
                        <i class="fa-solid fa-user text-danger me-1"></i> রোগী: <strong class="text-main">{{ $req->patient_name }}</strong>
                    </div>

                    @if(!empty($req->note))
                        <p class="blood-card-note mb-2">{{ $req->note }}</p>
                    @endif

                    <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top" style="border-color: rgba(148, 163, 184, 0.14) !important;">
                        <a href="tel:{{ $req->phone }}" class="card-call-pill flex-grow-1">
                            <i class="fa-solid fa-phone"></i>
                            <span>কল করুন</span>
                        </a>
                        <button type="button" class="card-icon-circle" onclick="copyBloodPhone('{{ $req->phone }}', this)" title="নম্বর কপি করুন">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                        <button type="button" class="card-icon-circle" onclick="shareBloodRequest('{{ $req->blood_group }}', '{{ addslashes($req->hospital_name) }}', '{{ addslashes($req->patient_name) }}', '{{ $req->phone }}')" title="শেয়ার করুন">
                            <i class="fa-solid fa-share-nodes"></i>
                        </button>
                        <a href="https://wa.me/?text={{ urlencode('রক্তের জরুরি আবেদন: ' . $req->blood_group . ' রক্ত প্রয়োজন ' . $req->hospital_name . '-এ। রোগী: ' . $req->patient_name . '। যোগাযোগ: ' . $req->phone) }}" target="_blank" rel="noopener noreferrer" class="card-icon-circle" title="হোয়াটসঅ্যাপ">
                            <i class="fa-brands fa-whatsapp text-success"></i>
                        </a>
                        @if($req->lat && $req->lng)
                        <a href="https://maps.google.com/maps?q={{ $req->lat }},{{ $req->lng }}" target="_blank" rel="noopener noreferrer" class="card-icon-circle text-danger" title="গুগল ম্যাপ">
                            <i class="fa-solid fa-location-dot"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="blood-empty-state">
                    <i class="fa-solid fa-droplet text-danger fs-1 mb-2 opacity-50"></i>
                    <h6 class="fw-bold text-main mb-1">কোনো সক্রিয় রক্তের আবেদন নেই</h6>
                    <p class="text-sub small mb-0">বর্তমানে কোনো জরুরি আবেদন উন্মুক্ত নেই।</p>
                </div>
            </div>
            @endforelse
        </div>

        <div id="requestsEmptyFilterState" class="blood-empty-state mt-3 d-none">
            <i class="fa-solid fa-droplet-slash text-danger fs-2 mb-2 opacity-50"></i>
            <h6 class="fw-bold text-main mb-1">এই ফিল্টারে কোনো সক্রিয় আবেদন পাওয়া যায়নি</h6>
            <p class="text-sub small mb-3">অন্য রক্তের গ্রুপ বা সার্চ দিয়ে চেষ্টা করুন।</p>
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="resetBloodFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i> সব ফিল্টার রিসেট
            </button>
        </div>
    </div>

    <div id="donorsSectionWrapper" class="blood-section-panel mb-4">
        <div class="d-flex align-items-center justify-content-between gap-2 blood-section-header">
            <h5 class="fw-bold text-main mb-0 text-truncate" style="line-height: 1.35; font-size: 1rem;">
                <i class="fa-solid fa-heart-pulse text-danger me-2"></i>প্রস্তুত রক্তদাতা<span class="d-none d-lg-inline"> তালিকা</span>
            </h5>
            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 fw-bold flex-shrink-0" id="visibleDonorsCount">{{ $readyDonorsCount }} জন প্রস্তুত</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="donorsGridContainer">
            @forelse($eligibleDonors as $donor)
            @php
                $donorName = trim($donor->name);
                $initial = mb_substr($donorName, 0, 1);
            @endphp
            <div class="col blood-item-card blood-donor-item"
                 data-group="{{ $donor->blood_group }}"
                 data-district="{{ strtolower($donor->address ?? '') }}"
                 data-name="{{ strtolower($donor->name) }}">
                <div class="common-blood-card h-100 d-flex flex-column p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.78rem;">{{ $donor->blood_group }}</span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">প্রস্তুত</span>
                        </div>
                        <span class="small text-sub text-nowrap" style="font-size: 0.72rem;">
                            <i class="fa-regular fa-clock me-1"></i>{{ !empty($donor->last_donation_date) ? \Carbon\Carbon::parse($donor->last_donation_date)->diffForHumans() : 'প্রথমবার' }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-3 min-w-0">
                        <div class="donor-avatar-circle">{{ $initial }}</div>
                        <div class="min-w-0">
                            <h5 class="donor-card-name text-main mb-0 text-truncate">{{ $donor->name }}</h5>
                            <div class="small text-sub text-truncate" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $donor->address ?? 'বাংলাদেশ' }}
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-auto pt-3 border-top" style="border-color: rgba(148, 163, 184, 0.14) !important;">
                        <button type="button" class="card-call-pill flex-grow-1" onclick="handleDonorContact({{ $donor->id }}, 'call')">
                            <i class="fa-solid fa-phone"></i>
                            <span>কল করুন</span>
                        </button>
                        <button type="button" class="card-icon-circle" onclick="handleDonorContact({{ $donor->id }}, 'whatsapp')" title="হোয়াটসঅ্যাপে যোগাযোগ">
                            <i class="fa-brands fa-whatsapp text-success fs-6"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="blood-empty-state">
                    <i class="fa-solid fa-user-xmark text-muted fs-1 mb-2 opacity-50"></i>
                    <h6 class="fw-bold text-main mb-1">কোনো প্রস্তুত রক্তদাতা পাওয়া যায়নি</h6>
                    <p class="text-sub small mb-0">বর্তমানে এই ফিল্টারে কোনো রক্তদাতা নেই।</p>
                </div>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-4" id="loadMoreDonorsWrapper" style="display: none;">
            <button type="button" class="btn btn-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2" id="loadMoreDonorsBtn">
                <i class="fa-solid fa-angles-down"></i>
                <span>আরও রক্তদাতা দেখুন</span>
            </button>
        </div>

        <div id="donorsEmptyFilterState" class="blood-empty-state mt-3 d-none">
            <i class="fa-solid fa-filter-circle-xmark text-muted fs-2 mb-2 opacity-50"></i>
            <h6 class="fw-bold text-main mb-1">এই ফিল্টারে কোনো প্রস্তুত রক্তদাতা পাওয়া যায়নি</h6>
            <p class="text-sub small mb-3">অন্য রক্তের গ্রুপ বা জেলা নির্বাচন করে চেষ্টা করুন।</p>
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="resetBloodFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i> সব ফিল্টার রিসেট
            </button>
        </div>
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileBloodFloatingBtn" class="d-lg-none" onclick="openMobileBloodSheet()">
    <i class="fa-solid fa-sliders"></i>
    <span>ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>

<div class="modal fade" id="donorAccountRequiredModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content blood-modal-content border-0">
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="fa-solid fa-hand-holding-heart" style="font-size: 0.95rem;"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-main mb-0">নিবন্ধন আবশ্যক</h6>
                        <span class="small text-sub" style="font-size: 0.74rem;">রক্তদাতা হিসেবে যুক্ত হতে লগইন প্রয়োজন</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-2 text-center">
                <div class="mb-3">
                    <i class="fa-solid fa-user-plus text-danger" style="font-size: 2.6rem; opacity: 0.9;"></i>
                </div>
                <h5 class="fw-bold text-main mb-2">প্রয়োজন রক্তদান নেটওয়ার্কে স্বাগতম</h5>
                <p class="text-sub small mb-4" style="line-height: 1.5; max-width: 360px; margin: 0 auto;">
                    রক্তদাতা হিসেবে আপনার নাম ও তথ্য তালিকাভুক্ত করতে প্রথমে আপনার অ্যাকাউন্টে লগইন বা নিবন্ধন সম্পন্ন করুন।
                </p>
                <div class="d-flex justify-content-center gap-2.5">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" data-bs-dismiss="modal">বাতিল</button>
                    <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>লগইন / নিবন্ধন</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="beDonorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content blood-modal-content border-0">
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge bg-danger text-white rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fa-solid fa-heart" style="font-size: 0.85rem;"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-main mb-0">রক্তদাতা হিসেবে যুক্ত হোন</h6>
                        <span class="small text-sub" style="font-size: 0.74rem;">আপনার এক ব্যাগ রক্ত বাঁচাতে পারে ৩টি জীবন</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-1">
                <form id="donorRegisterForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-sub">আপনার পূর্ণ নাম</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 py-2" value="{{ $currentUser->name ?? '' }}" required placeholder="উদাঃ আসিফুর রহমান">
                    </div>
                    <div class="row g-2.5 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-sub">রক্তের গ্রুপ</label>
                            <select name="blood_group" class="form-select rounded-pill px-3 py-2" required>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                <option value="{{ $bg }}" {{ ($currentUser && $currentUser->blood_group === $bg) ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-sub">সর্বশেষ রক্তদানের তারিখ</label>
                            <input type="date" name="last_donation_date" class="form-control rounded-pill px-3 py-2">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-sub d-block">জেলা</label>
                        <select name="address" class="form-select rounded-pill px-3 py-2" required>
                            <option value="">জেলা নির্বাচন করুন</option>
                            @foreach($districts as $district)
                                <option value="{{ $district }}">{{ $district }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-sub">যোগাযোগের ফোন নম্বর</label>
                        <input type="tel" name="phone" class="form-control rounded-pill px-3 py-2" value="{{ $currentUser->phone ?? '' }}" {{ (!empty($currentUser) && !empty($currentUser->phone)) ? 'readonly' : '' }} required placeholder="01XXXXXXXXX">
                    </div>
                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2.5 fw-bold" id="registerBtn">
                        <i class="fa-solid fa-check-circle me-1"></i>
                        <span>নিবন্ধন সম্পন্ন করুন</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="donorLoginRequiredModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content blood-modal-content border-0">
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="fa-solid fa-user-shield" style="font-size: 0.95rem;"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-main mb-0">লগইন আবশ্যক</h6>
                        <span class="small text-sub" style="font-size: 0.74rem;">রক্তদাতার প্রাইভেসির সুরক্ষা নিশ্চিতকরণ</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-2 text-center">
                <div class="mb-3">
                    <i class="fa-solid fa-shield-halved text-danger" style="font-size: 2.6rem; opacity: 0.9;"></i>
                </div>
                <h5 class="fw-bold text-main mb-2">রক্তদাতার ব্যক্তিগত নম্বরের সুরক্ষা</h5>
                <p class="text-sub small mb-4" style="line-height: 1.5; max-width: 360px; margin: 0 auto;">
                    রক্তদাতাদের অপ্রয়োজনীয় কল ও হয়রানি থেকে নিরাপদ রাখতে যোগাযোগের নম্বর সুরক্ষিত রাখা হয়েছে। কল বা হোয়াটসঅ্যাপ করতে অনুগ্রহ করে লগইন করুন।
                </p>
                <div class="d-flex justify-content-center gap-2.5">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" data-bs-dismiss="modal">বাতিল</button>
                    <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>লগইন করুন</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    window.IS_USER_LOGGED_IN = {{ ($currentUser || auth()->check() || session()->has('user_id')) ? 'true' : 'false' }};
    window.IS_USER_DONOR = {{ ($isUserDonor ?? false) ? 'true' : 'false' }};

    window.openMobileBloodSheet = function() {
        const sheet = document.getElementById('bloodFilterBar');
        const backdrop = document.getElementById('mobileBloodBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
    };

    window.closeMobileBloodSheet = function() {
        const sheet = document.getElementById('bloodFilterBar');
        const backdrop = document.getElementById('mobileBloodBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
    };

    window.openBeDonorModal = function() {
        if (!window.IS_USER_LOGGED_IN) {
            const modalEl = document.getElementById('donorAccountRequiredModal');
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                window.location.href = "{{ route('login') }}";
            }
            return;
        }
        if (window.IS_USER_DONOR) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'ইতিমধ্যে নিবন্ধিত!',
                    text: 'আপনি ইতিমধ্যে রক্তদাতা তালিকায় নিবন্ধিত আছেন। আপনার তথ্য পরিবর্তন করতে ডোনার প্রোফাইলে যান।',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'ডোনার প্রোফাইলে যান'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('blood.donor.profile') }}";
                    }
                });
            } else {
                alert('আপনি ইতিমধ্যে রক্তদাতা তালিকায় নিবন্ধিত আছেন।');
            }
            return;
        }
        const modalEl = document.getElementById('beDonorModal');
        if (modalEl) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    };

    window.handleDonorContact = function(donorId, type) {
        if (!window.IS_USER_LOGGED_IN) {
            const modalEl = document.getElementById('donorLoginRequiredModal');
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                window.location.href = "{{ route('login') }}";
            }
            return;
        }
        axios.post('/blood/donor/' + donorId + '/contact', { action_type: type })
        .then((res) => {
            if (res.data.status === 'success') {
                if (type === 'call') {
                    window.location.href = 'tel:' + res.data.phone;
                } else if (type === 'whatsapp') {
                    window.open(res.data.whatsapp_url, '_blank');
                }
            } else {
                alert(res.data.message || 'যোগাযোগের তথ্য পাওয়া যায়নি।');
            }
        })
        .catch((err) => {
            if (err.response && err.response.status === 401) {
                const modalEl = document.getElementById('donorLoginRequiredModal');
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else {
                    window.location.href = "{{ route('login') }}";
                }
            } else {
                alert('দুঃখিত, সার্ভারের সাথে সংযোগ করা যায়নি। আবার চেষ্টা করুন।');
            }
        });
    };

    window.copyBloodPhone = function(phone, btnEl) {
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

    window.shareBloodRequest = function(group, hospital, patient, phone) {
        const text = `জরুরি রক্তের আবেদন: ${group} রক্ত প্রয়োজন ${hospital}-এ। রোগী: ${patient}। যোগাযোগ: ${phone}`;
        if (navigator.share) {
            navigator.share({ title: `${group} রক্তের আবেদন`, text: text, url: window.location.href }).catch(() => {});
        } else {
            window.copyBloodPhone(text, null);
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'কপি হয়েছে', text: 'আবেদনের তথ্য ক্লিপবোর্ডে কপি করা হয়েছে।', timer: 1500, showConfirmButton: false });
            }
        }
    };

    function initBloodPlatform() {
        const reqWrapper = document.getElementById('requestsSectionWrapper');
        if (!reqWrapper) return;

        let activeGroup = 'all';
        let activeDistrict = 'all';
        let activeSearch = '';
        let activeView = 'all';
        const donorPageSize = 9;
        let donorVisibleLimit = 9;

        const pills = document.querySelectorAll('.group-filter-pill');
        const viewBtns = document.querySelectorAll('.view-mode-btn');
        const searchInput = document.getElementById('bloodSearchInput');
        const clearBtn = document.getElementById('clearBloodSearch');
        const districtSelect = document.getElementById('districtFilterSelect');
        const loadMoreBtn = document.getElementById('loadMoreDonorsBtn');
        const loadMoreWrapper = document.getElementById('loadMoreDonorsWrapper');
        const resetBtn = document.getElementById('resetBloodFiltersBtn');
        const floatingBtn = document.getElementById('mobileBloodFloatingBtn');

        function renderActiveFilterChips() {
            const bar = document.getElementById('activeBloodFiltersBar');
            if (!bar) return;
            const chips = [];
            if (activeGroup !== 'all') chips.push({ key: 'group', label: 'গ্রুপ: ' + activeGroup });
            if (activeDistrict !== 'all') chips.push({ key: 'district', label: activeDistrict + ' জেলা' });
            if (activeSearch !== '') chips.push({ key: 'search', label: '"' + activeSearch + '"' });

            if (chips.length === 0) {
                bar.classList.add('d-none');
                bar.innerHTML = '';
                return;
            }
            bar.classList.remove('d-none');
            bar.innerHTML = chips.map((c) => (
                '<button type="button" onclick="clearSingleBloodFilter(\'' + c.key + '\')" class="active-filter-chip">' +
                '<span>' + c.label + '</span>' +
                '<span class="chip-close-x"><i class="fa-solid fa-xmark"></i></span>' +
                '</button>'
            )).join('');
        }

        window.clearSingleBloodFilter = function(key) {
            if (key === 'group') {
                activeGroup = 'all';
                pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === 'all'));
            } else if (key === 'district') {
                activeDistrict = 'all';
                if (districtSelect) districtSelect.value = 'all';
            } else if (key === 'search') {
                activeSearch = '';
                if (searchInput) searchInput.value = '';
                if (clearBtn) clearBtn.style.display = 'none';
            }
            donorVisibleLimit = donorPageSize;
            applyFilters();
        };

        function applyFilters() {
            let reqVisible = 0;
            const donorMatching = [];

            const reqCards = document.querySelectorAll('.blood-req-item');
            reqCards.forEach((card) => {
                const grp = card.getAttribute('data-group');
                const hosp = card.getAttribute('data-hospital') || '';
                const pat = card.getAttribute('data-patient') || '';
                const ph = card.getAttribute('data-phone') || '';

                const matchesGroup = (activeGroup === 'all' || grp === activeGroup);
                const matchesSearch = !activeSearch || hosp.includes(activeSearch) || pat.includes(activeSearch) || ph.includes(activeSearch);

                if (matchesGroup && matchesSearch) {
                    card.style.display = '';
                    reqVisible++;
                } else {
                    card.style.display = 'none';
                }
            });

            const donorCards = document.querySelectorAll('.blood-donor-item');
            donorCards.forEach((card) => {
                const grp = card.getAttribute('data-group');
                const dist = card.getAttribute('data-district') || '';
                const name = card.getAttribute('data-name') || '';

                const matchesGroup = (activeGroup === 'all' || grp === activeGroup);
                const matchesDist = (activeDistrict === 'all' || dist.includes(activeDistrict.toLowerCase()));
                const matchesSearch = !activeSearch || name.includes(activeSearch) || dist.includes(activeSearch);

                if (matchesGroup && matchesDist && matchesSearch) {
                    donorMatching.push(card);
                } else {
                    card.style.display = 'none';
                }
            });

            donorMatching.forEach((card, index) => {
                card.style.display = index < donorVisibleLimit ? '' : 'none';
            });

            if (loadMoreWrapper) {
                loadMoreWrapper.style.display = donorMatching.length > donorVisibleLimit ? '' : 'none';
            }

            const donorWrapper = document.getElementById('donorsSectionWrapper');
            if (activeView === 'requests') {
                if (reqWrapper) reqWrapper.style.display = '';
                if (donorWrapper) donorWrapper.style.display = 'none';
            } else if (activeView === 'donors') {
                if (reqWrapper) reqWrapper.style.display = 'none';
                if (donorWrapper) donorWrapper.style.display = '';
            } else {
                if (reqWrapper) reqWrapper.style.display = '';
                if (donorWrapper) donorWrapper.style.display = '';
            }

            const visibleReqCountEl = document.getElementById('visibleRequestsCount');
            if (visibleReqCountEl) visibleReqCountEl.textContent = reqVisible + 'টি সক্রিয়';

            const visibleDonorCountEl = document.getElementById('visibleDonorsCount');
            if (visibleDonorCountEl) visibleDonorCountEl.textContent = donorMatching.length + ' জন প্রস্তুত';

            const donorsEmptyEl = document.getElementById('donorsEmptyFilterState');
            if (donorsEmptyEl) donorsEmptyEl.classList.toggle('d-none', !(donorCards.length > 0 && donorMatching.length === 0));

            const reqEmptyEl = document.getElementById('requestsEmptyFilterState');
            if (reqEmptyEl) reqEmptyEl.classList.toggle('d-none', !(reqCards.length > 0 && reqVisible === 0));

            const hasFilters = activeGroup !== 'all' || activeDistrict !== 'all' || activeSearch !== '';
            if (resetBtn) resetBtn.style.display = hasFilters ? 'inline-flex' : 'none';
            if (floatingBtn) floatingBtn.classList.toggle('has-active-filters', hasFilters);

            renderActiveFilterChips();
        }

        window.resetBloodFilters = function() {
            activeGroup = 'all';
            activeDistrict = 'all';
            activeSearch = '';
            donorVisibleLimit = donorPageSize;
            pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === 'all'));
            if (searchInput) searchInput.value = '';
            if (clearBtn) clearBtn.style.display = 'none';
            if (districtSelect) districtSelect.value = 'all';
            applyFilters();
        };

        if (loadMoreBtn) {
            loadMoreBtn.onclick = () => {
                donorVisibleLimit += donorPageSize;
                applyFilters();
            };
        }

        pills.forEach((pill) => {
            pill.onclick = (e) => {
                e.preventDefault();
                activeGroup = pill.getAttribute('data-group');
                pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === activeGroup));
                donorVisibleLimit = donorPageSize;
                applyFilters();
            };
        });

        viewBtns.forEach((btn) => {
            btn.onclick = () => {
                activeView = btn.getAttribute('data-view');
                viewBtns.forEach((b) => b.classList.toggle('active', b.getAttribute('data-view') === activeView));
                applyFilters();
            };
        });

        if (searchInput) {
            searchInput.oninput = () => {
                activeSearch = searchInput.value.trim().toLowerCase();
                donorVisibleLimit = donorPageSize;
                if (clearBtn) clearBtn.style.display = activeSearch.length > 0 ? 'inline-block' : 'none';
                applyFilters();
            };
        }

        if (clearBtn) {
            clearBtn.onclick = () => {
                if (searchInput) searchInput.value = '';
                activeSearch = '';
                clearBtn.style.display = 'none';
                donorVisibleLimit = donorPageSize;
                applyFilters();
            };
        }

        if (districtSelect) {
            districtSelect.onchange = () => {
                activeDistrict = districtSelect.value;
                donorVisibleLimit = donorPageSize;
                applyFilters();
            };
        }

        const donorForm = document.getElementById('donorRegisterForm');
        if (donorForm && !donorForm.dataset.bound) {
            donorForm.dataset.bound = 'true';
            donorForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('registerBtn');
                if (btn) btn.disabled = true;

                axios.post("{{ route('blood.donor.store') }}", new FormData(this))
                .then((res) => {
                    const data = res.data;
                    if (data.status === 'success') {
                        const modalEl = document.getElementById('beDonorModal');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                        donorForm.reset();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'ধন্যবাদ!',
                                text: data.message || 'আপনার তথ্য সফলভাবে সংরক্ষিত হয়েছে।',
                                confirmButtonColor: '#dc2626'
                            });
                        } else {
                            alert(data.message || 'সফল হয়েছে!');
                        }
                    } else {
                        alert(data.message || 'একটি ত্রুটি ঘটেছে।');
                    }
                })
                .catch(() => {
                    alert('সার্ভার সংযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।');
                })
                .finally(() => {
                    if (btn) btn.disabled = false;
                });
            });
        }

        applyFilters();
    }

    document.removeEventListener('turbo:load', initBloodPlatform);
    document.addEventListener('turbo:load', initBloodPlatform);
    document.addEventListener('turbo:before-cache', () => {
        if (typeof window.closeMobileBloodSheet === 'function') window.closeMobileBloodSheet();
    });
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initBloodPlatform();
    } else {
        document.addEventListener('DOMContentLoaded', initBloodPlatform);
    }
</script>
@endsection
