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
    .blood-card-title {
        font-size: 0.96rem;
        font-weight: 700;
        line-height: 1.35;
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
            min-height: 60dvh;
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
        #mobileDonorBackdrop {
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
        #mobileDonorBackdrop.is-open {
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
        .blood-sticky-header #donorGroupPills {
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
        #mobileDonorFloatingBtn {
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
        [data-theme="dark"] #mobileDonorFloatingBtn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.38);
        }
        #mobileDonorFloatingBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #ffffff;
            display: none;
        }
        #mobileDonorFloatingBtn.has-active-filters .floating-filter-dot {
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
    $selectedGroup = request('group', 'all') ?: 'all';
    $selectedDistrict = request('district', 'all') ?: 'all';
    $donorGroupCounts = [];
    foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g) {
        $donorGroupCounts[$g] = $donors->where('blood_group', $g)->count();
    }
@endphp
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    <div class="blood-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="blood-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0 lang blood-page-title" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleBn }}</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Verified registered blood donors across all 64 districts" data-bn="বাংলাদেশের ৬৪ জেলার যাচাইকৃত ও নিবন্ধিত রক্তদাতাদের তালিকা">বাংলাদেশের ৬৪ জেলার যাচাইকৃত ও নিবন্ধিত রক্তদাতাদের তালিকা</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0">
                <a href="{{ route('blood.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>ব্লাড ব্যাংক</span>
                </a>
            </div>
        </div>

        <div class="d-none d-lg-inline-flex align-items-center gap-2">
            <a href="{{ route('blood.request.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                <i class="fa-solid fa-plus-circle"></i>
                <span>রক্তের আবেদন</span>
            </a>
            <a href="{{ route('blood.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2" style="height: 38px;">
                <i class="fa-solid fa-arrow-left"></i>
                <span>ব্লাড ব্যাংক ওভারভিউ</span>
            </a>
        </div>
    </div>

    <div id="mobileDonorBackdrop" class="d-lg-none" onclick="closeMobileDonorSheet()"></div>

    <div class="blood-sticky-header" id="donorFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-danger"></i>
                    <span>রক্তের গ্রুপ ও জেলা ফিল্টার</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileDonorSheet()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-xl" style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 px-1" id="donorGroupPills" style="scrollbar-width: none;">
                    <button type="button" class="blood-cat-pill donor-group-pill {{ $selectedGroup === 'all' ? 'active' : '' }}" data-group="all">
                        <span>সব গ্রুপ</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $donors->count() }}</span>
                    </button>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $grp)
                    <button type="button" class="blood-cat-pill donor-group-pill {{ $selectedGroup === $grp ? 'active' : '' }}" data-group="{{ $grp }}">
                        <span>{{ $grp }}</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $donorGroupCounts[$grp] ?? 0 }}</span>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-xl-auto">
                <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                    <div class="toolbar-control-38 flex-grow-1" style="min-width: 240px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" id="donorSearchInput" class="w-100" placeholder="রক্তদাতা বা জেলা খুঁজুন...">
                        <button type="button" id="clearDonorSearch" class="btn btn-sm p-0 border-0 text-muted" style="display: none;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    </div>
                    <div class="toolbar-control-38 flex-shrink-0" style="min-width: 185px;">
                        <i class="fa-solid fa-location-dot text-danger flex-shrink-0"></i>
                        <select id="donorDistrictSelect" class="w-100">
                            <option value="all">সকল জেলা</option>
                            @foreach($districts as $dst)
                                <option value="{{ $dst }}" {{ $selectedDistrict === $dst ? 'selected' : '' }}>{{ $dst }} জেলা</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="resetDonorFiltersBtn" onclick="resetDonorFilters()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold flex-shrink-0" style="height: 38px; display: none;">
                        <i class="fa-solid fa-rotate-left me-1"></i> রিসেট
                    </button>
                </div>
            </div>
        </div>

        <div class="d-lg-none mt-3">
            <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileDonorSheet()">
                <i class="fa-solid fa-check me-1"></i> ফলাফল দেখুন
            </button>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold text-main mb-0 text-truncate" style="line-height: 1.35; font-size: 1rem;">
            <i class="fa-solid fa-heart-pulse text-danger me-2"></i><span class="d-none d-lg-inline">নিবন্ধিত </span>রক্তদাতা<span class="d-none d-lg-inline"> তালিকা</span>
        </h5>
        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 fw-bold flex-shrink-0" id="visibleDonorsListCount">{{ $donors->count() }} জন তালিকাভুক্ত</span>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-2 g-md-3" id="donorsDirectoryGrid">
        @forelse($donors as $donor)
        @php
            $donorName = trim($donor->name);
            $initial = mb_substr($donorName, 0, 1);
            $isEligible = $donor->eligible ?? true;
        @endphp
        <div class="col donor-directory-item"
             data-group="{{ $donor->blood_group }}"
             data-district="{{ strtolower($donor->address ?? '') }}"
             data-name="{{ strtolower($donor->name) }}">
            <div class="common-blood-card h-100 d-flex flex-column p-3">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.78rem;">{{ $donor->blood_group }}</span>
                        @if($isEligible)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">প্রস্তুত</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning-emphasis rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">অপেক্ষমাণ</span>
                        @endif
                    </div>
                    <span class="small text-sub text-nowrap" style="font-size: 0.72rem;">
                        <i class="fa-regular fa-clock me-1"></i>{{ $donor->last_donated_text }}
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2 mb-2 min-w-0">
                    <div class="donor-avatar-circle">{{ $initial }}</div>
                    <div class="min-w-0">
                        <h5 class="blood-card-title text-main mb-0 text-truncate" style="line-height: 1.25;">{{ $donor->name }}</h5>
                        <div class="small text-sub text-truncate" style="font-size: 0.78rem; line-height: 1.3;">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $donor->address ?? 'বাংলাদেশ' }}
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top" style="border-color: rgba(148, 163, 184, 0.14) !important;">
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
                <i class="fa-solid fa-droplet-slash text-muted fs-1 mb-2 opacity-50"></i>
                <h6 class="fw-bold text-main mb-1">কোনো রক্তদাতা পাওয়া যায়নি</h6>
                <p class="text-sub small mb-0">বর্তমানে এই ফিল্টারে কোনো রক্তদাতা নেই।</p>
            </div>
        </div>
        @endforelse
    </div>

    <div id="donorsEmptyFilterState" class="blood-empty-state mt-3 d-none">
        <i class="fa-solid fa-filter-circle-xmark text-muted fs-2 mb-2 opacity-50"></i>
        <h6 class="fw-bold text-main mb-1">এই ফিল্টারে কোনো রক্তদাতা পাওয়া যায়নি</h6>
        <p class="text-sub small mb-3">অন্য রক্তের গ্রুপ বা জেলা নির্বাচন করে চেষ্টা করুন।</p>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="resetDonorFilters()">
            <i class="fa-solid fa-rotate-left me-1"></i> সব ফিল্টার রিসেট
        </button>
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileDonorFloatingBtn" class="d-lg-none" onclick="openMobileDonorSheet()">
    <i class="fa-solid fa-sliders"></i>
    <span>ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>

