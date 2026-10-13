@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .top-back-btn { width: 40px; height: 40px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.05); display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.02); transition: 0.2s; }
    [data-theme="dark"] .top-back-btn { background: #1c1c1e; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); }
    .donor-list-card { background: #ffffff; border-radius: 16px; padding: 16px; border: 1px solid rgba(0,0,0,0.03); margin-bottom: 12px; }
    [data-theme="dark"] .donor-list-card { background: #1c1c1e; border: 1px solid rgba(255,255,255,0.05); }
    .blood-group-badge { width: 45px; height: 45px; border-radius: 12px; background: rgba(239, 68, 68, 0.08); color: #ef4444; display: flex; justify-content: center; align-items: center; font-size: 1.1rem; font-weight: 800; }
    .select2-container--default .select2-selection--single { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; height: auto; outline: none; }
    [data-theme="dark"] .select2-container--default .select2-selection--single { background-color: #1c1c1e; border-color: #333336; }
    [data-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered { color: #f8fafc; }
    [data-theme="dark"] .select2-dropdown { background-color: #1c1c1e; border-color: #333336; color: #fff; }
    [data-theme="dark"] .select2-search__field { background-color: #2c2c2e; color: #fff; border-color: #444; }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('blood.index') }}" class="top-back-btn" data-turbo="false"><i class="fa-solid fa-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}" style="max-width: 180px;">{{ $titleEn }}</h6>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.8rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-3 py-lg-4">
    <!-- Desktop Page Header & Breadcrumbs (Only on Desktop) -->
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
                <span class="lang" data-en="Blood Bank Overview" data-bn="ব্লাড ব্যাংক ওভারভিউ">ব্লাড ব্যাংক ওভারভিউ</span>
            </a>
        </div>
    </div>

    <!-- Blood Group Filter Pills (Scrollable on mobile) -->
    <div class="filter-pills-scroll mb-3">
        <a href="{{ route('blood.donors', array_merge(request()->except('group', 'page'), [])) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ !request('group') ? 'btn-danger' : 'btn-outline-secondary' }}">
            <span class="lang" data-en="All Groups" data-bn="সব রক্তের গ্রুপ">All Groups</span>
        </a>
        @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
            <a href="{{ route('blood.donors', array_merge(request()->except('group', 'page'), ['group' => $g])) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ request('group') == $g ? 'btn-danger' : 'btn-outline-danger' }}">
                {{ $g }}
            </a>
        @endforeach
    </div>

    <!-- District Selector Form -->
    <form method="GET" action="{{ route('blood.donors') }}" class="card border-0 shadow-sm rounded-4 mb-4 p-2 p-md-3" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.04) !important;">
        @if(request('group'))
            <input type="hidden" name="group" value="{{ request('group') }}">
        @endif
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-8">
                <select name="district" class="form-select rounded-3 py-2" id="districtFilter" onchange="this.form.submit()">
                    <option value="">All Districts (সব জেলা)</option>
                    @foreach($districts as $district)
                        <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 text-end">
                <span class="small text-sub fw-semibold"><i class="fa-solid fa-users me-1"></i> {{ $donors->count() }} Donors Listed</span>
            </div>
        </div>
    </form>

    <div class="row g-3">
        @forelse($donors as $donor)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="donor-list-card h-100 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="blood-group-badge flex-shrink-0">{{ $donor->blood_group }}</div>
                    <div class="flex-grow-1 overflow-hidden">
                        <h6 class="fw-bold mb-1 text-truncate" style="color:var(--text-light)">{{ $donor->name }}</h6>
                        <div class="small opacity-75 text-truncate mb-1"><i class="fa-solid fa-clock-rotate-left text-primary me-1"></i> Donated: {{ $donor->last_donated_text }}</div>
                        <div class="small opacity-75 text-truncate"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $donor->address }}</div>
                    </div>
                    <a href="tel:{{ $donor->phone }}" class="btn btn-danger btn-sm rounded-circle flex-shrink-0" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-phone"></i></a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 opacity-50"><i class="fa-solid fa-droplet-slash fs-1 mb-3"></i><p>No donors found!</p></div>
        @endforelse
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function initDonorsView() {
        if ($.fn.select2 && $('#districtFilter').length) {
            $('#districtFilter').select2({ placeholder: "All Districts", allowClear: true });
        }
    }

    document.addEventListener('turbo:load', initDonorsView);
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initDonorsView();
    }
</script>
@endsection