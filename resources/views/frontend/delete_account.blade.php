@extends('frontend.master')
@section('title', 'Delete Account (অ্যাকাউন্ট ডিলিট) | Proyojon')
@section('meta_description', 'Request permanent account and personal data deletion for Proyojon (প্রয়োজন - বিপদের বন্ধু) Web & Android App by SolveIT BD.')

@section('css')
<style>
    .delete-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.08) 0%, rgba(249, 115, 22, 0.06) 55%, rgba(59, 130, 246, 0.05) 100%);
        border: 1px solid rgba(220, 38, 38, 0.14);
        border-radius: 24px;
    }
    [data-theme="dark"] .delete-hero-card {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.16) 0%, rgba(249, 115, 22, 0.08) 60%, rgba(15, 23, 42, 0.4) 100%);
        border-color: rgba(248, 113, 113, 0.2);
    }
    .delete-trust-pill {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 6px 13px;
        font-size: 0.76rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    [data-theme="dark"] .delete-trust-pill {
        background: rgba(21, 25, 34, 0.88);
        border-color: rgba(255, 255, 255, 0.1);
        color: #f1f5f9;
    }
    .delete-section-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 22px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    [data-theme="dark"] .delete-section-card {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.34);
    }
    .delete-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
    .delete-timeline {
        position: relative;
        padding-left: 38px;
    }
    .delete-timeline::before {
        content: "";
        position: absolute;
        left: 13px;
        top: 12px;
        bottom: 12px;
        width: 2px;
        background: linear-gradient(180deg, rgba(220, 38, 38, 0.35), rgba(220, 38, 38, 0.08));
    }
    .delete-timeline-item {
        position: relative;
        padding-bottom: 16px;
    }
    .delete-timeline-item:last-child {
        padding-bottom: 0;
    }
    .delete-step-num {
        position: absolute;
        left: -38px;
        top: 0;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #dc2626;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.76rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.28);
    }
    .delete-input-wrap {
        position: relative;
    }
    .delete-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.86rem;
        pointer-events: none;
    }
    .delete-input-wrap .form-control {
        padding-left: 38px;
        min-height: 44px;
        border-radius: 12px;
        border-color: rgba(15, 23, 42, 0.12);
        font-size: 0.88rem;
    }
    .delete-input-wrap .form-control:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
    }
    [data-theme="dark"] .delete-input-wrap .form-control {
        background: #0f131c;
        border-color: rgba(255, 255, 255, 0.1);
        color: #f1f5f9;
    }
    .delete-subpanel {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        padding: 16px 18px;
    }
    [data-theme="dark"] .delete-subpanel {
        background: #10141d;
        border-color: rgba(255, 255, 255, 0.07);
    }
    .delete-copy-chip {
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid rgba(15, 23, 42, 0.09);
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .delete-copy-chip:hover {
        border-color: rgba(220, 38, 38, 0.35);
        color: #dc2626;
    }
    [data-theme="dark"] .delete-copy-chip {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
    }
</style>
@endsection

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold lang" data-en="Delete Account" data-bn="অ্যাকাউন্ট ডিলিট">অ্যাকাউন্ট ডিলিট</h6>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="delete-hero-card p-4 p-lg-5 mb-3 mb-lg-4">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold small mb-3">
            <i class="fa-solid fa-shield-halved"></i>
            <span class="lang" data-en="Proyojon • SolveIT BD" data-bn="প্রয়োজন • SolveIT BD">প্রয়োজন • SolveIT BD</span>
        </div>
        <h1 class="fw-bold text-main mb-2" style="font-size: clamp(1.45rem, 2.5vw, 2.1rem);">
            <span class="lang" data-en="Account & Data Deletion Center" data-bn="অ্যাকাউন্ট ও ডেটা ডিলিট সেন্টার">অ্যাকাউন্ট ও ডেটা ডিলিট সেন্টার</span>
        </h1>
        <p class="text-sub mb-3" style="max-width: 780px; line-height: 1.68;">
            <span class="lang"
                  data-en="You have full control over your personal data on Proyojon (proyojon.solveitbd.com). Delete your account instantly inside the app or submit a verified web request below."
                  data-bn="প্রয়োজন (proyojon.solveitbd.com) প্ল্যাটফর্মে আপনার তথ্যের পূর্ণ নিয়ন্ত্রণ আপনার হাতেই। অ্যাপ থেকে তাৎক্ষণিকভাবে অ্যাকাউন্ট ডিলিট করুন অথবা নিচের ওয়েব ফর্মের মাধ্যমে অনুরোধ পাঠান।">
                প্রয়োজন (proyojon.solveitbd.com) প্ল্যাটফর্মে আপনার তথ্যের পূর্ণ নিয়ন্ত্রণ আপনার হাতেই। অ্যাপ থেকে তাৎক্ষণিকভাবে অ্যাকাউন্ট ডিলিট করুন অথবা নিচের ওয়েব ফর্মের মাধ্যমে অনুরোধ পাঠান।
            </span>
        </p>
        <div class="d-flex flex-wrap gap-2">
            <span class="delete-trust-pill"><i class="fa-solid fa-bolt text-danger"></i><span class="lang" data-en="Instant In-App Deletion" data-bn="তাৎক্ষণিক ইন-অ্যাপ ডিলিট">তাৎক্ষণিক ইন-অ্যাপ ডিলিট</span></span>
            <span class="delete-trust-pill"><i class="fa-solid fa-clock text-primary"></i><span class="lang" data-en="7-Day Web Request SLA" data-bn="৭ দিনের মধ্যে প্রসেসিং">৭ দিনের মধ্যে প্রসেসিং</span></span>
            <span class="delete-trust-pill"><i class="fa-solid fa-lock text-success"></i><span class="lang" data-en="Zero Data Recovery" data-bn="স্থায়ী ডেটা অপসারণ">স্থায়ী ডেটা অপসারণ</span></span>
        </div>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-12 col-lg-6">
            <div class="delete-section-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="delete-icon-badge bg-danger-subtle text-danger"><i class="fa-solid fa-mobile-screen-button"></i></span>
                            <div>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-0.5 fw-bold mb-1" style="font-size: 0.68rem;">FASTEST</span>
                                <h5 class="fw-bold text-main mb-0 lang" data-en="Delete Directly In-App" data-bn="অ্যাপ থেকেই সরাসরি ডিলিট">অ্যাপ থেকেই সরাসরি ডিলিট</h5>
                            </div>
                        </div>
                    </div>
                    <div class="delete-timeline text-sub small my-4">
                        <div class="delete-timeline-item">
                            <span class="delete-step-num">1</span>
                            <div class="fw-semibold text-main mb-0.5 lang" data-en="Sign In to Proyojon" data-bn="প্রয়োজন অ্যাপে লগইন করুন">প্রয়োজন অ্যাপে লগইন করুন</div>
                            <div class="lang" data-en="Open the Proyojon Android app or website and sign in to your account." data-bn="আপনার প্রয়োজন Android অ্যাপ বা ওয়েবসাইটে লগইন করুন।">আপনার প্রয়োজন Android অ্যাপ বা ওয়েবসাইটে লগইন করুন।</div>
                        </div>
                        <div class="delete-timeline-item">
                            <span class="delete-step-num">2</span>
                            <div class="fw-semibold text-main mb-0.5 lang" data-en="Open Profile Settings" data-bn="প্রোফাইল ট্যাবে যান">প্রোফাইল ট্যাবে যান</div>
                            <div class="lang" data-en="Tap the Profile icon on the bottom navigation bar to open your account settings." data-bn="নিচের নেভিগেশন বার থেকে 'প্রোফাইল' (Profile) ট্যাব খুলুন।">নিচের নেভিগেশন বার থেকে 'প্রোফাইল' (Profile) ট্যাব খুলুন।</div>
                        </div>
                        <div class="delete-timeline-item">
                            <span class="delete-step-num">3</span>
                            <div class="fw-semibold text-main mb-0.5 lang" data-en="Confirm Account Deletion" data-bn="অ্যাকাউন্ট ডিলিট নিশ্চিত করুন">অ্যাকাউন্ট ডিলিট নিশ্চিত করুন</div>
                            <div class="lang" data-en="Tap 'Delete Account' and confirm. All personal data is removed immediately." data-bn="'অ্যাকাউন্ট ডিলিট করুন' বাটনে ট্যাপ করে নিশ্চিত করলে সাথে সাথেই সকল ব্যক্তিগত তথ্য মুছে যাবে।">'অ্যাকাউন্ট ডিলিট করুন' বাটনে ট্যাপ করে নিশ্চিত করলে সাথে সাথেই সকল ব্যক্তিগত তথ্য মুছে যাবে।</div>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    @if(auth()->check() || session()->has('user_id'))
                        <a href="{{ route('profile') }}" class="btn btn-danger w-100 rounded-pill px-4 py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <i class="fa-solid fa-user-xmark"></i>
                            <span class="lang" data-en="Go to Profile & Delete" data-bn="প্রোফাইলে গিয়ে ডিলিট করুন">প্রোফাইলে গিয়ে ডিলিট করুন</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-danger w-100 rounded-pill px-4 py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span class="lang" data-en="Sign In to Delete Account" data-bn="লগইন করে অ্যাকাউন্ট ডিলিট করুন">লগইন করে অ্যাকাউন্ট ডিলিট করুন</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="delete-section-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="delete-icon-badge bg-primary-subtle text-primary"><i class="fa-solid fa-envelope-open-text"></i></span>
                        <div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fw-bold mb-1" style="font-size: 0.68rem;">WEB REQUEST</span>
                            <h5 class="fw-bold text-main mb-0 lang" data-en="Request Deletion Without App" data-bn="অ্যাপ ছাড়া ওয়েব/ইমেইলে অনুরোধ">অ্যাপ ছাড়া ওয়েব/ইমেইলে অনুরোধ</h5>
                        </div>
                    </div>
                    <p class="text-sub small mb-3" style="line-height: 1.65;">
                        <span class="lang" data-en="Uninstalled the app or lost access? Enter your registered email or phone number to send a deletion request directly to our Play Console support desk." data-bn="অ্যাপ আনইনস্টল করে থাকলে বা লগইন করতে না পারলে নিচে আপনার নিবন্ধিত ইমেইল বা ফোন নম্বর দিয়ে সাপোর্ট টিমকে অনুরোধ পাঠান।">অ্যাপ আনইনস্টল করে থাকলে বা লগইন করতে না পারলে নিচে আপনার নিবন্ধিত ইমেইল বা ফোন নম্বর দিয়ে সাপোর্ট টিমকে অনুরোধ পাঠান।</span>
                    </p>
                    <form onsubmit="return submitWebDeleteRequest(event);" class="d-flex flex-column gap-3">
                        <div>
                            <label class="form-label small fw-semibold text-main mb-1 lang" data-en="Registered Email or Phone" data-bn="নিবন্ধিত ইমেইল বা ফোন নম্বর">নিবন্ধিত ইমেইল বা ফোন নম্বর</label>
                            <div class="delete-input-wrap">
                                <i class="fa-solid fa-envelope delete-input-icon"></i>
                                <input type="text" id="delAccountIdentifier" class="form-control" required placeholder="name@example.com / 01XXXXXXXXX">
                            </div>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold text-main mb-1 lang" data-en="Reason (Optional)" data-bn="কারণ (ঐচ্ছিক)">কারণ (ঐচ্ছিক)</label>
                            <div class="delete-input-wrap">
                                <i class="fa-solid fa-comment-dots delete-input-icon"></i>
                                <input type="text" id="delAccountReason" class="form-control" placeholder="No longer using the app">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 rounded-pill px-4 py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span class="lang" data-en="Submit Deletion Request" data-bn="ডিলিট অনুরোধ পাঠান">ডিলিট অনুরোধ পাঠান</span>
                        </button>
                    </form>
                </div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top">
                    <span class="small text-sub lang" data-en="Direct Support Email:" data-bn="সরাসরি সাপোর্ট ইমেইল:">সরাসরি সাপোর্ট ইমেইল:</span>
                    <button type="button" onclick="copySupportEmail(this)" class="delete-copy-chip">
                        <i class="fa-regular fa-copy text-danger"></i>
                        <span>tanvirhosseain50@gmail.com</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="delete-section-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="delete-icon-badge bg-warning-subtle text-warning"><i class="fa-solid fa-database"></i></span>
                    <h5 class="fw-bold text-main mb-0 lang" data-en="What Gets Deleted & Data Retention" data-bn="কোন কোন তথ্য মুছে ফেলা হয় ও সংরক্ষণ নীতি">কোন কোন তথ্য মুছে ফেলা হয় ও সংরক্ষণ নীতি</h5>
                </div>
                <div class="row g-3 small text-sub">
                    <div class="col-12 col-md-6">
                        <div class="delete-subpanel h-100">
                            <h6 class="fw-bold text-main mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-check text-danger"></i>
                                <span class="lang" data-en="Permanently Deleted Immediately" data-bn="তাৎক্ষণিক ও স্থায়ীভাবে মুছে ফেলা হয়">তাৎক্ষণিক ও স্থায়ীভাবে মুছে ফেলা হয়</span>
                            </h6>
                            <ul class="ps-3 mb-0" style="line-height: 1.8;">
                                <li class="lang" data-en="Account profile (name, email, phone number, and avatar)" data-bn="অ্যাকাউন্ট প্রোফাইল (নাম, ইমেইল, ফোন নম্বর এবং প্রোফাইল ছবি)">অ্যাকাউন্ট প্রোফাইল (নাম, ইমেইল, ফোন নম্বর এবং প্রোফাইল ছবি)</li>
                                <li class="lang" data-en="Voluntary Blood Donor registration and contact details" data-bn="স্বেচ্ছাসেবী রক্তদাতা প্রোফাইল ও যোগাযোগের তথ্য">স্বেচ্ছাসেবী রক্তদাতা প্রোফাইল ও যোগাযোগের তথ্য</li>
                                <li class="lang" data-en="Family Circle members and emergency circle links" data-bn="Family Circle সদস্য তালিকা ও সংযোগ তথ্য">Family Circle সদস্য তালিকা ও সংযোগ তথ্য</li>
                                <li class="lang" data-en="Device Firebase Cloud Messaging (FCM) push token" data-bn="ডিভাইস FCM পুশ নোটিফিকেশন টোকেন">ডিভাইস FCM পুশ নোটিফিকেশন টোকেন</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="delete-subpanel h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-main mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left text-primary"></i>
                                    <span class="lang" data-en="Retention & Verification Policy" data-bn="সংরক্ষণ ও যাচাইকরণ নীতি">সংরক্ষণ ও যাচাইকরণ নীতি</span>
                                </h6>
                                <p class="mb-3" style="line-height: 1.75;">
                                    <span class="lang" data-en="Once deleted, personal account data cannot be recovered. Temporary server security logs (if any) are automatically purged within 7–30 days." data-bn="একবার অ্যাকাউন্ট ডিলিট হলে ব্যক্তিগত তথ্য আর পুনরুদ্ধার করা যায় না। অস্থায়ী সার্ভার সিকিউরিটি লগ থাকলে তা ৭–৩০ দিনের মধ্যে স্বয়ংক্রিয়ভাবে মুছে যায়।">একবার অ্যাকাউন্ট ডিলিট হলে ব্যক্তিগত তথ্য আর পুনরুদ্ধার করা যায় না। অস্থায়ী সার্ভার সিকিউরিটি লগ থাকলে তা ৭–৩০ দিনের মধ্যে স্বয়ংক্রিয়ভাবে মুছে যায়।</span>
                                </p>
                            </div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                                <a href="{{ route('privacy.policy') }}" class="text-danger fw-bold text-decoration-none d-inline-flex align-items-center gap-1">
                                    <i class="fa-solid fa-shield-halved"></i>
                                    <span class="lang" data-en="View Privacy Policy →" data-bn="গোপনীয়তা নীতি দেখুন →">গোপনীয়তা নীতি দেখুন →</span>
                                </a>
                                <span class="text-sub">SolveIT BD</span>
                            </div>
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
    window.submitWebDeleteRequest = function(e) {
        e.preventDefault();
        var identifier = (document.getElementById('delAccountIdentifier')?.value || '').trim();
        var reason = (document.getElementById('delAccountReason')?.value || '').trim();
        if (!identifier) return false;
        if (window.triggerHaptic) window.triggerHaptic('medium');
        var subject = encodeURIComponent('Proyojon Account Deletion Request');
        var body = encodeURIComponent('Please permanently delete my Proyojon account and all associated personal data.\n\nRegistered Email / Phone: ' + identifier + (reason ? '\nReason: ' + reason : ''));
        window.location.href = 'mailto:tanvirhosseain50@gmail.com?subject=' + subject + '&body=' + body;
        return false;
    };

    window.copySupportEmail = function(btn) {
        var email = 'tanvirhosseain50@gmail.com';
        if (window.triggerHaptic) window.triggerHaptic('light');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(email).catch(function() {});
        }
        var label = btn.querySelector('span');
        if (label) {
            var orig = label.textContent;
            label.textContent = (localStorage.getItem('app_lang') || 'bn') === 'bn' ? 'কপি হয়েছে!' : 'Copied!';
            setTimeout(function() { label.textContent = orig; }, 1600);
        }
    };
</script>
@endsection
