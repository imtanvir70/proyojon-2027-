@extends('frontend.master')
@section('title', 'Terms & Conditions (শর্তাবলী) | Proyojon')
@section('meta_description', 'Terms & Conditions for Proyojon (প্রয়োজন - বিপদের বন্ধু) Web & Android App operated by SolveIT BD.')

@section('css')
<style>
    .terms-hero-card {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.08) 0%, rgba(59, 130, 246, 0.06) 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 24px;
    }
    [data-theme="dark"] .terms-hero-card {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.14) 0%, rgba(59, 130, 246, 0.1) 100%);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .terms-section-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .terms-section-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.3);
    }
    .terms-icon-badge {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.05rem;
    }
    .terms-list li {
        margin-bottom: 9px;
        line-height: 1.72;
    }
</style>
@endsection

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold lang" data-en="Terms & Conditions" data-bn="শর্তাবলী">শর্তাবলী</h6>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="terms-hero-card p-4 p-lg-5 mb-3 mb-lg-4">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold small mb-3">
            <i class="fa-solid fa-file-contract"></i>
            <span class="lang" data-en="Terms of Service" data-bn="সেবার শর্তাবলী">সেবার শর্তাবলী</span>
        </div>
        <h1 class="fw-bold text-main mb-2" style="font-size: clamp(1.45rem, 2.5vw, 2.1rem);">
            <span class="lang" data-en="Terms & Conditions — Proyojon" data-bn="শর্তাবলী ও নীতিমালা — প্রয়োজন (Proyojon)">শর্তাবলী ও নীতিমালা — প্রয়োজন (Proyojon)</span>
        </h1>
        <p class="text-sub mb-0" style="max-width: 820px; line-height: 1.68;">
            <span class="lang"
                  data-en="Last Updated: November 30, 2026 • By accessing or using Proyojon Web (proyojon.solveitbd.com) or the Proyojon Android App, operated by SolveIT BD, you agree to these Terms & Conditions."
                  data-bn="সর্বশেষ হালনাগাদ: ৩০ নভেম্বর ২০২৬ • প্রয়োজন ওয়েবসাইট (proyojon.solveitbd.com) এবং Android অ্যাপ ব্যবহারের মাধ্যমে আপনি SolveIT BD পরিচালিত এই শর্তাবলীতে সম্মতি প্রদান করছেন।">
                সর্বশেষ হালনাগাদ: ৩০ নভেম্বর ২০২৬ • প্রয়োজন ওয়েবসাইট (proyojon.solveitbd.com) এবং Android অ্যাপ ব্যবহারের মাধ্যমে আপনি SolveIT BD পরিচালিত এই শর্তাবলীতে সম্মতি প্রদান করছেন।
            </span>
        </p>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-12 col-lg-6">
            <div class="terms-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="terms-icon-badge bg-danger-subtle text-danger"><i class="fa-solid fa-triangle-exclamation"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="1. Emergency & Non-Government Notice" data-bn="১. জরুরি সেবা ও বেসরকারি ঘোষণা">১. জরুরি সেবা ও বেসরকারি ঘোষণা</h5>
                </div>
                <ul class="text-sub small terms-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Independent Platform:" data-bn="স্বাধীন নাগরিক প্ল্যাটফর্ম:">স্বাধীন নাগরিক প্ল্যাটফর্ম:</strong>
                        <span class="lang" data-en="Proyojon is an independent citizen directory operated by SolveIT BD and is not affiliated with any government or law enforcement agency. National helplines (999, 333, 109, 16263) connect to official public services and are not operated by SolveIT BD." data-bn="প্রয়োজন (SolveIT BD পরিচালিত) একটি স্বাধীন নাগরিক ডিরেক্টরি; এটি কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থার সাথে যুক্ত নয়। ৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ নম্বরসমূহ সরকারি পাবলিক সেবায় সংযোগ স্থাপন করে, যা SolveIT BD দ্বারা পরিচালিত নয়।">প্রয়োজন (SolveIT BD পরিচালিত) একটি স্বাধীন নাগরিক ডিরেক্টরি; এটি কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থার সাথে যুক্ত নয়। ৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ নম্বরসমূহ সরকারি পাবলিক সেবায় সংযোগ স্থাপন করে, যা SolveIT BD দ্বারা পরিচালিত নয়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Emergency & Medical Disclaimer:" data-bn="জরুরি ও মেডিকেল ডিসক্লেইমার:">জরুরি ও মেডিকেল ডিসক্লেইমার:</strong>
                        <span class="lang" data-en="Service locations and approximate distances are provided for quick assistance only. Proyojon does not provide medical diagnosis or clinical treatment—always dial 999 or seek professional medical care in emergencies." data-bn="সেবার অবস্থান ও আনুমানিক দূরত্ব কেবল দ্রুত সহায়তার জন্য প্রদর্শিত হয়। প্রয়োজন কোনো মেডিকেল রোগ নির্ণয় বা চিকিৎসা প্রদান করে না—জরুরি অবস্থায় সরাসরি ৯৯৯-এ কল করুন বা চিকিৎসকের পরামর্শ নিন।">সেবার অবস্থান ও আনুমানিক দূরত্ব কেবল দ্রুত সহায়তার জন্য প্রদর্শিত হয়। প্রয়োজন কোনো মেডিকেল রোগ নির্ণয় বা চিকিৎসা প্রদান করে না—জরুরি অবস্থায় সরাসরি ৯৯৯-এ কল করুন বা চিকিৎসকের পরামর্শ নিন।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="terms-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="terms-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-user-check"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="2. Accounts & Acceptable Use" data-bn="২. অ্যাকাউন্ট ও ব্যবহারবিধি">২. অ্যাকাউন্ট ও ব্যবহারবিধি</h5>
                </div>
                <ul class="text-sub small terms-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Eligibility:" data-bn="বয়সসীমা:">বয়সসীমা:</strong>
                        <span class="lang" data-en="You must be at least 13 years old to create an account and keep your login credentials secure." data-bn="অ্যাকাউন্ট তৈরি করতে আপনার বয়স কমপক্ষে ১৩ বছর হতে হবে এবং লগইন তথ্য সুরক্ষিত রাখার দায়িত্ব আপনার।">অ্যাকাউন্ট তৈরি করতে আপনার বয়স কমপক্ষে ১৩ বছর হতে হবে এবং লগইন তথ্য সুরক্ষিত রাখার দায়িত্ব আপনার।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Community & UGC Rules:" data-bn="কমিউনিটি ও ইউজার কনটেন্ট নীতিমালা:">কমিউনিটি ও ইউজার কনটেন্ট নীতিমালা:</strong>
                        <span class="lang" data-en="You strictly agree not to trigger fake SOS alerts, post false missing or traffic reports, send spam, or misuse blood donor phone numbers. SolveIT BD reserves the right to remove abusive content and suspend or terminate violating accounts." data-bn="ভুয়া SOS অ্যালার্ট, মিথ্যা নিখোঁজ বা ট্রাফিক রিপোর্ট, স্প্যাম কিংবা রক্তদাতাদের ফোন নম্বরের অপব্যবহার সম্পূর্ণ নিষিদ্ধ। নীতিমালা ভঙ্গ করলে SolveIT BD কনটেন্ট অপসারণ বা অ্যাকাউন্ট স্থগিত/বাতিল করার অধিকার রাখে।">ভুয়া SOS অ্যালার্ট, মিথ্যা নিখোঁজ বা ট্রাফিক রিপোর্ট, স্প্যাম কিংবা রক্তদাতাদের ফোন নম্বরের অপব্যবহার সম্পূর্ণ নিষিদ্ধ। নীতিমালা ভঙ্গ করলে SolveIT BD কনটেন্ট অপসারণ বা অ্যাকাউন্ট স্থগিত/বাতিল করার অধিকার রাখে।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="terms-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="terms-icon-badge bg-success-subtle text-success"><i class="fa-solid fa-droplet"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="3. Blood Network & Liability" data-bn="৩. রক্তদান নেটওয়ার্ক ও দায়বদ্ধতা">৩. রক্তদান নেটওয়ার্ক ও দায়বদ্ধতা</h5>
                </div>
                <ul class="text-sub small terms-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Voluntary Coordination:" data-bn="স্বেচ্ছাসেবী সমন্বয়:">স্বেচ্ছাসেবী সমন্বয়:</strong>
                        <span class="lang" data-en="Proyojon facilitates voluntary connections between blood donors and patients. Users must independently verify medical compatibility and donor identity before transfusion." data-bn="প্রয়োজন স্বেচ্ছাসেবী রক্তদাতা ও রোগীর মধ্যে যোগাযোগ স্থাপন করে দেয়। রক্ত গ্রহণের পূর্বে মেডিকেল পরীক্ষা ও দাতার পরিচয় যাচাই করার দায়িত্ব ব্যবহারকারীর।">প্রয়োজন স্বেচ্ছাসেবী রক্তদাতা ও রোগীর মধ্যে যোগাযোগ স্থাপন করে দেয়। রক্ত গ্রহণের পূর্বে মেডিকেল পরীক্ষা ও দাতার পরিচয় যাচাই করার দায়িত্ব ব্যবহারকারীর।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Limitation of Liability:" data-bn="দায়সীমা:">দায়সীমা:</strong>
                        <span class="lang" data-en="To the extent permitted by law, SolveIT BD is not liable for third-party service availability, network delays, or user-submitted content accuracy." data-bn="আইনগত সীমার মধ্যে থার্ড-পার্টি সেবার প্রাপ্যতা, নেটওয়ার্ক বিলম্ব বা ব্যবহারকারীর দেওয়া তথ্যের জন্য SolveIT BD দায়ী থাকবে না।">আইনগত সীমার মধ্যে থার্ড-পার্টি সেবার প্রাপ্যতা, নেটওয়ার্ক বিলম্ব বা ব্যবহারকারীর দেওয়া তথ্যের জন্য SolveIT BD দায়ী থাকবে না।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="terms-section-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="terms-icon-badge bg-warning-subtle text-warning"><i class="fa-solid fa-scale-balanced"></i></span>
                        <h5 class="fw-bold text-main mb-0 lang" data-en="4. Privacy, Termination & Contact" data-bn="৪. গোপনীয়তা, অ্যাকাউন্ট বাতিল ও যোগাযোগ">৪. গোপনীয়তা, অ্যাকাউন্ট বাতিল ও যোগাযোগ</h5>
                    </div>
                    <p class="text-sub small mb-3" style="line-height: 1.72;">
                        <span class="lang" data-en="Your use of Proyojon is governed by our Privacy Policy. You may permanently delete your account and personal data anytime in-app via Profile / App Settings, or through our public Account Deletion page (or by emailing tanvirhosseain50@gmail.com) if you uninstalled the app." data-bn="প্রয়োজন ব্যবহারের ক্ষেত্রে আমাদের গোপনীয়তা নীতি প্রযোজ্য। আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে অথবা অ্যাপ আনইনস্টল করলে অ্যাকাউন্ট ডিলিট পেজ কিংবা tanvirhosseain50@gmail.com-এ ইমেইল করে স্থায়ীভাবে অ্যাকাউন্ট ডিলিট করতে পারবেন।">প্রয়োজন ব্যবহারের ক্ষেত্রে আমাদের গোপনীয়তা নীতি প্রযোজ্য। আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে অথবা অ্যাপ আনইনস্টল করলে অ্যাকাউন্ট ডিলিট পেজ কিংবা tanvirhosseain50@gmail.com-এ ইমেইল করে স্থায়ীভাবে অ্যাকাউন্ট ডিলিট করতে পারবেন।</span>
                    </p>
                </div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top small">
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('privacy.policy') }}" class="text-danger fw-bold text-decoration-none lang" data-en="Privacy Policy →" data-bn="গোপনীয়তা নীতি →">গোপনীয়তা নীতি →</a>
                        <a href="{{ route('delete.account') }}" class="text-danger fw-bold text-decoration-none lang" data-en="Delete Account →" data-bn="অ্যাকাউন্ট ডিলিট →">অ্যাকাউন্ট ডিলিট →</a>
                    </div>
                    <span class="text-sub">Support: <a href="mailto:tanvirhosseain50@gmail.com" class="text-decoration-none text-main fw-semibold">tanvirhosseain50@gmail.com</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
