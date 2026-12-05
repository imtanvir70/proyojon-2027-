@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .top-back-btn { width: 42px; height: 42px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.04); display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; transition: 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
    [data-theme="dark"] .top-back-btn { background: #1c1c1e; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
    
    .form-label { font-weight: 800; color: #0f172a; margin-bottom: 10px; font-size: 0.9rem; transition: 0.3s; }
    [data-theme="dark"] .form-label { color: #e2e8f0; }
    
    .glass-input { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(0,0,0,0.06); border-radius: 18px; padding: 15px 18px; font-size: 0.95rem; font-weight: 600; color: #111; box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); transition: 0.3s; width: 100%; }
    .glass-input:focus { background: #ffffff; border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1), inset 0 2px 5px rgba(0,0,0,0.01); outline: none; }
    [data-theme="dark"] .glass-input { background: rgba(28, 28, 30, 0.6); border-color: rgba(255,255,255,0.05); box-shadow: inset 0 2px 5px rgba(0,0,0,0.2); color: #fff; }
    [data-theme="dark"] .glass-input:focus { background: #1c1c1e; border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2); }
    [data-theme="dark"] .glass-input::placeholder { color: #8e8e93; }

    .blood-group-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 5px; transition: 0.3s; padding: 4px; border-radius: 18px; }
    .blood-btn { background: #ffffff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; padding: 14px 5px; font-weight: 900; font-size: 1.15rem; color: #ef4444; box-shadow: 0 4px 15px rgba(0,0,0,0.03); cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; text-align: center; }
    .blood-btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%; background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%); transform: skewX(-25deg); transition: 0.5s; z-index: 1; }
    .blood-btn.active { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3); border-color: transparent; transform: translateY(-3px); }
    .blood-btn.active::before { left: 100%; }
    [data-theme="dark"] .blood-btn { background: #1c1c1e; box-shadow: 0 4px 15px rgba(0,0,0,0.3); border-color: rgba(255,255,255,0.05); }

    
    .check-indicator { display: none; position: absolute; top: 5px; right: 5px; background: #ffffff; color: #e11d48; border-radius: 50%; font-size: 0.75rem; width: 16px; height: 16px; z-index: 2; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    .blood-btn.active .check-indicator { display: flex; justify-content: center; align-items: center; animation: popIn 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    @keyframes popIn { 0% { transform: scale(0); opacity: 0; } 80% { transform: scale(1.2); } 100% { transform: scale(1); opacity: 1; } }

    
    .grid-error-highlight { background: rgba(239, 68, 68, 0.05) !important; border: 1px dashed rgba(239, 68, 68, 0.5); }
    .grid-error-highlight .blood-btn { border-color: rgba(239, 68, 68, 0.6) !important; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2) !important; }
    .label-error { color: #ef4444 !important; }
    
    .shake-error { animation: shake-animation 0.4s ease; }
    @keyframes shake-animation {
        0% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        50% { transform: translateX(6px); }
        75% { transform: translateX(-6px); }
        100% { transform: translateX(0); }
    }

    
    .quantity-selector { display: flex; align-items: center; justify-content: space-between; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(0,0,0,0.06); border-radius: 18px; padding: 10px 15px; box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); }
    [data-theme="dark"] .quantity-selector { background: rgba(28, 28, 30, 0.6); border-color: rgba(255,255,255,0.05); box-shadow: inset 0 2px 5px rgba(0,0,0,0.2); }
    
    .qty-btn { width: 45px; height: 45px; border-radius: 14px; border: none; background: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 1.2rem; display: flex; justify-content: center; align-items: center; transition: 0.2s; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.05); }
    .qty-btn:active { transform: scale(0.9); }
    [data-theme="dark"] .qty-btn { background: rgba(255, 77, 77, 0.15); color: #ff7675; }
    
    .qty-input-box { border: none; background: transparent; text-align: center; font-size: 1.6rem; font-weight: 900; color: #111; width: 80px; outline: none; }
    [data-theme="dark"] .qty-input-box { color: #fff; }
    .qty-input-box::-webkit-outer-spin-button, .qty-input-box::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .qty-input-box[type=number] { -moz-appearance: textfield; }

    .map-wrapper { position: relative; border-radius: 18px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 6px 20px rgba(0,0,0,0.04); display: none; margin-top: 15px; }
    [data-theme="dark"] .map-wrapper { border-color: #333336; box-shadow: 0 6px 20px rgba(0,0,0,0.4); }
    
    #interactiveMap { height: 260px; z-index: 1; width: 100%; }
    [data-theme="dark"] #interactiveMap { filter: invert(90%) hue-rotate(180deg) contrast(85%); }

    .current-location-btn { position: absolute; bottom: 62px; right: 12px; z-index: 1000; width: 42px; height: 42px; border-radius: 50%; background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(5px); border: 1px solid rgba(0,0,0,0.08); display: flex; justify-content: center; align-items: center; box-shadow: 0 6px 15px rgba(0,0,0,0.15); color: #3b82f6; font-size: 1.2rem; cursor: pointer; transition: 0.2s; }
    .current-location-btn:active { transform: scale(0.9); }
    [data-theme="dark"] .current-location-btn { background: rgba(28, 28, 30, 0.9); border-color: rgba(255,255,255,0.1); color: #60a5fa; box-shadow: 0 6px 15px rgba(0,0,0,0.5); }

    .section-title { font-size: 1.15rem; color: #111111; }
    [data-theme="dark"] .section-title { color: #ffffff; }

    .submit-btn-glossy { background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); border: none; color: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.35); position: relative; overflow: hidden; transition: 0.3s; }
    .submit-btn-glossy::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 50%; background: linear-gradient(to bottom, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%); border-radius: 20px 20px 0 0; }
    .submit-btn-glossy:active { transform: scale(0.96); box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3); }

    .request-hero-preview {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        border-radius: 22px;
        padding: 18px 20px;
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(220, 38, 38, 0.22);
    }
    .request-hero-preview::before {
        content: '';
        position: absolute;
        top: -45px;
        right: -35px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    [data-theme="dark"] .request-hero-preview {
        background: linear-gradient(135deg, #b91c1c 0%, #450a0a 100%);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45);
    }

    .req-section-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 20px;
        padding: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .req-section-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.32);
    }

    .req-step-title {
        font-size: 0.9rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    [data-theme="dark"] .req-step-title {
        color: #f1f5f9;
    }
    .req-step-icon {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
    }
    [data-theme="dark"] .req-step-icon {
        background: rgba(239, 68, 68, 0.18);
        color: #f87171;
    }

    .urgency-pills-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    .urgency-pill-btn {
        background: #f8fafc;
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 12px;
        padding: 9px 10px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-align: center;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .urgency-pill-btn.active {
        background: #FDECEC;
        border-color: rgba(220, 38, 38, 0.35);
        color: #dc2626;
    }
    [data-theme="dark"] .urgency-pill-btn {
        background: #1d222e;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .urgency-pill-btn.active {
        background: rgba(239, 68, 68, 0.18);
        border-color: rgba(248, 113, 113, 0.35);
        color: #f87171;
    }

    .req-input-wrap {
        position: relative;
    }
    .req-input-wrap .req-leading-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.88rem;
        pointer-events: none;
    }
    .req-input-wrap .glass-input {
        padding-left: 38px;
    }

    @media (min-width: 992px) {
        .req-section-card {
            padding: 22px;
        }
        .request-sidebar-sticky {
            position: sticky;
            top: 86px;
        }
        .request-tips-card {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
        }
        [data-theme="dark"] .request-tips-card {
            background: #151922;
            border-color: rgba(255, 255, 255, 0.08);
        }
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('blood.index') }}" class="top-back-btn" data-turbo="false"><i class="fa-solid fa-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}" style="max-width: 180px;">{{ $titleEn }}</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('blood.requests') }}" class="btn btn-sm btn-light rounded-pill px-3 shadow-none fw-semibold">
            <i class="fa-solid fa-list me-1"></i> <span class="lang" data-en="Requests" data-bn="তালিকা">তালিকা</span>
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-sub">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/blood') }}" class="text-decoration-none text-sub">Blood Bank</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">{{ $titleEn }}</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleEn }}</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/blood') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Blood Bank" data-bn="ব্লাড ব্যাংকে ফিরে যান">ব্লাড ব্যাংকে ফিরে যান</span>
            </a>
        </div>
    </div>

<div class="row g-3 g-lg-4 pb-5 mt-1 align-items-start">
    <div class="col-12 col-lg-4 request-sidebar-sticky">
        <div class="request-hero-preview mb-lg-3">
            <div class="d-flex align-items-center justify-content-between mb-2 position-relative" style="z-index: 1;">
                <span class="badge rounded-pill px-3 py-1 fw-bold" style="background: rgba(255,255,255,0.2); font-size: 0.7rem;">
                    <i class="fa-solid fa-heart-pulse me-1"></i> জরুরি রক্তের আবেদন
                </span>
                <span class="badge rounded-3 px-3 py-1 fw-black bg-white text-danger fs-5" id="desktopPreviewGroup">?</span>
            </div>
            <h5 class="fw-bold text-white mb-1 position-relative text-truncate" id="desktopPreviewPatient" style="z-index: 1;">রোগীর নাম</h5>
            <p class="small opacity-75 mb-2 position-relative" id="desktopPreviewUrgency" style="z-index: 1;">জরুরি (তাৎক্ষণিক)</p>
            <div class="pt-2 border-top border-white border-opacity-25 d-flex justify-content-between small fw-semibold position-relative" style="z-index: 1;">
                <span>প্রয়োজনীয় ব্যাগ:</span>
                <span id="desktopPreviewBags">১ ব্যাগ</span>
            </div>
        </div>

        <div class="request-tips-card d-none d-lg-block">
            <h6 class="fw-bold text-main mb-2"><i class="fa-solid fa-circle-info text-danger me-1"></i> দ্রুত রক্ত পাওয়ার টিপস</h6>
            <ul class="text-sub small ps-3 mb-0" style="line-height: 1.7;">
                <li>সঠিক হাসপাতালের নাম ও ওয়ার্ড/রুম নম্বর উল্লেখ করুন।</li>
                <li>সচল মোবাইল নম্বর দিন যাতে ডোনার সরাসরি কল করতে পারেন।</li>
                <li>পোস্ট করার সাথে সাথে নিকটস্থ রক্তদাতাদের কাছে নোটিফিকেশন পৌঁছে যাবে।</li>
            </ul>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <form id="requestBloodForm">
            @csrf

            <div class="req-section-card mb-3">
                <div class="req-step-title">
                    <span class="req-step-icon"><i class="fa-solid fa-droplet"></i></span>
                    <span class="lang" data-en="1. Blood Group & Urgency" data-bn="১. রক্তের গ্রুপ ও পরিমাণ">১. রক্তের গ্রুপ ও পরিমাণ</span>
                </div>

                <div class="mb-3">
                    <label class="form-label d-flex justify-content-between" id="bloodGroupLabel">
                        <span class="lang" data-en="Select Blood Group *" data-bn="রক্তের গ্রুপ বেছে নিন *">রক্তের গ্রুপ বেছে নিন *</span>
                        <span id="selectedGroupText" class="text-danger fw-bold lang" data-en="Not Selected" data-bn="সিলেক্ট করা হয়নি">সিলেক্ট করা হয়নি</span>
                    </label>
                    <input type="hidden" name="blood_group" id="bloodGroupInput" value="">
                    <div class="blood-group-grid" id="bloodGroupGrid">
                        <div class="blood-btn" data-group="A+">A+ <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="A-">A- <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="B+">B+ <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="B-">B- <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="O+">O+ <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="O-">O- <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="AB+">AB+ <i class="fa-solid fa-check check-indicator"></i></div>
                        <div class="blood-btn" data-group="AB-">AB- <i class="fa-solid fa-check check-indicator"></i></div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-lg-5">
                        <label class="form-label lang" data-en="Bags Needed" data-bn="কয় ব্যাগ লাগবে">কয় ব্যাগ লাগবে</label>
                        <div class="quantity-selector">
                            <button type="button" class="qty-btn" id="btnMinus"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" name="bags_needed" id="bagsInput" class="qty-input-box" value="1" min="1" max="15" readonly>
                            <button type="button" class="qty-btn" id="btnPlus"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7">
                        <label class="form-label lang" data-en="Urgency / Deadline" data-bn="জরুরি সময়সীমা">জরুরি সময়সীমা</label>
                        <input type="hidden" name="urgency" id="urgencySelect" value="জরুরি (তাৎক্ষণিক)">
                        <div class="urgency-pills-grid">
                            <button type="button" class="urgency-pill-btn active" data-urgency="জরুরি (তাৎক্ষণিক)">জরুরি (তাৎক্ষণিক)</button>
                            <button type="button" class="urgency-pill-btn" data-urgency="আজকের মধ্যে">আজকের মধ্যে</button>
                            <button type="button" class="urgency-pill-btn" data-urgency="আগামীকাল সকালের মধ্যে">আগামীকাল সকাল</button>
                            <button type="button" class="urgency-pill-btn" data-urgency="পরিকল্পিত অপারেশন (২-৩ দিন)">২-৩ দিনের মধ্যে</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="req-section-card mb-3">
                <div class="req-step-title">
                    <span class="req-step-icon"><i class="fa-solid fa-hospital"></i></span>
                    <span class="lang" data-en="2. Patient & Hospital Details" data-bn="২. রোগী ও হাসপাতালের তথ্য">২. রোগী ও হাসপাতালের তথ্য</span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-lg-6">
                        <label class="form-label lang" data-en="Patient Name *" data-bn="রোগীর নাম *">রোগীর নাম *</label>
                        <div class="req-input-wrap">
                            <i class="fa-solid fa-user req-leading-icon"></i>
                            <input type="text" name="patient_name" id="patientNameInput" class="glass-input" placeholder="রোগীর পূর্ণ নাম লিখুন" required>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label lang" data-en="Contact Number *" data-bn="যোগাযোগের নাম্বার *">যোগাযোগের নাম্বার *</label>
                        <div class="req-input-wrap">
                            <i class="fa-solid fa-phone req-leading-icon"></i>
                            <input type="number" name="phone" class="glass-input" placeholder="01XXXXXXXXX" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label lang" data-en="Hospital Name & Address *" data-bn="হাসপাতালের নাম ও বিস্তারিত ঠিকানা *">হাসপাতালের নাম ও বিস্তারিত ঠিকানা *</label>
                    <textarea name="hospital_name" class="glass-input" rows="2" placeholder="যেমন: ঢাকা মেডিকেল কলেজ, ওয়ার্ড/রুম নম্বর..." required></textarea>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <div>
                            <label class="form-label mb-0 lang" data-en="Map Location (Optional)" data-bn="ম্যাপ লোকেশন (ঐচ্ছিক)">ম্যাপ লোকেশন (ঐচ্ছিক)</label>
                            <span id="mapConfirmedBadge" class="badge bg-success-subtle text-success rounded-pill px-2 py-1 ms-1 d-none" style="font-size: 0.7rem;">
                                <i class="fa-solid fa-circle-check me-1"></i>লোকেশন কনফার্ম হয়েছে
                            </span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold flex-shrink-0" id="toggleMapBtn">
                            <i class="fa-solid fa-map-location-dot"></i> <span id="toggleMapBtnText" class="lang" data-en="Add Map" data-bn="ম্যাপ যুক্ত করুন">ম্যাপ যুক্ত করুন</span>
                        </button>
                    </div>

                    <div class="map-wrapper" id="mapSection">
                        <div id="interactiveMap"></div>
                        <button type="button" class="current-location-btn" id="currentLocationBtn" title="Get Current Location">
                            <i class="fa-solid fa-location-crosshairs"></i>
                        </button>
                        <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 border-top bg-white">
                            <small id="mapPinStatusText" class="text-sub fw-semibold text-truncate" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i> ম্যাপে ট্যাপ বা পিন টেনে লোকেশন দিন
                            </small>
                            <button type="button" id="confirmMapLocationBtn" class="btn btn-success btn-sm rounded-pill px-3 py-1 fw-bold text-nowrap flex-shrink-0" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-check me-1"></i> কনফার্ম করুন
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="lat" id="reqLat">
                    <input type="hidden" name="lng" id="reqLng">
                </div>
            </div>

            <div class="req-section-card">
                <div class="req-step-title">
                    <span class="req-step-icon"><i class="fa-solid fa-note-sticky"></i></span>
                    <span class="lang" data-en="3. Additional Note & Submit" data-bn="৩. অতিরিক্ত নোট ও সাবমিট">৩. অতিরিক্ত নোট ও সাবমিট</span>
                </div>

                <div class="mb-3">
                    <textarea name="note" class="glass-input" rows="2" placeholder="রোগীর অবস্থা বা কোনো বিশেষ নির্দেশনা থাকলে লিখুন (ঐচ্ছিক)..."></textarea>
                </div>

                <button type="submit" class="submit-btn-glossy w-100 py-3 fw-bold fs-6" id="reqBtn">
                    <i class="fa-solid fa-paper-plane me-2"></i> <span class="lang" data-en="Post Blood Request" data-bn="জরুরি আবেদন পোস্ট করুন">জরুরি আবেদন পোস্ট করুন</span>
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var bloodMap = null;
    var bloodMarker = null;

    function initCreateRequest() {
        const savedLang = localStorage.getItem('app_lang') || 'bn';
        if (typeof changeLang === 'function') changeLang(savedLang);

        const form = document.getElementById('requestBloodForm');
        if (form && !form.dataset.bound) {
            form.dataset.bound = 'true';

            form.addEventListener('click', function(e) {
                const btn = e.target.closest('.blood-btn');
                if (btn) {
                    const grid = document.getElementById('bloodGroupGrid');
                    const label = document.getElementById('bloodGroupLabel');
                    if (grid) grid.classList.remove('grid-error-highlight', 'shake-error');
                    if (label) label.classList.remove('label-error');

                    document.querySelectorAll('.blood-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    const group = btn.dataset.group;
                    const input = document.getElementById('bloodGroupInput');
                    const text = document.getElementById('selectedGroupText');
                    if (input) input.value = group;
                    if (text) text.textContent = group;
                    const dGroup = document.getElementById('desktopPreviewGroup');
                    if (dGroup) dGroup.textContent = group;
                }
            });

            document.getElementById('patientNameInput')?.addEventListener('input', function() {
                const el = document.getElementById('desktopPreviewPatient');
                if (el) el.textContent = this.value.trim() || 'রোগীর নাম';
            });
            document.querySelectorAll('.urgency-pill-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.urgency-pill-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const val = this.dataset.urgency;
                    const hid = document.getElementById('urgencySelect');
                    const prev = document.getElementById('desktopPreviewUrgency');
                    if (hid) hid.value = val;
                    if (prev) prev.textContent = val;
                });
            });

            document.getElementById('btnPlus')?.addEventListener('click', function() {
                const input = document.getElementById('bagsInput');
                if (input) {
                    let val = parseInt(input.value) || 1;
                    if (val < 15) input.value = val + 1;
                    const bagsEl = document.getElementById('desktopPreviewBags');
                    if (bagsEl) bagsEl.textContent = input.value + ' ব্যাগ';
                }
            });

            document.getElementById('btnMinus')?.addEventListener('click', function() {
                const input = document.getElementById('bagsInput');
                if (input) {
                    let val = parseInt(input.value) || 1;
                    if (val > 1) input.value = val - 1;
                    const bagsEl = document.getElementById('desktopPreviewBags');
                    if (bagsEl) bagsEl.textContent = input.value + ' ব্যাগ';
                }
            });

            document.getElementById('toggleMapBtn')?.addEventListener('click', function() {
                const section = document.getElementById('mapSection');
                const btn = this;
                if (!section) return;

                if (section.style.display === 'block') {
                    section.style.display = 'none';
                    btn.classList.remove('btn-danger', 'text-white');
                    btn.classList.add('btn-outline-danger');
                } else {
                    section.style.display = 'block';
                    btn.classList.remove('btn-outline-danger');
                    btn.classList.add('btn-danger', 'text-white');

                    if (!bloodMap) {
                        bloodMap = L.map('interactiveMap').setView([23.8041, 90.4152], 12);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(bloodMap);
                        bloodMarker = L.marker([23.8041, 90.4152], { draggable: true }).addTo(bloodMap);

                        function setPinCoords(lat, lng) {
                            document.getElementById('reqLat').value = lat;
                            document.getElementById('reqLng').value = lng;
                            const statusEl = document.getElementById('mapPinStatusText');
                            if (statusEl) {
                                statusEl.innerHTML = `<i class="fa-solid fa-circle-check text-success me-1"></i> পিন: ${Number(lat).toFixed(4)}, ${Number(lng).toFixed(4)}`;
                            }
                        }

                        bloodMarker.on('dragend', function(ev) {
                            const pos = ev.target.getLatLng();
                            setPinCoords(pos.lat, pos.lng);
                        });

                        bloodMap.on('click', function(ev) {
                            bloodMarker.setLatLng(ev.latlng);
                            setPinCoords(ev.latlng.lat, ev.latlng.lng);
                        });

                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(function(pos) {
                                const lat = pos.coords.latitude;
                                const lng = pos.coords.longitude;
                                bloodMap.setView([lat, lng], 14);
                                bloodMarker.setLatLng([lat, lng]);
                                setPinCoords(lat, lng);
                            }, function() {
                                try {
                                    const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                                    const cached = raw ? JSON.parse(raw) : null;
                                    if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                                        bloodMap.setView([cached.lat, cached.lng], 14);
                                        bloodMarker.setLatLng([cached.lat, cached.lng]);
                                        setPinCoords(cached.lat, cached.lng);
                                    }
                                } catch (e) {}
                            }, {
                                enableHighAccuracy: true,
                                timeout: 10000,
                                maximumAge: 30000
                            });
                        }
                    } else {
                        setTimeout(() => bloodMap.invalidateSize(), 200);
                    }
                }
            });

            document.getElementById('confirmMapLocationBtn')?.addEventListener('click', function() {
                const latInput = document.getElementById('reqLat');
                const lngInput = document.getElementById('reqLng');
                if ((!latInput.value || !lngInput.value) && bloodMarker) {
                    const pos = bloodMarker.getLatLng();
                    latInput.value = pos.lat;
                    lngInput.value = pos.lng;
                }
                const section = document.getElementById('mapSection');
                const badge = document.getElementById('mapConfirmedBadge');
                const toggleBtn = document.getElementById('toggleMapBtn');
                const toggleTxt = document.getElementById('toggleMapBtnText');
                if (section) section.style.display = 'none';
                if (badge) badge.classList.remove('d-none');
                if (toggleBtn) {
                    toggleBtn.classList.remove('btn-danger', 'text-white');
                    toggleBtn.classList.add('btn-outline-success');
                }
                if (toggleTxt) toggleTxt.textContent = 'পরিবর্তন করুন';
            });

            document.getElementById('currentLocationBtn')?.addEventListener('click', function() {
                const isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-location-crosshairs');
                    icon.classList.add('fa-spinner', 'fa-spin');
                }

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;

                        if (bloodMap && bloodMarker) {
                            bloodMap.setView([lat, lng], 16);
                            bloodMarker.setLatLng([lat, lng]);
                        }
                        document.getElementById('reqLat').value = lat;
                        document.getElementById('reqLng').value = lng;

                        if (icon) {
                            icon.classList.remove('fa-spinner', 'fa-spin');
                            icon.classList.add('fa-location-crosshairs');
                        }
                    }, function() {
                        if (icon) {
                            icon.classList.remove('fa-spinner', 'fa-spin');
                            icon.classList.add('fa-location-crosshairs');
                        }
                        try {
                            const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                            const cached = raw ? JSON.parse(raw) : null;
                            if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                                if (bloodMap && bloodMarker) {
                                    bloodMap.setView([cached.lat, cached.lng], 14);
                                    bloodMarker.setLatLng([cached.lat, cached.lng]);
                                }
                                document.getElementById('reqLat').value = cached.lat;
                                document.getElementById('reqLng').value = cached.lng;
                                return;
                            }
                        } catch (e) {}
                        Swal.fire({
                            icon: 'error',
                            title: isBn ? 'লোকেশন পাওয়া যায়নি!' : 'Location Error!',
                            text: isBn ? 'অনুগ্রহ করে অ্যাপ সেটিংসে লোকেশন পারমিশন অন করুন।' : 'Please enable location permissions in app settings.',
                            confirmButtonColor: '#ef4444'
                        });
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    });
                }
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
                const bgInput = document.getElementById('bloodGroupInput');

                if (!bgInput || !bgInput.value) {
                    const bgGrid = document.getElementById('bloodGroupGrid');
                    const bgLabel = document.getElementById('bloodGroupLabel');
                    if (bgGrid) {
                        bgGrid.classList.add('grid-error-highlight', 'shake-error');
                        setTimeout(() => bgGrid.classList.remove('shake-error'), 400);
                        bgGrid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    if (bgLabel) bgLabel.classList.add('label-error');

                    Swal.fire({
                        icon: 'warning',
                        title: isBn ? 'রক্তের গ্রুপ সিলেক্ট করুন!' : 'Select Blood Group!',
                        text: isBn ? 'দয়া করে রক্তের গ্রুপ নির্বাচন করুন।' : 'Please select a blood group.',
                        confirmButtonColor: '#ef4444'
                    });
                    return;
                }

                const btn = document.getElementById('reqBtn');
                const original = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + (isBn ? 'অপেক্ষা করুন...' : 'Submitting...');
                    btn.disabled = true;
                }

                const formData = new FormData(form);
                axios.post("{{ route('blood.request.store') }}", formData)
                    .then(res => {
                        Swal.fire({
                            icon: 'success',
                            title: isBn ? 'সফল!' : 'Success!',
                            text: res.data.message,
                            confirmButtonColor: '#ef4444'
                        }).then(() => window.location.href = "{{ route('blood.index') }}");
                    })
                    .catch(err => {
                        if (btn) {
                            btn.innerHTML = original;
                            btn.disabled = false;
                        }
                        if (err.response && err.response.status === 401) {
                            Swal.fire({
                                icon: 'warning',
                                title: isBn ? 'লগইন আবশ্যক' : 'Login Required',
                                text: isBn ? 'রক্তের রিকোয়েস্ট দিতে অনুগ্রহ করে লগইন করুন।' : 'Please login to post blood request.',
                                confirmButtonColor: '#ef4444'
                            }).then(() => window.location.href = "{{ route('login') }}");
                            return;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: isBn ? 'দুঃখিত!' : 'Error',
                            text: isBn ? 'সার্ভার সমস্যা হয়েছে!' : 'Something went wrong!',
                            confirmButtonColor: '#ef4444'
                        });
                    });
            });
        }
    }

    document.removeEventListener('turbo:load', initCreateRequest);
    document.addEventListener('turbo:load', initCreateRequest);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initCreateRequest();
    } else {
        document.addEventListener('DOMContentLoaded', initCreateRequest);
    }
</script>
@endsection