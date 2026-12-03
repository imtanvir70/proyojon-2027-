@extends('frontend.master')
@section('title', 'Privacy Policy (গোপনীয়তা নীতি) | Proyojon')
@section('meta_description', 'Privacy Policy & Google Play Data Safety for Proyojon (প্রয়োজন: রক্ত ও জরুরি সেবা) by Solve IT BD: foreground location transparency, voluntary blood donor directory, third-party services, and 30-day account & data deletion.')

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
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.8125rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    [data-theme="dark"] .policy-trust-pill {
        background: rgba(21, 25, 34, 0.88);
        border-color: rgba(255, 255, 255, 0.09);
        color: #f1f5f9;
    }
    .policy-toc-link {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.8125rem;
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
    .policy-body-text,
    .policy-list li {
        font-size: 0.9375rem;
        line-height: 1.72;
    }
    .policy-list li {
        margin-bottom: 11px;
    }
    .policy-list li:last-child {
        margin-bottom: 0;
    }
    .policy-callout {
        background: rgba(239, 68, 68, 0.05);
        border: 1px solid rgba(239, 68, 68, 0.16);
        border-radius: 14px;
        padding: 14px 16px;
        font-size: 0.9rem;
        line-height: 1.68;
    }
    [data-theme="dark"] .policy-callout {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(248, 113, 113, 0.22);
    }
    .policy-table {
        min-width: 680px;
    }
    .policy-table th {
        font-size: 0.8125rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #475569;
        background: #f8fafc;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        padding: 12px 14px;
        white-space: nowrap;
    }
    .policy-table td {
        font-size: 0.875rem;
        line-height: 1.55;
        vertical-align: middle;
        border-color: rgba(15, 23, 42, 0.06);
        padding: 12px 14px;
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
    <div class="policy-hero-card p-3 p-sm-4 p-lg-5 mb-3">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold small mb-3">
            <i class="fa-solid fa-shield-halved"></i>
            <span class="lang" data-en="Google Play Data Safety & Transparency" data-bn="Google Play ডেটা নিরাপত্তা ও স্বচ্ছতা">Google Play ডেটা নিরাপত্তা ও স্বচ্ছতা</span>
        </div>
        <h1 class="fw-bold text-main mb-2" style="font-size: clamp(1.45rem, 2.6vw, 2.15rem);">
            <span class="lang" data-en="Privacy Policy — Proyojon (প্রয়োজন: রক্ত ও জরুরি সেবা)" data-bn="গোপনীয়তা নীতি — প্রয়োজন: রক্ত ও জরুরি সেবা (Proyojon)">গোপনীয়তা নীতি — প্রয়োজন: রক্ত ও জরুরি সেবা (Proyojon)</span>
        </h1>
        <p class="text-sub policy-body-text mb-3" style="max-width: 880px;">
            <span class="lang"
                  data-en="Last Updated: December 3, 2026 • Effective for Proyojon Web (https://proyojon.solveitbd.com) and the Proyojon Android App, operated by Solve IT BD."
                  data-bn="সর্বশেষ হালনাগাদ: ৩ ডিসেম্বর ২০২৬ • Proyojon ওয়েব (https://proyojon.solveitbd.com) এবং Proyojon Android অ্যাপের জন্য প্রযোজ্য (পরিচালনায়: Solve IT BD)।">
                সর্বশেষ হালনাগাদ: ৩ ডিসেম্বর ২০২৬ • Proyojon ওয়েব (https://proyojon.solveitbd.com) এবং Proyojon Android অ্যাপের জন্য প্রযোজ্য (পরিচালনায়: Solve IT BD)।
            </span>
        </p>

        <div class="policy-callout text-sub mb-3">
            <strong class="text-main lang" data-en="Independent Citizen Directory & Non-Medical Disclaimer:" data-bn="স্বাধীন নাগরিক ডিরেক্টরি ও নন-মেডিকেল ডিসক্লেইমার:">স্বাধীন নাগরিক ডিরেক্টরি ও নন-মেডিকেল ডিসক্লেইমার:</strong>
            <span class="lang"
                  data-en="Proyojon is an independent citizen emergency directory and voluntary peer-to-peer blood donor listing platform. It does NOT provide medical diagnosis, clinical treatment, health tracking, or professional healthcare services, and is not affiliated with any government or law-enforcement agency (public helplines such as 999, 333, 109, and 16263 are public-domain numbers)."
                  data-bn="Proyojon একটি স্বাধীন নাগরিক জরুরি সেবা ডিরেক্টরি এবং স্বেচ্ছাসেবী পিয়ার-টু-পিয়ার রক্তদাতা তালিকাভুক্তি প্ল্যাটফর্ম। এটি কোনো মেডিকেল রোগ নির্ণয়, ক্লিনিক্যাল চিকিৎসা, হেলথ ট্র্যাকিং বা পেশাদার স্বাস্থ্যসেবা প্রদান করে না এবং কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থার সাথে যুক্ত নয় (৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ ইত্যাদি পাবলিক ডোমেইন নম্বর)।">
                Proyojon একটি স্বাধীন নাগরিক জরুরি সেবা ডিরেক্টরি এবং স্বেচ্ছাসেবী পিয়ার-টু-পিয়ার রক্তদাতা তালিকাভুক্তি প্ল্যাটফর্ম। এটি কোনো মেডিকেল রোগ নির্ণয়, ক্লিনিক্যাল চিকিৎসা, হেলথ ট্র্যাকিং বা পেশাদার স্বাস্থ্যসেবা প্রদান করে না এবং কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থার সাথে যুক্ত নয় (৯৯৯, ৩৩৩, ১০৯ ও ১৬২৬৩ ইত্যাদি পাবলিক ডোমেইন নম্বর)।
            </span>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <span class="policy-trust-pill"><i class="fa-solid fa-ban text-danger"></i><span class="lang" data-en="Zero Data Selling or Ad Profiling" data-bn="তথ্য বিক্রি ও বিজ্ঞাপন প্রোফাইলিং নিষিদ্ধ">তথ্য বিক্রি ও বিজ্ঞাপন প্রোফাইলিং নিষিদ্ধ</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-location-dot text-primary"></i><span class="lang" data-en="Foreground Location Only (No Background)" data-bn="শুধু ফোরগ্রাউন্ড লোকেশন (ব্যাকগ্রাউন্ড নয়)">শুধু ফোরগ্রাউন্ড লোকেশন (ব্যাকগ্রাউন্ড নয়)</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-lock text-success"></i><span class="lang" data-en="HTTPS/TLS Encryption" data-bn="HTTPS/TLS এনক্রিপ্টেড সুরক্ষা">HTTPS/TLS এনক্রিপ্টেড সুরক্ষা</span></span>
            <span class="policy-trust-pill"><i class="fa-solid fa-trash-can text-warning"></i><span class="lang" data-en="30-Day Permanent Deletion" data-bn="৩০ দিনের মধ্যে স্থায়ী ডেটা ডিলিট">৩০ দিনের মধ্যে স্থায়ী ডেটা ডিলিট</span></span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3">
        <a href="#sec-collect" class="policy-toc-link lang" data-en="1. Stored vs. Ephemeral Data" data-bn="১. সংরক্ষিত বনাম তাৎক্ষণিক তথ্য">১. সংরক্ষিত বনাম তাৎক্ষণিক তথ্য</a>
        <a href="#sec-permissions" class="policy-toc-link lang" data-en="2. Location & Permissions" data-bn="২. লোকেশন ও পারমিশন">২. লোকেশন ও পারমিশন</a>
        <a href="#sec-security" class="policy-toc-link lang" data-en="3. Security & Age Policy" data-bn="৩. নিরাপত্তা ও বয়সসীমা">৩. নিরাপত্তা ও বয়সসীমা</a>
        <a href="#sec-thirdparty" class="policy-toc-link lang" data-en="4. Third-Party Services" data-bn="৪. থার্ড-পার্টি সেবা">৪. থার্ড-পার্টি সেবা</a>
        <a href="#sec-safety-table" class="policy-toc-link lang" data-en="5. Data Safety Table" data-bn="৫. ডেটা সেফটি সারাংশ">৫. ডেটা সেফটি সারাংশ</a>
        <a href="#account-deletion" class="policy-toc-link lang" data-en="6. Deletion & Retention" data-bn="৬. ডিলিট ও সংরক্ষণকাল">৬. ডিলিট ও সংরক্ষণকাল</a>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-12 col-lg-6" id="sec-collect">
            <div class="policy-section-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-user-shield"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="1. Stored Data vs. Ephemeral Processing" data-bn="১. সংরক্ষিত তথ্য বনাম তাৎক্ষণিক প্রক্রিয়াকরণ">১. সংরক্ষিত তথ্য বনাম তাৎক্ষণিক প্রক্রিয়াকরণ</h5>
                </div>
                <ul class="text-sub policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Stored Account & Profile Data:" data-bn="সংরক্ষিত অ্যাকাউন্ট ও প্রোফাইল তথ্য:">সংরক্ষিত অ্যাকাউন্ট ও প্রোফাইল তথ্য:</strong>
                        <span class="lang" data-en="Name, Email Address, Phone Number, Firebase UID, and District/Area when you register manually, sign in with Google, or join a Family Circle." data-bn="ম্যানুয়াল নিবন্ধন, Google সাইন-ইন বা Family Circle ব্যবহারের সময় আপনার নাম, ইমেইল, ফোন নম্বর, Firebase UID এবং জেলা/এলাকার তথ্য সার্ভারে সংরক্ষিত হয়।">ম্যানুয়াল নিবন্ধন, Google সাইন-ইন বা Family Circle ব্যবহারের সময় আপনার নাম, ইমেইল, ফোন নম্বর, Firebase UID এবং জেলা/এলাকার তথ্য সার্ভারে সংরক্ষিত হয়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Stored Voluntary Blood Donor & Community Posts:" data-bn="সংরক্ষিত স্বেচ্ছাসেবী রক্তদাতা ও কমিউনিটি পোস্ট:">সংরক্ষিত স্বেচ্ছাসেবী রক্তদাতা ও কমিউনিটি পোস্ট:</strong>
                        <span class="lang" data-en="Voluntary blood group (A+, B+, O+, AB+, etc.) and donor availability status, user-generated blood requests, traffic updates, missing alerts, and voluntarily uploaded photos (profile avatar or missing alert images)." data-bn="রক্তদান সমন্বয়ের জন্য স্বেচ্ছায় প্রদত্ত রক্তের গ্রুপ ও প্রাপ্যতা তথ্য, রক্তের আবেদন, ট্রাফিক আপডেট, নিখোঁজ সংবাদ এবং স্বেচ্ছায় আপলোড করা ছবি (প্রোফাইল বা নিখোঁজ সংবাদের ছবি)।">রক্তদান সমন্বয়ের জন্য স্বেচ্ছায় প্রদত্ত রক্তের গ্রুপ ও প্রাপ্যতা তথ্য, রক্তের আবেদন, ট্রাফিক আপডেট, নিখোঁজ সংবাদ এবং স্বেচ্ছায় আপলোড করা ছবি (প্রোফাইল বা নিখোঁজ সংবাদের ছবি)।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Stored Device Notification Token (FCM):" data-bn="সংরক্ষিত ডিভাইস নোটিফিকেশন টোকেন (FCM):">সংরক্ষিত ডিভাইস নোটিফিকেশন টোকেন (FCM):</strong>
                        <span class="lang" data-en="Firebase Cloud Messaging (FCM) token stored to deliver real-time SOS alerts, urgent blood requests, and emergency notifications." data-bn="তাৎক্ষণিক SOS অ্যালার্ট, জরুরি রক্তের আবেদন ও সতর্কবার্তা পাঠানোর জন্য Firebase Cloud Messaging (FCM) টোকেন সংরক্ষণ করা হয়।">তাৎক্ষণিক SOS অ্যালার্ট, জরুরি রক্তের আবেদন ও সতর্কবার্তা পাঠানোর জন্য Firebase Cloud Messaging (FCM) টোকেন সংরক্ষণ করা হয়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="On-Demand / Ephemeral Location Processing:" data-bn="তাৎক্ষণিক / অস্থায়ী লোকেশন প্রক্রিয়াকরণ (Ephemeral):">তাৎক্ষণিক / অস্থায়ী লোকেশন প্রক্রিয়াকরণ (Ephemeral):</strong>
                        <span class="lang" data-en="When you search nearby services or open the Live Map, your coordinates are processed ephemerally in real time to calculate distances and routes and are NOT stored as location history. Only when you explicitly trigger Family SOS is your active SOS location shared with your linked Family Circle members." data-bn="নিকটস্থ সেবা খোঁজা বা লাইভ ম্যাপ খোলার সময় আপনার অবস্থান কেবল তাৎক্ষণিকভাবে দূরত্ব ও রুট দেখাতে ব্যবহৃত হয় এবং লোকেশন হিস্ট্রি হিসেবে সংরক্ষণ করা হয় না। কেবল আপনি নিজে Family SOS ট্রিগার করলেই আপনার SOS অবস্থান আপনার যুক্ত Family Circle সদস্যদের সাথে শেয়ার হয়।">নিকটস্থ সেবা খোঁজা বা লাইভ ম্যাপ খোলার সময় আপনার অবস্থান কেবল তাৎক্ষণিকভাবে দূরত্ব ও রুট দেখাতে ব্যবহৃত হয় এবং লোকেশন হিস্ট্রি হিসেবে সংরক্ষণ করা হয় না। কেবল আপনি নিজে Family SOS ট্রিগার করলেই আপনার SOS অবস্থান আপনার যুক্ত Family Circle সদস্যদের সাথে শেয়ার হয়।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-permissions">
            <div class="policy-section-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-danger-subtle text-danger"><i class="fa-solid fa-location-crosshairs"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="2. Location & Device Permissions" data-bn="২. লোকেশন ও ডিভাইস পারমিশন">২. লোকেশন ও ডিভাইস পারমিশন</h5>
                </div>
                <ul class="text-sub policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Foreground Location (ACCESS_FINE_LOCATION & ACCESS_COARSE_LOCATION):" data-bn="ফোরগ্রাউন্ড লোকেশন (ACCESS_FINE_LOCATION ও ACCESS_COARSE_LOCATION):">ফোরগ্রাউন্ড লোকেশন (ACCESS_FINE_LOCATION ও ACCESS_COARSE_LOCATION):</strong>
                        <span class="lang" data-en="Accessed strictly while the app is open in the foreground and only for user-initiated actions: finding nearby hospitals, ambulances, fire stations, police stations, and blood banks; viewing Live Map route directions; and triggering Family SOS location sharing. You can revoke or adjust this permission anytime in Android device settings." data-bn="অ্যাপটি খোলা থাকা অবস্থায় (Foreground) শুধুমাত্র ইউজারের অনুরোধে নিকটস্থ হাসপাতাল, অ্যাম্বুলেন্স, ফায়ার স্টেশন, থানা ও ব্লাড ব্যাংক খুঁজতে, লাইভ ম্যাপের রুট দেখতে এবং Family SOS শেয়ার করতে ব্যবহৃত হয়। Android ডিভাইস সেটিংস থেকে যেকোনো সময় এটি বন্ধ বা পরিবর্তন করা যায়।">অ্যাপটি খোলা থাকা অবস্থায় (Foreground) শুধুমাত্র ইউজারের অনুরোধে নিকটস্থ হাসপাতাল, অ্যাম্বুলেন্স, ফায়ার স্টেশন, থানা ও ব্লাড ব্যাংক খুঁজতে, লাইভ ম্যাপের রুট দেখতে এবং Family SOS শেয়ার করতে ব্যবহৃত হয়। Android ডিভাইস সেটিংস থেকে যেকোনো সময় এটি বন্ধ বা পরিবর্তন করা যায়।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Zero Background Location Tracking:" data-bn="ব্যাকগ্রাউন্ড লোকেশন ট্র্যাকিং সম্পূর্ণ অনুপস্থিত:">ব্যাকগ্রাউন্ড লোকেশন ট্র্যাকিং সম্পূর্ণ অনুপস্থিত:</strong>
                        <span class="lang" data-en="Proyojon does NOT request or use ACCESS_BACKGROUND_LOCATION. We never collect continuous background location, never sell location data, and never use location for advertising or user profiling." data-bn="Proyojon কখনোই ACCESS_BACKGROUND_LOCATION ব্যবহার করে না। আমরা ব্যাকগ্রাউন্ডে অবস্থান ট্র্যাক করি না, লোকেশন ডেটা বিক্রি করি না এবং বিজ্ঞাপন বা প্রোফাইলিংয়ের কাজে ব্যবহার করি না।">Proyojon কখনোই ACCESS_BACKGROUND_LOCATION ব্যবহার করে না। আমরা ব্যাকগ্রাউন্ডে অবস্থান ট্র্যাক করি না, লোকেশন ডেটা বিক্রি করি না এবং বিজ্ঞাপন বা প্রোফাইলিংয়ের কাজে ব্যবহার করি না।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Media / Photo Picker:" data-bn="ছবি ও ফাইল নির্বাচন:">ছবি ও ফাইল নির্বাচন:</strong>
                        <span class="lang" data-en="Used solely when you voluntarily choose a photo to upload for a Missing Alert or your profile avatar." data-bn="নিখোঁজ সংবাদের ছবি বা প্রোফাইল অ্যাভাটার আপলোডের সময় আপনার সম্মতিতে ব্যবহৃত হয়।">নিখোঁজ সংবাদের ছবি বা প্রোফাইল অ্যাভাটার আপলোডের সময় আপনার সম্মতিতে ব্যবহৃত হয়।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-security">
            <div class="policy-section-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-info-subtle text-info"><i class="fa-solid fa-shield-check"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="3. Security, Children & Blood Donation Age" data-bn="৩. নিরাপত্তা, শিশু গোপনীয়তা ও বয়সসীমা">৩. নিরাপত্তা, শিশু গোপনীয়তা ও বয়সসীমা</h5>
                </div>
                <ul class="text-sub policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main lang" data-en="Encryption in Transit & Access Controls:" data-bn="ট্রানজিটে এনক্রিপশন ও অ্যাক্সেস কন্ট্রোল:">ট্রানজিটে এনক্রিপশন ও অ্যাক্সেস কন্ট্রোল:</strong>
                        <span class="lang" data-en="All network communication between the app and our servers is encrypted using HTTPS/TLS. Google Sign-In is secured through Firebase Authentication, manual login passwords are protected with strong one-way bcrypt hashing, and authenticated endpoints enforce strict server-side access controls." data-bn="অ্যাপ ও সার্ভারের মধ্যকার সকল যোগাযোগ HTTPS/TLS দ্বারা এনক্রিপ্টেড। Google Sign-In নিরাপদ Firebase Authentication-এর মাধ্যমে পরিচালিত হয়, ম্যানুয়াল লগইনের পাসওয়ার্ড শক্তিশালী bcrypt হ্যাশিংয়ে সংরক্ষিত থাকে এবং প্রতিটি অথেনটিকেটেড এন্ডপয়েন্টে কঠোর অ্যাক্সেস কন্ট্রোল রয়েছে।">অ্যাপ ও সার্ভারের মধ্যকার সকল যোগাযোগ HTTPS/TLS দ্বারা এনক্রিপ্টেড। Google Sign-In নিরাপদ Firebase Authentication-এর মাধ্যমে পরিচালিত হয়, ম্যানুয়াল লগইনের পাসওয়ার্ড শক্তিশালী bcrypt হ্যাশিংয়ে সংরক্ষিত থাকে এবং প্রতিটি অথেনটিকেটেড এন্ডপয়েন্টে কঠোর অ্যাক্সেস কন্ট্রোল রয়েছে।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Children's Privacy (13+ App Use / 18+ Blood Donation):" data-bn="শিশুদের গোপনীয়তা (অ্যাপ ব্যবহার ১৩+ / রক্তদান ১৮+):">শিশুদের গোপনীয়তা (অ্যাপ ব্যবহার ১৩+ / রক্তদান ১৮+):</strong>
                        <span class="lang" data-en="Proyojon accounts are intended for users aged 13 and older; we do not knowingly collect personal data from children under 13. Voluntary blood donor registration is strictly restricted to individuals aged 18 and older." data-bn="Proyojon অ্যাকাউন্ট ১৩ বছর ও তার বেশি বয়সীদের জন্য প্রযোজ্য; ১৩ বছরের কম বয়সী শিশুদের তথ্য জেনেশুনে সংগ্রহ করা হয় না। স্বেচ্ছাসেবী রক্তদাতা নিবন্ধন শুধুমাত্র ১৮ বছর ও তার বেশি বয়সীদের জন্য নির্ধারিত।">Proyojon অ্যাকাউন্ট ১৩ বছর ও তার বেশি বয়সীদের জন্য প্রযোজ্য; ১৩ বছরের কম বয়সী শিশুদের তথ্য জেনেশুনে সংগ্রহ করা হয় না। স্বেচ্ছাসেবী রক্তদাতা নিবন্ধন শুধুমাত্র ১৮ বছর ও তার বেশি বয়সীদের জন্য নির্ধারিত।</span>
                    </li>
                    <li>
                        <strong class="text-main lang" data-en="Support & Privacy Inquiries:" data-bn="সাপোর্ট ও গোপনীয়তা সংক্রান্ত যোগাযোগ:">সাপোর্ট ও গোপনীয়তা সংক্রান্ত যোগাযোগ:</strong>
                        <span class="lang" data-en="For any privacy question, data correction, or abuse report, contact Solve IT BD at tanvirhossain50@gmail.com." data-bn="যেকোনো গোপনীয়তা প্রশ্ন, তথ্য সংশোধন বা অভিযোগের জন্য Solve IT BD-এর সাথে tanvirhossain50@gmail.com ঠিকানায় যোগাযোগ করুন।">যেকোনো গোপনীয়তা প্রশ্ন, তথ্য সংশোধন বা অভিযোগের জন্য Solve IT BD-এর সাথে tanvirhossain50@gmail.com ঠিকানায় যোগাযোগ করুন।</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6" id="sec-thirdparty">
            <div class="policy-section-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-success-subtle text-success"><i class="fa-solid fa-cubes"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="4. Third-Party Services Disclosure" data-bn="৪. থার্ড-পার্টি সেবার বিবরণ">৪. থার্ড-পার্টি সেবার বিবরণ</h5>
                </div>
                <ul class="text-sub policy-list ps-3 mb-0">
                    <li>
                        <strong class="text-main">Google Firebase (Authentication &amp; FCM):</strong>
                        <span class="lang" data-en="Used strictly for secure Google Sign-In authentication and Push Notifications (FCM)." data-bn="নিরাপদ Google Sign-In অথেনটিকেশন এবং পুশ নোটিফিকেশন (FCM) পাঠানোর জন্য ব্যবহৃত হয়।">নিরাপদ Google Sign-In অথেনটিকেশন এবং পুশ নোটিফিকেশন (FCM) পাঠানোর জন্য ব্যবহৃত হয়।</span>
                        <a href="https://firebase.google.com/support/privacy" target="_blank" rel="noopener noreferrer" class="text-danger text-decoration-none fw-semibold">Firebase Privacy Policy</a>
                    </li>
                    <li>
                        <strong class="text-main">Google Play Services (Credentials &amp; Location):</strong>
                        <span class="lang" data-en="Used for Android Google Sign-In credentials and foreground device location resolution." data-bn="Android ডিভাইসে Google Sign-In ক্রেডেনশিয়াল ও ফোরগ্রাউন্ড লোকেশন নির্ণয়ের জন্য ব্যবহৃত হয়।">Android ডিভাইসে Google Sign-In ক্রেডেনশিয়াল ও ফোরগ্রাউন্ড লোকেশন নির্ণয়ের জন্য ব্যবহৃত হয়।</span>
                        <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" class="text-danger text-decoration-none fw-semibold">Google Privacy Policy</a>
                    </li>
                    <li>
                        <strong class="text-main">OpenStreetMap / Leaflet Map Tiles:</strong>
                        <span class="lang" data-en="Used to render interactive emergency service locations and route directions on the Live Map." data-bn="লাইভ ম্যাপে জরুরি সেবার অবস্থান ও রুট দিকনির্দেশনা প্রদর্শনের জন্য ব্যবহৃত হয়।">লাইভ ম্যাপে জরুরি সেবার অবস্থান ও রুট দিকনির্দেশনা প্রদর্শনের জন্য ব্যবহৃত হয়।</span>
                        <a href="https://wiki.osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener noreferrer" class="text-danger text-decoration-none fw-semibold">OSM Privacy Policy</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12" id="sec-safety-table">
            <div class="policy-section-card p-3 p-sm-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="policy-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-table-list"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="5. Google Play Data Safety Summary" data-bn="৫. Google Play ডেটা সেফটি সারাংশ">৫. Google Play ডেটা সেফটি সারাংশ</h5>
                </div>
                <div class="table-responsive">
                    <table class="table policy-table mb-0">
                        <thead>
                            <tr>
                                <th class="lang" data-en="Data Category & Type" data-bn="তথ্যের শ্রেণি ও ধরন">তথ্যের শ্রেণি ও ধরন</th>
                                <th class="lang" data-en="Processing & Storage" data-bn="সংরক্ষণ পদ্ধতি">সংরক্ষণ পদ্ধতি</th>
                                <th class="lang" data-en="Purpose" data-bn="ব্যবহারের উদ্দেশ্য">ব্যবহারের উদ্দেশ্য</th>
                                <th class="lang" data-en="Sold / Ads?" data-bn="বিক্রি / বিজ্ঞাপন?">বিক্রি / বিজ্ঞাপন?</th>
                                <th class="lang" data-en="User Control" data-bn="ইউজার কন্ট্রোল">ইউজার কন্ট্রোল</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Personal Info (Name, Email, Phone, Firebase UID, District/Area)" data-bn="ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, Firebase UID, জেলা/এলাকা)">ব্যক্তিগত তথ্য (নাম, ইমেইল, ফোন, Firebase UID, জেলা/এলাকা)</td>
                                <td class="lang" data-en="Stored (Account)" data-bn="সংরক্ষিত (অ্যাকাউন্ট)">সংরক্ষিত (অ্যাকাউন্ট)</td>
                                <td class="lang" data-en="Account authentication, donor/post area display, Family Circle" data-bn="অ্যাকাউন্ট লগইন, ডোনার/পোস্ট এলাকা ও Family Circle">অ্যাকাউন্ট লগইন, ডোনার/পোস্ট এলাকা ও Family Circle</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Editable & deletable anytime" data-bn="যেকোনো সময় সংশোধন ও ডিলিটযোগ্য">যেকোনো সময় সংশোধন ও ডিলিটযোগ্য</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Health Info (Voluntary Blood Group & Availability)" data-bn="স্বাস্থ্য তথ্য (স্বেচ্ছাসেবী রক্তের গ্রুপ ও প্রাপ্যতা)">স্বাস্থ্য তথ্য (স্বেচ্ছাসেবী রক্তের গ্রুপ ও প্রাপ্যতা)</td>
                                <td class="lang" data-en="Stored (Optional)" data-bn="সংরক্ষিত (ঐচ্ছিক)">সংরক্ষিত (ঐচ্ছিক)</td>
                                <td class="lang" data-en="Peer-to-peer voluntary blood donor matching only (non-medical)" data-bn="স্বেচ্ছাসেবী রক্তদাতা সমন্বয় (চিকিৎসা সেবা নয়)">স্বেচ্ছাসেবী রক্তদাতা সমন্বয় (চিকিৎসা সেবা নয়)</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Optional; donor profile deletable" data-bn="ঐচ্ছিক; ডোনার প্রোফাইল ডিলিটযোগ্য">ঐচ্ছিক; ডোনার প্রোফাইল ডিলিটযোগ্য</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Location (Precise & Approximate — Foreground Only)" data-bn="লোকেশন (নিখুঁত ও আনুমানিক — শুধু ফোরগ্রাউন্ড)">লোকেশন (নিখুঁত ও আনুমানিক — শুধু ফোরগ্রাউন্ড)</td>
                                <td class="lang" data-en="Ephemeral (On-Demand); SOS shared only on trigger" data-bn="তাৎক্ষণিক (Ephemeral); SOS শুধু ট্রিগারে শেয়ার">তাৎক্ষণিক (Ephemeral); SOS শুধু ট্রিগারে শেয়ার</td>
                                <td class="lang" data-en="Nearby services, Live Map routes, user-triggered Family SOS" data-bn="নিকটস্থ সেবা, লাইভ ম্যাপ রুট ও Family SOS">নিকটস্থ সেবা, লাইভ ম্যাপ রুট ও Family SOS</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Optional; disable anytime in OS settings" data-bn="ঐচ্ছিক; ডিভাইস সেটিংস থেকে বন্ধযোগ্য">ঐচ্ছিক; ডিভাইস সেটিংস থেকে বন্ধযোগ্য</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Photos (Missing Alerts & Profile Avatar)" data-bn="ছবি (নিখোঁজ সংবাদ ও প্রোফাইল অ্যাভাটার)">ছবি (নিখোঁজ সংবাদ ও প্রোফাইল অ্যাভাটার)</td>
                                <td class="lang" data-en="Stored (Optional)" data-bn="সংরক্ষিত (ঐচ্ছিক)">সংরক্ষিত (ঐচ্ছিক)</td>
                                <td class="lang" data-en="Missing person identification & profile avatar" data-bn="নিখোঁজ শনাক্তকরণ ও প্রোফাইল ছবি">নিখোঁজ শনাক্তকরণ ও প্রোফাইল ছবি</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Voluntary upload; individually removable" data-bn="ঐচ্ছিক আপলোড; আলাদাভাবে ডিলিটযোগ্য">ঐচ্ছিক আপলোড; আলাদাভাবে ডিলিটযোগ্য</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="App Activity (Blood, Traffic & Missing Posts)" data-bn="অ্যাপ অ্যাক্টিভিটি (রক্ত, ট্রাফিক ও নিখোঁজ পোস্ট)">অ্যাপ অ্যাক্টিভিটি (রক্ত, ট্রাফিক ও নিখোঁজ পোস্ট)</td>
                                <td class="lang" data-en="Stored (User-Generated)" data-bn="সংরক্ষিত (ইউজার-জেনারেটেড)">সংরক্ষিত (ইউজার-জেনারেটেড)</td>
                                <td class="lang" data-en="Community blood requests, traffic & missing alerts" data-bn="কমিউনিটি রক্তের আবেদন, ট্রাফিক ও নিখোঁজ সতর্কতা">কমিউনিটি রক্তের আবেদন, ট্রাফিক ও নিখোঁজ সতর্কতা</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Individual posts removable anytime" data-bn="যেকোনো পোস্ট আলাদাভাবে মুছে ফেলা যায়">যেকোনো পোস্ট আলাদাভাবে মুছে ফেলা যায়</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-main lang" data-en="Device or Other IDs (FCM Token)" data-bn="ডিভাইস ও অন্যান্য আইডি (FCM টোকেন)">ডিভাইস ও অন্যান্য আইডি (FCM টোকেন)</td>
                                <td class="lang" data-en="Stored (Session/Device)" data-bn="সংরক্ষিত (ডিভাইস)">সংরক্ষিত (ডিভাইস)</td>
                                <td class="lang" data-en="Push notifications for SOS, blood requests & alerts" data-bn="SOS, রক্তের আবেদন ও জরুরি পুশ নোটিফিকেশন">SOS, রক্তের আবেদন ও জরুরি পুশ নোটিফিকেশন</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 lang" data-en="No" data-bn="না">না</span></td>
                                <td class="lang" data-en="Opt-out in device settings; purged on delete" data-bn="সেটিংস থেকে বন্ধযোগ্য; ডিলিটে মুছে যায়">সেটিংস থেকে বন্ধযোগ্য; ডিলিটে মুছে যায়</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12" id="account-deletion">
            <div class="policy-section-card p-3 p-sm-4" id="sec-deletion">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-lg-8">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="policy-icon-badge bg-warning-subtle text-warning"><i class="fa-solid fa-user-xmark"></i></span>
                            <h5 class="fw-bold text-main mb-0 lang" data-en="6. Data Retention, Full Account Deletion & Partial Deletion" data-bn="৬. তথ্য সংরক্ষণকাল, সম্পূর্ণ অ্যাকাউন্ট ডিলিট ও আংশিক তথ্য মুছে ফেলা">৬. তথ্য সংরক্ষণকাল, সম্পূর্ণ অ্যাকাউন্ট ডিলিট ও আংশিক তথ্য মুছে ফেলা</h5>
                        </div>
                        <ul class="text-sub policy-list ps-3 mb-0">
                            <li>
                                <strong class="text-main lang" data-en="Retention & 30-Day Permanent Purge:" data-bn="সংরক্ষণকাল ও ৩০ দিনের মধ্যে স্থায়ীভাবে মুছে ফেলা:">সংরক্ষণকাল ও ৩০ দিনের মধ্যে স্থায়ীভাবে মুছে ফেলা:</strong>
                                <span class="lang" data-en="We retain your account and user-generated data only while your account remains active. Once you delete your account or submit a deletion request, all associated personal data, donor profile, Family Circle links, SOS records, uploaded photos, and FCM tokens are permanently purged within 30 days." data-bn="আপনার অ্যাকাউন্ট সক্রিয় থাকা পর্যন্তই তথ্য সংরক্ষিত থাকে। অ্যাকাউন্ট ডিলিট বা ডিলিটের অনুরোধ করার পর সর্বোচ্চ ৩০ দিনের মধ্যে আপনার সকল ব্যক্তিগত তথ্য, ডোনার প্রোফাইল, Family Circle সংযোগ, SOS রেকর্ড, আপলোড করা ছবি ও FCM টোকেন স্থায়ীভাবে মুছে ফেলা হয়।">আপনার অ্যাকাউন্ট সক্রিয় থাকা পর্যন্তই তথ্য সংরক্ষিত থাকে। অ্যাকাউন্ট ডিলিট বা ডিলিটের অনুরোধ করার পর সর্বোচ্চ ৩০ দিনের মধ্যে আপনার সকল ব্যক্তিগত তথ্য, ডোনার প্রোফাইল, Family Circle সংযোগ, SOS রেকর্ড, আপলোড করা ছবি ও FCM টোকেন স্থায়ীভাবে মুছে ফেলা হয়।</span>
                            </li>
                            <li>
                                <strong class="text-main lang" data-en="Full Account Deletion (In-App & Web):" data-bn="সম্পূর্ণ অ্যাকাউন্ট ডিলিট (অ্যাপ ও ওয়েব):">সম্পূর্ণ অ্যাকাউন্ট ডিলিট (অ্যাপ ও ওয়েব):</strong>
                                <span class="lang" data-en="You can permanently delete your entire account anytime directly from Profile / App Settings. If you have uninstalled the app, you can submit a deletion request without logging in on our public Account Deletion page or by emailing tanvirhossain50@gmail.com." data-bn="আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে সরাসরি আপনার সম্পূর্ণ অ্যাকাউন্ট ডিলিট করতে পারবেন। অ্যাপ আনইনস্টল করলে লগইন ছাড়াই আমাদের পাবলিক অ্যাকাউন্ট ডিলিট পেজ থেকে অথবা tanvirhossain50@gmail.com ইমেইলে অনুরোধ পাঠাতে পারবেন।">আপনি যেকোনো সময় প্রোফাইল বা অ্যাপ সেটিংস থেকে সরাসরি আপনার সম্পূর্ণ অ্যাকাউন্ট ডিলিট করতে পারবেন। অ্যাপ আনইনস্টল করলে লগইন ছাড়াই আমাদের পাবলিক অ্যাকাউন্ট ডিলিট পেজ থেকে অথবা tanvirhossain50@gmail.com ইমেইলে অনুরোধ পাঠাতে পারবেন।</span>
                            </li>
                            <li>
                                <strong class="text-main lang" data-en="Partial Data Deletion (Without Deleting Account):" data-bn="আংশিক তথ্য মুছে ফেলা (অ্যাকাউন্ট ডিলিট না করেই):">আংশিক তথ্য মুছে ফেলা (অ্যাকাউন্ট ডিলিট না করেই):</strong>
                                <span class="lang" data-en="You may remove individual items—such as your voluntary blood donor listing, blood request posts, traffic/missing alerts, uploaded photos, or Family Circle member links—anytime from your Profile or post controls, or by emailing tanvirhossain50@gmail.com, while keeping your main account active." data-bn="মূল অ্যাকাউন্ট সচল রেখেও আপনি যেকোনো সময় প্রোফাইল বা পোস্ট ম্যানেজমেন্ট থেকে আপনার রক্তদাতা প্রোফাইল, রক্তের আবেদন, ট্রাফিক/নিখোঁজ পোস্ট, আপলোড করা ছবি বা Family Circle সংযোগ আলাদাভাবে মুছে ফেলতে পারবেন অথবা tanvirhossain50@gmail.com-এ ইমেইল করতে পারবেন।">মূল অ্যাকাউন্ট সচল রেখেও আপনি যেকোনো সময় প্রোফাইল বা পোস্ট ম্যানেজমেন্ট থেকে আপনার রক্তদাতা প্রোফাইল, রক্তের আবেদন, ট্রাফিক/নিখোঁজ পোস্ট, আপলোড করা ছবি বা Family Circle সংযোগ আলাদাভাবে মুছে ফেলতে পারবেন অথবা tanvirhossain50@gmail.com-এ ইমেইল করতে পারবেন।</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-4 d-flex flex-column gap-2 align-items-lg-end">
                        <a href="{{ route('delete.account') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-user-xmark"></i>
                            <span class="lang" data-en="Account Deletion Page" data-bn="অ্যাকাউন্ট ডিলিট পেজ">অ্যাকাউন্ট ডিলিট পেজ</span>
                        </a>
                        <span class="text-sub" style="font-size: 0.875rem;">
                            Support: <a href="mailto:tanvirhossain50@gmail.com" class="text-decoration-none text-main fw-semibold">tanvirhossain50@gmail.com</a> • Solve IT BD
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
