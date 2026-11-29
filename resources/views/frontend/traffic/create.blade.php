@extends('frontend.master')

@section('title', 'Post Traffic Alert | Proyojon')

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('traffic.index') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="Post Traffic Alert" data-bn="ট্রাফিক সতর্কতা পোস্ট" style="max-width: 180px;">ট্রাফিক সতর্কতা পোস্ট</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('traffic.index') }}" class="btn btn-sm btn-light rounded-pill px-3 shadow-none fw-semibold">
            <i class="fa-solid fa-list me-1"></i> <span class="lang" data-en="Alerts" data-bn="তালিকা">তালিকা</span>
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
                    <li class="breadcrumb-item"><a href="{{ route('traffic.index') }}" class="text-decoration-none text-sub">Traffic</a></li>
                    <li class="breadcrumb-item active text-warning fw-bold" aria-current="page">Post Alert</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Report Road Condition" data-bn="সড়কের অবস্থা রিপোর্ট করুন">সড়কের অবস্থা রিপোর্ট করুন</h2>
        </div>
        <div>
            <a href="{{ route('traffic.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Alerts" data-bn="অ্যালার্টে ফিরে যান">অ্যালার্টে ফিরে যান</span>
            </a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.05) !important;">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(245, 158, 11, 0.15); color: #d97706;">
                        <i class="fa-solid fa-triangle-exclamation fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0 lang" data-en="Post Live Traffic Alert" data-bn="লাইভ ট্রাফিক সতর্কতা পোস্ট করুন">লাইভ ট্রাফিক সতর্কতা পোস্ট করুন</h3>
                        <p class="text-sub small mb-0 lang" data-en="Help fellow commuters avoid gridlock & unexpected road blocks." data-bn="অন্যান্য যাত্রীদের জ্যাম ও সড়ক বিঘ্নতা এড়িয়ে চলতে তথ্য দিয়ে সহায়তা করুন।">অন্যান্য যাত্রীদের জ্যাম ও সড়ক বিঘ্নতা এড়িয়ে চলতে তথ্য দিয়ে সহায়তা করুন।</p>
                    </div>
                </div>

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger rounded-3 py-2 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('traffic.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Alert Category" data-bn="সমস্যার ধরন">সমস্যার ধরন <span class="text-danger">*</span></label>
                        <select name="category" class="form-select rounded-3 py-2" required>
                            <option value="heavy_traffic" selected data-en="Heavy Traffic (তীব্র জ্যাম)" data-bn="তীব্র জ্যাম (Heavy Traffic)">তীব্র জ্যাম (Heavy Traffic)</option>
                            <option value="accident" data-en="Accident (সড়ক দুর্ঘটনা)" data-bn="সড়ক দুর্ঘটনা (Accident)">সড়ক দুর্ঘটনা (Accident)</option>
                            <option value="road_blocked" data-en="Road Blocked / Rally (রাস্তা বন্ধ)" data-bn="রাস্তা বন্ধ / মিছিল (Road Blocked)">রাস্তা বন্ধ / মিছিল (Road Blocked)</option>
                            <option value="waterlogging" data-en="Waterlogging / Flooded (জলাবদ্ধতা)" data-bn="জলাবদ্ধতা (Waterlogging)">জলাবদ্ধতা (Waterlogging)</option>
                            <option value="vip_movement" data-en="VIP Movement (ভিআইপি প্রোটোকল)" data-bn="ভিআইপি প্রোটোকল (VIP Movement)">ভিআইপি প্রোটোকল (VIP Movement)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Road / Location Name" data-bn="সড়ক বা এলাকার নাম">সড়ক বা এলাকার নাম <span class="text-danger">*</span></label>
                        <input type="text" name="road_name" class="form-control rounded-3 py-2" placeholder="উদাঃ মিরপুর ১০ থেকে কাজীপাড়া" data-en-placeholder="e.g. Mirpur 10 to Kazipara" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small lang" data-en="City / District" data-bn="শহর / জেলা">শহর / জেলা</label>
                            <input type="text" name="city" class="form-control rounded-3 py-2" value="Dhaka" placeholder="Dhaka">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small lang" data-en="Alert Validity Duration" data-bn="কতক্ষণ কার্যকর থাকবে">কতক্ষণ কার্যকর থাকবে</label>
                            <select name="expires_in_hours" class="form-select rounded-3 py-2">
                                <option value="1">১ ঘণ্টা (1 Hour)</option>
                                <option value="2">২ ঘণ্টা (2 Hours)</option>
                                <option value="3" selected>৩ ঘণ্টা (3 Hours)</option>
                                <option value="6">৬ ঘণ্টা (6 Hours)</option>
                                <option value="12">১২ ঘণ্টা (12 Hours)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Additional Note / Details" data-bn="বিস্তারিত বিবরণ / পরামর্শ">বিস্তারিত বিবরণ / পরামর্শ</label>
                        <textarea name="note" rows="3" class="form-control rounded-3" placeholder="কোন লেন বন্ধ? বিকল্প কোনো রুট থাকলে জানিয়ে দিন..." data-en-placeholder="Which lane is blocked? Alternative detour advice..."></textarea>
                    </div>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(0,0,0,0.03);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0 lang" data-en="GPS Location (Optional)" data-bn="জিপিএস লোকেশন (ঐচ্ছিক)">জিপিএস লোকেশন (ঐচ্ছিক)</label>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="detectTrafficGps()">
                                <i class="fa-solid fa-location-crosshairs me-1"></i> <span class="lang" data-en="Detect GPS" data-bn="জিপিএস নিন">জিপিএস নিন</span>
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" step="any" name="lat" id="trafficLat" class="form-control form-control-sm rounded-2" placeholder="Latitude (অক্ষাংশ)">
                            </div>
                            <div class="col-6">
                                <input type="number" step="any" name="lng" id="trafficLng" class="form-control form-control-sm rounded-2" placeholder="Longitude (দ্রাঘিমাংশ)">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="{{ route('traffic.index') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-sub">
                            <span class="lang" data-en="Cancel" data-bn="বাতিল">বাতিল</span>
                        </a>
                        <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold text-dark flex-grow-1 shadow-sm">
                            <span class="lang" data-en="Publish Alert" data-bn="অ্যালার্ট প্রকাশ করুন">অ্যালার্ট প্রকাশ করুন</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.detectTrafficGps = function() {
        if (!navigator.geolocation) {
            if (window.showAppLocationToast) {
                window.showAppLocationToast('লোকেশন সেবা নেই', 'আপনার ডিভাইসে লোকেশন সনাক্তকরণ সমর্থিত নয়।', 'warning');
            }
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const latEl = document.getElementById('trafficLat');
                const lngEl = document.getElementById('trafficLng');
                if (latEl) latEl.value = pos.coords.latitude.toFixed(6);
                if (lngEl) lngEl.value = pos.coords.longitude.toFixed(6);
            },
            () => {
                try {
                    const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                    const cached = raw ? JSON.parse(raw) : null;
                    if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                        const latEl = document.getElementById('trafficLat');
                        const lngEl = document.getElementById('trafficLng');
                        if (latEl) latEl.value = Number(cached.lat).toFixed(6);
                        if (lngEl) lngEl.value = Number(cached.lng).toFixed(6);
                        return;
                    }
                } catch (e) {}
                if (window.showAppLocationToast) {
                    window.showAppLocationToast('লোকেশন পাওয়া যায়নি', 'অনুগ্রহ করে অ্যাপ সেটিংসে লোকেশন পারমিশন চেক করুন।', 'warning');
                }
            },
            {
                enableHighAccuracy: false,
                timeout: 10000,
                maximumAge: 300000
            }
        );
    };
</script>
@endsection
