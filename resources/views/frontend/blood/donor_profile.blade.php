@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .donor-profile-shell {
        max-width: 720px;
        margin: 0 auto;
    }
    @media (min-width: 992px) {
        .donor-profile-shell {
            max-width: 1080px;
        }
        .donor-desktop-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
            align-items: start;
        }
        .donor-desktop-left {
            position: sticky;
            top: 86px;
        }
    }

    .top-back-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        display: flex;
        justify-content: center;
        align-items: center;
        color: #0f172a;
        text-decoration: none;
        transition: 0.2s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    [data-theme="dark"] .top-back-btn {
        background: #1c1c1e;
        color: #f8fafc;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .donor-id-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        border-radius: 22px;
        color: #ffffff;
        box-shadow: 0 14px 30px rgba(220, 38, 38, 0.22);
    }
    .donor-id-card::before {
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
    .donor-id-card::after {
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
    [data-theme="dark"] .donor-id-card {
        background: linear-gradient(135deg, #b91c1c 0%, #450a0a 100%);
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.45);
    }

    .donor-avatar-ring {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.18);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        font-weight: 800;
        color: #ffffff;
        overflow: hidden;
        flex-shrink: 0;
    }
    .donor-avatar-ring img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .donor-group-badge-lg {
        min-width: 58px;
        height: 52px;
        padding: 0 12px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.95);
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        font-weight: 900;
        letter-spacing: -0.5px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
        flex-shrink: 0;
    }

    .donor-section-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .donor-section-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.32);
    }

    .section-step-title {
        font-size: 0.92rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    [data-theme="dark"] .section-step-title {
        color: #f1f5f9;
    }

    .section-step-icon {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        flex-shrink: 0;
    }
    [data-theme="dark"] .section-step-icon {
        background: rgba(239, 68, 68, 0.18);
        color: #f87171;
    }

    .form-label {
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        font-size: 0.82rem;
    }
    [data-theme="dark"] .form-label {
        color: #cbd5e1;
    }

    .input-icon-wrap {
        position: relative;
    }
    .input-icon-wrap .input-leading-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.88rem;
        pointer-events: none;
    }
    .glass-input {
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        padding: 12px 14px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
        transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        width: 100%;
    }
    .input-icon-wrap .glass-input {
        padding-left: 38px;
    }
    .glass-input:focus {
        background: #ffffff;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
        outline: none;
    }
    [data-theme="dark"] .glass-input {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
        color: #f8fafc;
    }
    [data-theme="dark"] .glass-input:focus {
        background: #151922;
        border-color: #f87171;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
    }

    .blood-group-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    .blood-btn {
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        padding: 13px 6px;
        font-weight: 900;
        font-size: 1.05rem;
        color: #dc2626;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }
    .blood-btn .blood-sub-dot {
        font-size: 0.65rem;
        opacity: 0.55;
    }
    .blood-btn.active {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.28);
        transform: translateY(-2px);
    }
    .blood-btn.active .blood-sub-dot {
        opacity: 0.95;
    }
    [data-theme="dark"] .blood-btn {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
        color: #f87171;
    }
    [data-theme="dark"] .blood-btn.active {
        color: #ffffff;
        border-color: transparent;
    }

    .health-segment {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 14px;
    }
    [data-theme="dark"] .health-segment {
        background: #1d222e;
    }
    .health-seg-btn {
        border: none;
        background: transparent;
        border-radius: 10px;
        padding: 9px 10px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .health-seg-btn.active-healthy {
        background: #ffffff;
        color: #16a34a;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .health-seg-btn.active-issue {
        background: #ffffff;
        color: #dc2626;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .health-seg-btn {
        color: #94a3b8;
    }
    [data-theme="dark"] .health-seg-btn.active-healthy {
        background: #151922;
        color: #4ade80;
    }
    [data-theme="dark"] .health-seg-btn.active-issue {
        background: #151922;
        color: #f87171;
    }

    .health-chip {
        background: #f1f5f9;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .health-chip.active {
        background: #FDECEC;
        border-color: rgba(220, 38, 38, 0.3);
        color: #dc2626;
    }
    [data-theme="dark"] .health-chip {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .health-chip.active {
        background: rgba(239, 68, 68, 0.18);
        border-color: rgba(248, 113, 113, 0.35);
        color: #f87171;
    }

    .donor-status-box {
        background: rgba(22, 163, 74, 0.06);
        border: 1px solid rgba(22, 163, 74, 0.18);
        border-radius: 16px;
        padding: 14px 16px;
        transition: background-color 0.2s, border-color 0.2s;
    }
    .donor-status-box.is-paused {
        background: #f8fafc;
        border-color: rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .donor-status-box {
        background: rgba(34, 197, 94, 0.1);
        border-color: rgba(74, 222, 128, 0.22);
    }
    [data-theme="dark"] .donor-status-box.is-paused {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
    }
    .donor-switch:checked {
        background-color: #16a34a !important;
        border-color: #16a34a !important;
    }

    .btn-save-donor {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: #ffffff;
        min-height: 48px;
        box-shadow: 0 8px 22px rgba(220, 38, 38, 0.25);
        transition: transform 0.15s ease, box-shadow 0.2s ease;
    }
    .btn-save-donor:active {
        transform: scale(0.98);
    }
    .btn-remove-donor-subtle {
        background: transparent;
        border: none;
        color: #64748b;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 8px 12px;
        border-radius: 999px;
        transition: color 0.18s, background-color 0.18s;
    }
    .btn-remove-donor-subtle:hover {
        color: #dc2626;
        background: rgba(220, 38, 38, 0.06);
    }
</style>
@endsection

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/blood') }}" class="top-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold lang" data-en="My Donor Profile" data-bn="আমার ডোনার প্রোফাইল">আমার ডোনার প্রোফাইল</h6>
    </div>
</div>
@endsection

@section('content')
@php
    $selectedGroup = old('blood_group', $donor->blood_group ?? $user->blood_group ?? '');
    $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    $currentDiseases = old('diseases', $donor->diseases ?? '');
    $lastDonationDate = old('last_donation_date', $donor->last_donation_date ?? '');
    $isActive = $donor ? (bool)$donor->is_active : true;
    $displayName = $donor->name ?? $user->name ?? 'রক্তদাতা';
    $displayDistrict = $donor->address ?? 'জেলা নির্ধারিত নয়';
@endphp

<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="donor-profile-shell">
        <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-main mb-1 lang" data-en="Voluntary Blood Donor Profile" data-bn="স্বেচ্ছাসেবী ডোনার প্রোফাইল">স্বেচ্ছাসেবী ডোনার প্রোফাইল</h3>
                <p class="text-sub small mb-0 lang" data-en="Update your blood group, last donation date, and availability" data-bn="আপনার রক্তের গ্রুপ, শেষ রক্তদানের তারিখ ও প্রাপ্যতা আপডেট করুন">আপনার রক্তের গ্রুপ, শেষ রক্তদানের তারিখ ও প্রাপ্যতা আপডেট করুন</p>
            </div>
            <a href="{{ url('/blood/donors') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold">
                <i class="fa-solid fa-users me-1"></i>
                <span class="lang" data-en="All Donors" data-bn="সকল রক্তদাতা">সকল রক্তদাতা</span>
            </a>
        </div>

        <div class="donor-desktop-grid">
            <div class="donor-desktop-left">
    <div class="donor-id-card p-3 p-sm-4 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="donor-avatar-ring">
                    @if(!empty($user->avatar))
                        <img src="{{ $user->avatar }}" alt="{{ $displayName }}" referrerpolicy="no-referrer">
                    @else
                        <span>{{ mb_substr($displayName, 0, 1) }}</span>
                    @endif
                </div>
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: rgba(255,255,255,0.2); font-size: 0.7rem;">
                            <i class="fa-solid fa-heart-pulse me-1"></i>
                            <span class="lang" data-en="Donor ID Card" data-bn="রক্তদাতা প্রোফাইল">রক্তদাতা প্রোফাইল</span>
                        </span>
                    </div>
                    <h5 class="fw-bold mb-0 text-truncate" id="heroDonorName">{{ $displayName }}</h5>
                    <small class="opacity-75 d-block text-truncate" id="heroDonorDistrict">
                        <i class="fa-solid fa-location-dot me-1"></i>{{ $displayDistrict }}
                    </small>
                </div>
            </div>
            <div class="donor-group-badge-lg" id="heroGroupBadge">
                {{ $selectedGroup ?: '?' }}
            </div>
        </div>

        <div class="mt-3 pt-2 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between gap-2 flex-wrap position-relative" style="z-index: 1;">
            <div id="heroEligibilityText" class="small fw-semibold">
                @if($donor && !$isEligible)
                    <i class="fa-solid fa-clock me-1"></i>
                    পরবর্তী রক্তদানের জন্য {{ 90 - (int)$daysSinceLastDonation }} দিন বাকি
                @else
                    <i class="fa-solid fa-circle-check me-1"></i>
                    রক্তদানের জন্য প্রস্তুত (৯০ দিনের ব্যবধান পূর্ণ)
                @endif
            </div>
            <span class="badge rounded-pill px-2 py-1 fw-bold" id="heroActivePill" style="background: rgba(255,255,255,0.22); font-size: 0.72rem;">
                {{ $isActive ? 'সক্রিয় ডোনার' : 'বিরতিতে আছেন' }}
            </span>
        </div>
    </div>

    <div class="donor-section-card p-4 d-none d-lg-block">
        <h6 class="fw-bold text-main mb-2"><i class="fa-solid fa-circle-info text-danger me-1"></i> ডোনার নির্দেশিকা</h6>
        <ul class="text-sub small ps-3 mb-0" style="line-height: 1.7;">
            <li>প্রতিবার রক্তদানের পর ৯০ দিন (৩ মাস) বিরতি থাকা নিরাপদ।</li>
            <li>আপনার শেষ রক্তদানের তারিখ দিলে সিস্টেম স্বয়ংক্রিয়ভাবে এলিজিবিলিটি দেখাবে।</li>
            <li>যেকোনো সময় স্ট্যাটাস বন্ধ করে বিরতি নিতে পারবেন।</li>
        </ul>
    </div>
            </div>

            <div class="donor-desktop-right">

    <form id="donorProfileForm">
        @csrf

        <div class="donor-section-card p-3 p-sm-4 mb-3">
            <div class="section-step-title mb-3">
                <span class="section-step-icon"><i class="fa-solid fa-droplet"></i></span>
                <span class="lang" data-en="1. Select Your Blood Group" data-bn="১. আপনার রক্তের গ্রুপ নির্বাচন করুন">১. আপনার রক্তের গ্রুপ নির্বাচন করুন</span>
            </div>
            <input type="hidden" name="blood_group" id="bloodGroupInput" value="{{ $selectedGroup }}" required>
            <div class="blood-group-grid" id="bloodGroupGrid">
                @foreach($bloodGroups as $bg)
                    <button type="button" class="blood-btn {{ $selectedGroup === $bg ? 'active' : '' }}" data-group="{{ $bg }}">
                        <span>{{ $bg }}</span>
                        <span class="blood-sub-dot"><i class="fa-solid fa-droplet"></i></span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="donor-section-card p-3 p-sm-4 mb-3">
            <div class="section-step-title mb-3">
                <span class="section-step-icon"><i class="fa-solid fa-address-card"></i></span>
                <span class="lang" data-en="2. Contact & Location Details" data-bn="২. যোগাযোগ ও এলাকার তথ্য">২. যোগাযোগ ও এলাকার তথ্য</span>
            </div>
            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <label class="form-label lang" data-en="Full Name *" data-bn="পূর্ণ নাম *">পূর্ণ নাম *</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-user input-leading-icon"></i>
                        <input type="text" name="name" id="donorNameInput" class="glass-input" value="{{ $donor->name ?? $user->name }}" required>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label lang" data-en="Phone Number *" data-bn="মোবাইল নম্বর *">মোবাইল নম্বর *</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-phone input-leading-icon"></i>
                        <input type="tel" name="phone" class="glass-input" value="{{ $donor->phone ?? $user->phone }}" placeholder="017XXXXXXXX" required>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label lang" data-en="District / Area *" data-bn="জেলা / এলাকা *">জেলা / এলাকা *</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-location-dot input-leading-icon"></i>
                        <select name="address" id="donorDistrictSelect" class="glass-input" required>
                            <option value="" disabled {{ !($donor->address ?? null) ? 'selected' : '' }}>জেলা নির্বাচন করুন</option>
                            @foreach($districts as $dist)
                                <option value="{{ $dist }}" {{ ($donor->address ?? '') === $dist ? 'selected' : '' }}>{{ $dist }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-section-card p-3 p-sm-4 mb-3">
            <div class="section-step-title mb-3">
                <span class="section-step-icon"><i class="fa-solid fa-notes-medical"></i></span>
                <span class="lang" data-en="3. Donation History & Health Note" data-bn="৩. রক্তদানের ইতিহাস ও স্বাস্থ্য তথ্য">৩. রক্তদানের ইতিহাস ও স্বাস্থ্য তথ্য</span>
            </div>

            @php
                $isHealthyDefault = empty($currentDiseases) || $currentDiseases === 'কোনো সমস্যা নেই (সুস্থ)';
            @endphp
            <div class="mb-3">
                <label class="form-label d-flex justify-content-between align-items-center">
                    <span class="lang" data-en="Last Donation Date" data-bn="শেষ রক্তদানের তারিখ">শেষ রক্তদানের তারিখ</span>
                    <button type="button" id="clearDonationDateBtn" class="btn btn-link btn-sm p-0 text-danger text-decoration-none fw-bold lang" data-en="Never donated" data-bn="আগে রক্ত দিইনি">আগে রক্ত দিইনি</button>
                </label>
                <input type="date" name="last_donation_date" id="lastDonationDate" class="glass-input" max="{{ date('Y-m-d') }}" value="{{ $lastDonationDate }}">
            </div>

            <div>
                <label class="form-label lang" data-en="Health Condition (Optional)" data-bn="শারীরিক অবস্থা / স্বাস্থ্য তথ্য">শারীরিক অবস্থা / স্বাস্থ্য তথ্য</label>
                <div class="health-segment mb-2">
                    <button type="button" id="healthYesBtn" class="health-seg-btn {{ $isHealthyDefault ? 'active-healthy' : '' }}">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="lang" data-en="Healthy" data-bn="সম্পূর্ণ সুস্থ">সম্পূর্ণ সুস্থ</span>
                    </button>
                    <button type="button" id="healthIssueBtn" class="health-seg-btn {{ !$isHealthyDefault ? 'active-issue' : '' }}">
                        <i class="fa-solid fa-notes-medical"></i>
                        <span class="lang" data-en="Have Condition" data-bn="সমস্যা আছে">সমস্যা আছে</span>
                    </button>
                </div>
                <div id="healthDetailsWrap" class="{{ $isHealthyDefault ? 'd-none' : '' }} mt-2">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <button type="button" class="health-chip {{ $currentDiseases === 'ডায়াবেটিস' ? 'active' : '' }}" data-note="ডায়াবেটিস">ডায়াবেটিস</button>
                        <button type="button" class="health-chip {{ $currentDiseases === 'উচ্চ রক্তচাপ' ? 'active' : '' }}" data-note="উচ্চ রক্তচাপ">উচ্চ রক্তচাপ</button>
                        <button type="button" class="health-chip {{ $currentDiseases === 'অ্যানিমিয়া / রক্তস্বল্পতা' ? 'active' : '' }}" data-note="অ্যানিমিয়া / রক্তস্বল্পতা">অ্যানিমিয়া / রক্তস্বল্পতা</button>
                    </div>
                    <textarea name="diseases" id="diseasesInput" rows="2" class="glass-input" placeholder="কোনো শারীরিক সমস্যা, অ্যালার্জি বা নিয়মিত ওষুধ খেলে তা সংক্ষেপে লিখুন...">{{ $isHealthyDefault ? '' : $currentDiseases }}</textarea>
                </div>
            </div>
        </div>

        <div class="donor-section-card p-3 p-sm-4">
            <div id="donorStatusBox" class="donor-status-box {{ !$isActive ? 'is-paused' : '' }} d-flex align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <div class="fw-bold text-main lang" data-en="Available to Donate" data-bn="রক্তদানের জন্য উন্মুক্ত">রক্তদানের জন্য উন্মুক্ত</div>
                    <small class="text-sub lang" data-en="Show my profile in the active donor directory" data-bn="চালু থাকলে রক্তদাতা তালিকায় আপনার প্রোফাইল দেখাবে">চালু থাকলে রক্তদাতা তালিকায় আপনার প্রোফাইল দেখাবে</small>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input donor-switch" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ $isActive ? 'checked' : '' }} style="width: 46px; height: 24px; cursor: pointer;">
                </div>
            </div>

            <div class="d-flex flex-column gap-2 align-items-center">
                <button type="submit" id="saveDonorBtn" class="btn btn-save-donor rounded-pill px-4 fw-bold w-100">
                    <i class="fa-solid fa-floppy-disk me-1"></i>
                    <span class="lang" data-en="Save Donor Profile" data-bn="ডোনার প্রোফাইল সেভ করুন">ডোনার প্রোফাইল সেভ করুন</span>
                </button>
                @if($donor)
                    <button type="button" id="deleteDonorBtn" class="btn-remove-donor-subtle">
                        <i class="fa-solid fa-trash-can me-1"></i>
                        <span class="lang" data-en="Remove from Donor List" data-bn="ডোনার তালিকা থেকে সরান">ডোনার তালিকা থেকে সরান</span>
                    </button>
                @endif
            </div>
        </div>
    </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const groupInput = document.getElementById('bloodGroupInput');
    const heroGroupBadge = document.getElementById('heroGroupBadge');
    const heroDonorName = document.getElementById('heroDonorName');
    const heroDonorDistrict = document.getElementById('heroDonorDistrict');
    const heroEligibilityText = document.getElementById('heroEligibilityText');
    const heroActivePill = document.getElementById('heroActivePill');
    const bloodBtns = document.querySelectorAll('.blood-btn');
    const nameInput = document.getElementById('donorNameInput');
    const districtSelect = document.getElementById('donorDistrictSelect');
    const clearDateBtn = document.getElementById('clearDonationDateBtn');
    const dateInput = document.getElementById('lastDonationDate');
    const healthChips = document.querySelectorAll('.health-chip');
    const diseasesInput = document.getElementById('diseasesInput');
    const isActiveSwitch = document.getElementById('isActiveSwitch');
    const form = document.getElementById('donorProfileForm');
    const saveBtn = document.getElementById('saveDonorBtn');
    const deleteBtn = document.getElementById('deleteDonorBtn');

    function updateEligibilityPreview(dateVal) {
        if (!dateVal) {
            heroEligibilityText.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i>রক্তদানের জন্য প্রস্তুত (৯০ দিনের ব্যবধান পূর্ণ)';
            return;
        }
        const diffDays = Math.floor((new Date() - new Date(dateVal)) / 86400000);
        if (diffDays < 90) {
            heroEligibilityText.innerHTML = '<i class="fa-solid fa-clock me-1"></i>পরবর্তী রক্তদানের জন্য ' + (90 - Math.max(0, diffDays)) + ' দিন বাকি';
        } else {
            heroEligibilityText.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i>রক্তদানের জন্য প্রস্তুত (৯০ দিনের ব্যবধান পূর্ণ)';
        }
    }

    bloodBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            bloodBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const val = this.dataset.group;
            groupInput.value = val;
            heroGroupBadge.textContent = val;
        });
    });

    if (nameInput && heroDonorName) {
        nameInput.addEventListener('input', function () {
            heroDonorName.textContent = this.value.trim() || 'রক্তদাতা';
        });
    }

    if (districtSelect && heroDonorDistrict) {
        districtSelect.addEventListener('change', function () {
            heroDonorDistrict.innerHTML = '<i class="fa-solid fa-location-dot me-1"></i>' + (this.value || 'জেলা নির্ধারিত নয়');
        });
    }

    if (dateInput) {
        dateInput.addEventListener('change', function () {
            updateEligibilityPreview(this.value);
        });
    }

    if (clearDateBtn && dateInput) {
        clearDateBtn.addEventListener('click', function () {
            dateInput.value = '';
            updateEligibilityPreview('');
        });
    }

    const healthYesBtn = document.getElementById('healthYesBtn');
    const healthIssueBtn = document.getElementById('healthIssueBtn');
    const healthDetailsWrap = document.getElementById('healthDetailsWrap');
    const donorStatusBox = document.getElementById('donorStatusBox');

    if (isActiveSwitch && heroActivePill) {
        isActiveSwitch.addEventListener('change', function () {
            heroActivePill.textContent = this.checked ? 'সক্রিয় ডোনার' : 'বিরতিতে আছেন';
            if (donorStatusBox) {
                donorStatusBox.classList.toggle('is-paused', !this.checked);
            }
        });
    }

    if (healthYesBtn && healthIssueBtn && healthDetailsWrap) {
        healthYesBtn.addEventListener('click', function () {
            healthYesBtn.classList.add('active-healthy');
            healthIssueBtn.classList.remove('active-issue');
            healthDetailsWrap.classList.add('d-none');
            diseasesInput.value = 'কোনো সমস্যা নেই (সুস্থ)';
            healthChips.forEach(c => c.classList.remove('active'));
        });

        healthIssueBtn.addEventListener('click', function () {
            healthIssueBtn.classList.add('active-issue');
            healthYesBtn.classList.remove('active-healthy');
            healthDetailsWrap.classList.remove('d-none');
            if (diseasesInput.value === 'কোনো সমস্যা নেই (সুস্থ)') {
                diseasesInput.value = '';
            }
        });
    }

    healthChips.forEach(chip => {
        chip.addEventListener('click', function () {
            healthChips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            diseasesInput.value = this.dataset.note;
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!groupInput.value) {
            Swal.fire({ icon: 'warning', title: 'ব্লাড গ্রুপ নির্বাচন করুন', text: 'অনুগ্রহ করে আপনার রক্তের গ্রুপ সিলেক্ট করুন।' });
            return;
        }

        const originalHtml = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>সেভ হচ্ছে...';

        const formData = new FormData(form);
        formData.set('is_active', isActiveSwitch.checked ? '1' : '0');

        axios.post("{{ route('blood.donor.profile.save') }}", formData)
            .then(res => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalHtml;
                if (res.data && res.data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'সফল!', text: res.data.message, timer: 1800, showConfirmButton: false })
                        .then(() => window.location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'ত্রুটি', text: res.data?.message || 'সেভ করা যায়নি।' });
                }
            })
            .catch(err => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalHtml;
                const msg = err.response?.data?.message || 'সার্ভারে সমস্যা হয়েছে, আবার চেষ্টা করুন।';
                Swal.fire({ icon: 'error', title: 'ত্রুটি', text: msg });
            });
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function () {
            Swal.fire({
                icon: 'warning',
                title: 'ডোনার তালিকা থেকে সরাবেন?',
                text: 'আপনার ডোনার প্রোফাইল রক্তদাতা তালিকা থেকে মুছে ফেলা হবে।',
                showCancelButton: true,
                confirmButtonText: 'হ্যাঁ, সরিয়ে দিন',
                cancelButtonText: 'বাতিল'
            }).then(result => {
                if (!result.isConfirmed) return;
                axios.delete("{{ route('blood.donor.profile.delete') }}")
                    .then(res => {
                        Swal.fire({ icon: 'success', title: 'সম্পন্ন', text: res.data?.message || 'মুছে ফেলা হয়েছে।' })
                            .then(() => window.location.reload());
                    })
                    .catch(() => {
                        Swal.fire({ icon: 'error', title: 'ত্রুটি', text: 'ডিলিট করা যায়নি।' });
                    });
            });
        });
    }
});
</script>
@endsection
