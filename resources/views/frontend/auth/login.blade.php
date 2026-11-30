@extends('frontend.master')
@section('title', 'Login & Registration - Proyojon')
@section('robots', 'noindex, nofollow')

@section('css')
<link rel="preconnect" href="https://www.gstatic.com">
<style>
    
    :root {
        --auth-primary: #ef4444;
        --auth-primary-hover: #dc2626;
        --auth-primary-subtle: rgba(239, 68, 68, 0.08);
        --auth-glow: rgba(239, 68, 68, 0.18);
        --auth-card-bg: #ffffff;
        --auth-border: rgba(0, 0, 0, 0.06);
        --auth-text-main: #0f172a;
        --auth-text-sub: #64748b;
        --auth-input-bg: #f8fafc;
        --auth-input-border: #e2e8f0;
    }

    [data-theme="dark"] {
        --auth-primary: #f87171;
        --auth-primary-hover: #ef4444;
        --auth-primary-subtle: rgba(248, 113, 113, 0.12);
        --auth-glow: rgba(248, 113, 113, 0.15);
        --auth-card-bg: #18181b;
        --auth-border: rgba(255, 255, 255, 0.08);
        --auth-text-main: #f8fafc;
        --auth-text-sub: #94a3b8;
        --auth-input-bg: #121214;
        --auth-input-border: #27272a;
    }

    
    .auth-wrapper {
        min-height: calc(100vh - 170px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px 0 40px;
    }

    
    .top-back-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #0f172a;
        text-decoration: none;
        border: 1px solid rgba(0, 0, 0, 0.06);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        transition: 0.2s ease;
    }
    [data-theme="dark"] .top-back-btn {
        background: #1e1e24;
        color: #f8fafc;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    
    .auth-hero-card {
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        border-radius: 28px;
        padding: 48px 40px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .auth-hero-glow {
        position: absolute;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(239, 68, 68, 0.25) 0%, rgba(239, 68, 68, 0) 70%);
        top: -80px;
        right: -80px;
        pointer-events: none;
    }
    .auth-hero-glow-2 {
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0) 70%);
        bottom: -60px;
        left: -60px;
        pointer-events: none;
    }

    .brand-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #fca5a5;
    }

    .auth-bento-item {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 16px;
        backdrop-filter: blur(8px);
        transition: transform 0.2s, background 0.2s;
    }
    .auth-bento-item:hover {
        background: rgba(255, 255, 255, 0.07);
        transform: translateY(-2px);
    }
    .auth-bento-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    
    @media (max-width: 991.98px) {
        .auth-wrapper {
            min-height: auto;
            padding: 0;
        }
        .auth-card {
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 6px 4px 16px 4px !important;
        }
        .auth-page-container,
        .inner-page-container:has(.auth-wrapper) {
            background: #ffffff !important;
        }
        [data-theme="dark"] .auth-page-container,
        [data-theme="dark"] .inner-page-container:has(.auth-wrapper) {
            background: #151922 !important;
        }
    }

    @media (min-width: 992px) {
        .auth-card {
            background: var(--auth-card-bg);
            border: 1px solid var(--auth-border);
            border-radius: 28px;
            padding: 44px 40px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.04);
            position: relative;
            transition: all 0.3s ease;
        }
        [data-theme="dark"] .auth-card {
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }
    }

    
    .auth-segmented-pill {
        background: var(--auth-input-bg);
        border: 1px solid var(--auth-input-border);
        border-radius: 16px;
        padding: 5px;
        display: flex;
        position: relative;
        margin-bottom: 24px;
    }
    .auth-tab-btn {
        flex: 1;
        padding: 10px 16px;
        border-radius: 12px;
        border: none;
        background: transparent;
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--auth-text-sub);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
    }
    .auth-tab-btn.active {
        background: var(--auth-card-bg);
        color: var(--auth-text-main);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
    }
    [data-theme="dark"] .auth-tab-btn.active {
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
        color: #ffffff;
    }

    
    .auth-field {
        margin-bottom: 18px;
    }
    .auth-field-label {
        display: block;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--auth-text-main);
        margin-bottom: 8px;
    }
    .auth-input-box {
        position: relative;
        display: flex;
        align-items: center;
    }
    .auth-input {
        width: 100%;
        background: var(--auth-input-bg);
        border: 1.5px solid var(--auth-input-border);
        border-radius: 16px;
        padding: 13px 44px 13px 44px;
        font-size: 0.96rem;
        font-weight: 600;
        color: var(--auth-text-main);
        outline: none;
        transition: all 0.2s ease;
    }
    .auth-input:focus {
        border-color: #ef4444;
        background: var(--auth-card-bg);
        box-shadow: 0 0 0 4px var(--auth-glow);
    }
    .auth-input-icon {
        position: absolute;
        left: 15px;
        font-size: 1.05rem;
        color: var(--auth-text-sub);
        pointer-events: none;
        transition: color 0.2s;
    }
    .auth-input:focus ~ .auth-input-icon {
        color: #ef4444;
    }
    .auth-password-toggle {
        position: absolute;
        right: 14px;
        background: transparent;
        border: none;
        color: var(--auth-text-sub);
        font-size: 1.05rem;
        cursor: pointer;
        padding: 6px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s;
    }
    .auth-password-toggle:hover {
        color: var(--auth-text-main);
    }

    
    .btn-auth-submit {
        width: 100%;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        border: none;
        border-radius: 16px;
        padding: 14px;
        font-weight: 800;
        font-size: 1.05rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 10px 24px rgba(239, 68, 68, 0.28);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
        margin-top: 10px;
    }
    .btn-auth-submit:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(239, 68, 68, 0.35);
        color: #ffffff;
    }
    .btn-auth-submit:active {
        transform: scale(0.98);
    }

    .btn-auth-google {
        width: 100%;
        background: var(--auth-card-bg);
        color: var(--auth-text-main);
        border: 1.5px solid var(--auth-input-border);
        border-radius: 16px;
        padding: 12px 20px;
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-auth-google:hover {
        background: var(--auth-input-bg);
        border-color: #cbd5e1;
        transform: translateY(-1px);
        color: var(--auth-text-main);
    }
    [data-theme="dark"] .btn-auth-google:hover {
        border-color: #3f3f46;
    }
    .btn-auth-google:active {
        transform: scale(0.98);
    }

    
    .auth-divider {
        display: flex;
        align-items: center;
        margin: 22px 0;
        color: var(--auth-text-sub);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
    .auth-divider::before, .auth-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--auth-input-border);
    }
    .auth-divider span {
        padding: 0 14px;
    }

    
    .auth-security-notice {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.8rem;
        color: var(--auth-text-sub);
        margin-top: 20px;
        text-align: center;
    }

    
    .mobile-brand-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin: 0 auto 14px;
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15);
    }
    [data-theme="dark"] .mobile-brand-icon {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false" title="Back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="Proyojon" data-bn="প্রয়োজন" style="max-width: 180px;">প্রয়োজন</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.8rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container auth-page-container py-2 py-lg-4">
    
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-sub">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub">Home</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Authentication</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Account Access & Verification" data-bn="অ্যাকাউন্টে প্রবেশ ও নিবন্ধন">অ্যাকাউন্টে প্রবেশ ও নিবন্ধন</h2>
        </div>
        <div>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Home" data-bn="হোমে ফিরে যান">হোমে ফিরে যান</span>
            </a>
        </div>
    </div>

    
    <div class="auth-wrapper">
        <div class="container-fluid px-0">
            <div class="row g-4 align-items-stretch justify-content-center">
                
                
                <div class="col-lg-6 col-xl-5 d-none d-lg-block">
                    <div class="auth-hero-card">
                        <div class="auth-hero-glow"></div>
                        <div class="auth-hero-glow-2"></div>
                        
                        <div class="position-relative z-1">
                            <div class="brand-badge mb-3">
                                <i class="fa-solid fa-shield-heart text-danger"></i>
                                <span class="lang" data-en="PROYOJON COMMUNITY NETWORK" data-bn="প্রয়োজন কমিউনিটি নেটওয়ার্ক">প্রয়োজন কমিউনিটি নেটওয়ার্ক</span>
                            </div>
                            
                            <h2 class="fw-900 mb-3 text-white" style="font-size: 2.1rem; line-height: 1.25;">
                                <span class="lang" data-en="Your All-in-One Lifeline for Emergency Citizen Care." data-bn="জরুরি নাগরিক সেবা ও রক্তদাতা সমন্বয়ের বিশ্বস্ত প্ল্যাটফর্ম।">জরুরি নাগরিক সেবা ও রক্তদাতা সমন্বয়ের বিশ্বস্ত প্ল্যাটফর্ম।</span>
                            </h2>
                            <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                                <span class="lang" data-en="Login to access emergency ambulance contacts, verified blood donors, community traffic updates, and report missing persons in real-time." data-bn="লগইন করে রক্তদাতা খুঁজুন, অ্যাম্বুলেন্স ও জরুরি সেবা নিন, লাইভ ট্রাফিক অবস্থা জানুন এবং জরুরি সন্ধান রিপোর্ট দাখিল করুন।">লগইন করে রক্তদাতা খুঁজুন, অ্যাম্বুলেন্স ও জরুরি সেবা নিন, লাইভ ট্রাফিক অবস্থা জানুন এবং জরুরি সন্ধান রিপোর্ট দাখিল করুন।</span>
                            </p>

                            
                            <div class="d-flex flex-column gap-3 mb-4">
                                <div class="auth-bento-item">
                                    <div class="auth-bento-icon bg-danger-subtle text-danger">
                                        <i class="fa-solid fa-droplet"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-white lang" data-en="Verified Blood Bank" data-bn="লাইভ ব্লাড ডোনার ব্যাংক">লাইভ ব্লাড ডোনার ব্যাংক</h6>
                                        <p class="mb-0 text-white-50 small lang" data-en="Find voluntary donors by blood group & district within minutes." data-bn="গ্রুপ ও জেলা অনুযায়ী স্বেচ্ছাসেবী রক্তদাতাদের সরাসরি সন্ধান।">গ্রুপ ও জেলা অনুযায়ী স্বেচ্ছাসেবী রক্তদাতাদের সরাসরি সন্ধান।</p>
                                    </div>
                                </div>

                                <div class="auth-bento-item">
                                    <div class="auth-bento-icon bg-warning-subtle text-warning">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-white lang" data-en="Community Traffic Radar" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h6>
                                        <p class="mb-0 text-white-50 small lang" data-en="Real-time roadblock, protest & gridlock reports from citizens." data-bn="নাগরিকদের সরাসরি শেয়ার করা জ্যাম ও বিকল্প পথের তথ্য।">নাগরিকদের সরাসরি শেয়ার করা জ্যাম ও বিকল্প পথের তথ্য।</p>
                                    </div>
                                </div>

                                <div class="auth-bento-item">
                                    <div class="auth-bento-icon bg-primary-subtle text-primary">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-white lang" data-en="Missing Persons & Vehicle Radar" data-bn="নিখোঁজ ও সন্ধান অ্যালার্ট">নিখোঁজ ও সন্ধান অ্যালার্ট</h6>
                                        <p class="mb-0 text-white-50 small lang" data-en="Broadcast urgent search alerts with community sighting tips." data-bn="নিখোঁজ স্বজন বা জরুরি সন্ধান পোস্ট ও প্রত্যক্ষদর্শী তথ্য সংগ্রহ।">নিখোঁজ স্বজন বা জরুরি সন্ধান পোস্ট ও প্রত্যক্ষদর্শী তথ্য সংগ্রহ।</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="position-relative z-1 pt-3 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                <span class="small text-white-50 lang" data-en="100% Free & Citizen-Focused" data-bn="১০০% উন্মুক্ত ও নাগরিক কল্যাণে নিবেদিত">১০০% উন্মুক্ত ও নাগরিক কল্যাণে নিবেদিত</span>
                            </div>
                            <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 small">
                                <i class="fa-solid fa-lock me-1"></i> <span class="lang" data-en="Secure Auth" data-bn="সুরক্ষিত লগইন">সুরক্ষিত লগইন</span>
                            </span>
                        </div>
                    </div>
                </div>

                
                <div class="col-12 col-md-9 col-lg-6 col-xl-5">
                    <div class="auth-card">
                        
                        
                        <div class="d-lg-none text-center mb-3">
                            <img src="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}" alt="Proyojon" class="mx-auto mb-2 d-block shadow-sm" style="width: 56px; height: 56px; border-radius: 16px; object-fit: cover;">
                            <h4 class="fw-bold mb-1 lang" data-en="Welcome to Proyojon" data-bn="প্রয়োজনে স্বাগতম">প্রয়োজনে স্বাগতম</h4>
                            <p class="text-sub small mb-3 lang" data-en="Login to access emergency tools & save lives." data-bn="জরুরি সেবা ও ডোনার নেটওয়ার্কে যুক্ত হতে প্রবেশ করুন।">জরুরি সেবা ও ডোনার নেটওয়ার্কে যুক্ত হতে প্রবেশ করুন।</p>
                        </div>

                        
                        <div class="auth-segmented-pill">
                            <button type="button" class="auth-tab-btn active" id="tabLoginBtn" onclick="switchAuthTab('login')">
                                <i class="fa-solid fa-right-to-bracket"></i>
                                <span class="lang" data-en="Sign In" data-bn="লগইন">লগইন</span>
                            </button>
                            <button type="button" class="auth-tab-btn" id="tabRegisterBtn" onclick="switchAuthTab('register')">
                                <i class="fa-solid fa-user-plus"></i>
                                <span class="lang" data-en="Create Account" data-bn="নতুন অ্যাকাউন্ট">নতুন অ্যাকাউন্ট</span>
                            </button>
                        </div>

                        
                        <div id="loginSection">
                            <form id="manualLoginForm">
                                @csrf
                                <div class="auth-field">
                                    <label class="auth-field-label lang" data-en="Phone Number" data-bn="মোবাইল নম্বর">মোবাইল নম্বর</label>
                                    <div class="auth-input-box">
                                        <input type="tel" name="phone" class="auth-input" placeholder="01XXXXXXXXX" required autocomplete="tel">
                                        <i class="fa-solid fa-phone auth-input-icon"></i>
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="auth-field-label mb-0 lang" data-en="Password" data-bn="পাসওয়ার্ড">পাসওয়ার্ড</label>
                                    </div>
                                    <div class="auth-input-box">
                                        <input type="password" name="password" id="loginPassword" class="auth-input" placeholder="••••••••" required autocomplete="current-password">
                                        <i class="fa-solid fa-lock auth-input-icon"></i>
                                        <button type="button" class="auth-password-toggle" onclick="togglePasswordVisibility('loginPassword', 'loginEyeIcon')" title="Show/Hide Password">
                                            <i class="fa-regular fa-eye" id="loginEyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn-auth-submit" id="loginBtn">
                                    <span class="lang" data-en="Sign In to Proyojon" data-bn="অ্যাকাউন্টে প্রবেশ করুন">অ্যাকাউন্টে প্রবেশ করুন</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>
                        </div>

                        
                        <div id="registerSection" style="display: none;">
                            <form id="manualRegisterForm">
                                @csrf
                                <div class="auth-field">
                                    <label class="auth-field-label lang" data-en="Full Name" data-bn="আপনার পূর্ণ নাম">আপনার পূর্ণ নাম</label>
                                    <div class="auth-input-box">
                                        <input type="text" name="name" class="auth-input" placeholder="উদাঃ মোঃ তানভীর" required autocomplete="name">
                                        <i class="fa-solid fa-user auth-input-icon"></i>
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <label class="auth-field-label lang" data-en="Phone Number" data-bn="মোবাইল নম্বর">মোবাইল নম্বর</label>
                                    <div class="auth-input-box">
                                        <input type="tel" name="phone" class="auth-input" placeholder="01XXXXXXXXX" required autocomplete="tel">
                                        <i class="fa-solid fa-phone auth-input-icon"></i>
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <label class="auth-field-label lang" data-en="Create Password" data-bn="পাসওয়ার্ড নির্ধারণ করুন">পাসওয়ার্ড নির্ধারণ করুন</label>
                                    <div class="auth-input-box">
                                        <input type="password" name="password" id="regPassword" class="auth-input" placeholder="কমপক্ষে ৬ অক্ষর বা সংখ্যা" required autocomplete="new-password">
                                        <i class="fa-solid fa-lock auth-input-icon"></i>
                                        <button type="button" class="auth-password-toggle" onclick="togglePasswordVisibility('regPassword', 'regEyeIcon')" title="Show/Hide Password">
                                            <i class="fa-regular fa-eye" id="regEyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn-auth-submit" id="regBtn">
                                    <span class="lang" data-en="Register & Continue" data-bn="অ্যাকাউন্ট তৈরি করুন">অ্যাকাউন্ট তৈরি করুন</span>
                                    <i class="fa-solid fa-user-check"></i>
                                </button>
                            </form>
                        </div>

                        
                        <div class="auth-divider">
                            <span class="lang" data-en="or continue with" data-bn="অথবা বিকল্প মাধ্যমে">অথবা বিকল্প মাধ্যমে</span>
                        </div>

                        
                        <div>
                            <button type="button" class="btn-auth-google" id="googleLoginBtn">
                                <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" height="20" alt="Google">
                                <span class="lang" data-en="Continue with Google" data-bn="গুগল দিয়ে প্রবেশ করুন">গুগল দিয়ে প্রবেশ করুন</span>
                            </button>
                        </div>

                        
                        <div class="auth-security-notice">
                            <i class="fa-solid fa-shield-halved text-success"></i>
                            <span class="lang" data-en="Your personal credentials are 100% encrypted & secure." data-bn="আপনার ব্যক্তিগত তথ্য ১০০% এনক্রিপ্ট করা ও সুরক্ষিত।">আপনার ব্যক্তিগত তথ্য ১০০% এনক্রিপ্ট করা ও সুরক্ষিত।</span>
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
    function switchAuthTab(targetTab) {
        const loginBtn = document.getElementById('tabLoginBtn');
        const regBtn = document.getElementById('tabRegisterBtn');
        const loginSec = document.getElementById('loginSection');
        const regSec = document.getElementById('registerSection');

        if (targetTab === 'register') {
            if (loginBtn) loginBtn.classList.remove('active');
            if (regBtn) regBtn.classList.add('active');
            if (loginSec) loginSec.style.display = 'none';
            if (regSec) regSec.style.display = 'block';
        } else {
            if (regBtn) regBtn.classList.remove('active');
            if (loginBtn) loginBtn.classList.add('active');
            if (regSec) regSec.style.display = 'none';
            if (loginSec) loginSec.style.display = 'block';
        }
    }

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function toggleAuth() {
        const loginSec = document.getElementById('loginSection');
        if (loginSec && loginSec.style.display !== 'none') {
            switchAuthTab('register');
        } else {
            switchAuthTab('login');
        }
    }

    function initAuthHandlers() {
        const googleBtn = document.getElementById('googleLoginBtn');
        const defaultGoogleBtnHtml = googleBtn ? googleBtn.innerHTML : '';

        function submitFirebaseToken(idToken, btn, originalContent) {
            axios.post("{{ route('login.google.callback') }}", { firebase_token: idToken })
                .then(res => {
                    if (res.data.status === 'success') {
                        window.location.replace(res.data.redirect);
                    } else {
                        if (btn) { btn.innerHTML = originalContent; btn.disabled = false; }
                        Swal.fire({ icon: 'error', title: 'ত্রুটি', text: res.data.message || 'Login failed.' });
                    }
                })
                .catch(err => {
                    if (btn) { btn.innerHTML = originalContent; btn.disabled = false; }
                    const errorMsg = err.response?.data?.message || 'Backend authentication failed!';
                    Swal.fire({ icon: 'error', title: 'ত্রুটি', text: errorMsg });
                });
        }

        window.handleNativeLoginSuccess = function(firebaseIdToken) {
            if (!firebaseIdToken) {
                window.handleNativeLoginFailure('Empty token');
                return;
            }
            submitFirebaseToken(firebaseIdToken, googleBtn, defaultGoogleBtnHtml);
        };

        window.handleNativeLoginFailure = function(errorMessage) {
            if (googleBtn) {
                googleBtn.innerHTML = defaultGoogleBtnHtml;
                googleBtn.disabled = false;
            }
            if (errorMessage && !String(errorMessage).toLowerCase().includes('cancel')) {
                Swal.fire({ icon: 'error', title: 'Google Sign-In ত্রুটি', text: errorMessage });
            }
        };

        if (googleBtn && !googleBtn.dataset.bound) {
            googleBtn.dataset.bound = 'true';
            googleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const btn = this;
                const originalContent = btn.innerHTML;

                if (window.Android && typeof window.Android.startGoogleNativeSignIn === 'function') {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Connecting...';
                    btn.disabled = true;
                    window.Android.startGoogleNativeSignIn();
                    return;
                }

                if (!window.auth || !window.firebaseApp) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Google Sign-In Unavailable',
                        text: 'Firebase API configuration is not active. Please log in using Mobile Number and Password.',
                        confirmButtonColor: '#ef4444'
                    });
                    return;
                }

                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Connecting...';
                btn.disabled = true;

                try {
                    const provider = new firebase.auth.GoogleAuthProvider();
                    provider.setCustomParameters({ prompt: 'select_account' });

                    window.auth.signInWithPopup(provider).then((result) => {
                        return result.user.getIdToken();
                    }).then((idToken) => {
                        submitFirebaseToken(idToken, btn, originalContent);
                    }).catch((error) => {
                        btn.innerHTML = originalContent;
                        btn.disabled = false;
                        if (error.code !== 'auth/popup-closed-by-user') {
                            Swal.fire({ icon: 'error', title: 'Firebase ত্রুটি', text: error.message });
                        }
                    });
                } catch (err) {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                    Swal.fire({ icon: 'error', title: 'ত্রুটি', text: err.message });
                }
            });
        }

        const loginForm = document.getElementById('manualLoginForm');
        if (loginForm && !loginForm.dataset.bound) {
            loginForm.dataset.bound = 'true';
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('loginBtn');
                const originalContent = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> অপেক্ষা করুন...';
                    btn.disabled = true;
                }

                const formData = new FormData(loginForm);
                axios.post("{{ route('login.manual') }}", formData)
                    .then(res => {
                        if (res.data.status === 'success') {
                            window.location.replace(res.data.redirect);
                        } else {
                            if (btn) {
                                btn.innerHTML = originalContent;
                                btn.disabled = false;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'লগইন ব্যর্থ',
                                text: res.data.message,
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    })
                    .catch(err => {
                        if (btn) {
                            btn.innerHTML = originalContent;
                            btn.disabled = false;
                        }
                        const msg = err.response?.data?.message || 'অনুগ্রহ করে আবার চেষ্টা করুন।';
                        Swal.fire({
                            icon: 'error',
                            title: 'সার্ভার সমস্যা',
                            text: msg,
                            confirmButtonColor: '#ef4444'
                        });
                    });
            });
        }

        const regForm = document.getElementById('manualRegisterForm');
        if (regForm && !regForm.dataset.bound) {
            regForm.dataset.bound = 'true';
            regForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('regBtn');
                const originalContent = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> তৈরি হচ্ছে...';
                    btn.disabled = true;
                }

                const formData = new FormData(regForm);
                axios.post("{{ route('register.manual') }}", formData)
                    .then(res => {
                        if (res.data.status === 'success') {
                            window.location.replace(res.data.redirect);
                        } else {
                            if (btn) {
                                btn.innerHTML = originalContent;
                                btn.disabled = false;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'নিবন্ধন ব্যর্থ',
                                text: res.data.message,
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    })
                    .catch(err => {
                        if (btn) {
                            btn.innerHTML = originalContent;
                            btn.disabled = false;
                        }
                        const msg = err.response?.data?.message || 'অনুগ্রহ করে আবার চেষ্টা করুন।';
                        Swal.fire({
                            icon: 'error',
                            title: 'সার্ভার সমস্যা',
                            text: msg,
                            confirmButtonColor: '#ef4444'
                        });
                    });
            });
        }
    }

    document.removeEventListener('turbo:load', initAuthHandlers);
    document.addEventListener('turbo:load', initAuthHandlers);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initAuthHandlers();
    } else {
        document.addEventListener('DOMContentLoaded', initAuthHandlers);
    }
</script>
@endsection