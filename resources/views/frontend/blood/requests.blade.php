@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
<style>
    .top-back-btn { width: 40px; height: 40px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.05); display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; transition: 0.2s; }
    [data-theme="dark"] .top-back-btn { background: #1c1c1e; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); }
    .req-card { background: #ffffff; border: 1px solid rgba(239, 68, 68, 0.1); border-radius: 16px; padding: 18px; margin-bottom: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    [data-theme="dark"] .req-card { background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.2); }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('blood.index') }}" class="top-back-btn" data-turbo="false"><i class="fa-solid fa-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}" style="max-width: 180px;">{{ $titleEn }}</h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('blood.request.create') }}" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-none">
            <i class="fa-solid fa-plus me-1"></i> <span class="lang" data-en="Post" data-bn="পোস্ট">Post</span>
        </a>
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
            <a href="{{ route('blood.request.create') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Urgent Request" data-bn="রক্তের আবেদন করুন">রক্তের আবেদন করুন</span>
            </a>
            <a href="{{ url('/blood') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> <span class="lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">ব্লাড ব্যাংক</span>
            </a>
        </div>
    </div>

    <div class="row g-3">
        @forelse($requests as $req)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="req-card h-100 d-flex flex-column justify-content-between shadow-sm">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-danger fs-6 px-3 rounded-pill">{{ $req->blood_group }}</span>
                        <small class="fw-bold text-danger"><i class="fa-solid fa-droplet me-1"></i>{{ $req->bags_needed }} Bags Needed</small>
                    </div>
                    <h5 class="fw-bold mb-1 text-main">{{ $req->hospital_name }}</h5>
                    <div class="small opacity-75 mb-1"><i class="fa-solid fa-user me-1"></i> Patient: {{ $req->patient_name }}</div>
                    @if($req->note)
                    <div class="small opacity-75 mb-3 bg-light p-2 rounded text-dark"><i class="fa-solid fa-note-sticky me-1"></i> {{ $req->note }}</div>
                    @endif
                </div>
                <div class="d-flex gap-2 mt-3 pt-3 border-top">
                    <a href="tel:{{ $req->phone }}" class="btn btn-danger w-100 rounded-pill fw-bold"><i class="fa-solid fa-phone me-1"></i> Contact</a>
                    @if($req->lat && $req->lng)
                    <a href="https://maps.google.com/maps?q={{ $req->lat }},{{ $req->lng }}" target="_blank" class="btn btn-outline-secondary rounded-pill px-3"><i class="fa-solid fa-map-location-dot"></i></a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 opacity-50"><i class="fa-solid fa-file-circle-xmark fs-1 mb-3"></i><p>No active requests found!</p></div>
        @endforelse
    </div>

    <!-- Mobile Floating Action Button (FAB) -->
    <a href="{{ route('blood.request.create') }}" class="mobile-fab btn btn-danger d-lg-none" title="Post Urgent Blood Request">
        <i class="fa-solid fa-plus fs-4"></i>
    </a>
</div>
@endsection