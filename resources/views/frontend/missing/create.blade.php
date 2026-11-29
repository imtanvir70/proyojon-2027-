@extends('frontend.master')

@section('title', 'Post Missing Alert (জরুরি সন্ধান) | Proyojon')

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('missing.index') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট প্রকাশ" style="max-width: 180px;">সন্ধান রিপোর্ট প্রকাশ</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('missing.index') }}" class="btn btn-sm btn-light rounded-pill px-3 shadow-none fw-semibold">
            <i class="fa-solid fa-list me-1"></i> <span class="lang" data-en="Reports" data-bn="তালিকা">তালিকা</span>
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 lang" data-en="Publish Missing Report" data-bn="জরুরি সন্ধান রিপোর্ট প্রকাশ করুন">জরুরি সন্ধান রিপোর্ট প্রকাশ করুন</h2>
        </div>
        <div>
            <a href="{{ route('missing.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="lang" data-en="Back to Radar" data-bn="রাডারে ফিরে যান">রাডারে ফিরে যান</span>
            </a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.05) !important;">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(239, 68, 68, 0.15); color: #dc2626;">
                        <i class="fa-solid fa-bullhorn fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0 lang" data-en="Publish Missing Report" data-bn="জরুরি সন্ধান রিপোর্ট প্রকাশ করুন">জরুরি সন্ধান রিপোর্ট প্রকাশ করুন</h3>
                        <p class="text-sub small mb-0 lang" data-en="Broadcast emergency alert to thousands of citizens across the community." data-bn="হাজার হাজার নাগরিকের কাছে দ্রুত জরুরি সন্ধান বার্তা পৌঁছাতে ফর্মটি পূরণ করুন।">হাজার হাজার নাগরিকের কাছে দ্রুত জরুরি সন্ধান বার্তা পৌঁছাতে ফর্মটি পূরণ করুন।</p>
                    </div>
                </div>

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger rounded-3 py-2 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('missing.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="What is missing?" data-bn="কী হারিয়েছে / সন্ধানের বিষয়">কী হারিয়েছে / সন্ধানের বিষয় <span class="text-danger">*</span></label>
                        <select name="category" class="form-select rounded-3 py-2" required>
                            <option value="person" selected data-en="Person (নিখোঁজ ব্যক্তি)" data-bn="নিখোঁজ ব্যক্তি (Person)">নিখোঁজ ব্যক্তি (Person)</option>
                            <option value="vehicle" data-en="Vehicle (চুরি বা হারানো গাড়ি / বাইক)" data-bn="চুরি বা হারানো গাড়ি / বাইক (Vehicle)">চুরি বা হারানো গাড়ি / বাইক (Vehicle)</option>
                            <option value="pet" data-en="Pet (পোষা প্রাণী / বিড়াল / কুকুর)" data-bn="পোষা প্রাণী / বিড়াল / কুকুর (Pet)">পোষা প্রাণী / বিড়াল / কুকুর (Pet)</option>
                            <option value="valuable" data-en="Valuable / Documents (নথিপত্র / মূল্যবান সামগ্রী)" data-bn="নথিপত্র / মূল্যবান সামগ্রী (Valuable)">নথিপত্র / মূল্যবান সামগ্রী (Valuable)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Alert Title / Headline" data-bn="শিরোনাম">শিরোনাম <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control rounded-3 py-2" placeholder="উদাঃ বৃদ্ধ ডিমেনশিয়া রোগী নিখোঁজ - মোঃ রফিকুল ইসলাম" data-en-placeholder="e.g. Missing Elderly Man - Md. Rafiqul Islam" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Identification Details / Physical Marks" data-bn="শনাক্তকরণ বিবরণ / শারীরিক লক্ষণ / রেজিস্ট্রেশন নম্বর">শনাক্তকরণ বিবরণ / শারীরিক লক্ষণ / রেজিস্ট্রেশন নম্বর</label>
                        <textarea name="identifier" rows="3" class="form-control rounded-3" placeholder="বয়স, উচ্চতা, পোশাকের রঙ, বিশেষ দাগ অথবা গাড়ির রেজিস্ট্রেশন ও ইঞ্জিন নম্বর..." data-en-placeholder="Age, height, clothing, distinguishing marks, or vehicle reg no..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Upload Photo" data-bn="ছবি সংযুক্ত করুন (যদি থাকে)">ছবি সংযুক্ত করুন (যদি থাকে)</label>
                        <input type="file" name="photo" id="missingPhotoInput" class="form-control rounded-3 py-2" accept="image/*" onchange="previewMissingPhoto(this)">
                        <div class="form-text small lang" data-en="Auto-converted to lightweight WebP for fast mobile loading (Max 4MB)." data-bn="স্পষ্ট ছবি দিলে চিনতে সুবিধা হবে — ছবিটি স্বয়ংক্রিয়ভাবে মোবাইল-ফ্রেন্ডলি WebP-তে কনভার্ট হবে (সর্বোচ্চ ৪ এমবি)।">স্পষ্ট ছবি দিলে চিনতে সুবিধা হবে — ছবিটি স্বয়ংক্রিয়ভাবে মোবাইল-ফ্রেন্ডলি WebP-তে কনভার্ট হবে (সর্বোচ্চ ৪ এমবি)।</div>
                        <div id="missingPhotoPreviewWrap" class="mt-2 d-none">
                            <div class="position-relative d-inline-block">
                                <img id="missingPhotoPreview" src="" alt="Preview" class="rounded-3 border shadow-sm" style="max-height: 150px; object-fit: cover;">
                                <button type="button" class="btn btn-sm btn-danger rounded-circle position-absolute top-0 end-0 m-1" style="width: 26px; height: 26px; padding: 0;" onclick="clearMissingPhoto()">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small lang" data-en="Last Seen Location / Landmark" data-bn="সর্বশেষ দেখা গেছে কোথায়? (এলাকা বা ল্যান্ডমার্ক)">সর্বশেষ দেখা গেছে কোথায়? (এলাকা বা ল্যান্ডমার্ক) <span class="text-danger">*</span></label>
                        <input type="text" name="last_seen_location" class="form-control rounded-3 py-2" placeholder="উদাঃ মিরপুর ১, মুক্তিযোদ্ধা মার্কেট সংলগ্ন" required>
                    </div>

                    <div class="mb-3 p-3 rounded-3" style="background: rgba(0,0,0,0.03);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small mb-0 lang" data-en="Coordinates (Lat / Lng)" data-bn="স্থানাঙ্ক (ম্যাপ পিন)">স্থানাঙ্ক (ম্যাপ পিন) <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="detectMissingGps()">
                                <i class="fa-solid fa-location-crosshairs me-1"></i> <span class="lang" data-en="Detect GPS" data-bn="জিপিএস নিন">জিপিএস নিন</span>
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" step="any" name="lat" id="missingLat" value="23.8103" class="form-control form-control-sm rounded-2" placeholder="Latitude" required>
                            </div>
                            <div class="col-6">
                                <input type="number" step="any" name="lng" id="missingLng" value="90.4125" class="form-control form-control-sm rounded-2" placeholder="Longitude" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small lang" data-en="Emergency Contact Phone" data-bn="জরুরি যোগাযোগের ফোন নম্বর">জরুরি যোগাযোগের ফোন নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="contact_phone" class="form-control rounded-3 py-2" placeholder="017XXXXXXXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small lang" data-en="Reward for Information (Optional)" data-bn="সন্ধানদাতার জন্য পুরস্কার (ঐচ্ছিক)">সন্ধানদাতার জন্য পুরস্কার (ঐচ্ছিক)</label>
                            <input type="text" name="reward" class="form-control rounded-3 py-2" placeholder="উদাঃ ৳ ১০,০০০ বা ৳ ৫০,০০০">
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="{{ route('missing.index') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-sub">
                            <span class="lang" data-en="Cancel" data-bn="বাতিল">বাতিল</span>
                        </a>
                        <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold text-white flex-grow-1 shadow-sm">
                            <span class="lang" data-en="Publish Missing Alert" data-bn="সন্ধান রিপোর্ট প্রকাশ করুন">সন্ধান রিপোর্ট প্রকাশ করুন</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.previewMissingPhoto = function(input) {
        const wrap = document.getElementById('missingPhotoPreviewWrap');
        const img = document.getElementById('missingPhotoPreview');
        if (!wrap || !img) return;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            wrap.classList.add('d-none');
            img.src = '';
        }
    };

    window.clearMissingPhoto = function() {
        const input = document.getElementById('missingPhotoInput');
        const wrap = document.getElementById('missingPhotoPreviewWrap');
        const img = document.getElementById('missingPhotoPreview');
        if (input) input.value = '';
        if (img) img.src = '';
        if (wrap) wrap.classList.add('d-none');
    };

    window.detectMissingGps = function() {
        if (!navigator.geolocation) {
            if (window.showAppLocationToast) {
                window.showAppLocationToast('লোকেশন সেবা নেই', 'আপনার ডিভাইসে লোকেশন সনাক্তকরণ সমর্থিত নয়।', 'warning');
            }
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const latEl = document.getElementById('missingLat');
                const lngEl = document.getElementById('missingLng');
                if (latEl) latEl.value = pos.coords.latitude.toFixed(6);
                if (lngEl) lngEl.value = pos.coords.longitude.toFixed(6);
            },
            () => {
                try {
                    const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                    const cached = raw ? JSON.parse(raw) : null;
                    if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                        const latEl = document.getElementById('missingLat');
                        const lngEl = document.getElementById('missingLng');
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
