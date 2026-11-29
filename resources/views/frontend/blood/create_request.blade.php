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

    .current-location-btn { position: absolute; bottom: 15px; right: 15px; z-index: 1000; width: 45px; height: 45px; border-radius: 50%; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(5px); border: 1px solid rgba(0,0,0,0.05); display: flex; justify-content: center; align-items: center; box-shadow: 0 6px 15px rgba(0,0,0,0.15); color: #3b82f6; font-size: 1.3rem; cursor: pointer; transition: 0.2s; }
    .current-location-btn:active { transform: scale(0.9); }
    [data-theme="dark"] .current-location-btn { background: rgba(28, 28, 30, 0.9); border-color: rgba(255,255,255,0.1); color: #60a5fa; box-shadow: 0 6px 15px rgba(0,0,0,0.5); }

    .section-title { font-size: 1.15rem; color: #111111; }
    [data-theme="dark"] .section-title { color: #ffffff; }

    .submit-btn-glossy { background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); border: none; color: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.35); position: relative; overflow: hidden; transition: 0.3s; }
    .submit-btn-glossy::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 50%; background: linear-gradient(to bottom, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%); border-radius: 20px 20px 0 0; }
    .submit-btn-glossy:active { transform: scale(0.96); box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3); }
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

<div class="row justify-content-center pb-5 mt-1">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="app-card p-3 p-md-4">
            <form id="requestBloodForm">
                @csrf
                <div class="mb-4">
                    <label class="form-label lang" data-en="Patient Name" data-bn="রোগীর নাম">Patient Name</label>
                    <input type="text" name="patient_name" class="glass-input" placeholder="Enter patient's name" required>
                </div>
        
        <div class="mb-4">
            <label class="form-label d-flex justify-content-between" id="bloodGroupLabel">
                <span class="lang" data-en="Select Blood Group" data-bn="রক্তের গ্রুপ বেছে নিন">Select Blood Group</span>
                <span id="selectedGroupText" class="text-danger fw-900 lang" data-en="Not Selected" data-bn="সিলেক্ট করা হয়নি">Not Selected</span>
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

        <div class="mb-4">
            <label class="form-label lang" data-en="Bags Needed" data-bn="কয় ব্যাগ লাগবে">Bags Needed</label>
            <div class="quantity-selector">
                <button type="button" class="qty-btn" id="btnMinus"><i class="fa-solid fa-minus"></i></button>
                <input type="number" name="bags_needed" id="bagsInput" class="qty-input-box" value="1" min="1" max="15" readonly>
                <button type="button" class="qty-btn" id="btnPlus"><i class="fa-solid fa-plus"></i></button>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label lang" data-en="Urgency / Deadline" data-bn="জরুরি সময়সীমা">Urgency / Deadline</label>
            <select name="urgency" class="glass-input" required>
                <option value="জরুরি (তাৎক্ষণিক)" selected>জরুরি (তাৎক্ষণিক)</option>
                <option value="আজকের মধ্যে">আজকের মধ্যে</option>
                <option value="আগামীকাল সকালের মধ্যে">আগামীকাল সকালের মধ্যে</option>
                <option value="পরিকল্পিত অপারেশন (২-৩ দিন)">পরিকল্পিত অপারেশন (২-৩ দিন)</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="form-label lang" data-en="Hospital Name & Address" data-bn="হাসপাতালের নাম ও বিস্তারিত ঠিকানা">Hospital Name & Address</label>
            <textarea name="hospital_name" class="glass-input" rows="2" placeholder="Dhaka Medical College, Room 202..." required></textarea>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0 lang" data-en="Map Location (Optional)" data-bn="ম্যাপ লোকেশন (ঐচ্ছিক)">Map Location (Optional)</label>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold" id="toggleMapBtn">
                    <i class="fa-solid fa-map-location-dot"></i> <span class="lang" data-en="Add Map" data-bn="ম্যাপ যুক্ত করুন">Add Map</span>
                </button>
            </div>
            
            <div class="map-wrapper" id="mapSection">
                <div id="interactiveMap"></div>
                <button type="button" class="current-location-btn" id="currentLocationBtn" title="Get Current Location">
                    <i class="fa-solid fa-location-crosshairs"></i>
                </button>
                <div class="text-center bg-white dark:bg-dark p-2 border-top">
                    <small class="text-danger fw-bold"><i class="fa-solid fa-circle-info"></i> <span class="lang" data-en="Drag the map pin to exact location" data-bn="সঠিক লোকেশনে পিনটি টেনে নিয়ে বসান">Drag the map pin to exact location</span></small>
                </div>
            </div>
            
            <input type="hidden" name="lat" id="reqLat">
            <input type="hidden" name="lng" id="reqLng">
        </div>
        
        <div class="mb-4">
            <label class="form-label lang" data-en="Contact Number" data-bn="যোগাযোগের নাম্বার">Contact Number</label>
            <input type="number" name="phone" class="glass-input" placeholder="01XXXXXXXXX" required>
        </div>
        
        <div class="mb-5">
            <label class="form-label lang" data-en="Additional Note (Optional)" data-bn="অতিরিক্ত তথ্য (ঐচ্ছিক)">Additional Note (Optional)</label>
            <textarea name="note" class="glass-input" rows="3" placeholder="Condition, urgency..."></textarea>
        </div>
        
        <button type="submit" class="submit-btn-glossy w-100 py-3 fw-900 fs-5" id="reqBtn">
            <i class="fa-solid fa-paper-plane me-2"></i> <span class="lang" data-en="Post Request" data-bn="রিকোয়েস্ট সাবমিট করুন">Post Request</span>
        </button>
    </form>
        </div>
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
                }
            });

            document.getElementById('btnPlus')?.addEventListener('click', function() {
                const input = document.getElementById('bagsInput');
                if (input) {
                    let val = parseInt(input.value) || 1;
                    if (val < 15) input.value = val + 1;
                }
            });

            document.getElementById('btnMinus')?.addEventListener('click', function() {
                const input = document.getElementById('bagsInput');
                if (input) {
                    let val = parseInt(input.value) || 1;
                    if (val > 1) input.value = val - 1;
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

                        bloodMarker.on('dragend', function(ev) {
                            const pos = ev.target.getLatLng();
                            document.getElementById('reqLat').value = pos.lat;
                            document.getElementById('reqLng').value = pos.lng;
                        });

                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(function(pos) {
                                const lat = pos.coords.latitude;
                                const lng = pos.coords.longitude;
                                bloodMap.setView([lat, lng], 14);
                                bloodMarker.setLatLng([lat, lng]);
                                document.getElementById('reqLat').value = lat;
                                document.getElementById('reqLng').value = lng;
                            }, function() {
                                try {
                                    const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                                    const cached = raw ? JSON.parse(raw) : null;
                                    if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                                        bloodMap.setView([cached.lat, cached.lng], 14);
                                        bloodMarker.setLatLng([cached.lat, cached.lng]);
                                        document.getElementById('reqLat').value = cached.lat;
                                        document.getElementById('reqLng').value = cached.lng;
                                    }
                                } catch (e) {}
                            }, {
                                enableHighAccuracy: false,
                                timeout: 10000,
                                maximumAge: 300000
                            });
                        }
                    } else {
                        setTimeout(() => bloodMap.invalidateSize(), 200);
                    }
                }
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
                        enableHighAccuracy: false,
                        timeout: 10000,
                        maximumAge: 300000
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