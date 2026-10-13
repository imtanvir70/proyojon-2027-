@extends('frontend.master')

@section('title', 'Live Traffic Alerts | Proyojon')

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="Traffic Alerts" data-bn="ট্রাফিক অ্যালার্ট" style="max-width: 180px;">Traffic Alerts</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('traffic.create') }}" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3 shadow-none">
            <i class="fa-solid fa-plus me-1"></i> <span class="lang" data-en="Post" data-bn="পোস্ট">Post</span>
        </a>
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
                    <li class="breadcrumb-item"><a href="{{ route('traffic.index') }}" class="text-decoration-none text-sub">Traffic</a></li>
                    <li class="breadcrumb-item active text-warning fw-bold" aria-current="page">Live Alerts</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Community Traffic Updates" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h2>
        </div>
        <div>
            <a href="{{ route('traffic.create') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Traffic Alert" data-bn="ট্রাফিক অ্যালার্ট দিন">ট্রাফিক অ্যালার্ট দিন</span>
            </a>
        </div>
    </div>

    <!-- Desktop Subtitle Banner -->
    <div class="d-none d-lg-block mb-4 p-3 rounded-4" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2);">
        <div class="d-flex align-items-center gap-2 text-warning fw-bold mb-1">
            <i class="fa-solid fa-traffic-light"></i>
            <span class="small lang" data-en="Real-Time Congestion & Road Alerts" data-bn="সরাসরি সড়ক ও ট্রাফিক আপডেট">সরাসরি সড়ক ও ট্রাফিক আপডেট</span>
        </div>
        <p class="text-sub small mb-0 lang" data-en="Citizen-reported road updates for Dhaka & across Bangladesh. Upvote alerts to verify active road conditions." data-bn="নাগরিকদের সরাসরি দেওয়া জ্যাম, দুর্ঘটনা, জলাবদ্ধতা ও সড়ক অবরোধের রিয়েল-টাইম তথ্য। সঠিক তথ্য ভেরিফাই করতে আপভোট দিন।">নাগরিকদের সরাসরি দেওয়া জ্যাম, দুর্ঘটনা, জলাবদ্ধতা ও সড়ক অবরোধের রিয়েল-টাইম তথ্য। সঠিক তথ্য ভেরিফাই করতে আপভোট দিন।</p>
    </div>

    <!-- Filter Pills (Scrollable on Mobile, Wrap on Desktop) & Search -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-2 p-md-3" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.04) !important;">
        <div class="row g-2 align-items-center">
            <div class="col-lg-8">
                <div class="filter-pills-scroll">
                    <a href="{{ route('traffic.index') }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ !$category ? 'btn-dark' : 'btn-outline-secondary' }}">
                        <span class="lang" data-en="All ({{ $categoryCounts['all'] }})" data-bn="সবগুলো ({{ $categoryCounts['all'] }})">সবগুলো ({{ $categoryCounts['all'] }})</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'heavy_traffic']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'heavy_traffic' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
                        <i class="fa-solid fa-car-burst me-1"></i> <span class="lang" data-en="Heavy Traffic ({{ $categoryCounts['heavy_traffic'] }})" data-bn="তীব্র জ্যাম ({{ $categoryCounts['heavy_traffic'] }})">তীব্র জ্যাম ({{ $categoryCounts['heavy_traffic'] }})</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'accident']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'accident' ? 'btn-danger' : 'btn-outline-danger' }}">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> <span class="lang" data-en="Accident ({{ $categoryCounts['accident'] }})" data-bn="দুর্ঘটনা ({{ $categoryCounts['accident'] }})">দুর্ঘটনা ({{ $categoryCounts['accident'] }})</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'road_blocked']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'road_blocked' ? 'btn-dark' : 'btn-outline-dark' }}">
                        <i class="fa-solid fa-ban me-1"></i> <span class="lang" data-en="Road Blocked ({{ $categoryCounts['road_blocked'] }})" data-bn="সড়ক বন্ধ ({{ $categoryCounts['road_blocked'] }})">সড়ক বন্ধ ({{ $categoryCounts['road_blocked'] }})</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'waterlogging']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'waterlogging' ? 'btn-info text-white' : 'btn-outline-info' }}">
                        <i class="fa-solid fa-water me-1"></i> <span class="lang" data-en="Waterlogging ({{ $categoryCounts['waterlogging'] }})" data-bn="জলাবদ্ধতা ({{ $categoryCounts['waterlogging'] }})">জলাবদ্ধতা ({{ $categoryCounts['waterlogging'] }})</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'vip_movement']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'vip_movement' ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="fa-solid fa-shield-halved me-1"></i> <span class="lang" data-en="VIP Movement ({{ $categoryCounts['vip_movement'] }})" data-bn="ভিআইপি ({{ $categoryCounts['vip_movement'] }})">ভিআইপি ({{ $categoryCounts['vip_movement'] }})</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <form action="{{ route('traffic.index') }}" method="GET" class="d-flex gap-2">
                    @if($category) <input type="hidden" name="category" value="{{ $category }}"> @endif
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="সড়ক বা এলাকার নাম..." data-en-placeholder="Search road or location...">
                        <button class="btn btn-warning" type="submit"><span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alert Cards Feed -->
    <div class="row g-4">
        @forelse($alerts as $alert)
            @php
                $badgeClass = match($alert->category) {
                    'heavy_traffic' => 'bg-warning text-dark',
                    'accident' => 'bg-danger text-white',
                    'road_blocked' => 'bg-dark text-white',
                    'waterlogging' => 'bg-info text-white',
                    'vip_movement' => 'bg-primary text-white',
                    default => 'bg-secondary text-white'
                };
                $catEn = ucfirst(str_replace('_', ' ', $alert->category));
                $catBn = match($alert->category) {
                    'heavy_traffic' => 'তীব্র জ্যাম',
                    'accident' => 'দুর্ঘটনা',
                    'road_blocked' => 'সড়ক বন্ধ',
                    'waterlogging' => 'জলাবদ্ধতা',
                    'vip_movement' => 'ভিআইপি মুভমেন্ট',
                    default => $alert->category
                };
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 d-flex flex-column justify-content-between" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.04) !important;">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge {{ $badgeClass }} rounded-pill px-3 py-1 small fw-bold">
                                <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                            </span>
                            <span class="text-sub small fw-medium" title="Expires at {{ $alert->expires_at->format('h:i A') }}">
                                <i class="fa-regular fa-clock me-1"></i> {{ $alert->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2">{{ $alert->road_name }}</h5>
                        <p class="text-sub small mb-3">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $alert->city }}
                        </p>

                        @if($alert->note)
                            <div class="p-3 rounded-3 mb-3 small" style="background: rgba(0,0,0,0.03);">
                                {{ $alert->note }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold upvote-btn" data-id="{{ $alert->id }}" onclick="upvoteAlert({{ $alert->id }}, this)">
                            <i class="fa-solid fa-thumbs-up me-1"></i> <span class="upvote-count">{{ $alert->upvotes }}</span> <span class="lang" data-en="Verified" data-bn="ভেরিফাইড">ভেরিফাইড</span>
                        </button>

                        @if($alert->lat && $alert->lng)
                            <a href="https://www.google.com/maps?q={{ $alert->lat }},{{ $alert->lng }}" target="_blank" class="btn btn-light btn-sm rounded-pill px-3 text-sub">
                                <i class="fa-solid fa-map-location-dot me-1"></i> <span class="lang" data-en="Map" data-bn="ম্যাপ">ম্যাপ</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="p-5 rounded-4 mx-auto" style="max-width: 480px; background: rgba(0,0,0,0.02);">
                    <i class="fa-solid fa-road-circle-check text-success display-3 mb-3"></i>
                    <h4 class="fw-bold lang" data-en="Roads are Clear!" data-bn="সড়ক স্বাভাবিক রয়েছে!">সড়ক স্বাভাবিক রয়েছে!</h4>
                    <p class="text-sub small mb-4 lang" data-en="No active traffic congestions or disruptions reported under this category." data-bn="এই ক্যাটাগরিতে কোনো তীব্র জ্যাম বা সড়ক বিঘ্নতার রিপোর্ট পাওয়া যায়নি।">এই ক্যাটাগরিতে কোনো তীব্র জ্যাম বা সড়ক বিঘ্নতার রিপোর্ট পাওয়া যায়নি।</p>
                    <a href="{{ route('traffic.create') }}" class="btn btn-warning rounded-pill px-4 fw-bold">
                        <span class="lang" data-en="Report Traffic Issue" data-bn="নতুন ট্রাফিক রিপোর্ট দিন">নতুন ট্রাফিক রিপোর্ট দিন</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $alerts->links() }}
    </div>

    <!-- Mobile Floating Action Button (FAB) -->
    <a href="{{ route('traffic.create') }}" class="mobile-fab btn btn-warning d-lg-none" title="Post Traffic Alert">
        <i class="fa-solid fa-plus fs-4 text-dark"></i>
    </a>
</div>

<script>
    function upvoteAlert(id, btnEl) {
        btnEl.disabled = true;
        let isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        fetch("{{ url('/traffic') }}/" + id + "/upvote", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        })
        .then(res => {
            if (res.status === 401) {
                Swal.fire({
                    icon: 'info',
                    title: isBn ? 'লগইন প্রয়োজন' : 'Login Required',
                    text: isBn ? 'ট্রাফিক আপভোট দিতে অনুগ্রহ করে প্রথমে লগইন করুন।' : 'Please log in to upvote traffic alerts.',
                    confirmButtonText: isBn ? 'লগইন করুন' : 'Log In',
                    confirmButtonColor: '#f59e0b',
                    showCancelButton: true,
                    cancelButtonText: isBn ? 'বাতিল' : 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('login') }}";
                    }
                });
                return null;
            }
            return res.json();
        })
        .then(data => {
            if (data && data.status === 'success') {
                btnEl.querySelector('.upvote-count').textContent = data.upvotes;
                btnEl.classList.remove('btn-outline-primary');
                btnEl.classList.add('btn-primary', 'text-white');
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            btnEl.disabled = false;
        });
    }
</script>
@endsection

