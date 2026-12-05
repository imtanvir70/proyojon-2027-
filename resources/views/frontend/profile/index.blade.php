@extends('frontend.master')
@section('title', 'Profile - Proyojon')
@section('robots', 'noindex, nofollow')

@section('css')
<style>
    .profile-shell {
        max-width: 580px;
        margin: 0 auto;
    }

    @media (min-width: 992px) {
        .profile-shell {
            max-width: 1060px;
        }
        .profile-desktop-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
            align-items: start;
        }
        .profile-desktop-left {
            position: sticky;
            top: 86px;
        }
        .quick-feature-tile {
            padding: 18px;
        }
        .offcanvas.bottom-sheet {
            top: 50% !important;
            bottom: auto !important;
            left: 50% !important;
            right: auto !important;
            width: calc(100% - 32px) !important;
            max-width: 500px !important;
            max-height: 85vh !important;
            border-radius: 24px !important;
            transform: translate(-50%, -46%) scale(0.97) !important;
            opacity: 0;
            transition: transform 0.22s ease, opacity 0.22s ease !important;
        }
        .offcanvas.bottom-sheet.show,
        .offcanvas.bottom-sheet.showing {
            transform: translate(-50%, -50%) scale(1) !important;
            opacity: 1;
        }
        .offcanvas.bottom-sheet .sheet-indicator {
            display: none !important;
        }
    }

    .profile-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #2667dc 0%, #8cd377 100%);
        border-radius: 22px;
        padding: 18px 18px 16px;
        color: #ffffff;
        box-shadow: 0 14px 30px rgba(38, 103, 220, 0.22);
    }
    .profile-hero-card::before {
        content: '';
        position: absolute;
        top: -45px;
        right: -35px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    .profile-hero-card::after {
        content: '';
        position: absolute;
        bottom: -55px;
        left: -25px;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        pointer-events: none;
    }
    [data-theme="dark"] .profile-hero-card {
        background: linear-gradient(135deg, #1d4ed8 0%, #2f855a 100%);
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.45);
    }

    .profile-avatar-wrap {
        position: relative;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        z-index: 2;
    }
    .profile-avatar-box {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 800;
        border: 1.5px solid rgba(255, 255, 255, 0.4);
    }
    .profile-avatar-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .avatar-cam-btn {
        position: absolute;
        bottom: -4px;
        right: -4px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #ffffff;
        color: #2667dc;
        border: 2px solid #2667dc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.62rem;
        cursor: pointer;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.15s ease;
    }
    .avatar-cam-btn:active {
        transform: scale(0.9);
    }

    .profile-edit-pill {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.95);
        color: #2667dc;
        border: none;
        border-radius: 14px;
        padding: 8px 14px;
        font-size: 0.78rem;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
        transition: transform 0.15s ease;
    }
    .profile-edit-pill:active {
        transform: scale(0.95);
    }

    .stats-strip {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.22);
    }
    .stat-cell {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        text-align: center;
        padding: 8px 6px;
    }
    .stat-cell-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.82);
        margin-bottom: 2px;
    }
    .stat-cell-val {
        font-size: 1rem;
        font-weight: 900;
        color: #ffffff;
    }

    .quick-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .quick-feature-tile {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 18px;
        padding: 14px;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        transition: transform 0.15s ease;
    }
    .quick-feature-tile:active {
        transform: scale(0.98);
    }
    [data-theme="dark"] .quick-feature-tile {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .clean-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 18px;
        padding: 14px 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
        transition: transform 0.15s ease;
    }
    [data-theme="dark"] .clean-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }
    .clean-card[role="button"]:active {
        transform: scale(0.99);
    }

    .card-icon-pill {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .donor-profile-switch:checked {
        background-color: #16a34a !important;
        border-color: #16a34a !important;
    }

    .menu-section-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        padding: 0 6px;
        margin-bottom: 8px;
    }
    [data-theme="dark"] .menu-section-label {
        color: #94a3b8;
    }

    .menu-group-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 18px;
        padding: 4px 16px;
    }
    [data-theme="dark"] .menu-group-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .menu-row-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 2px;
        border-bottom: 1px solid rgba(15, 23, 42, 0.05);
        text-decoration: none;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.94rem;
        transition: opacity 0.15s ease;
    }
    .menu-row-link:last-child {
        border-bottom: none;
    }
    .menu-row-link:active {
        opacity: 0.6;
    }
    [data-theme="dark"] .menu-row-link {
        border-bottom-color: rgba(255, 255, 255, 0.06);
        color: #f1f5f9;
    }

    .family-invite-card {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.06) 0%, rgba(239, 68, 68, 0.02) 100%);
        border: 1px solid rgba(220, 38, 38, 0.14);
        border-radius: 18px;
        padding: 14px;
    }
    [data-theme="dark"] .family-invite-card {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(21, 25, 34, 0.9) 100%);
        border-color: rgba(248, 113, 113, 0.2);
    }
    .family-join-pill {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.09);
        border-radius: 999px;
        padding: 4px 4px 4px 16px;
    }
    .family-join-pill input {
        border: none;
        background: transparent;
        outline: none;
        flex: 1;
        min-width: 0;
        font-size: 0.88rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        color: #0f172a;
        text-transform: uppercase;
    }
    [data-theme="dark"] .family-join-pill {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.09);
    }
    [data-theme="dark"] .family-join-pill input {
        color: #f8fafc;
    }
    .family-empty-box {
        background: #f8fafc;
        border: 1px dashed rgba(15, 23, 42, 0.1);
        border-radius: 16px;
        padding: 18px 14px;
        text-align: center;
    }
    [data-theme="dark"] .family-empty-box {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
    }
    .invite-display-box,
    .family-member-row,
    .donor-log-item {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    .family-member-row,
    .donor-log-item {
        padding: 12px 14px;
        border-radius: 14px;
    }
    [data-theme="dark"] .invite-display-box,
    [data-theme="dark"] .family-member-row,
    [data-theme="dark"] .donor-log-item {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    .sheet-input {
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        padding: 12px 14px 12px 40px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
        width: 100%;
    }
    .sheet-input:focus {
        background: #ffffff;
        border-color: #ef4444;
        outline: none;
    }
    [data-theme="dark"] .sheet-input {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
        color: #f8fafc;
    }
    .sheet-input-wrap {
        position: relative;
        margin-bottom: 12px;
    }
    .sheet-input-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.9rem;
        pointer-events: none;
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="My Profile" data-bn="আমার প্রোফাইল" style="max-width: 180px;">আমার প্রোফাইল</h6>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.8rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
@php
    $userBloodGroup = $registeredDonor->blood_group ?? $user->blood_group ?? '—';
    $isDonorActive = $registeredDonor ? (bool)$registeredDonor->is_active : false;
@endphp

<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="profile-shell">
        <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-main mb-1 lang" data-en="My Account & Profile" data-bn="আমার অ্যাকাউন্ট ও প্রোফাইল">আমার অ্যাকাউন্ট ও প্রোফাইল</h3>
                <p class="text-sub small mb-0 lang" data-en="Manage your profile, blood donor status, and Family Circle" data-bn="আপনার প্রোফাইল, রক্তদাতা স্ট্যাটাস এবং ফ্যামিলি সার্কেল পরিচালনা করুন">আপনার প্রোফাইল, রক্তদাতা স্ট্যাটাস এবং ফ্যামিলি সার্কেল পরিচালনা করুন</p>
            </div>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i>
                <span class="lang" data-en="Back to Home" data-bn="হোমে ফিরে যান">হোমে ফিরে যান</span>
            </a>
        </div>

        <div class="profile-desktop-grid">
            <div class="profile-desktop-left">
        <div class="profile-hero-card mb-3">
            <div class="d-flex align-items-center justify-content-between gap-2 position-relative" style="z-index: 1;">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="profile-avatar-wrap">
                        <div class="profile-avatar-box" id="profileAvatarPreview">
                            @if(!empty($user->avatar))
                                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer">
                            @else
                                <span>{{ mb_substr($user->name ?? 'U', 0, 1) }}</span>
                            @endif
                        </div>
                        <button type="button" id="quickAvatarBtn" class="avatar-cam-btn" title="ছবি পরিবর্তন করুন">
                            <i class="fa-solid fa-camera"></i>
                        </button>
                        <input type="file" id="quickAvatarInput" accept="image/jpeg,image/png,image/webp" class="d-none">
                    </div>
                    <div class="min-w-0">
                        <span class="badge rounded-pill px-2 py-1 fw-bold mb-1" style="background: rgba(255,255,255,0.2); font-size: 0.68rem;">
                            <i class="fa-solid fa-shield-heart me-1"></i>{{ $registeredDonor ? $registeredDonor->blood_group . ' ডোনার' : 'প্রয়োজন মেম্বার' }}
                        </span>
                        <h5 class="fw-bold text-white mb-0 text-truncate">{{ $user->name }}</h5>
                        <small class="opacity-75 d-block text-truncate">
                            <i class="fa-solid fa-phone me-1"></i>{{ $user->phone ?: $user->email }}
                        </small>
                    </div>
                </div>
                <button type="button" class="profile-edit-pill flex-shrink-0" data-bs-toggle="offcanvas" data-bs-target="#editProfileMenu">
                    <i class="fa-solid fa-pen me-1"></i>
                    <span class="lang" data-en="Edit" data-bn="এডিট">এডিট</span>
                </button>
            </div>

            <div class="stats-strip">
                <div class="stat-cell">
                    <div class="stat-cell-label lang" data-en="Blood Group" data-bn="রক্তের গ্রুপ">রক্তের গ্রুপ</div>
                    <div class="stat-cell-val">{{ $userBloodGroup }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-cell-label lang" data-en="Requests" data-bn="রক্তের আবেদন">রক্তের আবেদন</div>
                    <div class="stat-cell-val">{{ $bloodRequestsCount ?? 0 }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-cell-label lang" data-en="SOS Sent" data-bn="এসওএস">এসওএস</div>
                    <div class="stat-cell-val">{{ $sosCount ?? 0 }}</div>
                </div>
            </div>
        </div>

        <div class="clean-card d-flex align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <span class="card-icon-pill bg-danger-subtle text-danger"><i class="fa-solid fa-heart-pulse"></i></span>
                <div class="min-w-0">
                    <div class="fw-bold text-main lang" data-en="Available as Donor" data-bn="রক্তদানে প্রস্তুত">রক্তদানে প্রস্তুত</div>
                    @if($registeredDonor)
                        <small class="text-sub d-block text-truncate lang" data-en="Visible in active blood donor list" data-bn="সক্রিয় রক্তদাতা তালিকায় দেখাবে">সক্রিয় রক্তদাতা তালিকায় দেখাবে</small>
                    @else
                        <a href="{{ route('blood.donor.profile') }}" class="text-danger text-decoration-none fw-semibold" style="font-size: 0.76rem;">ডোনার প্রোফাইল সেটআপ করুন →</a>
                    @endif
                </div>
            </div>
            <div class="form-check form-switch m-0 p-0 flex-shrink-0">
                <input class="form-check-input donor-profile-switch m-0 float-none shadow-none" id="donorAvailabilitySwitch" type="checkbox" {{ $isDonorActive ? 'checked' : '' }} style="width: 44px; height: 24px; cursor: pointer;">
            </div>
        </div>
            </div>

            <div class="profile-desktop-right">

        <div class="quick-feature-grid mb-4">
            <a href="{{ route('family.members') }}" class="quick-feature-tile text-decoration-none">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="card-icon-pill bg-primary-subtle text-primary"><i class="fa-solid fa-users-viewfinder"></i></span>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 fw-bold text-nowrap" style="font-size: 0.72rem;">{{ $familyCount ?? 0 }} / 6 জন</span>
                </div>
                <div class="fw-bold text-main text-truncate" style="font-size: 0.92rem;">ফ্যামিলি সার্কেল</div>
                <small class="text-sub d-block text-truncate" style="font-size: 0.72rem;">সদস্য ও ইনভাইট</small>
            </a>

            <div class="quick-feature-tile" role="button" data-bs-toggle="offcanvas" data-bs-target="#donorActivitySheet">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="card-icon-pill bg-warning-subtle text-warning"><i class="fa-solid fa-hand-holding-droplet"></i></span>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 fw-bold text-nowrap" style="font-size: 0.72rem;">{{ count($donorContactLogs ?? []) }} জন</span>
                </div>
                <div class="fw-bold text-main text-truncate" style="font-size: 0.92rem;">কন্টাক্ট অ্যাক্টিভিটি</div>
                <small class="text-sub d-block text-truncate" style="font-size: 0.72rem;">যারা কল করেছেন</small>
            </div>
        </div>

        <div class="menu-section-label lang" data-en="General" data-bn="সাধারণ">সাধারণ</div>
        <div class="menu-group-card mb-3">
            <a href="{{ route('blood.donor.profile') }}" class="menu-row-link">
                <span class="d-flex align-items-center gap-3"><i class="fa-solid fa-hand-holding-droplet text-danger" style="width: 20px;"></i> <span class="lang" data-en="My Donor Profile" data-bn="আমার ডোনার প্রোফাইল">আমার ডোনার প্রোফাইল</span></span>
                <i class="fa-solid fa-angle-right text-sub"></i>
            </a>
            <a href="{{ route('blood.requests') }}" class="menu-row-link">
                <span class="d-flex align-items-center gap-3"><i class="fa-regular fa-heart text-sub" style="width: 20px;"></i> <span class="lang" data-en="Blood Requests" data-bn="জরুরি রক্তের আবেদন">জরুরি রক্তের আবেদন</span></span>
                <i class="fa-solid fa-angle-right text-sub"></i>
            </a>
            <a href="{{ route('privacy.policy') }}" class="menu-row-link">
                <span class="d-flex align-items-center gap-3"><i class="fa-solid fa-shield-halved text-sub" style="width: 20px;"></i> <span class="lang" data-en="Privacy Policy" data-bn="গোপনীয়তা নীতি">গোপনীয়তা নীতি</span></span>
                <i class="fa-solid fa-angle-right text-sub"></i>
            </a>
        </div>

        <div class="menu-section-label lang" data-en="Account" data-bn="অ্যাকাউন্ট">অ্যাকাউন্ট</div>
        <div class="menu-group-card mb-2">
            <a href="#" class="menu-row-link text-danger" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                <span class="d-flex align-items-center gap-3"><i class="fa-solid fa-arrow-right-from-bracket" style="width: 20px;"></i> <span class="lang" data-en="Log Out" data-bn="লগ আউট">লগ আউট</span></span>
                <i class="fa-solid fa-angle-right opacity-50"></i>
            </a>
        </div>
            </div>
        </div>
    </div>
</div>

<form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
@endsection

@section('modals')
<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="donorActivitySheet" aria-labelledby="donorActivitySheetLabel">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-header pt-1 px-4 pb-2 border-0 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="offcanvas-title fw-bold mb-0" id="donorActivitySheetLabel">ডোনার কন্টাক্ট অ্যাক্টিভিটি</h5>
            <small class="text-sub" style="font-size: 0.76rem;">কারা আপনার নম্বর দেখেছেন বা কল করেছেন</small>
        </div>
        <button type="button" class="btn-close-sheet" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="offcanvas-body px-4 pt-2 pb-3">
        @if(isset($donorContactLogs) && count($donorContactLogs) > 0)
            <div class="d-flex flex-column gap-2">
                @foreach($donorContactLogs as $log)
                <div class="donor-log-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white bg-danger flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.88rem;">
                            {{ mb_substr(trim($log->viewer_name), 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="fw-bold text-main small text-truncate">{{ $log->viewer_name }}</span>
                                <span class="badge {{ $log->action_type === 'whatsapp' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                    {{ $log->action_type === 'whatsapp' ? 'হোয়াটসঅ্যাপ' : 'ফোন কল' }}
                                </span>
                            </div>
                            <div class="small text-sub" style="font-size: 0.74rem;">
                                <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    @if(!empty($log->viewer_phone))
                        <a href="tel:{{ $log->viewer_phone }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-bold text-nowrap flex-shrink-0" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-phone"></i>
                        </a>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div class="p-3 text-center text-sub small">
                বর্তমানে কোনো যোগাযোগ রেকর্ড নেই।
            </div>
        @endif
    </div>
</div>

<div class="offcanvas offcanvas-bottom bottom-sheet h-auto pb-4" tabindex="-1" id="editProfileMenu" aria-labelledby="editProfileMenuLabel">
    <div class="sheet-indicator"></div>
    <div class="offcanvas-header pt-1 px-4 pb-2 border-0 d-flex align-items-center justify-content-between">
        <h5 class="offcanvas-title fw-bold mb-0 lang" id="editProfileMenuLabel" data-en="Edit Profile" data-bn="তথ্য আপডেট করুন">তথ্য আপডেট করুন</h5>
        <button type="button" class="btn-close-sheet" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="offcanvas-body px-4 pt-2 pb-3">
        <form id="profileUpdateForm" enctype="multipart/form-data">
            @csrf
            <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-4" style="background: rgba(220, 38, 38, 0.05); border: 1px dashed rgba(220, 38, 38, 0.2);">
                <div class="profile-avatar-box" id="sheetAvatarPreview" style="width: 52px; height: 52px; font-size: 1.2rem;">
                    @if(!empty($user->avatar))
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer">
                    @else
                        <span>{{ mb_substr($user->name ?? 'U', 0, 1) }}</span>
                    @endif
                </div>
                <div class="flex-grow-1 min-w-0">
                    <label for="sheetAvatarInput" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-bold mb-0" style="cursor: pointer;">
                        <i class="fa-solid fa-camera me-1"></i> ছবি পরিবর্তন করুন
                    </label>
                    <input type="file" name="avatar" id="sheetAvatarInput" accept="image/jpeg,image/png,image/webp" class="d-none">
                    <small class="text-sub d-block mt-1" style="font-size: 0.72rem;">JPG, PNG বা WebP (সর্বোচ্চ ৪ MB)</small>
                </div>
            </div>
            <div class="sheet-input-wrap">
                <i class="fa-regular fa-user"></i>
                <input type="text" name="name" class="sheet-input" value="{{ $user->name }}" placeholder="পূর্ণ নাম" required>
            </div>
            <div class="sheet-input-wrap">
                <i class="fa-solid fa-phone"></i>
                <input type="tel" name="phone" class="sheet-input" value="{{ $user->phone }}" placeholder="মোবাইল নম্বর" required>
            </div>
            <div class="sheet-input-wrap">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" name="email" class="sheet-input" value="{{ $user->email }}" placeholder="ইমেইল (ঐচ্ছিক)">
            </div>
            <div class="sheet-input-wrap">
                <i class="fa-solid fa-droplet"></i>
                <select name="blood_group" class="sheet-input">
                    <option value="" disabled {{ !$user->blood_group ? 'selected' : '' }}>রক্তের গ্রুপ</option>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                        <option value="{{ $bg }}" {{ $user->blood_group == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sheet-input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" class="sheet-input" placeholder="নতুন পাসওয়ার্ড (ঐচ্ছিক)">
            </div>
            <button type="submit" class="btn btn-danger rounded-pill w-100 py-2 fw-bold mt-2" id="saveBtn" style="min-height: 46px;">
                <span class="lang" data-en="Save Changes" data-bn="সেভ করুন">সেভ করুন</span>
            </button>
        </form>
        <div class="text-center mt-3 pt-2 border-top">
            <button type="button" class="btn btn-link text-danger text-decoration-none fw-bold small" onclick="confirmDeleteAccount();">
                <i class="fa-solid fa-trash-can me-1"></i>
                <span class="lang" data-en="Delete Account" data-bn="অ্যাকাউন্ট মুছে ফেলুন">অ্যাকাউন্ট মুছে ফেলুন</span>
            </button>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    function initProfileView() {

        const quickAvatarBtn = document.getElementById('quickAvatarBtn');
        const quickAvatarInput = document.getElementById('quickAvatarInput');
        const profileAvatarPreview = document.getElementById('profileAvatarPreview');
        const sheetAvatarPreview = document.getElementById('sheetAvatarPreview');
        const sheetAvatarInput = document.getElementById('sheetAvatarInput');

        if (quickAvatarBtn && quickAvatarInput && !quickAvatarBtn.dataset.bound) {
            quickAvatarBtn.dataset.bound = 'true';
            quickAvatarBtn.addEventListener('click', () => quickAvatarInput.click());
            quickAvatarInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const fd = new FormData();
                fd.append('avatar', file);
                fd.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

                quickAvatarBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                axios.post("{{ route('profile.avatar.update') }}", fd)
                    .then(res => {
                        quickAvatarBtn.innerHTML = '<i class="fa-solid fa-camera"></i>';
                        if (res.data.status === 'success' && res.data.avatar) {
                            const imgHtml = `<img src="${res.data.avatar}" alt="Avatar">`;
                            if (profileAvatarPreview) profileAvatarPreview.innerHTML = imgHtml;
                            if (sheetAvatarPreview) sheetAvatarPreview.innerHTML = imgHtml;
                            Swal.fire({ icon: 'success', title: res.data.message, timer: 1300, showConfirmButton: false });
                        } else {
                            Swal.fire({ icon: 'error', text: res.data.message || 'ছবি আপলোড করা যায়নি।' });
                        }
                    })
                    .catch(err => {
                        quickAvatarBtn.innerHTML = '<i class="fa-solid fa-camera"></i>';
                        Swal.fire({ icon: 'error', text: err.response?.data?.message || 'ছবি আপলোড ব্যর্থ হয়েছে।' });
                    });
            });
        }

        if (sheetAvatarInput && sheetAvatarPreview && !sheetAvatarInput.dataset.bound) {
            sheetAvatarInput.dataset.bound = 'true';
            sheetAvatarInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = e => {
                    sheetAvatarPreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            });
        }

        const donorSwitch = document.getElementById('donorAvailabilitySwitch');
        if (donorSwitch && !donorSwitch.dataset.bound) {
            donorSwitch.dataset.bound = 'true';
            donorSwitch.addEventListener('change', function() {
                const desired = this.checked;
                axios.post("{{ route('profile.donor.toggle') }}", { is_active: desired ? 1 : 0 })
                    .then(res => {
                        if (res.data.status === 'redirect' && res.data.redirect) {
                            donorSwitch.checked = !desired;
                            Swal.fire({ icon: 'info', title: 'ডোনার প্রোফাইল নেই', text: res.data.message, confirmButtonText: 'সেটআপ করুন', confirmButtonColor: '#ef4444' })
                                .then(() => { window.location.href = res.data.redirect; });
                        } else if (res.data.status === 'success') {
                            Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false });
                        }
                    })
                    .catch(() => {
                        donorSwitch.checked = !desired;
                        Swal.fire({ icon: 'error', text: 'স্ট্যাটাস পরিবর্তন করা যায়নি।', confirmButtonColor: '#ef4444' });
                    });
            });
        }

        const form = document.getElementById('profileUpdateForm');
        if (form && !form.dataset.bound) {
            form.dataset.bound = 'true';
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('saveBtn');
                const original = btn ? btn.innerHTML : '';
                if (btn) { btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> সেভ হচ্ছে...'; btn.disabled = true; }

                axios.post("{{ route('profile.update') }}", new FormData(form))
                    .then(res => {
                        if (btn) { btn.innerHTML = original; btn.disabled = false; }
                        if (res.data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'সফল!', text: res.data.message, timer: 1400, showConfirmButton: false })
                                .then(() => location.reload());
                        } else {
                            Swal.fire({ icon: 'error', text: res.data.message, confirmButtonColor: '#ef4444' });
                        }
                    })
                    .catch(() => {
                        if (btn) { btn.innerHTML = original; btn.disabled = false; }
                        Swal.fire({ icon: 'error', text: 'আপডেট ব্যর্থ হয়েছে!', confirmButtonColor: '#ef4444' });
                    });
            });
        }
    }

    window.confirmDeleteAccount = function() {
        const lang = localStorage.getItem('app_lang') || 'bn';
        const isEn = lang === 'en';
        Swal.fire({
            icon: 'warning',
            title: isEn ? 'Delete Account Permanently?' : 'অ্যাকাউন্ট স্থায়ীভাবে মুছে ফেলবেন?',
            text: isEn ? 'Your profile, blood donor listing, Family Circle links, and SOS history will be permanently deleted.' : 'আপনার প্রোফাইল, রক্তদাতা তথ্য, Family Circle এবং SOS হিস্ট্রি স্থায়ীভাবে মুছে যাবে।',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: isEn ? 'Yes, Delete My Account' : 'হ্যাঁ, মুছে ফেলুন',
            cancelButtonText: isEn ? 'Cancel' : 'বাতিল করুন'
        }).then((result) => {
            if (!result.isConfirmed) return;
            axios.delete("{{ route('profile.delete') }}", {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
            }).then((res) => {
                if (res.data.status === 'success') {
                    Swal.fire({ icon: 'success', title: isEn ? 'Deleted' : 'মুছে ফেলা হয়েছে', text: res.data.message, timer: 1400, showConfirmButton: false })
                        .then(() => window.location.replace(res.data.redirect || '/'));
                } else {
                    Swal.fire({ icon: 'error', text: res.data.message || 'Error', confirmButtonColor: '#ef4444' });
                }
            }).catch(() => {
                Swal.fire({ icon: 'error', text: isEn ? 'Failed to delete account.' : 'অ্যাকাউন্ট মুছে ফেলা যায়নি।', confirmButtonColor: '#ef4444' });
            });
        });
    };

    document.removeEventListener('turbo:load', initProfileView);
    document.addEventListener('turbo:load', initProfileView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initProfileView();
    } else {
        document.addEventListener('DOMContentLoaded', initProfileView);
    }
</script>
@endsection
