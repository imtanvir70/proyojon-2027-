@extends('frontend.master')
@section('title', 'Privacy Policy (গোপনীয়তা নীতি) | Proyojon')
@section('meta_description', 'Privacy Policy & Data Safety for Proyojon (প্রয়োজন - বিপদের বন্ধু) Web & Android App: authentication, on-demand precise & approximate location, blood donor privacy, FCM notifications, and data deletion.')

@section('css')
<style>
    .policy-hero-card {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.08) 0%, rgba(59, 130, 246, 0.06) 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 24px;
    }
    [data-theme="dark"] .policy-hero-card {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.14) 0%, rgba(59, 130, 246, 0.1) 100%);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .policy-trust-pill {
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    [data-theme="dark"] .policy-trust-pill {
        background: rgba(21, 25, 34, 0.85);
        border-color: rgba(255, 255, 255, 0.09);
        color: #f1f5f9;
    }
    .policy-toc-link {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .policy-toc-link:hover {
        border-color: rgba(239, 68, 68, 0.35);
        color: #dc2626;
        background: rgba(239, 68, 68, 0.04);
    }
    [data-theme="dark"] .policy-toc-link {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .policy-toc-link:hover {
        border-color: rgba(248, 113, 113, 0.4);
        color: #f87171;
        background: rgba(239, 68, 68, 0.1);
    }
    .policy-section-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        scroll-margin-top: 90px;
    }
    [data-theme="dark"] .policy-section-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.3);
    }
    .policy-icon-badge {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
    }
    .policy-list li {
        margin-bottom: 9px;
        line-height: 1.7;
    }
    .policy-table th {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #475569;
        background: #f8fafc;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }
    .policy-table td {
        font-size: 0.83rem;
        vertical-align: middle;
        border-color: rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .policy-table th {
        color: #cbd5e1;
        background: #1d222e;
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    [data-theme="dark"] .policy-table td {
        color: #cbd5e1;
        background: #151922;
        border-color: rgba(255, 255, 255, 0.07);
    }
</style>
@endsection

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold lang" data-en="Privacy Policy" data-bn="গোপনীয়তা নীতি">গোপনীয়তা নীতি</h6>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="policy-hero-card p-4 p-lg-5 mb-3">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold small mb-3">
            <i class="fa-solid fa-shield-halved"></i>
            <span class="lang" data-en="Data Safety & Transparency" data-bn="ডেটা নিরাপত্তা ও স্বচ্ছতা">ডেটা নিরাপত্তা ও স্বচ্ছতা</span>
        </div>
        <h1 class="fw-bold text-main mb-2" style="font-size: clamp(1.5rem, 2.6vw, 2.15rem);">
            <span class="lang" data-en="Privacy Policy — Proyojon" data-bn="গোপনীয়তা নীতি — প্রয়োজন (Proyojon)">গোপনীয়তা নীতি — প্রয়োজন (Proyojon)</span>
        </h1>
        <p class="text-sub mb-3" style="max-width: 820px; line-height: 1.68;">
            <span class="lang"
                  data-en="Last Updated: November 30, 2026 • Effective for Proyojon Web (proyojon.solveitbd.com) and the Proyojon Android App (proyojon.solveitbd.com), developed and operated by SolveIT BD."
                  data-bn="সর্বশেষ হালনাগাদ: ৩০ নভেম্বর ২০২৬ • প্রয়োজন ওয়েব প্ল্যাটফর্ম (proyojon.solveitbd.com) এবং Android অ্যাপ (proyojon.solveitbd.com)-এর জন্য প্রযোজ্য (পরিচালনায়: SolveIT BD)।">
                সর্বশেষ হালনাগাদ: ৩০ নভেম্বর ২০২৬ • প্রয়োজন ওয়েব প্ল্যাটফর্ম (proyojon.solveitbd.com) এবং Android অ্যাপ (proyojon.solveitbd.com)-এর জন্য প্রযোজ্য (পরিচালনায়: SolveIT BD)।
            </span>
        </p>

        <div class="d-flex flex-wrap gap-2">
            <span class="policy-trust-pill"><i class="fa-solid fa-ban text-danger"></i><span class="lang" data-en="Zero Data Selling" data-bn="তথ্য বিক্রি নিষিদ্ধ">তথ্য বিক্রি নিষিদ্ধ</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-location-dot text-primary"></i><span class="lang" data-en="Precise & Approximate Location (On-Demand)" data-bn="নিখুঁত ও আনুমানিক লোকেশন (শুধুমাত্র প্রয়োজনে)">নিখুঁত ও আনুমানিক লোকেশন (শুধুমাত্র প্রয়োজনে)</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-lock text-success"></i><span class="lang" data-en="Encrypted HTTPS & Auth" data-bn="HTTPS ও এনক্রিপ্টেড সুরক্ষা">HTTPS ও এনক্রিপ্টেড সুরক্ষা</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-trash-can text-warning"></i><span class="lang" data-en="Easy Account Deletion" data-bn="সহজ অ্যাকাউন্ট ডিলিট সুবিধা">সহজ অ্যাকাউন্ট ডিলিট সুবিধা</span></span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3">
        <a href="#sec-collect" class="policy-toc-link lang" data-en="1. Data Collected" data-bn="১. সংগৃহীত তথ্য">১. সংগৃহীত তথ্য</a>
        <a href="#sec-permissions" class="policy-toc-link lang" data-en="2. Permissions" data-bn="২. পারমিশন">২. পারমিশন</a>
        <a href="#sec-security" class="policy-toc-link lang" data-en="3. Security & Usage" data-bn="৩. নিরাপত্তা ও ব্যবহার">৩. নিরাপত্তা ও ব্যবহার</a>
        <a href="#sec-thirdparty" class="policy-toc-link lang" data-en="4. Third-Party Services" data-bn="৪. থার্ড-পার্টি">৪. থার্ড-পার্টি</a>
        <a href="#sec-safety-table" class="policy-toc-link lang" data-en="5. Data Safety Table" data-bn="৫. ডেটা সেফটি সারাংশ">৫. ডেটা সেফটি সারাংশ</a>
        <a href="#sec-deletion" class="policy-toc-link lang" data-en="6. Deletion & Contact" data-bn="৬. ডিলিট ও যোগাযোগ">৬. ডিলিট ও যোগাযোগ</a>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-12 col-lg-6" id="sec-collect">
            <div class="policy-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-user-shield"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="1. Information We Collect" data-bn="১. আমরা যে তথ্য সংগ্রহ করি">১. আমরা যে তথ্য সংগ্রহ করি</h5>
                </div>
                <ul class="text-sub small policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Personal Info (Name, Email, Phone, User IDs, Address):" data-bn="ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, ইউজার আইডি, ঠিকানা):">ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, ইউজার আইডি, ঠিকানা):</strong>
                        <span class="lang" data-en="Name, email address, phone number, Firebase UID, and district/area address when you register manually, sign in with Google, join Family Circle, or submit community listings." data-bn="ম্যানুয়াল নিবন্ধন বা Google লগইনের সময় নাম, ইমেইল, মোবাইল নম্বর, Firebase UID এবং রক্তদাতা বা কমিউনিটি পোস্টের জন্য জেলা/এলাকার ঠিকানা।">ম্যানুয়াল নিবন্ধন বা Google লগইনের সময় নাম, ইমেইল, মোবাইল নম্বর, Firebase UID এবং রক্তদাতা বা কমিউনিটি পোস্টের জন্য জেলা/এলাকার ঠিকানা।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Health Info (Voluntary Blood Group):" data-bn="স্বাস্থ্য তথ্য (স্বেচ্ছাসেবী রক্তের গ্রুপ):">স্বাস্থ্য তথ্য (স্বেচ্ছাসেবী রক্তের গ্রুপ):</strong>
                        <span class="lang" data-en="Voluntary blood group (A+, B+, O+, AB+, etc.) and donor availability status for peer-to-peer blood donation matching only. Proyojon does not provide medical diagnosis or clinical treatment." data-bn="রক্তদান সমন্বয়ের জন্য স্বেচ্ছায় প্রদত্ত রক্তের গ্রুপ (A+, B+, O+, AB+ ইত্যাদি) ও প্রাপ্যতা তথ্য। প্রয়োজন কোনো মেডিকেল রোগ নির্ণয় বা চিকিৎসা সেবা প্রদান করে না।">রক্তদান সমন্বয়ের জন্য স্বেচ্ছায় প্রদত্ত রক্তের গ্রুপ (A+, B+, O+, AB+ ইত্যাদি) ও প্রাপ্যতা তথ্য। প্রয়োজন কোনো মেডিকেল রোগ নির্ণয় বা চিকিৎসা সেবা প্রদান করে না।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="App Activity (User-Generated Content):" data-bn="অ্যাপ অ্যাক্টিভিটি (ইউজার-জেনারেটেড কনটেন্ট):">অ্যাপ অ্যাক্টিভিটি (ইউজার-জেনারেটেড কনটেন্ট):</strong>
                        <span class="lang" data-en="Voluntary blood requests, donor profiles, traffic updates, missing alerts, and directory submissions." data-bn="স্বেচ্ছায় প্রদত্ত রক্তের আবেদন, রক্তদাতা প্রোফাইল, ট্রাফিক আপডেট, নিখোঁজ সংবাদ এবং জরুরি সেবা সংযোজন।">স্বেচ্ছায় প্রদত্ত রক্তের আবেদন, রক্তদাতা প্রোফাইল, ট্রাফিক আপডেট, নিখোঁজ সংবাদ এবং জরুরি সেবা সংযোজন।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Device or Other IDs (FCM Token):" data-bn="ডিভাইস ও নোটিফিকেশন টোকেন (FCM):">ডিভাইস ও নোটিফিকেশন টোকেন (FCM):</strong>
                        <span class="lang" data-en="Firebase Cloud Messaging (FCM) token to deliver real-time SOS, blood request, and emergency alerts." data-bn="জরুরি SOS, রক্তের আবেদন ও সতর্কবার্তা পাঠানোর জন্য Firebase Cloud Messaging (FCM) টোকেন।">জরুরি SOS, রক্তের আবেদন ও সতর্কবার্তা পাঠানোর জন্য Firebase Cloud Messaging (FCM) টোকেন।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-permissions">
            <div class="policy-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-danger-subtle text-danger"><i class="fa-solid fa-location-crosshairs"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="2. Location & Device Permissions" data-bn="২. লোকেশন ও ডিভাইস পারমিশন">২. লোকেশন ও ডিভাইস পারমিশন</h5>
                </div>
                <ul class="text-sub small policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Precise & Approximate Location:" data-bn="নিখুঁত ও আনুমানিক লোকেশন (Precise & Approximate Location):">নিখুঁত ও আনুমানিক লোকেশন (Precise & Approximate Location):</strong>
                        <span class="lang" data-en="Accessed only while using the app when you search for nearby emergency services, open the Live Map and route directions, or trigger Family SOS to show nearby hospitals, ambulances, police stations, or share your emergency location with your Family Circle. You can disable or change this anytime in your device settings." data-bn="আপনি নিকটস্থ জরুরি সেবা খুঁজলে, লাইভ ম্যাপ ও রুট দিকনির্দেশনা দেখলে বা Family SOS ট্রিগার করলেই কেবল নিকটস্থ হাসপাতাল, অ্যাম্বুলেন্স, থানা দেখতে ও আপনার Family Circle-এর সাথে জরুরি অবস্থান শেয়ার করতে ব্যবহৃত হয়। ডিভাইস সেটিংস থেকে যেকোনো সময় এটি বন্ধ বা পরিবর্তন করা যায়।">আপনি নিকটস্থ জরুরি সেবা খুঁজলে, লাইভ ম্যাপ ও রুট দিকনির্দেশনা দেখলে বা Family SOS ট্রিগার করলেই কেবল নিকটস্থ হাসপাতাল, অ্যাম্বুলেন্স, থানা দেখতে ও আপনার Family Circle-এর সাথে জরুরি অবস্থান শেয়ার করতে ব্যবহৃত হয়। ডিভাইস সেটিংস থেকে যেকোনো সময় এটি বন্ধ বা পরিবর্তন করা যায়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Media / File Upload:" data-bn="ছবি ও ফাইল আপলোড:">ছবি ও ফাইল আপলোড:</strong>
                        <span class="lang" data-en="Used solely when you choose an image to attach to a Missing Alert or update your profile." data-bn="নিখোঁজ সংবাদের ছবি বা প্রোফাইল ছবি আপলোডের সময় আপনার সম্মতিতে ব্যবহৃত হয়।">নিখোঁজ সংবাদের ছবি বা প্রোফাইল ছবি আপলোডের সময় আপনার সম্মতিতে ব্যবহৃত হয়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="No Background Tracking:" data-bn="ব্যাকগ্রাউন্ড ট্র্যাকিং নয়:">ব্যাকগ্রাউন্ড ট্র্যাকিং নয়:</strong>
                        <span class="lang" data-en="We never track or sell your continuous background location for advertising or profiling." data-bn="বিজ্ঞাপনের উদ্দেশ্যে আপনার ব্যাকগ্রাউন্ড লোকেশন কখনোই ট্র্যাক বা বিক্রি করা হয় না।">বিজ্ঞাপনের উদ্দেশ্যে আপনার ব্যাকগ্রাউন্ড লোকেশন কখনোই ট্র্যাক বা বিক্রি করা হয় না।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-security">
            <div class="policy-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-info-subtle text-info"><i class="fa-solid fa-shield-check"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="3. Data Usage & Security" data-bn="৩. তথ্যের ব্যবহার ও নিরাপত্তা">৩. তথ্যের ব্যবহার ও নিরাপত্তা</h5>
                </div>
                <ul class="text-sub small policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Core Emergency Functionality:" data-bn="মূল জরুরি সেবা:">মূল জরুরি সেবা:</strong>
                        <span class="lang" data-en="Your data is used strictly to connect citizens with nearby emergency services, coordinate voluntary blood donations, and alert Family Circle members." data-bn="নিকটস্থ জরুরি সেবা খুঁজে পাওয়া, স্বেচ্ছাসেবী রক্তদান সমন্বয় এবং Family Circle সদস্যদের সতর্ক করার কাজেই আপনার তথ্য ব্যবহৃত হয়।">নিকটস্থ জরুরি সেবা খুঁজে পাওয়া, স্বেচ্ছাসেবী রক্তদান সমন্বয় এবং Family Circle সদস্যদের সতর্ক করার কাজেই আপনার তথ্য ব্যবহৃত হয়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Encryption & Access Control:" data-bn="এনক্রিপশন ও অ্যাক্সেস সুরক্ষা:">এনক্রিপশন ও অ্যাক্সেস সুরক্ষা:</strong>
                        <span class="lang" data-en="All traffic between your device and our servers is encrypted over HTTPS/TLS. Passwords are stored using strong one-way hashing (bcrypt)." data-bn="সার্ভার ও অ্যাপের মধ্যকার সকল যোগাযোগ HTTPS/TLS দিয়ে এনক্রিপ্টেড এবং পাসওয়ার্ড নিরাপদ bcrypt হ্যাশিংয়ে সংরক্ষিত থাকে।">সার্ভার ও অ্যাপের মধ্যকার সকল যোগাযোগ HTTPS/TLS দিয়ে এনক্রিপ্টেড এবং পাসওয়ার্ড নিরাপদ bcrypt হ্যাশিংয়ে সংরক্ষিত থাকে।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-thirdparty">
            <div class="policy-section-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-success-subtle text-success"><i class="fa-solid fa-lock"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="4. Third-Party Services & Children" data-bn="৪. থার্ড-পার্টি সেবা ও শিশু নিরাপত্তা">৪. থার্ড-পার্টি সেবা ও শিশু নিরাপত্তা</h5>
                </div>
                <ul class="text-sub small policy-list ps-3 mb-0">
                    <li><strong class="text-main">Google Firebase:</strong> <span class="lang" data-en="Used strictly for secure Google Sign-In authentication and Push Notifications (FCM)." data-bn="নিরাপদ Google Sign-In লগইন ও পুশ নোটিফিকেশন (FCM) পাঠানোর জন্য ব্যবহৃত হয়।">নিরাপদ Google Sign-In লগইন ও পুশ নোটিফিকেশন (FCM) পাঠানোর জন্য ব্যবহৃত হয়।</span></li>
                    <li><strong class="text-main">OpenStreetMap / Leaflet:</strong> <span class="lang" data-en="Used to display interactive emergency service locations on the Live Map." data-bn="লাইভ ম্যাপে জরুরি সেবার অবস্থান দেখানোর জন্য ব্যবহৃত হয়।">লাইভ ম্যাপে জরুরি সেবার অবস্থান দেখানোর জন্য ব্যবহৃত হয়।</span></li>
                    <li>
                        <strong class="text-main lang" data-en="Children's Privacy:" data-bn="শিশুদের গোপনীয়তা:">শিশুদের গোপনীয়তা:</strong>
                        <span class="lang" data-en="Account registration is intended for users aged 13 and above. We do not knowingly collect personal data from children under 13." data-bn="অ্যাকাউন্ট নিবন্ধন ১৩ বছর ও তার বেশি বয়সীদের জন্য প্রযোজ্য। ১৩ বছরের কম বয়সী শিশুদের তথ্য জেনেশুনে সংগ্রহ করা হয় না।">অ্যাকাউন্ট নিবন্ধন ১৩ বছর ও তার বেশি বয়সীদের জন্য প্রযোজ্য। ১৩ বছরের কম বয়সী শিশুদের তথ্য জেনেশুনে সংগ্রহ করা হয় না।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12" id="sec-safety-table">
            <div class="policy-section-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-table-list"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="5. Google Play Data Safety Summary" data-bn="৫. Google Play ডেটা সেফটি সারাংশ">৫. Google Play ডেটা সেফটি সারাংশ</h5>
                </div>
                <div class="table-responsive">
                    <table class="table policy-table mb-0">
                        <thead>
                            <tr>
                                <th class="lang" data-en="Data Type" data-bn="তথ্যের ধরন">তথ্যের ধরন</th>
                                <th class="lang" data-en="Purpose" data-bn="ব্যবহারের উদ্দেশ্য">ব্যবহারের উদ্দেশ্য</th>
                                <th class="lang" data-en="Sold / Shared for Ads?" data-bn="বিজ্ঞাপনের জন্য বিক্রি/শেয়ার?">বিজ্ঞাপনের জন্য বিক্রি/শেয়ার?</th>
                                <th class="lang" data-en="Optional / User Control" data-bn="ইউজার কন্ট্রোল">ইউজার কন্ট্রোল</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Personal Info (Name, Email, Phone, User IDs, Address)" data-bn="ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, ইউজার আইডি, ঠিকানা)">ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, ইউজার আইডি, ঠিকানা)</td>
                                <td class="lang" data-en="Account login (Firebase UID), donor/post district & area, Family Circle" data-bn="অ্যাকাউন্ট লগইন (Firebase UID), ডোনার/পোস্ট এলাকা ও Family Circle">অ্যাকাউন্ট লগইন (Firebase UID), ডোনার/পোস্ট এলাকা ও Family Circle</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Deletable anytime" data-bn="যেকোনো সময় মুছে ফেলা যায়">যেকোনো সময় মুছে ফেলা যায়</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Health Info (Blood Group)" data-bn="স্বাস্থ্য তথ্য (রক্তের গ্রুপ)">স্বাস্থ্য তথ্য (রক্তের গ্রুপ)</td>
                                <td class="lang" data-en="Voluntary blood group & donor status for donation matching (no medical diagnosis)" data-bn="রক্তদান সমন্বয়ের জন্য রক্তের গ্রুপ ও প্রাপ্যতা (কোনো চিকিৎসা সেবা নয়)">রক্তদান সমন্বয়ের জন্য রক্তের গ্রুপ ও প্রাপ্যতা (কোনো চিকিৎসা সেবা নয়)</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Optional & deletable" data-bn="ঐচ্ছিক ও মুছে ফেলা যায়">ঐচ্ছিক ও মুছে ফেলা যায়</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Precise & Approximate Location" data-bn="নিখুঁত ও আনুমানিক লোকেশন (Precise & Approximate)">নিখুঁত ও আনুমানিক লোকেশন (Precise & Approximate)</td>
                                <td class="lang" data-en="Nearby emergency services, route directions & Family SOS (while using the app only, no background tracking)" data-bn="নিকটস্থ জরুরি সেবা, রুট দিকনির্দেশনা ও Family SOS (শুধুমাত্র অ্যাপ ব্যবহারকালে, ব্যাকগ্রাউন্ড ট্র্যাকিং নয়)">নিকটস্থ জরুরি সেবা, রুট দিকনির্দেশনা ও Family SOS (শুধুমাত্র অ্যাপ ব্যবহারকালে, ব্যাকগ্রাউন্ড ট্র্যাকিং নয়)</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Optional; prompt on action" data-bn="ঐচ্ছিক; শুধু প্রয়োজনে অনুমোদন">ঐচ্ছিক; শুধু প্রয়োজনে অনুমোদন</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Photos" data-bn="ছবি">ছবি</td>
                                <td class="lang" data-en="Missing alert identification images & profile avatar" data-bn="নিখোঁজ শনাক্তকরণ ছবি ও প্রোফাইল অ্যাভাটার">নিখোঁজ শনাক্তকরণ ছবি ও প্রোফাইল অ্যাভাটার</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Voluntary upload only" data-bn="সম্পূর্ণ ঐচ্ছিক আপলোড">সম্পূর্ণ ঐচ্ছিক আপলোড</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="App Activity (User-Generated Content)" data-bn="অ্যাপ অ্যাক্টিভিটি (ইউজার-জেনারেটেড কনটেন্ট)">অ্যাপ অ্যাক্টিভিটি (ইউজার-জেনারেটেড কনটেন্ট)</td>
                                <td class="lang" data-en="Voluntary blood requests, donor profiles, traffic/missing alerts & directory posts" data-bn="রক্তের আবেদন, ডোনার প্রোফাইল, ট্রাফিক/নিখোঁজ সংবাদ ও ডিরেক্টরি পোস্ট">রক্তের আবেদন, ডোনার প্রোফাইল, ট্রাফিক/নিখোঁজ সংবাদ ও ডিরেক্টরি পোস্ট</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Voluntary & removable" data-bn="ঐচ্ছিক ও অপসারণযোগ্য">ঐচ্ছিক ও অপসারণযোগ্য</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Device or Other IDs (FCM Token)" data-bn="ডিভাইস ও অন্যান্য আইডি (FCM টোকেন)">ডিভাইস ও অন্যান্য আইডি (FCM টোকেন)</td>
                                <td class="lang" data-en="Push notifications for SOS, blood requests & emergency alerts" data-bn="SOS, রক্তের আবেদন ও জরুরি পুশ নোটিফিকেশন">SOS, রক্তের আবেদন ও জরুরি পুশ নোটিফিকেশন</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Opt-out in device settings" data-bn="ডিভাইস সেটিংস থেকে বন্ধ করা যায়">ডিভাইস সেটিংস থেকে বন্ধ করা যায়</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12" id="sec-deletion">
            <div class="policy-section-card p-4">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-lg-8">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="policy-icon-badge bg-warning-subtle text-warning"><i class="fa-solid fa-circle-info"></i></span>
                            <h5 class="fw-bold text-main mb-0 lang" data-en="6. Public Directory Notice & Account Deletion" data-bn="৬. ডিরেক্টরি ডিসক্লেইমার ও অ্যাকাউন্ট ডিলিট">৬. ডিরেক্টরি ডিসক্লেইমার ও অ্যাকাউন্ট ডিলিট</h5>
                        </div>
                        <p class="text-sub small mb-2" style="line-height: 1.7;">
                            <strong class="text-main lang" data-en="Non-Government Disclaimer:" data-bn="বেসরকারি নাগরিক প্ল্যাটফর্ম:">বেসরকারি নাগরিক প্ল্যাটফর্ম:</strong>
                            <span class="lang" data-en="Proyojon is an independent citizen emergency directory and voluntary blood network. All national helplines (999, 333, 109, 16263) are public domain numbers; this platform is not affiliated with any government or law enforcement agency." data-bn="প্রয়োজন একটি স্বাধীন নাগরিক জরুরি সেবা ডিরেক্টরি ও স্বেচ্ছাসেবী ব্লাড নেটওয়ার্ক। ৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ সহ সকল হটলাইন নম্বর পাবলিক ডোমেইনের অন্তর্ভুক্ত; এটি কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">প্রয়োজন একটি স্বাধীন নাগরিক জরুরি সেবা ডিরেক্টরি ও স্বেচ্ছাসেবী ব্লাড নেটওয়ার্ক। ৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ সহ সকল হটলাইন নম্বর পাবলিক ডোমেইনের অন্তর্ভুক্ত; এটি কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
                        </p>
                        <p class="text-sub small mb-0" style="line-height: 1.7;">
                            <strong class="text-main lang" data-en="Account Deletion (In-App & Web):" data-bn="অ্যাকাউন্ট ডিলিট (অ্যাপ ও ওয়েব):">অ্যাকাউন্ট ডিলিট (অ্যাপ ও ওয়েব):</strong>
                            <span class="lang" data-en="You can permanently delete your account, blood donor profile, Family Circle links, SOS alerts, and FCM token anytime from your Profile / App Settings. If you uninstalled the app, submit a deletion request via our Account Deletion page or email tanvirhosseain50@gmail.com." data-bn="আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে আপনার অ্যাকাউন্ট, রক্তদাতা প্রোফাইল, Family Circle সংযোগ, SOS অ্যালার্ট ও FCM টোকেন স্থায়ীভাবে মুছে ফেলতে পারবেন। অ্যাপ আনইনস্টল করলে আমাদের অ্যাকাউন্ট ডিলিট পেজ অথবা tanvirhosseain50@gmail.com ইমেইলের মাধ্যমে অনুরোধ পাঠাতে পারবেন।">আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে আপনার অ্যাকাউন্ট, রক্তদাতা প্রোফাইল, Family Circle সংযোগ, SOS অ্যালার্ট ও FCM টোকেন স্থায়ীভাবে মুছে ফেলতে পারবেন। অ্যাপ আনইনস্টল করলে আমাদের অ্যাকাউন্ট ডিলিট পেজ অথবা tanvirhosseain50@gmail.com ইমেইলের মাধ্যমে অনুরোধ পাঠাতে পারবেন।</span>
                        </p>
                    </div>
                    <div class="col-12 col-lg-4 d-flex flex-column gap-2 align-items-lg-end">
                        <a href="{{ route('delete.account') }}" class="btn btn-danger rounded-pill px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-user-xmark"></i>
                            <span class="lang" data-en="Account Deletion Page" data-bn="অ্যাকাউন্ট ডিলিট পেজ">অ্যাকাউন্ট ডিলিট পেজ</span>
                        </a>
                        <span class="small text-sub">Support: <a href="mailto:tanvirhosseain50@gmail.com" class="text-decoration-none text-sub">tanvirhosseain50@gmail.com</a> • SolveIT BD</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
