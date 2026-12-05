@extends('frontend.master')
@section('title', 'Live Traffic Alerts | Proyojon')

@section('css')
<style>
    .traffic-hero-header {
        background: linear-gradient(135deg, #ffffff 0%, #fffbeb 55%, #fef2f2 100%);
        border: 1px solid rgba(245, 158, 11, 0.22);
        border-radius: 20px;
        padding: 16px 20px;
        box-shadow: 0 8px 26px -10px rgba(245, 158, 11, 0.16);
        position: relative;
        overflow: hidden;
    }
    .traffic-hero-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ef4444 0%, #f59e0b 50%, #10b981 100%);
    }
    [data-theme="dark"] .traffic-hero-header {
        background: linear-gradient(135deg, #151922 0%, #1d1b16 60%, #1f1618 100%);
        border-color: rgba(245, 158, 11, 0.2);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
    }
    .traffic-lights-dots {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(15, 23, 42, 0.06);
        padding: 4px 9px;
        border-radius: 999px;
    }
    [data-theme="dark"] .traffic-lights-dots {
        background: rgba(255, 255, 255, 0.08);
    }
    .traffic-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .traffic-dot.red { background: #ef4444; box-shadow: 0 0 6px rgba(239, 68, 68, 0.6); }
    .traffic-dot.amber { background: #f59e0b; box-shadow: 0 0 6px rgba(245, 158, 11, 0.6); }
    .traffic-dot.green { background: #10b981; box-shadow: 0 0 6px rgba(16, 185, 129, 0.6); }
    .traffic-hero-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 8px 18px -4px rgba(245, 158, 11, 0.42);
        flex-shrink: 0;
    }
    .traffic-page-title {
        font-size: 1.38rem;
        line-height: 1.35;
        letter-spacing: -0.01em;
    }

    .traffic-sticky-header {
        position: sticky;
        top: 66px;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        margin: 0 0 22px 0;
        padding: 12px 18px;
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.07);
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .traffic-sticky-header {
        background: rgba(21, 25, 34, 0.94);
        border-color: rgba(255, 255, 255, 0.07);
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45);
    }

    .traffic-cat-pill {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #334155;
        height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .traffic-cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .traffic-cat-pill.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
        box-shadow: none;
    }
    .traffic-cat-pill .badge {
        font-size: 0.7rem;
        padding: 2px 7px;
    }
    .traffic-cat-pill.active .badge {
        background: #ffffff !important;
        color: #0f172a !important;
    }
    [data-theme="dark"] .traffic-cat-pill {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.07);
        color: #cbd5e1;
    }
    [data-theme="dark"] .traffic-cat-pill:hover {
        background: #252c3b;
        color: #ffffff;
    }
    [data-theme="dark"] .traffic-cat-pill.active {
        background: #f59e0b;
        border-color: #f59e0b;
        color: #0f172a;
    }
    [data-theme="dark"] .traffic-cat-pill.active .badge {
        background: #0f172a !important;
        color: #f59e0b !important;
    }

    .toolbar-control-38 {
        height: 38px !important;
        border-radius: 999px !important;
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
    }
    [data-theme="dark"] .toolbar-control-38 {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.07);
        color: #e2e8f0;
    }
    .toolbar-control-38 input {
        border: 0;
        background: transparent;
        font-size: 0.82rem;
        font-weight: 600;
        color: inherit;
        outline: none;
        box-shadow: none !important;
    }

    .common-traffic-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .common-traffic-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.11);
        border-color: rgba(245, 158, 11, 0.32);
    }
    [data-theme="dark"] .common-traffic-card {
        background: #151922 !important;
        border: 1px solid rgba(255, 255, 255, 0.07) !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .common-traffic-card:hover {
        border-color: rgba(245, 158, 11, 0.4) !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.48);
    }
    .traffic-card-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
    }
    .traffic-card-note {
        font-size: 0.81rem;
        line-height: 1.55;
        color: #64748b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    [data-theme="dark"] .traffic-card-note {
        color: #94a3b8;
    }

    .traffic-empty-state {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        padding: 44px 24px;
        text-align: center;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .traffic-empty-state {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.07);
    }

    @media (max-width: 991.98px) {
        .traffic-hero-header {
            padding: 11px 12px !important;
            border-radius: 16px !important;
            gap: 9px !important;
            margin-bottom: 12px !important;
        }
        .traffic-page-title {
            font-size: 1.14rem !important;
        }
        .traffic-sticky-header {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            top: auto !important;
            margin: 0 !important;
            padding: 12px 16px calc(22px + env(safe-area-inset-bottom, 0px)) 16px !important;
            border-radius: 26px 26px 0 0 !important;
            min-height: 54dvh;
            max-height: 84dvh;
            overflow-y: auto;
            z-index: 1060 !important;
            background: #ffffff !important;
            box-shadow: 0 -12px 40px rgba(15, 23, 42, 0.18) !important;
            transform: translateY(105%);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, visibility 0.2s ease;
        }
        .traffic-sticky-header.mobile-sheet-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        [data-theme="dark"] .traffic-sticky-header {
            background: #171C26 !important;
            box-shadow: 0 -14px 44px rgba(0, 0, 0, 0.65) !important;
        }
        .inner-page-container.has-mobile-sheet {
            z-index: 1060 !important;
        }
        #mobileTrafficBackdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(3px);
            z-index: 1055;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }
        #mobileTrafficBackdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .mobile-sheet-handle {
            width: 42px;
            height: 4px;
            border-radius: 999px;
            background: rgba(100, 116, 139, 0.35);
            margin: 0 auto 12px auto;
        }
        .traffic-sticky-header #trafficCatPills {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            overflow: visible !important;
        }
        .traffic-sticky-header .traffic-cat-pill {
            width: 100% !important;
            height: 42px !important;
            border-radius: 12px !important;
            padding: 0 10px !important;
            justify-content: space-between !important;
            font-size: 0.78rem !important;
        }
        #mobileTrafficFloatingBtn {
            position: fixed;
            right: 16px;
            bottom: calc(66px + env(safe-area-inset-bottom, 0px));
            z-index: 1035;
            height: 44px;
            padding: 0 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.28);
        }
        [data-theme="dark"] #mobileTrafficFloatingBtn {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #0f172a;
            box-shadow: 0 10px 26px rgba(245, 158, 11, 0.35);
        }
        #mobileTrafficFloatingBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f59e0b;
            border: 1.5px solid #ffffff;
            display: none;
        }
        #mobileTrafficFloatingBtn.has-active-filters .floating-filter-dot {
            display: inline-block;
        }
        .common-traffic-card {
            padding: 14px !important;
            border-radius: 16px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    <div class="traffic-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="traffic-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid fa-traffic-light"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="traffic-lights-dots" aria-hidden="true">
                            <span class="traffic-dot red"></span>
                            <span class="traffic-dot amber"></span>
                            <span class="traffic-dot green"></span>
                        </span>
                        <span class="small fw-bold text-warning">LIVE</span>
                    </div>
                    <h2 class="fw-bold mb-0 lang traffic-page-title d-none d-lg-block" data-en="Community Traffic Updates" data-bn="কমিউনিটি ট্রাফিক আপডেট">কমিউনিটি ট্রাফিক আপডেট</h2>
                    <h2 class="fw-bold mb-0 lang traffic-page-title d-lg-none" data-en="Traffic Updates" data-bn="ট্রাফিক আপডেট">ট্রাফিক আপডেট</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Citizen-reported road congestion, accidents, and disruptions in real time" data-bn="নাগরিকদের সরাসরি দেওয়া জ্যাম, দুর্ঘটনা, জলাবদ্ধতা ও সড়ক অবরোধের রিয়েল-টাইম তথ্য">নাগরিকদের সরাসরি দেওয়া জ্যাম, দুর্ঘটনা, জলাবদ্ধতা ও সড়ক অবরোধের রিয়েল-টাইম তথ্য</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0">
                <a href="{{ route('traffic.create') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark d-inline-flex align-items-center gap-1 shadow-sm" style="height: 32px; font-size: 0.74rem;">
                    <i class="fa-solid fa-plus"></i>
                    <span>অ্যালার্ট দিন</span>
                </a>
            </div>
        </div>

        <div class="d-none d-lg-inline-flex align-items-center gap-2">
            <a href="{{ route('traffic.create') }}" class="btn btn-warning btn-sm rounded-pill px-3.5 py-2 fw-bold text-dark d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                <i class="fa-solid fa-plus-circle"></i>
                <span class="lang" data-en="Post Traffic Alert" data-bn="ট্রাফিক অ্যালার্ট দিন">ট্রাফিক অ্যালার্ট দিন</span>
            </a>
        </div>
    </div>

    <div id="mobileTrafficBackdrop" class="d-lg-none" onclick="closeMobileTrafficSheet()"></div>

    <div class="traffic-sticky-header" id="trafficFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-warning"></i>
                    <span>ক্যাটাগরি ও সড়ক খুঁজুন</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileTrafficSheet()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-xl" style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 px-1" id="trafficCatPills" style="scrollbar-width: none;">
                    <a href="{{ route('traffic.index') }}" class="traffic-cat-pill {{ !$category ? 'active' : '' }}">
                        <span class="lang" data-en="All" data-bn="সবগুলো">সবগুলো</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['all'] }}</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'heavy_traffic']) }}" class="traffic-cat-pill {{ $category == 'heavy_traffic' ? 'active' : '' }}">
                        <i class="fa-solid fa-car-burst text-warning"></i>
                        <span class="lang" data-en="Heavy Traffic" data-bn="তীব্র জ্যাম">তীব্র জ্যাম</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['heavy_traffic'] }}</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'accident']) }}" class="traffic-cat-pill {{ $category == 'accident' ? 'active' : '' }}">
                        <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                        <span class="lang" data-en="Accident" data-bn="দুর্ঘটনা">দুর্ঘটনা</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['accident'] }}</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'road_blocked']) }}" class="traffic-cat-pill {{ $category == 'road_blocked' ? 'active' : '' }}">
                        <i class="fa-solid fa-ban text-secondary"></i>
                        <span class="lang" data-en="Road Blocked" data-bn="সড়ক বন্ধ">সড়ক বন্ধ</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['road_blocked'] }}</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'waterlogging']) }}" class="traffic-cat-pill {{ $category == 'waterlogging' ? 'active' : '' }}">
                        <i class="fa-solid fa-water text-info"></i>
                        <span class="lang" data-en="Waterlogging" data-bn="জলাবদ্ধতা">জলাবদ্ধতা</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['waterlogging'] }}</span>
                    </a>
                    <a href="{{ route('traffic.index', ['category' => 'vip_movement']) }}" class="traffic-cat-pill {{ $category == 'vip_movement' ? 'active' : '' }}">
                        <i class="fa-solid fa-shield-halved text-primary"></i>
                        <span class="lang" data-en="VIP" data-bn="ভিআইপি">ভিআইপি</span>
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-muted">{{ $categoryCounts['vip_movement'] }}</span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-xl-auto">
                <form action="{{ route('traffic.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    @if($category) <input type="hidden" name="category" value="{{ $category }}"> @endif
                    <div class="toolbar-control-38 flex-grow-1" style="min-width: 240px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" name="search" id="trafficSearchInput" value="{{ $search }}" class="w-100" placeholder="সড়ক বা এলাকার নাম..." data-en-placeholder="Search road or location...">
                    </div>
                    <button class="btn btn-warning rounded-pill px-3 fw-bold text-dark flex-shrink-0" type="submit" style="height: 38px;">
                        <span class="lang" data-en="Search" data-bn="খুঁজুন">খুঁজুন</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="d-lg-none mt-3">
            <button type="button" class="btn btn-warning text-dark w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileTrafficSheet()">
                <i class="fa-solid fa-check me-1"></i> বন্ধ করুন
            </button>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-2 g-md-3">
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
            <div class="col">
                <div class="common-traffic-card h-100 p-3 p-md-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                            <span class="badge {{ $badgeClass }} rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                <span class="lang" data-en="{{ $catEn }}" data-bn="{{ $catBn }}">{{ $catBn }}</span>
                            </span>
                            <span class="text-sub small fw-medium text-nowrap" style="font-size: 0.72rem;" title="Expires at {{ $alert->expires_at->format('h:i A') }}">
                                <i class="fa-regular fa-clock me-1"></i>{{ $alert->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h5 class="traffic-card-title text-main mb-1.5">{{ $alert->road_name }}</h5>
                        <p class="text-sub small mb-2.5" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $alert->city }}
                        </p>

                        @if($alert->note)
                            <p class="traffic-card-note mb-3">{{ $alert->note }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center gap-2" style="border-color: rgba(148, 163, 184, 0.14) !important;">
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
            <div class="col-12">
                <div class="traffic-empty-state mx-auto" style="max-width: 520px;">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width: 68px; height: 68px;">
                        <i class="fa-solid fa-road-circle-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-main mb-1 lang" data-en="Roads are Clear!" data-bn="সড়ক স্বাভাবিক রয়েছে!">সড়ক স্বাভাবিক রয়েছে!</h5>
                    <p class="text-sub small mb-4 lang" data-en="No active traffic congestions or disruptions reported under this category." data-bn="এই ক্যাটাগরিতে কোনো তীব্র জ্যাম বা সড়ক বিঘ্নতার রিপোর্ট পাওয়া যায়নি।">এই ক্যাটাগরিতে কোনো তীব্র জ্যাম বা সড়ক বিঘ্নতার রিপোর্ট পাওয়া যায়নি।</p>
                    <a href="{{ route('traffic.create') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                        <i class="fa-solid fa-plus-circle me-1"></i>
                        <span class="lang" data-en="Report Traffic Issue" data-bn="নতুন ট্রাফিক রিপোর্ট দিন">নতুন ট্রাফিক রিপোর্ট দিন</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $alerts->links() }}
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileTrafficFloatingBtn" class="d-lg-none {{ ($category || $search) ? 'has-active-filters' : '' }}" onclick="openMobileTrafficSheet()">
    <i class="fa-solid fa-sliders"></i>
    <span>ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>
@endsection

@section('js')
<script>
    window.openMobileTrafficSheet = function() {
        const sheet = document.getElementById('trafficFilterBar');
        const backdrop = document.getElementById('mobileTrafficBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
    };

    window.closeMobileTrafficSheet = function() {
        const sheet = document.getElementById('trafficFilterBar');
        const backdrop = document.getElementById('mobileTrafficBackdrop');
        const frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
    };

    function upvoteAlert(id, btnEl) {
        btnEl.disabled = true;
        const isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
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

    document.addEventListener('turbo:before-cache', () => {
        if (typeof window.closeMobileTrafficSheet === 'function') window.closeMobileTrafficSheet();
    });
</script>
@endsection
