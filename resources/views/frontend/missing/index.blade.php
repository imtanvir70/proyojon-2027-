@extends('frontend.master')

@section('title', 'Emergency Missing Network (জরুরি সন্ধান) | Proyojon')

@section('header')
<div class="d-flex align-items-center justify-content-between w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="Missing Radar" data-bn="সন্ধান নেটওয়ার্ক" style="max-width: 180px;">Missing Radar</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('missing.create') }}" class="btn btn-danger btn-sm rounded-pill fw-bold text-white px-3 shadow-none">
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
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Missing Radar</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0 lang" data-en="Missing Persons & Vehicle Trace" data-bn="হারিয়ে যাওয়া ব্যক্তি ও বস্তু সন্ধান">হারিয়ে যাওয়া ব্যক্তি ও বস্তু সন্ধান</h2>
        </div>
        <div>
            <a href="{{ route('missing.create') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold text-white shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Missing Report" data-bn="সন্ধান রিপোর্ট দিন">সন্ধান রিপোর্ট দিন</span>
            </a>
        </div>
    </div>

    <!-- Desktop Subtitle Banner -->
    <div class="d-none d-lg-block mb-4 p-3 rounded-4" style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2);">
        <div class="d-flex align-items-center gap-2 text-danger fw-bold mb-1">
            <i class="fa-solid fa-bullhorn"></i>
            <span class="small lang" data-en="Emergency Citizen Search Network" data-bn="জাতীয় জরুরি সন্ধান নেটওয়ার্ক">জাতীয় জরুরি সন্ধান নেটওয়ার্ক</span>
        </div>
        <p class="text-sub small mb-0 lang" data-en="Crowdsourced emergency search for missing persons, Alzheimer patients, stolen vehicles, and lost pets." data-bn="হারিয়ে যাওয়া মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া যানবাহন এবং পোষা প্রাণীর সন্ধানে একতাবদ্ধ নাগরিক প্ল্যাটফর্ম।">হারিয়ে যাওয়া মানুষ, ডিমেনশিয়া রোগী, চুরি হওয়া যানবাহন এবং পোষা প্রাণীর সন্ধানে একতাবদ্ধ নাগরিক প্ল্যাটফর্ম।</p>
    </div>

    <!-- Filters & Search (Scrollable on Mobile, Wrap on Desktop) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-2 p-md-3" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.04) !important;">
        <div class="row g-2 align-items-center">
            <div class="col-lg-8">
                <div class="filter-pills-scroll">
                    <a href="{{ route('missing.index') }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ !$category ? 'btn-dark' : 'btn-outline-secondary' }}">
                        <span class="lang" data-en="All ({{ $categoryCounts['all'] }})" data-bn="সবগুলো ({{ $categoryCounts['all'] }})">সবগুলো ({{ $categoryCounts['all'] }})</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'person']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'person' ? 'btn-danger' : 'btn-outline-danger' }}">
                        <i class="fa-solid fa-user me-1"></i> <span class="lang" data-en="Person ({{ $categoryCounts['person'] }})" data-bn="ব্যক্তি ({{ $categoryCounts['person'] }})">ব্যক্তি ({{ $categoryCounts['person'] }})</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'vehicle']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'vehicle' ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="fa-solid fa-motorcycle me-1"></i> <span class="lang" data-en="Vehicle ({{ $categoryCounts['vehicle'] }})" data-bn="যানবাহন ({{ $categoryCounts['vehicle'] }})">যানবাহন ({{ $categoryCounts['vehicle'] }})</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'pet']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'pet' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
                        <i class="fa-solid fa-paw me-1"></i> <span class="lang" data-en="Pet ({{ $categoryCounts['pet'] }})" data-bn="পোষা প্রাণী ({{ $categoryCounts['pet'] }})">পোষা প্রাণী ({{ $categoryCounts['pet'] }})</span>
                    </a>
                    <a href="{{ route('missing.index', ['category' => 'valuable']) }}" class="btn btn-sm rounded-pill flex-shrink-0 {{ $category == 'valuable' ? 'btn-info text-white' : 'btn-outline-info' }}">
                        <i class="fa-solid fa-gem me-1"></i> <span class="lang" data-en="Valuable ({{ $categoryCounts['valuable'] }})" data-bn="মূল্যবান বস্তু ({{ $categoryCounts['valuable'] }})">মূল্যবান বস্তু ({{ $categoryCounts['valuable'] }})</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <form action="{{ route('missing.index') }}" method="GET" class="d-flex gap-2">
                    @if($category) <input type="hidden" name="category" value="{{ $category }}"> @endif
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="নাম, রেজিঃ বা এলাকা..." data-en-placeholder="Name, reg no, or location...">
                        <button class="btn btn-danger" type="submit"><span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Missing Grid Cards -->
    <div class="row g-4">
        @forelse($alerts as $alert)
            @php
                $catEn = ucfirst($alert->category);
                $catBn = match($alert->category) {
                    'person' => 'ব্যক্তি',
                    'vehicle' => 'যানবাহন',
                    'pet' => 'পোষা প্রাণী',
                    'valuable' => 'মূল্যবান বস্তু',
                    default => $alert->category
                };
                $iconClass = match($alert->category) {
                    'person' => 'fa-user text-danger',
                    'vehicle' => 'fa-motorcycle text-primary',
                    'pet' => 'fa-paw text-warning',
                    'valuable' => 'fa-gem text-info',
                    default => 'fa-circle-question text-secondary'
                };
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 d-flex flex-column justify-content-between" style="background: var(--nav-bg); border: 1px solid rgba(0,0,0,0.05) !important;">
                    <div>
                        <!-- Header Badges -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 small fw-bold">
                                <i class="fa-solid {{ $iconClass }} me-1"></i>
                                <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                            </span>
                            @if($alert->reward)
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">
                                    <i class="fa-solid fa-award me-1"></i> {{ $alert->reward }}
                                </span>
                            @endif
                        </div>

                        <!-- Photo or Default Icon Avatar -->
                        <div class="d-flex gap-3 align-items-start mb-3">
                            @if($alert->photo_path)
                                <img src="{{ asset($alert->photo_path) }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 72px; height: 72px;" alt="{{ $alert->title }}">
                            @else
                                <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 72px; height: 72px; background: rgba(239, 68, 68, 0.08); border: 1px dashed rgba(239, 68, 68, 0.3);">
                                    <i class="fa-solid {{ $iconClass }} fs-2"></i>
                                </div>
                            @endif

                            <div>
                                <h5 class="fw-bold mb-1 text-truncate-2" style="font-size: 1.05rem;">
                                    <a href="{{ route('missing.show', $alert->id) }}" class="text-decoration-none text-reset">
                                        {{ $alert->title }}
                                    </a>
                                </h5>
                                <p class="text-sub small mb-0">
                                    <i class="fa-regular fa-clock me-1"></i> {{ $alert->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        @if($alert->identifier)
                            <p class="text-sub small mb-2 text-truncate-2" style="line-height: 1.5;">
                                <strong><span class="lang" data-en="Identifier:" data-bn="চিহ্ন:">চিহ্ন:</span></strong> {{ $alert->identifier }}
                            </p>
                        @endif

                        <p class="text-sub small mb-3">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                            <strong><span class="lang" data-en="Last seen:" data-bn="সর্বশেষ অবস্থান:">সর্বশেষ অবস্থান:</span></strong> {{ $alert->last_seen_location }}
                        </p>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-top d-flex gap-2 align-items-center">
                        <a href="tel:{{ $alert->contact_phone }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                            <i class="fa-solid fa-phone me-1"></i> <span class="lang" data-en="Call Contact" data-bn="কল দিন">কল দিন</span>
                        </a>

                        <a href="{{ route('missing.show', $alert->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold flex-grow-1 text-center">
                            <span class="lang" data-en="Details & Sightings" data-bn="বিস্তারিত ও সন্ধান">বিস্তারিত ও সন্ধান</span>
                            @if($alert->sightings->count() > 0)
                                <span class="badge bg-white text-danger rounded-pill ms-1">{{ $alert->sightings->count() }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="p-5 rounded-4 mx-auto" style="max-width: 480px; background: rgba(0,0,0,0.02);">
                    <i class="fa-solid fa-shield-heart text-success display-3 mb-3"></i>
                    <h4 class="fw-bold lang" data-en="No Active Missing Reports" data-bn="কোনো নিখোঁজ রিপোর্ট নেই">কোনো নিখোঁজ রিপোর্ট নেই</h4>
                    <p class="text-sub small mb-4 lang" data-en="All reported persons and valuables under this category are resolved or currently accounted for." data-bn="এই ক্যাটাগরিতে বর্তমানে কোনো সক্রিয় নিখোঁজ রিপোর্ট নেই।">এই ক্যাটাগরিতে বর্তমানে কোনো সক্রিয় নিখোঁজ রিপোর্ট নেই।</p>
                    <a href="{{ route('missing.create') }}" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <span class="lang" data-en="Post Missing Report" data-bn="জরুরি সন্ধান পোস্ট করুন">জরুরি সন্ধান পোস্ট করুন</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $alerts->links() }}
    </div>

    <!-- Mobile Floating Action Button (FAB) -->
    <a href="{{ route('missing.create') }}" class="mobile-fab btn btn-danger d-lg-none" title="Post Missing Report">
        <i class="fa-solid fa-plus fs-4"></i>
    </a>
</div>
@endsection