<div class="modal fade" id="donorLoginRequiredModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content blood-modal-content border-0">
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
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
                <div class="d-flex justify-content-center gap-2">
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
    window.IS_USER_LOGGED_IN = {{ (auth()->check() || session()->has('user_id')) ? 'true' : 'false' }};

    window.openMobileDonorSheet = function() {
        const sheet = document.getElementById('donorFilterBar');
        const backdrop = document.getElementById('mobileDonorBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
    };

    window.closeMobileDonorSheet = function() {
        const sheet = document.getElementById('donorFilterBar');
        const backdrop = document.getElementById('mobileDonorBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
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

    function initDonorsView() {
        const grid = document.getElementById('donorsDirectoryGrid');
        if (!grid) return;

        let activeGroup = @json($selectedGroup);
        let activeDistrict = @json($selectedDistrict);
        let activeSearch = '';

        const pills = document.querySelectorAll('.donor-group-pill');
        const searchInput = document.getElementById('donorSearchInput');
        const clearBtn = document.getElementById('clearDonorSearch');
        const districtSelect = document.getElementById('donorDistrictSelect');
        const resetBtn = document.getElementById('resetDonorFiltersBtn');
        const floatingBtn = document.getElementById('mobileDonorFloatingBtn');
        const countBadge = document.getElementById('visibleDonorsListCount');
        const emptyState = document.getElementById('donorsEmptyFilterState');

        function applyDonorFilters() {
            let visibleCount = 0;
            const cards = document.querySelectorAll('.donor-directory-item');
            cards.forEach((card) => {
                const grp = card.getAttribute('data-group');
                const dist = card.getAttribute('data-district') || '';
                const name = card.getAttribute('data-name') || '';

                const matchesGroup = (activeGroup === 'all' || grp === activeGroup);
                const matchesDist = (activeDistrict === 'all' || dist.includes(activeDistrict.toLowerCase()));
                const matchesSearch = !activeSearch || name.includes(activeSearch) || dist.includes(activeSearch);

                if (matchesGroup && matchesDist && matchesSearch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countBadge) countBadge.textContent = visibleCount + ' জন তালিকাভুক্ত';
            if (emptyState) emptyState.classList.toggle('d-none', !(cards.length > 0 && visibleCount === 0));

            const hasFilters = activeGroup !== 'all' || activeDistrict !== 'all' || activeSearch !== '';
            if (resetBtn) resetBtn.style.display = hasFilters ? 'inline-flex' : 'none';
            if (floatingBtn) floatingBtn.classList.toggle('has-active-filters', hasFilters);
        }

        window.resetDonorFilters = function() {
            activeGroup = 'all';
            activeDistrict = 'all';
            activeSearch = '';
            pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === 'all'));
            if (searchInput) searchInput.value = '';
            if (clearBtn) clearBtn.style.display = 'none';
            if (districtSelect) districtSelect.value = 'all';
            applyDonorFilters();
        };

        pills.forEach((pill) => {
            pill.onclick = (e) => {
                e.preventDefault();
                activeGroup = pill.getAttribute('data-group');
                pills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-group') === activeGroup));
                applyDonorFilters();
            };
        });

        if (searchInput) {
            searchInput.oninput = () => {
                activeSearch = searchInput.value.trim().toLowerCase();
                if (clearBtn) clearBtn.style.display = activeSearch.length > 0 ? 'inline-block' : 'none';
                applyDonorFilters();
            };
        }

        if (clearBtn) {
            clearBtn.onclick = () => {
                if (searchInput) searchInput.value = '';
                activeSearch = '';
                clearBtn.style.display = 'none';
                applyDonorFilters();
            };
        }

        if (districtSelect) {
            districtSelect.onchange = () => {
                activeDistrict = districtSelect.value;
                applyDonorFilters();
            };
        }

        applyDonorFilters();
    }

    document.removeEventListener('turbo:load', initDonorsView);
    document.addEventListener('turbo:load', initDonorsView);
    document.addEventListener('turbo:before-cache', () => {
        if (typeof window.closeMobileDonorSheet === 'function') window.closeMobileDonorSheet();
    });
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initDonorsView();
    } else {
        document.addEventListener('DOMContentLoaded', initDonorsView);
    }
</script>
@endsection
