@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .top-back-btn { width: 42px; height: 42px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.04); display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03); transition: 0.2s; }
    [data-theme="dark"] .top-back-btn { background: #18181b; color: #f8fafc; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 4px 15px rgba(0,0,0,0.4); }
    
    .premium-hero { background: linear-gradient(135deg, #e11d48 0%, #ef4444 100%); border-radius: 24px; padding: 24px; color: white; position: relative; overflow: hidden; box-shadow: 0 15px 30px rgba(225, 29, 72, 0.25); margin-top: 10px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.2); }
    [data-theme="dark"] .premium-hero { box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4); border: 1px solid rgba(255,255,255,0.05); }
    .hero-bg-icon { position: absolute; right: -15px; top: -15px; font-size: 8rem; opacity: 0.1; transform: rotate(-15deg); }
    .hero-glass-box { background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 16px; padding: 12px; text-align: center; flex: 1; box-shadow: inset 0 2px 10px rgba(255,255,255,0.1); }
    
    .action-btn-wrapper { display: flex; gap: 12px; margin-bottom: 30px; }
    .action-btn-modern { flex: 1; border-radius: 18px; font-weight: 800; padding: 16px 10px; font-size: 0.95rem; transition: 0.2s; display: flex; justify-content: center; align-items: center; gap: 10px; text-decoration: none; border: none; position: relative; overflow: hidden; }
    .btn-req-modern { background: #ffffff; color: #e11d48; box-shadow: 0 8px 20px rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.15); }
    [data-theme="dark"] .btn-req-modern { background: rgba(225, 29, 72, 0.1); color: #ff7675; border: 1px solid rgba(255, 77, 77, 0.2); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3); backdrop-filter: blur(10px); }
    .btn-don-modern { background: linear-gradient(135deg, #0f172a 0%, #334155 100%); color: #ffffff; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); }
    [data-theme="dark"] .btn-don-modern { background: linear-gradient(135deg, #1f1f23 0%, #2c2c2e 100%); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3); }
    .action-btn-modern:active { transform: scale(0.96); }
    .action-btn-modern i { font-size: 1.3rem; }

    .blood-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 30px; }
    .blood-card { background: #ffffff; border-radius: 20px; padding: 16px 8px; text-align: center; border: 1px solid rgba(0,0,0,0.03); box-shadow: 0 6px 15px rgba(0,0,0,0.03); transition: 0.3s; }
    [data-theme="dark"] .blood-card { background: #18181b; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 6px 15px rgba(0,0,0,0.3); }
    .bg-circle { width: 48px; height: 48px; border-radius: 14px; background: rgba(225, 29, 72, 0.08); color: #e11d48; display: flex; justify-content: center; align-items: center; font-size: 1.25rem; font-weight: 900; margin: 0 auto 10px auto; transition: 0.3s; border: 1px solid rgba(225, 29, 72, 0.05); }
    [data-theme="dark"] .bg-circle { background: rgba(255, 77, 77, 0.1); color: #ff7675; border-color: rgba(255, 77, 77, 0.15); }
    .bg-count { font-size: 0.75rem; font-weight: 700; color: #64748b; }
    [data-theme="dark"] .bg-count { color: #94a3b8; }

    .section-heading { font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
    [data-theme="dark"] .section-heading { color: #f8fafc; }

    .pulse-dot { display: inline-block; width: 10px; height: 10px; background-color: #ef4444; border-radius: 50%; margin-right: 6px; position: relative; }
    .pulse-dot::after { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: #ef4444; border-radius: 50%; animation: pulse-animation 1.5s infinite; }
    @keyframes pulse-animation { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(2.5); opacity: 0; } }

    .req-card-modern { background: #ffffff; border-radius: 20px; padding: 18px; margin-bottom: 14px; box-shadow: 0 6px 25px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.03); position: relative; overflow: hidden; }
    .req-card-modern::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #e11d48; border-radius: 20px 0 0 20px; }
    [data-theme="dark"] .req-card-modern { background: #18181b; border: 1px solid rgba(255,255,255,0.06); box-shadow: 0 6px 25px rgba(0,0,0,0.3); }

    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; }
    
    .req-title { color: #0f172a; line-height: 1.4; }
    [data-theme="dark"] .req-title { color: #f8fafc; }
    .req-sub { color: #64748b; font-weight: 600; }
    [data-theme="dark"] .req-sub { color: #94a3b8; }

    .req-contact-btn { background: #0f172a; color: #ffffff; transition: 0.2s; border: none; }
    [data-theme="dark"] .req-contact-btn { background: #27272a; color: #f8fafc; border: 1px solid rgba(255,255,255,0.1); }
    .req-map-btn { border: 1px solid #e11d48; color: #e11d48; background: rgba(225, 29, 72, 0.05); transition: 0.2s; }
    [data-theme="dark"] .req-map-btn { border: 1px solid rgba(255, 77, 77, 0.4); color: #ff7675; background: rgba(255, 77, 77, 0.1); }

    .donor-card-modern { background: #ffffff; border-radius: 20px; padding: 16px; border: 1px solid rgba(0,0,0,0.03); margin-bottom: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; align-items: center; gap: 14px; transition: 0.2s; }
    [data-theme="dark"] .donor-card-modern { background: #18181b; border: 1px solid rgba(255,255,255,0.06); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
    .donor-avatar { width: 50px; height: 50px; border-radius: 16px; background: rgba(225, 29, 72, 0.08); color: #e11d48; display: flex; justify-content: center; align-items: center; font-size: 1.3rem; font-weight: 800; flex-shrink: 0; border: 1px solid rgba(225, 29, 72, 0.05); }
    [data-theme="dark"] .donor-avatar { background: rgba(255, 77, 77, 0.1); color: #ff7675; border-color: rgba(255, 77, 77, 0.15); }
    .contact-btn-circle { width: 42px; height: 42px; border-radius: 50%; background: #f1f5f9; color: #0f172a; display: flex; justify-content: center; align-items: center; text-decoration: none; font-size: 1.1rem; transition: 0.2s; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.02); }
    [data-theme="dark"] .contact-btn-circle { background: #27272a; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); }
    
    .view-all-link { background: rgba(225, 29, 72, 0.08); color: #e11d48; padding: 6px 16px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-decoration: none; transition: 0.2s; border: 1px solid rgba(225, 29, 72, 0.05); }
    [data-theme="dark"] .view-all-link { background: rgba(255, 77, 77, 0.1); color: #ff7675; border-color: rgba(255, 77, 77, 0.15); }

    .form-control, .form-select { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px 18px; font-size: 0.95rem; font-weight: 500; }
    [data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background: #18181b; border-color: #333336; color: #f8fafc; }
    .form-label { font-weight: 700; color: #0f172a; margin-bottom: 8px; font-size: 0.9rem; }
    [data-theme="dark"] .form-label { color: #e2e8f0; }

    @media (min-width: 992px) {
        .blood-grid { grid-template-columns: repeat(8, 1fr) !important; }
        .premium-hero { padding: 35px 40px; margin-top: 15px; }
        .action-btn-wrapper { max-width: 500px; }
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false"><i class="fa-solid fa-arrow-left"></i></a>
        <h5 class="fw-bold mb-0 text-capitalize section-title lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleEn }}</h5>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.8rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <!-- Desktop Breadcrumbs (≥ 992px) -->
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-sub">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-sub">Home</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Blood Network</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Emergency Blood Network" data-bn="জরুরি রক্তদান নেটওয়ার্ক">জরুরি রক্তদান নেটওয়ার্ক</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('blood.request.create') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Request" data-bn="রক্তের আবেদন">রক্তের আবেদন</span>
            </a>
            <button class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#beDonorModal">
                <i class="fa-solid fa-heart"></i>
                <span class="lang" data-en="Be a Donor" data-bn="রক্তদাতা হন">রক্তদাতা হন</span>
            </button>
        </div>
    </div>

<div class="premium-hero">
    <i class="fa-solid fa-hand-holding-droplet hero-bg-icon"></i>
    <div class="position-relative z-1">
        <h4 class="fw-bold mb-1 lang" data-en="Give the gift of life" data-bn="জীবন বাঁচানোর উপহার দিন">Give the gift of life</h4>
        <p class="small opacity-75 mb-3 lang" data-en="Your donation can save up to 3 lives." data-bn="আপনার এক ব্যাগ রক্ত ৩ জনের জীবন বাঁচাতে পারে।">Your donation can save up to 3 lives.</p>
        
        <div class="d-flex gap-3">
            <div class="hero-glass-box">
                <h3 class="fw-900 mb-0">{{ $eligibleDonors->count() + $groupCounts['A+'] }}</h3>
                <div class="small fw-semibold opacity-75 lang" data-en="Ready Donors" data-bn="প্রস্তুত দাতা">Ready Donors</div>
            </div>
            <div class="hero-glass-box">
                <h3 class="fw-900 mb-0">{{ $recentRequests->count() }}</h3>
                <div class="small fw-semibold opacity-75 lang" data-en="Live Requests" data-bn="লাইভ রিকোয়েস্ট">Live Requests</div>
            </div>
        </div>
    </div>
</div>

<div class="action-btn-wrapper">
    <a href="{{ route('blood.request.create') }}" class="action-btn-modern btn-req-modern">
        <i class="fa-solid fa-truck-medical"></i> <span class="lang" data-en="Request Blood" data-bn="রক্তের রিকোয়েস্ট">Request Blood</span>
    </a>
    @auth
        <button data-bs-toggle="modal" data-bs-target="#beDonorModal" class="action-btn-modern btn-don-modern">
            <i class="fa-solid fa-heart-pulse"></i> <span class="lang" data-en="Be a Donor" data-bn="রক্তদাতা হোন">Be a Donor</span>
        </button>
    @else
        <a href="{{ route('login') }}" class="action-btn-modern btn-don-modern">
            <i class="fa-solid fa-heart-pulse"></i> <span class="lang" data-en="Be a Donor" data-bn="রক্তদাতা হোন">Be a Donor</span>
        </a>
    @endauth
</div>

<div class="section-heading">
    <span class="lang" data-en="Blood Groups" data-bn="রক্তের গ্রুপ">Blood Groups</span>
</div>

<div class="blood-grid">
    @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
    <div class="blood-card">
        <div class="bg-circle">{{ $group }}</div>
        <div class="bg-count">{{ $groupCounts[$group] }} <span class="lang" data-en="Donors" data-bn="দাতা">Donors</span></div>
    </div>
    @endforeach
</div>

<div class="row g-4 pb-5">
    <div class="col-12 col-lg-6">
        <div class="section-heading mt-2">
            <div class="d-flex align-items-center">
                <span class="pulse-dot"></span>
                <span class="lang" data-en="Live Requests" data-bn="লাইভ রিকোয়েস্ট">Live Requests</span>
            </div>
            <a href="{{ route('blood.requests') }}" class="view-all-link lang" data-en="View All" data-bn="সব দেখুন">View All</a>
        </div>
        <div class="mb-4">
            @forelse($recentRequests as $req)
            <div class="req-card-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="pe-2 flex-grow-1">
                        <h6 class="fw-bold mb-2 text-truncate-2 req-title">{{ $req->hospital_name }}</h6>
                        <div class="small d-flex align-items-center gap-3 mb-1 req-sub">
                            <span><i class="fa-solid fa-user me-1 text-primary opacity-75"></i> {{ $req->patient_name }}</span>
                            <span><i class="fa-solid fa-clock-rotate-left me-1 text-warning opacity-75"></i> {{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0 ms-2">
                        <span class="badge bg-danger fs-6 mb-1 rounded-pill px-3">{{ $req->blood_group }}</span>
                        <div class="small fw-bold text-danger">{{ $req->bags_needed }} Bags</div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3 pt-3 border-top border-secondary border-opacity-10">
                    <a href="tel:{{ $req->phone }}" class="btn req-contact-btn flex-grow-1 rounded-pill py-2 fw-bold text-decoration-none" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-phone me-1"></i> Contact
                    </a>
                    @if($req->lat && $req->lng)
                    <a href="https://maps.google.com/maps?q={{ $req->lat }},{{ $req->lng }}" target="_blank" class="btn req-map-btn flex-shrink-0 rounded-pill py-2 px-3 fw-bold text-decoration-none" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-map-location-dot me-1"></i> Map
                    </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-muted small lang" data-en="No live requests in last 24h." data-bn="গত ২৪ ঘণ্টায় কোনো রিকোয়েস্ট নেই।">No live requests in last 24h.</div>
            @endforelse
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="section-heading mt-2">
            <span class="lang" data-en="Ready Donors" data-bn="প্রস্তুত রক্তদাতা">Ready Donors</span>
            <a href="{{ route('blood.donors') }}" class="view-all-link lang" data-en="View All" data-bn="সব দেখুন">View All</a>
        </div>
        <div>
            @foreach($eligibleDonors as $donor)
            <div class="donor-card-modern">
                <div class="donor-avatar">{{ $donor->blood_group }}</div>
                <div class="flex-grow-1 overflow-hidden">
                    <h6 class="fw-bold mb-1 text-truncate req-title">{{ $donor->name }}</h6>
                    <div class="small text-truncate req-sub"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $donor->address }}</div>
                </div>
                <a href="tel:{{ $donor->phone }}" class="contact-btn-circle"><i class="fa-solid fa-phone"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="modal fade bottom-sheet-mobile" id="beDonorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg map-modal-content" style="background: var(--bg-light); color: var(--text-light)">
            <div class="sheet-drag-handle d-md-none"></div>
            <div class="modal-header border-0 py-2 py-md-3">
                <h6 class="modal-title fw-bold mb-0 lang" data-en="Register as Donor" data-bn="রক্তদাতা হিসেবে যুক্ত হোন">Register as Donor</h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 p-md-4">
                <form id="donorRegisterForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label lang" data-en="Full Name" data-bn="আপনার নাম">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label lang" data-en="Blood Group" data-bn="রক্তের গ্রুপ">Blood Group</label>
                            <select name="blood_group" class="form-select" required>
                                <option value="A+">A+</option><option value="A-">A-</option><option value="B+">B+</option><option value="B-">B-</option><option value="O+">O+</option><option value="O-">O-</option><option value="AB+">AB+</option><option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label lang" data-en="Last Donated" data-bn="শেষ রক্তদান">Last Donated</label>
                            <input type="date" name="last_donation_date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block lang" data-en="District" data-bn="জেলা নির্বাচন করুন">District</label>
                        <select name="address" id="districtSelect" class="form-select" style="width: 100%;" required>
                            <option value=""></option>
                            @foreach($districts as $district)
                                <option value="{{ $district }}">{{ $district }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label lang" data-en="Phone Number" data-bn="ফোন নাম্বার">Phone Number</label>
                        <input type="number" name="phone" class="form-control" required placeholder="01XXXXXXXXX">
                    </div>
                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-3 fw-bold shadow-sm" id="registerBtn">
                        <i class="fa-solid fa-check-circle me-1"></i> <span class="lang" data-en="Submit" data-bn="সাবমিট করুন">Submit</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Floating Action Button (FAB) -->
<a href="{{ route('blood.request.create') }}" class="mobile-fab btn btn-danger d-lg-none" title="Post Blood Request">
    <i class="fa-solid fa-plus fs-4"></i>
</a>
</div>
@endsection

@section('js')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function initBloodIndex() {
        if (typeof changeLang === 'function') {
            changeLang(localStorage.getItem('app_lang') || 'bn');
        }
        if ($.fn.select2 && $('#districtSelect').length) {
            $('#districtSelect').select2({ dropdownParent: $('#beDonorModal'), placeholder: "Select District", allowClear: true });
        }
    }

    $(document).off('submit.donorRegister', '#donorRegisterForm').on('submit.donorRegister', '#donorRegisterForm', function(e) {
        e.preventDefault();
        let btn = $('#registerBtn');
        let originalText = btn.html();
        btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Please Wait...').prop('disabled', true);
        $.ajax({
            url: "{{ route('blood.donor.store') }}", type: "POST", data: $(this).serialize(),
            success: function(response) {
                btn.html(originalText).prop('disabled', false);
                if(response.status === 'success') {
                    Swal.fire({icon: 'success', title: 'Success', text: response.message, confirmButtonColor: '#ef4444'}).then(() => location.reload());
                } else {
                    Swal.fire({icon: 'error', title: 'Error', text: response.message, confirmButtonColor: '#ef4444'});
                }
            },
            error: function(xhr) {
                btn.html(originalText).prop('disabled', false);
                if (xhr.status === 401) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'লগইন আবশ্যক',
                        text: 'রক্তদাতা হিসেবে যুক্ত হতে অনুগ্রহ করে প্রথমে লগইন করুন।',
                        confirmButtonText: 'লগইন করুন',
                        confirmButtonColor: '#ef4444',
                        showCancelButton: true,
                        cancelButtonText: 'বাতিল'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('login') }}";
                        }
                    });
                } else {
                    Swal.fire({icon: 'error', title: 'ত্রুটি', text: 'একটি সমস্যা হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন।', confirmButtonColor: '#ef4444'});
                }
            }
        });
    });

    document.addEventListener('turbo:load', initBloodIndex);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initBloodIndex();
    }
</script>
@endsection