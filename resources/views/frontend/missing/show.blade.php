@extends('frontend.master')

@section('title', $alert->title . ' | জরুরি সন্ধান - Proyojon')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($alert->description ?? ($alert->title . ' — ' . ($alert->last_seen_location ?? 'Bangladesh'))), 155))
@if(!empty($alert->photo_path))
    @section('og_image', asset($alert->photo_path))
@endif

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('missing.index') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate" style="max-width: 170px;">{{ $alert->title }}</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="tel:{{ $alert->contact_phone }}" class="btn btn-sm btn-danger rounded-pill px-3 shadow-none fw-semibold">
            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call" data-bn="কল">কল</span>
        </a>
    </div>
</div>
@endsection

@section('css')
<style>
    .missing-show-topbar {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 60%, #fff5f5 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        padding: 12px 18px;
        box-shadow: 0 4px 18px -8px rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .missing-show-topbar {
        background: linear-gradient(135deg, #151922 0%, #191e29 65%, #23161b 100%);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .missing-show-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07) !important;
    }
    [data-theme="dark"] .missing-show-card {
        background: #151922 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35) !important;
    }
    [data-theme="dark"] .missing-show-card h2,
    [data-theme="dark"] .missing-show-card h4,
    [data-theme="dark"] .missing-show-card h5,
    [data-theme="dark"] .missing-show-card h6,
    [data-theme="dark"] .missing-show-topbar h5 {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .missing-show-card .text-sub,
    [data-theme="dark"] .missing-show-card .text-muted {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .missing-show-topbar .btn-outline-secondary {
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
    }
    [data-theme="dark"] .missing-show-topbar .btn-outline-secondary:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }
    .missing-sub-box {
        background: rgba(15, 23, 42, 0.03);
        border: 1px solid rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .missing-sub-box {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #e2e8f0 !important;
    }
    .missing-contact-box {
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.22);
    }
    [data-theme="dark"] .missing-contact-box {
        background: rgba(239, 68, 68, 0.12) !important;
        border-color: rgba(248, 113, 113, 0.28) !important;
    }
    [data-theme="dark"] .missing-contact-box h5 {
        color: #fca5a5 !important;
    }
    .missing-empty-sightings {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.07);
        color: #64748b;
    }
    [data-theme="dark"] .missing-empty-sightings {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #cbd5e1 !important;
    }
    .missing-login-box {
        background: rgba(15, 23, 42, 0.02);
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .missing-login-box {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .missing-show-card .border-top {
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    [data-theme="dark"] .missing-show-card .form-control {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .missing-show-card .form-control::placeholder {
        color: #94a3b8 !important;
    }
    .missing-related-item {
        background: rgba(15, 23, 42, 0.03);
        border: 1px solid rgba(15, 23, 42, 0.05);
        transition: 0.2s;
    }
    .missing-related-item:hover {
        background: rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .missing-related-item {
        background: #1d222e !important;
        border-color: rgba(255, 255, 255, 0.07) !important;
    }
    [data-theme="dark"] .missing-related-item:hover {
        background: #252c3b !important;
    }
    [data-theme="dark"] .missing-show-card .btn-outline-danger {
        color: #fca5a5 !important;
        border-color: rgba(248, 113, 113, 0.45) !important;
        background: rgba(239, 68, 68, 0.08) !important;
    }
    [data-theme="dark"] .missing-show-card .btn-outline-danger:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }
    .missing-detail-photo-box {
        background: #f1f5f9;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        cursor: zoom-in;
    }
    [data-theme="dark"] .missing-detail-photo-box {
        background: #0b0e14;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .missing-detail-photo-img {
        display: block;
        width: 100%;
        max-height: 560px;
        height: auto;
        object-fit: contain;
        margin: 0 auto;
    }
    .missing-photo-zoom-hint {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, 0.16);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    @media (min-width: 992px) {
        .missing-right-sticky {
            position: sticky;
            top: 82px;
        }
    }
</style>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4 missing-show-topbar">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff;">
                <i class="fa-solid fa-bullhorn"></i>
            </span>
            <div class="min-w-0">
                <div class="small fw-bold text-danger lang" data-en="Emergency Missing Details" data-bn="জরুরি সন্ধান বিবরণ" style="font-size: 0.74rem;">জরুরি সন্ধান বিবরণ</div>
                <h5 class="fw-bold mb-0 text-main text-truncate" style="max-width: 560px; font-size: 1.05rem;">{{ $alert->title }}</h5>
            </div>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('missing.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3.5 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Radar" data-bn="সন্ধান তালিকায় ফিরুন">সন্ধান তালিকায় ফিরুন</span>
            </a>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 missing-show-card">
                
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div class="d-flex gap-2">
                        <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">
                            <i class="fa-solid fa-bullhorn me-1"></i> <span class="lang" data-en="ACTIVE EMERGENCY" data-bn="জরুরি সন্ধান">জরুরি সন্ধান</span>
                        </span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                            {{ ucfirst($alert->category) }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if($alert->reward)
                            <div class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold fs-6 shadow-sm">
                                <i class="fa-solid fa-award me-1"></i> <span class="lang" data-en="Reward: " data-bn="পুরস্কার: ">পুরস্কার: </span> {{ $alert->reward }}
                            </div>
                        @endif

                        @if(auth()->check() && (auth()->id() == $alert->user_id || auth()->id() == 1) && $alert->status === 'active')
                            <form action="{{ route('missing.resolve', $alert->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে সন্ধান বা উদ্ধার সম্পন্ন হয়েছে?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                                    <i class="fa-solid fa-circle-check me-1"></i> <span class="lang" data-en="Mark Resolved" data-bn="উদ্ধার সম্পন্ন">উদ্ধার সম্পন্ন</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                
                <h2 class="fw-bold mb-2">{{ $alert->title }}</h2>
                <p class="text-sub small mb-4">
                    <i class="fa-regular fa-calendar-check me-1"></i> <span class="lang" data-en="Reported on: " data-bn="প্রকাশের সময়: ">প্রকাশের সময়: </span> {{ $alert->created_at->format('M d, Y h:i A') }} ({{ $alert->created_at->diffForHumans() }})
                </p>

                
                @if($alert->photo_path)
                    <div class="missing-detail-photo-box mb-4" data-bs-toggle="modal" data-bs-target="#missingFullPhotoModal" title="পূর্ণ ছবি দেখতে ক্লিক করুন">
                        <img src="{{ asset($alert->photo_path) }}" class="missing-detail-photo-img" alt="{{ $alert->title }}">
                        <span class="missing-photo-zoom-hint">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                            <span class="lang" data-en="View Full Photo" data-bn="পূর্ণ ছবি দেখুন">পূর্ণ ছবি দেখুন</span>
                        </span>
                    </div>
                @endif

                
                <div class="p-4 rounded-4 mb-4 missing-sub-box">
                    <h5 class="fw-bold mb-3 lang" data-en="Identification Details" data-bn="শনাক্তকরণ তথ্য">শনাক্তকরণ তথ্য</h5>
                    
                    @if($alert->identifier)
                        <div class="mb-3">
                            <span class="text-sub small d-block fw-bold lang" data-en="Physical Marks / Reg / Specs:" data-bn="শারীরিক লক্ষণ / বিবরণ / রেজিস্ট্রেশন:">শারীরিক লক্ষণ / বিবরণ / রেজিস্ট্রেশন:</span>
                            <div class="fw-medium mt-1">{{ $alert->identifier }}</div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <span class="text-sub small d-block fw-bold lang" data-en="Last Known Location:" data-bn="সর্বশেষ দেখা গেছে:">সর্বশেষ দেখা গেছে:</span>
                        <div class="fw-bold text-danger mt-1">
                            <i class="fa-solid fa-location-dot me-1"></i> {{ $alert->last_seen_location }}
                        </div>
                    </div>

                    @if($alert->lat && $alert->lng)
                        <div>
                            <a href="https://www.google.com/maps?q={{ $alert->lat }},{{ $alert->lng }}" target="_blank" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                                <i class="fa-solid fa-map-location-dot me-1"></i> <span class="lang" data-en="View Last Seen Spot on Google Maps" data-bn="গুগল ম্যাপে সর্বশেষ অবস্থান দেখুন">গুগল ম্যাপে সর্বশেষ অবস্থান দেখুন</span>
                            </a>
                        </div>
                    @endif
                </div>

                
                <div class="p-4 rounded-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 missing-contact-box">
                    <div>
                        <h5 class="fw-bold mb-1 text-danger lang" data-en="Contact Family / Reporter" data-bn="স্বজন / আবেদনকারীর সাথে যোগাযোগ">স্বজন / আবেদনকারীর সাথে যোগাযোগ</h5>
                        <p class="text-sub small mb-0 lang" data-en="If you have any credible information or spot this individual, call immediately." data-bn="কোনো বিশ্বস্ত তথ্য পেলে বা দেখতে পেলে অবিলম্বে সরাসরি কল দিন।">কোনো বিশ্বস্ত তথ্য পেলে বা দেখতে পেলে অবিলম্বে সরাসরি কল দিন।</p>
                    </div>
                    <div>
                        <a href="tel:{{ $alert->contact_phone }}" class="btn btn-danger btn-lg rounded-pill px-4 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone-volume"></i>
                            <span>{{ $alert->contact_phone }}</span>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 missing-show-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1 lang" data-en="Community Sightings & Leads" data-bn="জনগণের প্রত্যক্ষদর্শীদের তথ্য (Sightings)">জনগণের প্রত্যক্ষদর্শীদের তথ্য (Sightings)</h4>
                        <p class="text-sub small mb-0 lang" data-en="Verified sightings submitted by people in nearby areas." data-bn="নিকটবর্তী এলাকায় সাধারণ মানুষের চোখে পড়া প্রত্যক্ষ তথ্য।">নিকটবর্তী এলাকায় সাধারণ মানুষের চোখে পড়া প্রত্যক্ষ তথ্য।</p>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold">
                        {{ $recentSightings->count() }} <span class="lang" data-en="Sightings" data-bn="টি সন্ধান">টি সন্ধান</span>
                    </span>
                </div>

                @if($recentSightings->count() > 0)
                    <div class="timeline position-relative ps-4 mb-4" style="border-left: 2px dashed rgba(239, 68, 68, 0.3);">
                        @foreach($recentSightings as $sighting)
                            <div class="mb-4 position-relative">
                                <span class="position-absolute rounded-circle bg-danger" style="width: 12px; height: 12px; left: -25px; top: 5px;"></span>
                                <div class="p-3 rounded-3 missing-sub-box">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0 text-danger">
                                            <i class="fa-solid fa-eye me-1"></i> {{ $sighting->location_name }}
                                        </h6>
                                        <span class="text-sub small">
                                            {{ $sighting->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="small mb-1">{{ $sighting->note }}</p>
                                    @if($sighting->reporter_phone)
                                        <div class="text-sub small">
                                            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Reporter Contact: " data-bn="প্রত্যক্ষদর্শীর ফোন: ">প্রত্যক্ষদর্শীর ফোন: </span> {{ substr($sighting->reporter_phone, 0, 5) }}******
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 px-3 rounded-3 mb-4 missing-empty-sightings">
                        <i class="fa-regular fa-compass fs-3 mb-2 d-block"></i>
                        <span class="lang" data-en="No sightings reported yet. Be the first to submit a location lead below!" data-bn="এখনও কোনো সন্ধান পাওয়া যায়নি। আপনি যদি দেখে থাকেন তবে নিচে তথ্য দিন!">এখনও কোনো সন্ধান পাওয়া যায়নি। আপনি যদি দেখে থাকেন তবে নিচে তথ্য দিন!</span>
                    </div>
                @endif

                
                <div class="border-top pt-4">
                    <h5 class="fw-bold mb-3 lang" data-en="Did You Spot Them? Submit a Sighting" data-bn="আপনি কি দেখতে পেয়েছেন? তথ্য জানান">আপনি কি দেখতে পেয়েছেন? তথ্য জানান</h5>
                    
                    @auth
                    <form action="{{ route('missing.sighting', $alert->id) }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small lang" data-en="Where did you spot them?" data-bn="কোথায় দেখেছেন? (এলাকা / ল্যান্ডমার্ক)">কোথায় দেখেছেন? (এলাকা / ল্যান্ডমার্ক) <span class="text-danger">*</span></label>
                                <input type="text" name="location_name" class="form-control rounded-3 py-2" placeholder="উদাঃ মিরপুর ২ স্টেডিয়াম গেট সংলগ্ন" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small lang" data-en="Your Phone Number (Optional)" data-bn="আপনার ফোন নম্বর (ঐচ্ছিক)">আপনার ফোন নম্বর (ঐচ্ছিক)</label>
                                <input type="text" name="reporter_phone" class="form-control rounded-3 py-2" placeholder="017XXXXXXXX">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small lang" data-en="Notes (Time, clothing, condition)" data-bn="বিস্তারিত বিবরণ (কখন দেখেছেন, শারীরিক অবস্থা, পোশাক)">বিস্তারিত বিবরণ (কখন দেখেছেন, শারীরিক অবস্থা, পোশাক) <span class="text-danger">*</span></label>
                            <textarea name="note" rows="3" class="form-control rounded-3" placeholder="কখন দেখেছেন, কোন দিকে যাচ্ছিলেন ইত্যাদি জানিয়ে সাহায্য করুন..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="fa-solid fa-paper-plane me-1"></i>
                            <span class="lang" data-en="Submit Sighting Report" data-bn="তথ্য জমা দিন">তথ্য জমা দিন</span>
                        </button>
                    </form>
                    @else
                    <div class="p-4 rounded-3 text-center missing-login-box">
                        <i class="fa-solid fa-lock text-muted fs-3 mb-2 d-block"></i>
                        <h6 class="fw-bold mb-1 lang" data-en="Login to Submit Sighting Information" data-bn="সন্ধান বা লোকেশনের তথ্য জানাতে লগইন করুন">সন্ধান বা লোকেশনের তথ্য জানাতে লগইন করুন</h6>
                        <p class="text-sub small mb-3 lang" data-en="To prevent spam and false leads, only verified users can post sighting reports." data-bn="ভুল তথ্য ও স্প্যাম প্রতিরোধে সন্ধান তথ্য জমা দিতে অনুগ্রহ করে লগইন করুন।">ভুল তথ্য ও স্প্যাম প্রতিরোধে সন্ধান তথ্য জমা দিতে অনুগ্রহ করে লগইন করুন।</p>
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-bold btn-sm">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>
                            <span class="lang" data-en="Log In Now" data-bn="এখনই লগইন করুন">এখনই লগইন করুন</span>
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>

        
        <div class="col-lg-4 missing-right-sticky">
            
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 missing-show-card">
                <h5 class="fw-bold mb-3 lang" data-en="Police Emergency (999)" data-bn="পুলিশ জরুরি সেবা (৯৯৯)">পুলিশ জরুরি সেবা (৯৯৯)</h5>
                <p class="text-sub small mb-3 lang" data-en="If you have verified information of a missing minor, elderly patient, or stolen vehicle, report to National Emergency Hotline 999 directly." data-bn="কোনো নিখোঁজ শিশু, অসুস্থ ব্যক্তি বা চুরি হওয়া গাড়ির নিশ্চিত সন্ধান পেলে সরাসরি জাতীয় জরুরি সেবা ৯৯৯ নম্বরে ফোন দিন।">কোনো নিখোঁজ শিশু, অসুস্থ ব্যক্তি বা চুরি হওয়া গাড়ির নিশ্চিত সন্ধান পেলে সরাসরি জাতীয় জরুরি সেবা ৯৯৯ নম্বরে ফোন দিন।</p>
                <a href="tel:999" class="btn btn-outline-danger btn-sm rounded-pill fw-bold w-100 py-2">
                    <i class="fa-solid fa-phone me-1"></i> 999 National Emergency
                </a>
            </div>

            
            @if(isset($relatedAlerts) && $relatedAlerts->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 p-4 missing-show-card">
                    <h5 class="fw-bold mb-3 lang" data-en="Other Missing Reports" data-bn="অন্যান্য সন্ধান রিপোর্ট">অন্যান্য সন্ধান রিপোর্ট</h5>
                    <div class="d-flex flex-column gap-3">
                        @foreach($relatedAlerts as $rel)
                            <a href="{{ route('missing.show', $rel->id) }}" class="text-decoration-none text-reset p-3 rounded-3 d-flex gap-3 align-items-center missing-related-item">
                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger-subtle text-danger flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="fw-bold mb-0 text-truncate" style="font-size: 0.92rem;">{{ $rel->title }}</h6>
                                    <span class="text-sub small">{{ $rel->last_seen_location }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if($alert->photo_path)
<div class="modal fade" id="missingFullPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-secondary border-opacity-25 rounded-4 overflow-hidden">
            <div class="modal-header border-secondary border-opacity-25 py-2 px-3">
                <h6 class="modal-title text-white fw-bold text-truncate mb-0">{{ $alert->title }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2 text-center bg-black">
                <img src="{{ asset($alert->photo_path) }}" class="img-fluid rounded-3" style="max-height: 85vh; width: auto; object-fit: contain;" alt="{{ $alert->title }}">
            </div>
        </div>
    </div>
</div>
@endif
@endsection

