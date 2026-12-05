@extends('frontend.master')
@section('title', $titleEn . ' - Proyojon')

@section('css')
@php
    $svcThemeMap = [
        'police' => [
            'accent' => '#2563eb',
            'accentEnd' => '#1e40af',
            'lightTint' => '#eff6ff',
            'darkTint' => '#141d2e',
            'shadow' => 'rgba(37, 99, 235, 0.36)',
            'icon' => 'fa-shield-halved',
        ],
        'hospital' => [
            'accent' => '#0891b2',
            'accentEnd' => '#0e7490',
            'lightTint' => '#ecfeff',
            'darkTint' => '#12232b',
            'shadow' => 'rgba(8, 145, 178, 0.36)',
            'icon' => 'fa-hospital',
        ],
        'ambulance' => [
            'accent' => '#0284c7',
            'accentEnd' => '#0369a1',
            'lightTint' => '#f0f9ff',
            'darkTint' => '#11202c',
            'shadow' => 'rgba(2, 132, 199, 0.36)',
            'icon' => 'fa-truck-medical',
        ],
        'fire_service' => [
            'accent' => '#dc2626',
            'accentEnd' => '#b91c1c',
            'lightTint' => '#fff5f5',
            'darkTint' => '#261519',
            'shadow' => 'rgba(220, 38, 38, 0.36)',
            'icon' => 'fa-fire-extinguisher',
        ],
        'pharmacy' => [
            'accent' => '#059669',
            'accentEnd' => '#047857',
            'lightTint' => '#ecfdf5',
            'darkTint' => '#11241e',
            'shadow' => 'rgba(5, 150, 105, 0.36)',
            'icon' => 'fa-prescription-bottle-medical',
        ],
    ];
    $svcTheme = $svcThemeMap[$type ?? ''] ?? [
        'accent' => '#ef4444',
        'accentEnd' => '#dc2626',
        'lightTint' => '#fff5f5',
        'darkTint' => '#23161b',
        'shadow' => 'rgba(239, 68, 68, 0.36)',
        'icon' => 'fa-kit-medical',
    ];
@endphp
<style>
    :root {
        --svc-accent: {{ $svcTheme['accent'] }};
        --svc-accent-end: {{ $svcTheme['accentEnd'] }};
        --svc-light-tint: {{ $svcTheme['lightTint'] }};
        --svc-dark-tint: {{ $svcTheme['darkTint'] }};
        --svc-shadow: {{ $svcTheme['shadow'] }};
    }
    .top-back-btn {
        width: 42px; height: 42px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.06);
        display: flex; justify-content: center; align-items: center; color: #0f172a; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: 0.2s;
    }
    .top-back-btn:hover { background: #f8fafc; color: #0f172a; }
    [data-theme="dark"] .top-back-btn { background: #18181b; color: #f8fafc; border: 1px solid rgba(255,255,255,0.08); }
    [data-theme="dark"] .top-back-btn:hover { background: #27272a; }

    
    .search-box-wrapper {
        background: var(--nav-bg, #ffffff);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.08);
        transition: all 0.25s ease;
        position: relative;
    }
    .search-box-wrapper:focus-within {
        border-color: #3b82f6 !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.12);
    }
    [data-theme="dark"] .search-box-wrapper {
        background: #18181b;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .search-box-wrapper:focus-within {
        border-color: #60a5fa !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.25);
    }
    [data-theme="dark"] .search-box-wrapper input {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .search-box-wrapper input::placeholder {
        color: #94a3b8 !important;
    }

    .search-shortcut-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.05);
        color: #64748b;
        border: 1px solid rgba(0, 0, 0, 0.06);
        pointer-events: none;
    }
    [data-theme="dark"] .search-shortcut-badge {
        background: rgba(255, 255, 255, 0.08);
        color: #94a3b8;
        border-color: rgba(255, 255, 255, 0.1);
    }

    .search-clear-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        display: none;
        padding: 6px 10px;
        font-size: 1rem;
        cursor: pointer;
        transition: color 0.2s;
    }
    .search-clear-btn:hover { color: #ef4444; }
    [data-theme="dark"] .search-box-wrapper .fa-magnifying-glass { color: #94a3b8 !important; }

    .service-cat-pill {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .service-cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    [data-theme="dark"] .service-cat-pill {
        background: #1D222E !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .service-cat-pill:hover {
        background: #242A38 !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .service-cat-pill .badge {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .service-cat-pill .fa-building-shield {
        color: #93c5fd !important;
    }
    .location-status-pill {
        background: #f8fafc;
        color: #475569;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .location-status-pill {
        background: #1D222E !important;
        color: #cbd5e1 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    [data-theme="dark"] #resetFiltersBtn {
        color: #e2e8f0 !important;
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    [data-theme="dark"] #resetFiltersBtn:hover {
        color: #ffffff !important;
        background: rgba(239, 68, 68, 0.2) !important;
        border-color: rgba(239, 68, 68, 0.4) !important;
    }
    .reset-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #475569;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .mobile-add-service-btn {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 8px 14px;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        text-decoration: none;
        transition: all 0.2s ease;
    }
    [data-theme="dark"] .mobile-add-service-btn {
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    @media (max-width: 991.98px) {
        .auto-detect-btn {
            min-height: 38px;
            justify-content: center;
            font-size: 0.78rem;
            padding: 0 12px !important;
        }
        .mobile-add-service-btn {
            padding: 6px 12px;
            min-height: 34px;
            font-size: 0.78rem;
        }
        .services-page-title {
            font-size: 1.25rem !important;
        }
        .view-mode-toggle {
            width: 100%;
        }
        .view-mode-btn {
            flex: 1;
            justify-content: center;
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        .toolbar-control-38 {
            height: 35px !important;
            min-height: 35px !important;
            font-size: 0.8rem !important;
        }
        .compact-search-box {
            height: 38px;
            padding: 0 10px;
        }
        .ts-wrapper.compact-select-pill {
            min-width: 0 !important;
            width: 100% !important;
        }
    }

    .mobile-filter-toggle-btn {
        height: 38px;
        min-width: 38px;
        padding: 0 12px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #f8fafc;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        position: relative;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .mobile-filter-toggle-btn[aria-expanded="true"],
    .mobile-filter-toggle-btn.has-active-filters {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.3);
        color: #dc2626;
    }
    [data-theme="dark"] .mobile-filter-toggle-btn {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
    }
    [data-theme="dark"] .mobile-filter-toggle-btn[aria-expanded="true"],
    [data-theme="dark"] .mobile-filter-toggle-btn.has-active-filters {
        background: rgba(239, 68, 68, 0.18);
        border-color: rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }
    .mobile-filter-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
        display: none;
    }
    .mobile-filter-toggle-btn.has-active-filters .mobile-filter-dot {
        display: inline-block;
    }

    .services-progress-track {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: transparent;
        overflow: hidden;
        border-radius: 0 0 20px 20px;
        opacity: 0;
        transition: opacity 0.15s ease;
        pointer-events: none;
    }
    .services-progress-track.is-loading {
        opacity: 1;
    }
    .services-progress-bar {
        width: 40%;
        height: 100%;
        background: linear-gradient(90deg, #ef4444, #3b82f6, #ef4444);
        border-radius: 999px;
        animation: servicesProgressSlide 1.1s infinite ease-in-out;
    }
    @keyframes servicesProgressSlide {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(350%); }
    }
    .skeleton-shimmer {
        background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
        background-size: 200% 100%;
        animation: skeletonShimmer 1.3s infinite linear;
        border-radius: 8px;
    }
    [data-theme="dark"] .skeleton-shimmer {
        background: linear-gradient(90deg, #1e2430 25%, #2a3242 50%, #1e2430 75%);
        background-size: 200% 100%;
    }
    @keyframes skeletonShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    .services-hero-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 58%, var(--svc-light-tint) 100%);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 20px;
        padding: 16px 20px;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07);
        position: relative;
        overflow: hidden;
    }
    [data-theme="dark"] .services-hero-header {
        background: linear-gradient(135deg, #151922 0%, #191e29 60%, var(--svc-dark-tint) 100%);
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.38);
    }
    .services-hero-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--svc-accent) 0%, var(--svc-accent-end) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 8px 18px -4px var(--svc-shadow);
        flex-shrink: 0;
    }
    .services-add-btn {
        background: linear-gradient(135deg, var(--svc-accent) 0%, var(--svc-accent-end) 100%) !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px -4px var(--svc-shadow) !important;
    }
    .view-mode-btn.active {
        background: linear-gradient(135deg, var(--svc-accent) 0%, var(--svc-accent-end) 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px -2px var(--svc-shadow) !important;
    }
    .service-cat-link.active,
    .service-chip.active {
        border-color: var(--svc-accent) !important;
        background: linear-gradient(135deg, var(--svc-accent) 0%, var(--svc-accent-end) 100%) !important;
        color: #ffffff !important;
    }
    .services-sticky-header {
        position: sticky;
        top: 48px;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        margin: 0 -12px 14px -12px;
        padding: 12px 12px;
        border-bottom: 1px solid rgba(15, 23, 42, 0.07);
    }
    [data-theme="dark"] .services-sticky-header {
        background: rgba(11, 14, 20, 0.92);
        border-bottom-color: rgba(255, 255, 255, 0.06);
    }
    @media (min-width: 992px) {
        .services-sticky-header {
            top: 66px;
            margin: 0 0 22px 0;
            padding: 14px 18px;
            border-radius: 20px;
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.08);
        }
        [data-theme="dark"] .services-sticky-header {
            background: rgba(21, 25, 34, 0.94);
            border-color: rgba(255, 255, 255, 0.07);
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45);
        }
    }
    .common-service-card {
        background: #FFFFFF;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .common-service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.11);
        border-color: rgba(239, 68, 68, 0.22);
    }
    [data-theme="dark"] .common-service-card {
        background: #151922 !important;
        border: 1px solid rgba(255, 255, 255, 0.07) !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
    }
    [data-theme="dark"] .common-service-card:hover {
        border-color: rgba(239, 68, 68, 0.35) !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.48);
    }
    .service-title-clamp {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .service-address {
        font-size: 0.82rem;
        line-height: 1.5;
        display: flex;
        align-items: flex-start;
        gap: 6px;
    }
    .service-card-footer {
        border-top: 1px solid rgba(15, 23, 42, 0.07);
    }
    [data-theme="dark"] .service-card-footer {
        border-top-color: rgba(255, 255, 255, 0.06);
    }
    .service-call-action {
        min-height: 40px;
        background: #0f172a;
        border: none;
        color: #ffffff !important;
        transition: all 0.2s ease;
    }
    .service-call-action:hover {
        background: #ef4444;
    }
    [data-theme="dark"] .service-call-action {
        background: #1D222E;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    [data-theme="dark"] .service-call-action:hover {
        background: #ef4444;
        border-color: #ef4444;
    }
    .services-load-more-bar {
        background: #FFFFFF;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 16px;
    }
    [data-theme="dark"] .services-load-more-bar {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.06);
    }
    .btn-card-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #f8fafc;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-card-icon:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    [data-theme="dark"] .btn-card-icon {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .btn-card-icon:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    .view-mode-toggle {
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 999px;
        padding: 3px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }
    [data-theme="dark"] .view-mode-toggle {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.06);
    }
    .view-mode-btn {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .view-mode-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .view-mode-btn {
        color: #94a3b8;
    }
    [data-theme="dark"] .view-mode-btn.active {
        background: #151922;
        color: #ffffff;
    }
    .toolbar-control-38 {
        height: 38px !important;
        min-height: 38px !important;
        border-radius: 999px !important;
        font-size: 0.84rem !important;
    }
    .compact-search-box {
        height: 38px;
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 999px;
        padding: 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    [data-theme="dark"] .compact-search-box {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.06);
    }
    .compact-search-box input {
        font-size: 0.85rem;
        color: inherit;
    }
    [data-theme="dark"] .compact-search-box input::placeholder {
        color: #94a3b8;
    }
    [data-theme="dark"] .compact-search-box .fa-magnifying-glass {
        color: #94a3b8 !important;
    }
    .cat-scroll-nav-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        transition: all 0.2s ease;
    }
    .cat-scroll-nav-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    [data-theme="dark"] .cat-scroll-nav-btn {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .cat-scroll-nav-btn:hover {
        background: #242A38;
        color: #ffffff;
    }
    .search-icon-trigger {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #f8fafc;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .search-icon-trigger:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    [data-theme="dark"] .search-icon-trigger {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
    }
    [data-theme="dark"] .search-icon-trigger:hover {
        background: #242A38;
        color: #ffffff;
    }
    @media (min-width: 992px) {
        .compact-search-box.is-open {
            min-width: 240px;
        }
    }
    .compact-select-pill {
        height: 38px !important;
        border-radius: 999px !important;
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        background-color: #f8fafc !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
        color: #1e293b !important;
        padding-left: 14px !important;
        padding-right: 32px !important;
    }
    [data-theme="dark"] .compact-select-pill {
        background-color: #1D222E !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        color: #e2e8f0 !important;
    }
    .compact-chip-38 {
        height: 38px;
        padding: 0 12px !important;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 999px !important;
        font-size: 0.8rem !important;
    }
    #servicesDirectoryMapContainer {
        border-radius: 16px;
        border: 1px solid rgba(15, 23, 42, 0.07);
        overflow: hidden;
        background: #ffffff;
    }
    [data-theme="dark"] #servicesDirectoryMapContainer {
        border-color: rgba(255, 255, 255, 0.06);
        background: #151922;
    }
    #servicesDirectoryMap {
        height: 540px;
        width: 100%;
        z-index: 1;
    }
    .drag-scroll-row {
        cursor: grab;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: auto;
        user-select: none;
    }
    .drag-scroll-row.is-dragging {
        cursor: grabbing;
    }
    .raw-s2 {
        position: relative;
        width: 100%;
    }
    @media (min-width: 768px) {
        .raw-s2 {
            width: 170px;
        }
    }
    .raw-s2-trigger {
        width: 100%;
        height: 38px;
        border-radius: 999px;
        padding: 0 30px 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.82rem;
        font-weight: 600;
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #1e293b;
        cursor: pointer;
        position: relative;
        text-align: left;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .raw-s2-trigger:hover,
    .raw-s2.is-open .raw-s2-trigger {
        border-color: rgba(239, 68, 68, 0.45);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08);
    }
    .raw-s2-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
    }
    .raw-s2-chevron {
        position: absolute;
        right: 13px;
        top: 50%;
        width: 7px;
        height: 7px;
        border-right: 1.8px solid #64748b;
        border-bottom: 1.8px solid #64748b;
        transform: translateY(-65%) rotate(45deg);
        transition: transform 0.2s ease;
        pointer-events: none;
    }
    .raw-s2.is-open .raw-s2-chevron {
        transform: translateY(-35%) rotate(-135deg);
    }
    .raw-s2-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        min-width: 240px;
        width: max-content;
        max-width: min(300px, calc(100vw - 24px));
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.14);
        z-index: 1060;
        display: none;
        overflow: hidden;
    }
    .raw-s2.is-open .raw-s2-dropdown {
        display: block;
    }
    .raw-s2-search-wrap {
        padding: 8px;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
    }
    .raw-s2-search-wrap i {
        color: #64748b;
        font-size: 0.8rem;
        margin-left: 4px;
    }
    .raw-s2-search {
        width: 100%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        color: #0f172a;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 0.82rem;
        outline: none;
    }
    .raw-s2-search:focus {
        border-color: #ef4444;
    }
    .raw-s2-list {
        max-height: 240px;
        overflow-y: auto;
        padding: 4px;
    }
    .raw-s2-group {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        padding: 5px 10px;
        border-radius: 8px;
        margin: 3px 0 2px 0;
    }
    .raw-s2-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        border: none;
        background: transparent;
        color: #1e293b;
        font-size: 0.82rem;
        font-weight: 500;
        padding: 7px 10px;
        border-radius: 8px;
        text-align: left;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .raw-s2-option:hover,
    .raw-s2-option.is-highlighted {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }
    .raw-s2-option.is-selected {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        font-weight: 700;
    }
    .raw-s2-empty {
        padding: 12px 10px;
        text-align: center;
        font-size: 0.8rem;
        color: #64748b;
    }
    [data-theme="dark"] .raw-s2-trigger {
        background: #1D222E;
        border-color: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
    }
    [data-theme="dark"] .raw-s2-chevron {
        border-color: #94a3b8;
    }
    [data-theme="dark"] .raw-s2-dropdown {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.55);
    }
    [data-theme="dark"] .raw-s2-search-wrap {
        background: #1D222E;
        border-bottom-color: rgba(255, 255, 255, 0.06);
    }
    [data-theme="dark"] .raw-s2-search-wrap i {
        color: #94a3b8;
    }
    [data-theme="dark"] .raw-s2-search {
        background: #0B0E14;
        border-color: rgba(255, 255, 255, 0.08);
        color: #f8fafc;
    }
    [data-theme="dark"] .raw-s2-group {
        background: #1D222E;
        color: #94a3b8;
    }
    [data-theme="dark"] .raw-s2-option {
        color: #e2e8f0;
    }
    [data-theme="dark"] .raw-s2-option:hover,
    [data-theme="dark"] .raw-s2-option.is-highlighted {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }
    [data-theme="dark"] .raw-s2-option.is-selected {
        background: rgba(239, 68, 68, 0.22);
        color: #fca5a5;
    }

    
    .division-scroll-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 6px;
        padding-top: 2px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .division-scroll-wrapper::-webkit-scrollbar {
        display: none;
    }

    .division-pill {
        background: var(--nav-bg, #ffffff);
        border: 1px solid rgba(0, 0, 0, 0.08);
        color: #475569;
        font-size: 0.86rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 9999px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .division-pill:hover {
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.3);
        color: #2563eb;
    }
    .division-pill.active {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
        border-color: #0f172a !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22);
    }
    .division-pill .pill-badge {
        font-size: 0.72rem;
        padding: 2px 7px;
        border-radius: 9999px;
        background: rgba(0, 0, 0, 0.06);
        color: #475569;
    }
    .division-pill.active .pill-badge {
        background: rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .division-pill {
        background: #18181b;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .division-pill:hover {
        background: rgba(96, 165, 250, 0.15);
        color: #93c5fd;
    }
    [data-theme="dark"] .division-pill.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        border-color: #3b82f6 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.35);
    }
    [data-theme="dark"] .division-pill .pill-badge {
        background: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }

    
    .auto-detect-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 9999px;
        font-size: 0.84rem;
        font-weight: 700;
        padding: 8px 16px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        transition: all 0.2s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .auto-detect-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
        color: #ffffff;
    }
    .auto-detect-btn.active-gps {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
    }
    .gps-pulse-icon {
        display: inline-block;
        animation: gps-beacon-pulse 1.8s infinite ease-in-out;
    }
    @keyframes gps-beacon-pulse {
        0% { transform: scale(0.95); opacity: 0.85; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.85; }
    }

    
    .district-filter-select {
        background-color: var(--nav-bg, #ffffff);
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 9999px;
        padding: 7px 32px 7px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        cursor: pointer;
        transition: border-color 0.2s, box-shadow 0.2s;
        max-width: 220px;
    }
    .district-filter-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        outline: none;
    }
    [data-theme="dark"] .district-filter-select {
        background-color: #18181b;
        color: #f1f5f9;
        border-color: rgba(255, 255, 255, 0.1);
    }

    
    .service-chip {
        background: var(--nav-bg, #ffffff);
        border: 1px solid rgba(0, 0, 0, 0.08);
        color: #475569;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
        padding: 6px 12px;
        border-radius: 9999px;
    }
    .service-chip:hover {
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.3);
        color: #2563eb;
    }
    .service-chip.active {
        background: #0f172a !important;
        border-color: #0f172a !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.18);
    }
    .service-chip .chip-count {
        background: rgba(0, 0, 0, 0.06);
        color: #475569;
        font-size: 0.72rem;
        padding: 2px 7px;
    }
    .service-chip.active .chip-count {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .service-chip {
        background: #18181b;
        border-color: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
    }
    [data-theme="dark"] .service-chip:hover {
        background: rgba(96, 165, 250, 0.15);
        color: #93c5fd;
    }
    [data-theme="dark"] .service-chip.active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 4px 16px rgba(37, 99, 235, 0.3);
    }
    [data-theme="dark"] .service-chip.active .chip-count {
        background: rgba(11, 14, 20, 0.35) !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .service-chip .chip-count {
        background: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }

    
    .location-info-banner {
        background: rgba(59, 130, 246, 0.06);
        border: 1px solid rgba(59, 130, 246, 0.14);
        border-radius: 16px;
        padding: 10px 16px;
        font-size: 0.86rem;
        color: #1e40af;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    [data-theme="dark"] .location-info-banner {
        background: rgba(59, 130, 246, 0.12);
        border-color: rgba(59, 130, 246, 0.25);
        color: #93c5fd;
    }

    
    .card-district-pill {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 9999px;
        background: rgba(241, 245, 249, 0.9);
        color: #334155;
        border: 1px solid rgba(226, 232, 240, 0.8);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: -0.1px;
    }
    [data-theme="dark"] .card-district-pill {
        background: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        border-color: rgba(255, 255, 255, 0.1);
    }

    
    .common-service-card {
        background: var(--nav-bg, #ffffff);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        border: 1px solid #e2e8f0;
        transition: transform 0.25s cubic-bezier(0.2, 0, 0.1, 1), border-color 0.25s, box-shadow 0.25s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }
    .common-service-card:hover {
        transform: translateY(-3px);
        border-color: rgba(59, 130, 246, 0.35) !important;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
    }
    [data-theme="dark"] .common-service-card {
        background: #18181b;
        border: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    [data-theme="dark"] .common-service-card:hover {
        border-color: rgba(96, 165, 250, 0.4) !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
    }

    
    .service-type-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        letter-spacing: -0.1px;
    }
    .govt-badge {
        background: rgba(37, 99, 235, 0.08);
        color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.2);
    }
    [data-theme="dark"] .govt-badge {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border-color: rgba(59, 130, 246, 0.3);
    }
    .private-badge {
        background: rgba(16, 185, 129, 0.08);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    [data-theme="dark"] .private-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
        border-color: rgba(16, 185, 129, 0.3);
    }
    .hours-badge {
        background: rgba(245, 158, 11, 0.1);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.25);
    }
    [data-theme="dark"] .hours-badge {
        background: rgba(245, 158, 11, 0.15);
        color: #fde047;
        border-color: rgba(245, 158, 11, 0.3);
    }

    .service-title { color: #0f172a; font-weight: 800; font-size: 1.15rem; margin-bottom: 6px; line-height: 1.35; }
    [data-theme="dark"] .service-title { color: #f8fafc; }

    .service-address { font-size: 0.88rem; color: #64748b; display: flex; align-items: flex-start; gap: 8px; line-height: 1.45; }
    [data-theme="dark"] .service-address { color: #94a3b8; }

    .service-divider { border-top: 1px solid rgba(0, 0, 0, 0.05); margin: 18px 0 14px 0; }
    [data-theme="dark"] .service-divider { border-top: 1px solid rgba(255, 255, 255, 0.06); }

    .phone-text { color: #0f172a; font-weight: 700; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; }
    [data-theme="dark"] .phone-text { color: #f8fafc; }
    [data-theme="dark"] .phone-text i { color: #94a3b8 !important; }

    
    .map-btn {
        width: 44px; height: 44px; border-radius: 14px;
        background: rgba(37, 99, 235, 0.08); color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.18);
        display: flex; justify-content: center; align-items: center;
        transition: all 0.2s ease;
    }
    .map-btn:hover {
        background: #2563eb; color: #ffffff;
        transform: scale(1.05);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
    }
    [data-theme="dark"] .map-btn {
        background: rgba(59, 130, 246, 0.15); color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.3);
    }
    [data-theme="dark"] .map-btn:hover {
        background: #3b82f6; color: #ffffff;
    }
    
    
    .call-btn {
        width: 48px; height: 48px; border-radius: 50%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff; border: none;
        display: flex; justify-content: center; align-items: center;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        font-size: 1.15rem;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s;
    }
    .call-btn:hover {
        transform: scale(1.06); color: #ffffff;
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
    }
    .call-btn:active { transform: scale(0.95); }
    [data-theme="dark"] .call-btn {
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    }
    
    
    .distance-badge {
        font-size: 0.75rem;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 3px 10px;
        border-radius: 9999px;
        font-weight: 700;
        margin-top: 0;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: -0.2px;
    }
    [data-theme="dark"] .distance-badge {
        background: rgba(148, 163, 184, 0.12);
        color: #cbd5e1;
        border-color: rgba(148, 163, 184, 0.2);
    }

    .map-modal-dist-badge {
        font-size: 0.7rem;
        background: #e2e8f0;
        color: #1e293b;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    [data-theme="dark"] .map-modal-dist-badge {
        background: rgba(148, 163, 184, 0.16);
        color: #e2e8f0;
        border-color: rgba(255, 255, 255, 0.08);
    }
    .map-modal-content {
        background: #ffffff;
        border-radius: 20px !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
    }
    [data-theme="dark"] .map-modal-content {
        background: #151922;
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    .map-modal-header {
        background: #f8fafc;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
    }
    [data-theme="dark"] .map-modal-header {
        background: #1D222E;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
    }
    .map-modal-footer-panel {
        background: #ffffff;
        border-top: 1px solid rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .map-modal-footer-panel {
        background: #151922;
        border-top-color: rgba(255, 255, 255, 0.06);
    }
    .map-modal-close-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .map-modal-close-btn:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    [data-theme="dark"] .map-modal-close-btn {
        background: #151922;
        border-color: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }
    [data-theme="dark"] .map-modal-close-btn:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    [data-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    .custom-map-pin { background: transparent; border: none; }
    .custom-user-pin { background: transparent; border: none; }
    .leaflet-control-attribution { display: none !important; }
    [data-theme="dark"] #serviceLeafletMap .leaflet-tile { filter: invert(90%) hue-rotate(180deg) contrast(85%); }

    .user-pulse-marker { position: relative; width: 26px; height: 26px; }
    .user-pulse-dot { position: absolute; top: 5px; left: 5px; width: 16px; height: 16px; border-radius: 50%; background: #2563eb; border: 2.5px solid #ffffff; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.45); z-index: 2; }
    .user-pulse-ring { position: absolute; top: 0; left: 0; width: 26px; height: 26px; border-radius: 50%; background: rgba(37, 99, 235, 0.35); animation: user-marker-pulse 2s infinite ease-out; z-index: 1; }
    @keyframes user-marker-pulse { 0% { transform: scale(0.6); opacity: 1; } 100% { transform: scale(2.2); opacity: 0; } }

    .map-route-badge {
        position: absolute; top: 12px; right: 12px; left: auto; z-index: 1000;
        background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(8px);
        color: #ffffff; padding: 6px 14px; border-radius: 9999px;
        font-size: 0.8rem; font-weight: 700; display: none;
        align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.15); pointer-events: none;
    }
    
    .list-divider-text { font-size: 0.85rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    [data-theme="dark"] .list-divider-text { background: #18181b !important; color: #cbd5e1 !important; border-color: #27272a !important; }

    @media (max-width: 767.98px) {
        #serviceLeafletMap {
            height: 240px !important;
        }
        .modal-action-buttons {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .modal-action-buttons .btn {
            padding: 11px 8px !important;
            font-size: 0.86rem !important;
        }
        .common-service-card {
            padding: 16px !important;
            border-radius: 20px !important;
        }
        .service-title {
            font-size: 1.08rem !important;
        }
        .map-btn {
            width: 40px !important;
            height: 40px !important;
        }
        .call-btn {
            width: 42px !important;
            height: 42px !important;
        }
        .district-filter-select {
            max-width: 100% !important;
            width: 100% !important;
        }
        #toggleSearchBtn {
            display: none !important;
        }
        #compactSearchBox {
            display: flex !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }
        #catScrollLeftBtn,
        #catScrollRightBtn {
            display: none !important;
        }
        #categoryPillsScroll {
            -webkit-overflow-scrolling: touch;
            padding-bottom: 4px;
        }
    }

    @media (max-width: 991.98px) {
        .services-hero-header {
            padding: 11px 12px !important;
            border-radius: 16px !important;
            gap: 9px !important;
            margin-bottom: 10px !important;
        }
        .services-page-title {
            font-size: 1.16rem !important;
            line-height: 1.25 !important;
        }
        .services-hero-header .view-mode-toggle {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 3px;
            border-radius: 999px;
        }
        .services-hero-header .view-mode-btn {
            justify-content: center;
            padding: 6px 10px !important;
            font-size: 0.78rem !important;
            gap: 5px !important;
        }
        .services-sticky-header {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            top: auto !important;
            margin: 0 !important;
            padding: 12px 16px calc(22px + env(safe-area-inset-bottom, 0px)) 16px !important;
            border-radius: 26px 26px 0 0 !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
            border-bottom: none !important;
            background: #ffffff !important;
            min-height: 68dvh;
            max-height: 88dvh;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            z-index: 1060 !important;
            box-shadow: 0 -12px 40px rgba(15, 23, 42, 0.18) !important;
            transform: translateY(105%);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, visibility 0.2s ease;
        }
        .services-sticky-header.mobile-sheet-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        [data-theme="dark"] .services-sticky-header {
            background: #171C26 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 -14px 44px rgba(0, 0, 0, 0.65) !important;
        }
        .inner-page-container.has-mobile-sheet {
            z-index: 1060 !important;
        }
        #mobileFilterSheetBackdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 1055;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }
        #mobileFilterSheetBackdrop.is-open {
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
        #mobileSecondaryFilters {
            display: block !important;
            height: auto !important;
        }
        #mobileFiltersToggleBtn {
            display: none !important;
        }
        .services-sticky-header #categoryPillsScroll {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            overflow: visible !important;
            padding-bottom: 4px !important;
        }
        .services-sticky-header .service-cat-link {
            width: 100% !important;
            height: auto !important;
            min-height: 44px !important;
            padding: 9px 11px !important;
            border-radius: 14px !important;
            font-size: 0.8rem !important;
            gap: 6px !important;
            justify-content: flex-start !important;
            white-space: normal !important;
            text-align: left !important;
        }
        .services-sticky-header .service-cat-link .badge {
            margin-left: auto !important;
            font-size: 0.7rem !important;
            padding: 3px 7px !important;
        }
        .services-sticky-header #sectorChipsScroll {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            overflow: visible !important;
            width: 100% !important;
        }
        .services-sticky-header #sectorChipsScroll .service-chip {
            width: 100% !important;
            justify-content: space-between !important;
            border-radius: 12px !important;
            padding: 8px 11px !important;
            height: 40px !important;
            font-size: 0.8rem !important;
        }
        .services-sticky-header #sectorChipsScroll .service-chip .chip-count {
            margin-left: auto !important;
        }
        .services-sticky-header #sectorChipsScroll + #resetFiltersBtn {
            width: 100% !important;
            justify-content: center !important;
            height: 38px !important;
            border-radius: 12px !important;
            margin-top: 6px;
        }
        .services-sticky-header #mobileSecondaryFilters .col-12 > .d-flex {
            flex-direction: column !important;
            align-items: stretch !important;
        }
        .services-sticky-header #compactSearchBox .form-control,
        .services-sticky-header #autoDetectLocationBtn {
            height: 40px !important;
            font-size: 0.84rem !important;
        }
        .services-sticky-header .raw-s2-dropdown {
            position: fixed !important;
            left: 14px !important;
            right: 14px !important;
            top: auto !important;
            bottom: calc(16px + env(safe-area-inset-bottom, 0px)) !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            border-radius: 18px !important;
            z-index: 1070 !important;
            box-shadow: 0 -10px 36px rgba(15, 23, 42, 0.25), 0 8px 24px rgba(15, 23, 42, 0.16) !important;
        }
        [data-theme="dark"] .services-sticky-header .raw-s2-dropdown {
            box-shadow: 0 -10px 36px rgba(0, 0, 0, 0.65) !important;
        }
        .services-sticky-header .raw-s2-list {
            max-height: 44dvh !important;
        }
        #mobileFloatingFilterBtn {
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
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        #mobileFloatingFilterBtn:active {
            transform: scale(0.95);
        }
        [data-theme="dark"] #mobileFloatingFilterBtn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.38);
        }
        #mobileFloatingFilterBtn .floating-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #ffffff;
            display: none;
        }
        [data-theme="dark"] #mobileFloatingFilterBtn .floating-filter-dot {
            background: #fde047;
        }
        #mobileFloatingFilterBtn.has-active-filters .floating-filter-dot {
            display: inline-block;
        }
        #servicesDirectoryMapContainer {
            border-radius: 18px !important;
            margin-bottom: 10px !important;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }
        #servicesDirectoryMap {
            height: calc(100dvh - 285px) !important;
            min-height: 410px !important;
            max-height: 600px !important;
        }
        #directoryMapCounterBadge {
            margin: 10px !important;
            padding: 5px 10px !important;
            font-size: 0.72rem !important;
            max-width: calc(100% - 64px);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            background: rgba(255, 255, 255, 0.94) !important;
            backdrop-filter: blur(8px);
        }
        [data-theme="dark"] #directoryMapCounterBadge {
            background: rgba(23, 28, 38, 0.92) !important;
            color: #f8fafc !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        #servicesDirectoryMap .leaflet-control-zoom a {
            width: 30px !important;
            height: 30px !important;
            line-height: 30px !important;
            font-size: 15px !important;
        }
        #servicesDirectoryMap .leaflet-popup-content-wrapper {
            border-radius: 14px;
            max-width: 240px;
        }
        #servicesDirectoryMap .leaflet-popup-content {
            margin: 10px 12px;
            font-size: 0.82rem;
        }
        .common-service-card {
            padding: 14px !important;
            border-radius: 16px !important;
        }
        .service-title-clamp {
            font-size: 0.96rem !important;
        }
        #activeFiltersSummaryBar {
            margin-bottom: 10px !important;
        }
        #activeFilterChipsContainer {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 2px;
            width: 100%;
        }
        #activeFilterChipsContainer::-webkit-scrollbar {
            display: none;
        }
    }

    .active-filter-chip {
        height: 29px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        border: 1px solid rgba(59, 130, 246, 0.22);
        background: rgba(59, 130, 246, 0.08);
        color: #1d4ed8;
        transition: all 0.16s ease;
    }
    .active-filter-chip:hover {
        background: rgba(59, 130, 246, 0.15);
    }
    .active-filter-chip.chip-gps {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.28);
        color: #047857;
    }
    .active-filter-chip.chip-sector {
        background: rgba(245, 158, 11, 0.1);
        border-color: rgba(245, 158, 11, 0.28);
        color: #b45309;
    }
    .active-filter-chip.chip-search {
        background: rgba(100, 116, 139, 0.1);
        border-color: rgba(100, 116, 139, 0.24);
        color: #334155;
    }
    .active-filter-chip.chip-clear-all {
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239, 68, 68, 0.25);
        color: #dc2626;
    }
    .active-filter-chip .chip-close-x {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.08);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.62rem;
    }
    [data-theme="dark"] .active-filter-chip {
        background: rgba(59, 130, 246, 0.16);
        border-color: rgba(96, 165, 250, 0.28);
        color: #93c5fd;
    }
    [data-theme="dark"] .active-filter-chip.chip-gps {
        background: rgba(16, 185, 129, 0.16);
        border-color: rgba(52, 211, 153, 0.28);
        color: #6ee7b7;
    }
    [data-theme="dark"] .active-filter-chip.chip-sector {
        background: rgba(245, 158, 11, 0.16);
        border-color: rgba(251, 191, 36, 0.28);
        color: #fcd34d;
    }
    [data-theme="dark"] .active-filter-chip.chip-search {
        background: rgba(148, 163, 184, 0.14);
        border-color: rgba(148, 163, 184, 0.25);
        color: #e2e8f0;
    }
    [data-theme="dark"] .active-filter-chip.chip-clear-all {
        background: rgba(239, 68, 68, 0.18);
        border-color: rgba(248, 113, 113, 0.3);
        color: #fca5a5;
    }
    [data-theme="dark"] .active-filter-chip .chip-close-x {
        background: rgba(255, 255, 255, 0.12);
    }
</style>
@endsection

@section('header')
<div class="d-flex justify-content-between align-items-center w-100">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" class="top-back-btn" data-turbo="false">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold text-truncate lang" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}" style="max-width: 180px;">{{ $titleEn }}</h6>
    </div>
    <div class="d-flex gap-2">
        <button class="top-back-btn fw-bold" onclick="changeLang(localStorage.getItem('app_lang') === 'en' ? 'bn' : 'en')" id="currentLang" style="font-size: 0.85rem;">BN</button>
        <button class="top-back-btn" onclick="toggleTheme()"><i class="fa-solid fa-moon"></i></button>
    </div>
</div>
@endsection

@section('content')
<div class="site-main-container inner-page-container py-2 py-lg-4 pb-5 mb-4 pb-lg-4 mb-lg-0">
    
    <div class="services-hero-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="services-hero-icon d-none d-sm-inline-flex">
                    <i class="fa-solid {{ $svcTheme['icon'] }}"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0 lang services-page-title" id="servicesPageTitle" style="line-height: 1.3; letter-spacing: -0.01em;" data-en="{{ $titleEn }}" data-bn="{{ $titleBn }}">{{ $titleBn }}</h2>
                    <p class="text-sub small mb-0 mt-1 d-none d-md-block lang" style="font-size: 0.8rem;" data-en="Verified emergency services across all 64 districts of Bangladesh" data-bn="বাংলাদেশের ৬৪ জেলার যাচাইকৃত জরুরি সেবা ডিরেক্টরি">বাংলাদেশের ৬৪ জেলার যাচাইকৃত জরুরি সেবা ডিরেক্টরি</p>
                </div>
            </div>

            <div class="d-lg-none flex-shrink-0">
                @auth
                    <button type="button" onclick="openAddServiceModal()" class="btn services-add-btn btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="height: 34px; font-size: 0.78rem;">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span class="lang" data-en="Add Service" data-bn="সেবা যোগ করুন">সেবা যোগ করুন</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn services-add-btn btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="height: 34px; font-size: 0.78rem;">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span class="lang" data-en="Login to Add" data-bn="সেবা যোগ করুন">সেবা যোগ করুন</span>
                    </a>
                @endauth
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="view-mode-toggle" role="group" aria-label="View mode">
                <button type="button" class="view-mode-btn active" id="btnListViewMode" onclick="switchDirectoryView('list')">
                    <i class="fa-solid fa-grip"></i>
                    <span class="lang" data-en="List View" data-bn="তালিকা ভিউ">তালিকা ভিউ</span>
                </button>
                <button type="button" class="view-mode-btn" id="btnMapViewMode" onclick="switchDirectoryView('map')">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span class="lang" data-en="Map View" data-bn="ম্যাপ ভিউ">ম্যাপ ভিউ</span>
                </button>
            </div>

            <div class="d-none d-lg-inline-flex align-items-center gap-2">
                @auth
                    <button type="button" onclick="openAddServiceModal()" class="btn services-add-btn btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span class="lang" data-en="Add Service" data-bn="নতুন সেবা যোগ করুন">নতুন সেবা যোগ করুন</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn services-add-btn btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="height: 38px;">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span class="lang" data-en="Login to Add" data-bn="সেবা যোগ করুন">সেবা যোগ করুন</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div id="mobileFilterSheetBackdrop" class="d-lg-none" onclick="closeMobileFilterSheet()"></div>

    <div class="services-sticky-header" id="servicesFilterBar">
        <div class="d-lg-none">
            <div class="mobile-sheet-handle"></div>
            <div class="d-flex align-items-center justify-content-between mb-2 pb-1">
                <span class="fw-bold small d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-danger"></i>
                    <span class="lang" data-en="Filter & Search Services" data-bn="ফিল্টার ও সেবা খুঁজুন">ফিল্টার ও সেবা খুঁজুন</span>
                </span>
                <button type="button" class="btn btn-sm btn-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" onclick="closeMobileFilterSheet()" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <div class="row g-2 align-items-center mb-2">
            <div class="col-12 col-lg" style="min-width: 0;">
                <div class="d-flex align-items-center gap-1" style="min-width: 0;">
                    <button type="button" id="catScrollLeftBtn" class="cat-scroll-nav-btn d-none" aria-label="Scroll left">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="d-flex align-items-center gap-2 overflow-x-auto drag-scroll-row flex-grow-1" id="categoryPillsScroll" style="scrollbar-width: none; min-width: 0;">
                        <a href="{{ url('/services') }}" data-service-type="all" data-title-bn="সকল জরুরি সেবা" data-title-en="All Emergency Services" onclick="return selectServiceType('all', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'all' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-layer-group"></i>
                            <span class="lang" data-en="All Services" data-bn="সকল সেবা">সকল সেবা</span>
                            <span class="badge rounded-pill {{ $type === 'all' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountAll">{{ $totalAllServices ?? $services->total() }}</span>
                        </a>
                        <a href="{{ url('/services/ambulance') }}" data-service-type="ambulance" data-title-bn="অ্যাম্বুলেন্স সেবা" data-title-en="Ambulance Services" onclick="return selectServiceType('ambulance', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'ambulance' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-truck-medical {{ $type === 'ambulance' ? 'text-white' : 'text-primary' }}" data-default-icon-color="text-primary"></i>
                            <span class="lang" data-en="Ambulance" data-bn="অ্যাম্বুলেন্স">অ্যাম্বুলেন্স</span>
                            <span class="badge rounded-pill {{ $type === 'ambulance' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountAmbulance">{{ $categoryCounts['ambulance'] ?? 0 }}</span>
                        </a>
                        <a href="{{ url('/services/fire_service') }}" data-service-type="fire_service" data-title-bn="ফায়ার সার্ভিস" data-title-en="Fire Service" onclick="return selectServiceType('fire_service', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'fire_service' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-fire-extinguisher {{ $type === 'fire_service' ? 'text-white' : 'text-danger' }}" data-default-icon-color="text-danger"></i>
                            <span class="lang" data-en="Fire Service" data-bn="ফায়ার সার্ভিস">ফায়ার সার্ভিস</span>
                            <span class="badge rounded-pill {{ $type === 'fire_service' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountFireService">{{ $categoryCounts['fire_service'] ?? 0 }}</span>
                        </a>
                        <a href="{{ url('/services/hospital') }}" data-service-type="hospital" data-title-bn="হাসপাতাল ও ক্লিনিক" data-title-en="Hospitals & Clinics" onclick="return selectServiceType('hospital', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'hospital' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-hospital {{ $type === 'hospital' ? 'text-white' : 'text-info' }}" data-default-icon-color="text-info"></i>
                            <span class="lang" data-en="Hospitals" data-bn="হাসপাতাল">হাসপাতাল</span>
                            <span class="badge rounded-pill {{ $type === 'hospital' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountHospital">{{ $categoryCounts['hospital'] ?? 0 }}</span>
                        </a>
                        <a href="{{ url('/services/pharmacy') }}" data-service-type="pharmacy" data-title-bn="ফার্মেসি ও ঔষধ" data-title-en="Pharmacies" onclick="return selectServiceType('pharmacy', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'pharmacy' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-prescription-bottle-medical {{ $type === 'pharmacy' ? 'text-white' : 'text-success' }}" data-default-icon-color="text-success"></i>
                            <span class="lang" data-en="Pharmacy" data-bn="ফার্মেসি">ফার্মেসি</span>
                            <span class="badge rounded-pill {{ $type === 'pharmacy' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountPharmacy">{{ $categoryCounts['pharmacy'] ?? 0 }}</span>
                        </a>
                        <a href="{{ url('/services/police') }}" data-service-type="police" data-title-bn="পুলিশ স্টেশন ও থানা" data-title-en="Police Stations" onclick="return selectServiceType('police', event)" class="btn rounded-pill px-3 fw-bold small text-nowrap d-inline-flex align-items-center gap-2 toolbar-control-38 service-cat-link {{ $type === 'police' ? 'btn-danger text-white shadow-sm' : 'service-cat-pill' }}">
                            <i class="fa-solid fa-building-shield {{ $type === 'police' ? 'text-white' : 'text-dark' }}" data-default-icon-color="text-dark"></i>
                            <span class="lang" data-en="Police" data-bn="পুলিশ">পুলিশ</span>
                            <span class="badge rounded-pill {{ $type === 'police' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}" id="catCountPolice">{{ $categoryCounts['police'] ?? 0 }}</span>
                        </a>
                    </div>
                    <button type="button" id="catScrollRightBtn" class="cat-scroll-nav-btn d-none" aria-label="Scroll right">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="col-12 col-lg-auto">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <button type="button" id="toggleSearchBtn" class="search-icon-trigger d-lg-none {{ !empty($searchQuery) ? 'd-none' : '' }}" aria-label="Search" title="খুঁজুন">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <div id="compactSearchBox" class="compact-search-box flex-grow-1 flex-lg-grow-0 d-lg-flex {{ empty($searchQuery) ? 'd-none' : 'is-open' }}" style="min-width: 220px;">
                        <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0"></i>
                        <input type="text" id="realtimeSearch" class="form-control border-0 p-0 shadow-none bg-transparent lang" value="{{ $searchQuery ?? '' }}" placeholder="সেবা, জেলা বা নম্বর খুঁজুন..." data-en="Search service, district or phone..." data-bn="সেবা, জেলা বা নম্বর খুঁজুন...">
                        <button type="button" id="clearSearchBtn" class="search-clear-btn p-0" style="display: {{ !empty($searchQuery) ? 'inline-block' : 'none' }};" title="Clear or close search">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    </div>
                    <button type="button" id="autoDetectLocationBtn" class="auto-detect-btn toolbar-control-38 flex-shrink-0 px-3" style="width: auto;" title="নিকটস্থ সেবা খুঁজুন">
                        <i class="fa-solid fa-location-crosshairs gps-pulse-icon"></i>
                        <span id="autoDetectBtnText" class="lang d-none d-sm-inline" data-en="Nearest (GPS)" data-bn="নিকটস্থ (GPS)">নিকটস্থ (GPS)</span>
                        <span class="d-sm-none">GPS</span>
                    </button>
                    <button type="button" id="mobileFiltersToggleBtn" class="mobile-filter-toggle-btn d-lg-none" data-bs-toggle="collapse" data-bs-target="#mobileSecondaryFilters" aria-expanded="false" aria-controls="mobileSecondaryFilters" title="ফিল্টার">
                        <i class="fa-solid fa-sliders"></i>
                        <span class="mobile-filter-dot"></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="collapse d-lg-block" id="mobileSecondaryFilters">
        <div class="row g-2 align-items-center pt-1 pt-lg-0">
            <div class="col-6 col-md-auto">
                <select id="divisionFilterSelect" class="form-select compact-select-pill" aria-label="বিভাগ নির্বাচন করুন">
                    <option value="all" {{ ($selectedDivision ?? 'all') === 'all' ? 'selected' : '' }}>সব বিভাগ ({{ $totalAllServices ?? $services->total() }})</option>
                    @foreach($divisionsData as $divKey => $div)
                        <option value="{{ $divKey }}" {{ ($selectedDivision ?? 'all') === $divKey ? 'selected' : '' }}>{{ $div['bn'] }} বিভাগ ({{ $divisionCounts[$divKey] ?? 0 }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-auto">
                <select id="districtFilterSelect" class="form-select compact-select-pill" aria-label="জেলা নির্বাচন করুন">
                    <option value="all">সব জেলা</option>
                </select>
            </div>

            <div class="col-12 col-md">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 overflow-x-auto drag-scroll-row" id="sectorChipsScroll" style="scrollbar-width: none;">
                        <button type="button" class="service-chip compact-chip-38 {{ ($selectedSector ?? 'all') === 'all' ? 'active' : '' }} flex-shrink-0" data-filter="all">
                            <span class="lang" data-en="All" data-bn="সব">সব</span>
                            <span class="badge rounded-pill chip-count" id="countAll">{{ $sectorCounts['all'] ?? $services->total() }}</span>
                        </button>
                        <button type="button" class="service-chip compact-chip-38 {{ ($selectedSector ?? 'all') === 'govt' ? 'active' : '' }} flex-shrink-0" data-filter="govt">
                            <i class="fa-solid fa-building-columns text-primary"></i>
                            <span class="lang" data-en="Govt" data-bn="সরকারি">সরকারি</span>
                            <span class="badge rounded-pill chip-count" id="countGovt">{{ $sectorCounts['govt'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="service-chip compact-chip-38 {{ ($selectedSector ?? 'all') === 'private' ? 'active' : '' }} flex-shrink-0" data-filter="private">
                            <i class="fa-solid fa-hospital-user text-success"></i>
                            <span class="lang" data-en="Private" data-bn="বেসরকারি">বেসরকারি</span>
                            <span class="badge rounded-pill chip-count" id="countPrivate">{{ $sectorCounts['private'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="service-chip compact-chip-38 {{ ($selectedSector ?? 'all') === '247' ? 'active' : '' }} flex-shrink-0" data-filter="247">
                            <i class="fa-solid fa-bolt text-warning"></i>
                            <span class="lang" data-en="24/7" data-bn="২৪/৭">২৪/৭</span>
                            <span class="badge rounded-pill chip-count" id="count247">{{ $sectorCounts['247'] ?? 0 }}</span>
                        </button>
                    </div>

                    <button type="button" id="resetFiltersBtn" class="reset-filter-pill flex-shrink-0" style="display: none;">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span class="lang" data-en="Reset" data-bn="রিসেট">রিসেট</span>
                    </button>
                </div>
            </div>
        </div>
        </div>
        <div class="d-lg-none mt-3 pt-1">
            <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm" onclick="closeMobileFilterSheet()">
                <i class="fa-solid fa-check me-1"></i>
                <span class="lang" data-en="Show Results" data-bn="ফলাফল দেখুন">ফলাফল দেখুন</span>
            </button>
        </div>
        <div id="servicesProgressTrack" class="services-progress-track">
            <div class="services-progress-bar"></div>
        </div>
    </div>

    <div id="activeFiltersSummaryBar" class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 d-none">
        <div class="d-flex flex-wrap align-items-center gap-2" id="activeFilterChipsContainer"></div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 d-none" id="servicesSkeletonGrid">
        @for($i = 0; $i < 6; $i++)
            <div class="col">
                <div class="common-service-card h-100 d-flex flex-column p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="skeleton-shimmer" style="width: 92px; height: 26px; border-radius: 999px;"></div>
                        <div class="skeleton-shimmer" style="width: 58px; height: 24px; border-radius: 999px;"></div>
                    </div>
                    <div class="skeleton-shimmer mb-2" style="width: 82%; height: 22px;"></div>
                    <div class="d-flex gap-2 mb-3">
                        <div class="skeleton-shimmer" style="width: 72px; height: 20px; border-radius: 999px;"></div>
                        <div class="skeleton-shimmer" style="width: 66px; height: 20px; border-radius: 999px;"></div>
                    </div>
                    <div class="skeleton-shimmer mb-4" style="width: 94%; height: 15px;"></div>
                    <div class="mt-auto pt-3 service-card-footer d-flex gap-2">
                        <div class="skeleton-shimmer flex-grow-1" style="height: 40px; border-radius: 999px;"></div>
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 50%;"></div>
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 50%;"></div>
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="serviceListContainer">
        @if($type != 'blood_donor')
            @include('frontend.partials.service_cards')
        @else
            <div class="col-12 text-center py-4">
                <p>Blood Donor UI Goes Here</p>
            </div>
        @endif
    </div>

    <div class="text-center py-5" id="noResultFound" style="display: {{ $services->count() === 0 ? 'block' : 'none' }};">
        <div class="p-4 rounded-4 mx-auto" style="max-width: 420px; background: rgba(148,163,184,0.06);">
            <i class="fa-solid fa-magnifying-glass fs-2 text-muted mb-2"></i>
            <h5 class="fw-bold mb-1 lang" data-en="No matching services found" data-bn="কোনো সেবা পাওয়া যায়নি">কোনো সেবা পাওয়া যায়নি</h5>
            <p class="text-sub small mb-3 lang" data-en="No emergency service found for this division or district. Try switching division or clearing filters." data-bn="এই বিভাগ বা জেলায় কোনো সেবা পাওয়া যায়নি। অন্য বিভাগ নির্বাচন করুন বা ফিল্টার পরিবর্তন করুন।">এই বিভাগ বা জেলায় কোনো সেবা পাওয়া যায়নি। অন্য বিভাগ নির্বাচন করুন বা ফিল্টার পরিবর্তন করুন।</p>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-2 fw-semibold" onclick="resetAllFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i>
                <span class="lang" data-en="Show All Services" data-bn="সব সেবা দেখুন">সব সেবা দেখুন</span>
            </button>
        </div>
    </div>

    <div id="servicesDirectoryMapContainer" class="d-none mb-4 position-relative">
        <div id="directoryMapCounterBadge" class="position-absolute top-0 end-0 m-3 px-3 py-1 rounded-pill bg-white shadow-sm border small fw-bold text-dark" style="z-index: 400;">
            <i class="fa-solid fa-map-pin text-danger me-1"></i>
            <span id="directoryMapCounterText">0টি লোকেশন</span>
        </div>
        <div id="servicesDirectoryMap"></div>
    </div>

    <div class="services-load-more-bar p-3 mt-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3" id="servicesLoadMoreWrapper" style="display: {{ $services->total() > 0 ? 'flex' : 'none' }} !important;">
        <div class="small fw-semibold text-sub" id="servicesResultCounter">
            {{ $services->lastItem() ?? 0 }} / {{ $services->total() }}টি সেবা দেখানো হচ্ছে
        </div>
        <button type="button" id="loadMoreServicesBtn" onclick="loadMoreServices()" class="btn btn-danger rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 {{ $services->hasMorePages() ? '' : 'd-none' }}">
            <i class="fa-solid fa-angles-down"></i>
            <span class="lang" data-en="Load More Services" data-bn="আরও সেবা দেখুন">আরও সেবা দেখুন</span>
        </button>
    </div>

    
    <div class="modal fade bottom-sheet-mobile" id="mapPopupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 overflow-hidden shadow-lg map-modal-content">
                <span class="sheet-drag-handle d-lg-none"></span>
                <div class="modal-header border-0 map-modal-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between gap-2">
                    <div style="min-width: 0; flex: 1;">
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span class="badge rounded-pill px-2 py-1 fw-bold" id="mapModalSectorBadge" style="font-size: 0.7rem; background: rgba(59, 130, 246, 0.12); color: #2563eb;">Service</span>
                            <span class="badge rounded-pill px-2 py-1 fw-bold map-modal-dist-badge" id="mapModalDistanceBadge" style="display: none;"></span>
                        </div>
                        <h5 class="modal-title fw-bold mb-0 text-truncate" id="mapModalTitle" style="font-size: 1.08rem; line-height: 1.35;">Location Details</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <button type="button" id="modalToggleRouteBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem; height: 34px;" onclick="toggleRouteInModal()">
                            <i class="fa-solid fa-route"></i>
                            <span id="modalToggleRouteText" class="lang" data-en="Hide Route" data-bn="রুট লুকান">রুট লুকান</span>
                        </button>
                        <button type="button" class="map-modal-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                
                <div class="modal-body p-0 position-relative">
                    <div id="mapRouteBadge" class="map-route-badge">
                        <i class="fa-solid fa-car text-primary"></i>
                        <span id="mapRouteBadgeText">রুট তৈরি হচ্ছে...</span>
                    </div>

                    <div id="serviceLeafletMap" style="height: 360px; width: 100%; z-index: 1;"></div>
                    
                    <div class="p-3 p-md-4 map-modal-footer-panel">
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-md-7">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                    <div style="min-width: 0;">
                                        <div class="fw-bold small text-sub mb-1 lang" data-en="Address" data-bn="ঠিকানা" style="font-size: 0.74rem;">ঠিকানা</div>
                                        <div class="fw-semibold text-main text-break mb-1" id="mapModalAddress" style="font-size: 0.92rem; line-height: 1.45;">-</div>
                                        <div class="d-inline-flex align-items-center gap-2 text-sub small">
                                            <i class="fa-solid fa-compass text-primary"></i>
                                            <span id="mapModalCoords" class="font-monospace" style="font-size: 0.76rem;">GPS: 0.000, 0.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-5">
                                <div class="d-grid gap-2">
                                    <a href="#" id="mapModalCallBtn" class="btn btn-success rounded-pill py-2 px-3 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm" style="min-height: 40px;">
                                        <i class="fa-solid fa-phone-volume"></i>
                                        <span id="mapModalPhoneText">Call Service</span>
                                    </a>
                                    <a href="#" id="getDirectionBtn" target="_blank" rel="noopener noreferrer" class="btn btn-primary rounded-pill py-2 px-3 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm" style="min-height: 40px;">
                                        <i class="fa-solid fa-diamond-turn-right"></i>
                                        <span class="lang" data-en="Navigate in Maps" data-bn="গুগল ম্যাপে দিকনির্দেশনা">গুগল ম্যাপে দিকনির্দেশনা</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<button type="button" id="mobileFloatingFilterBtn" class="d-lg-none" onclick="openMobileFilterSheet()" aria-label="Filter and Search">
    <i class="fa-solid fa-sliders"></i>
    <span class="lang" data-en="Filter & Search" data-bn="ফিল্টার ও খুঁজুন">ফিল্টার ও খুঁজুন</span>
    <span class="floating-filter-dot"></span>
</button>
@auth
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow-lg" style="background: var(--card-bg, #ffffff); color: var(--text-main, #0f172a);">
            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-0 lang" data-en="Add Missing Emergency Service" data-bn="নতুন জরুরি সেবা যোগ করুন">নতুন জরুরি সেবা যোগ করুন</h5>
                    <small class="text-sub lang" data-en="Submitted info will be published after admin verification." data-bn="তথ্যটি অ্যাডমিন যাচাইয়ের পর ডিরেক্টরিতে প্রকাশিত হবে।">তথ্যটি অ্যাডমিন যাচাইয়ের পর ডিরেক্টরিতে প্রকাশিত হবে।</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="addServiceAlert" class="alert d-none rounded-3 small fw-semibold mb-3" role="alert"></div>
                <form id="addServiceForm" onsubmit="submitNewService(event)">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold lang" data-en="Service Category *" data-bn="সেবার ধরন *">সেবার ধরন *</label>
                            <select name="type" id="addServiceType" class="form-select rounded-3 py-2" required>
                                <option value="pharmacy" {{ $type === 'pharmacy' ? 'selected' : '' }}>ফার্মেসি (Pharmacy)</option>
                                <option value="hospital" {{ $type === 'hospital' ? 'selected' : '' }}>হাসপাতাল ও ক্লিনিক (Hospital)</option>
                                <option value="ambulance" {{ $type === 'ambulance' ? 'selected' : '' }}>অ্যাম্বুলেন্স (Ambulance)</option>
                                <option value="fire_service" {{ $type === 'fire_service' ? 'selected' : '' }}>ফায়ার সার্ভিস (Fire Service)</option>
                                <option value="police" {{ $type === 'police' ? 'selected' : '' }}>পুলিশ স্টেশন (Police)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold lang" data-en="Name (Bangla) *" data-bn="প্রতিষ্ঠানের নাম (বাংলা) *">প্রতিষ্ঠানের নাম (বাংলা) *</label>
                            <input type="text" name="name_bn" id="addServiceNameBn" class="form-control rounded-3 py-2" placeholder="যেমন: লাজ ফার্মা, মিরপুর-১০" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold lang" data-en="Name (English)" data-bn="নাম (ইংরেজি - ঐচ্ছিক)">নাম (ইংরেজি - ঐচ্ছিক)</label>
                            <input type="text" name="name_en" id="addServiceNameEn" class="form-control rounded-3 py-2" placeholder="e.g. Lazz Pharma, Mirpur-10">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold lang" data-en="Phone Number *" data-bn="ফোন / হটলাইন নম্বর *">ফোন / হটলাইন নম্বর *</label>
                            <input type="text" name="phone" id="addServicePhone" class="form-control rounded-3 py-2" placeholder="01XXXXXXXXX" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold lang" data-en="Division *" data-bn="বিভাগ *">বিভাগ *</label>
                            <select name="division" id="addServiceDivision" class="form-select rounded-3 py-2" required onchange="populateAddDistricts()">
                                <option value="">নির্বাচন করুন</option>
                                @foreach($divisionsData as $divKey => $div)
                                    <option value="{{ $divKey }}">{{ $div['bn'] }} ({{ $div['en'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold lang" data-en="District *" data-bn="জেলা *">জেলা *</label>
                            <select name="district" id="addServiceDistrict" class="form-select rounded-3 py-2" required>
                                <option value="">আগে বিভাগ নির্বাচন করুন</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold lang" data-en="Full Address *" data-bn="পূর্ণ ঠিকানা *">পূর্ণ ঠিকানা *</label>
                            <textarea name="address" id="addServiceAddress" class="form-control rounded-3" rows="2" placeholder="রোড, এলাকা ও নিকটস্থ ল্যান্ডমার্ক লিখুন..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-bold mb-0 lang" data-en="GPS Coordinates (Optional)" data-bn="জিপিএস লোকেশন (ঐচ্ছিক)">জিপিএস লোকেশন (ঐচ্ছিক)</label>
                                <button type="button" onclick="fillCurrentGpsForService()" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-location-crosshairs me-1"></i> বর্তমান লোকেশন নিন
                                </button>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" name="lat" id="addServiceLat" class="form-control form-control-sm rounded-3" placeholder="Latitude">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="lng" id="addServiceLng" class="form-control form-control-sm rounded-3" placeholder="Longitude">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" id="addServiceSubmitBtn" class="btn btn-danger rounded-pill py-2.5 fw-bold">
                            <i class="fa-solid fa-paper-plane me-1"></i> তথ্য জমা দিন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endauth
@endsection

@section('js')
<script>
    var serviceDivisionsMap = @json($divisionsData);
    var addServiceModalInstance = null;

    window.openAddServiceModal = function() {
        const el = document.getElementById('addServiceModal');
        if (!el) return;
        const alertBox = document.getElementById('addServiceAlert');
        if (alertBox) {
            alertBox.className = 'alert d-none rounded-3 small fw-semibold mb-3';
            alertBox.textContent = '';
        }
        addServiceModalInstance = bootstrap.Modal.getOrCreateInstance(el);
        addServiceModalInstance.show();
    };

    window.populateAddDistricts = function() {
        const divKey = document.getElementById('addServiceDivision').value;
        const distSelect = document.getElementById('addServiceDistrict');
        distSelect.innerHTML = '';
        if (!divKey || !serviceDivisionsMap[divKey]) {
            distSelect.innerHTML = '<option value="">আগে বিভাগ নির্বাচন করুন</option>';
            return;
        }
        const districts = serviceDivisionsMap[divKey].districts || {};
        Object.keys(districts).forEach(function(dKey) {
            const opt = document.createElement('option');
            opt.value = dKey;
            opt.textContent = districts[dKey].bn + ' (' + districts[dKey].en + ')';
            distSelect.appendChild(opt);
        });
    };

    window.fillCurrentGpsForService = function() {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(function(pos) {
            document.getElementById('addServiceLat').value = pos.coords.latitude.toFixed(6);
            document.getElementById('addServiceLng').value = pos.coords.longitude.toFixed(6);
        }, function() {
            try {
                const raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                const cached = raw ? JSON.parse(raw) : null;
                if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                    document.getElementById('addServiceLat').value = Number(cached.lat).toFixed(6);
                    document.getElementById('addServiceLng').value = Number(cached.lng).toFixed(6);
                }
            } catch (e) {}
        }, {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        });
    };

    window.submitNewService = async function(e) {
        e.preventDefault();
        const form = document.getElementById('addServiceForm');
        const btn = document.getElementById('addServiceSubmitBtn');
        const alertBox = document.getElementById('addServiceAlert');
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> জমা হচ্ছে...';
        alertBox.className = 'alert d-none rounded-3 small fw-semibold mb-3';

        try {
            const res = await fetch("{{ route('services.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });
            const data = await res.json();
            if (res.status === 401 && data.login_url) {
                window.location.href = data.login_url;
                return;
            }
            if (!res.ok) {
                alertBox.className = 'alert alert-warning rounded-3 small fw-semibold mb-3';
                alertBox.textContent = data.message || 'অনুগ্রহ করে সকল সঠিক তথ্য দিন।';
                return;
            }
            alertBox.className = 'alert alert-success rounded-3 small fw-semibold mb-3';
            alertBox.textContent = data.message;
            form.reset();
            populateAddDistricts();
        } catch (err) {
            alertBox.className = 'alert alert-danger rounded-3 small fw-semibold mb-3';
            alertBox.textContent = 'সার্ভারের সাথে সংযোগ ব্যর্থ হয়েছে। আবার চেষ্টা করুন।';
        } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    };

    var mapModalInstance = null;
    var leafletMap = null;
    var leafletMarker = null;
    var currentUserMarker = null;
    var currentRouteLayer = null;
    var currentRouteOutline = null;
    var currentServiceCoords = null;
    var isRouteActive = false;

    var currentDivisionFilter = '{{ $selectedDivision ?? "all" }}';
    var currentDistrictFilter = '{{ $selectedDistrict ?? "all" }}';
    var currentServiceType = '{{ $type ?? "all" }}';
    var currentChipFilter = '{{ $selectedSector ?? "all" }}';
    var currentServicePage = {{ $services->currentPage() }};
    var totalMatchedServices = {{ $services->total() }};
    var shownServicesCount = {{ $services->lastItem() ?? 0 }};
    var searchDebounceTimer = null;
    var activeFilterController = null;
    var isDistanceSorted = false;

    var divisionsData = @json($divisionsData);

    function initOrUpdateServiceMap(lat, lng, title, address) {
        var mapContainer = document.getElementById('serviceLeafletMap');
        if (!mapContainer || typeof L === 'undefined') return;

        if (!leafletMap) {
            leafletMap = L.map('serviceLeafletMap', {
                zoomControl: true,
                scrollWheelZoom: true,
                attributionControl: false
            }).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(leafletMap);
        } else {
            leafletMap.setView([lat, lng], 15);
        }

        if (leafletMarker) {
            leafletMap.removeLayer(leafletMarker);
        }

        var customIcon = L.divIcon({
            className: 'custom-map-pin',
            html: '<div style="background: #ef4444; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.5); border: 2.5px solid white; font-size: 14px;"><i class="fa-solid fa-location-dot"></i></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -34]
        });

        leafletMarker = L.marker([lat, lng], { icon: customIcon }).addTo(leafletMap);

        var popupContent = '<div style="font-family: inherit; min-width: 170px; padding: 4px;">' +
            '<h6 style="font-weight: 800; margin-bottom: 4px; font-size: 0.95rem; color: #0f172a;">' + title + '</h6>' +
            '<p style="font-size: 0.8rem; color: #64748b; margin-bottom: 0;">' + (address || '') + '</p>' +
            '</div>';
        leafletMarker.bindPopup(popupContent);
        leafletMap.invalidateSize();
    }

    function openMapModal(lat, lng, nameEn, nameBn, address, phone, sector, btnEl) {
        var nLat = parseFloat(lat);
        var nLng = parseFloat(lng);
        var isBn = localStorage.getItem('app_lang') === 'bn';

        if (isNaN(nLat) || isNaN(nLng)) {
            Swal.fire({ icon: 'warning', text: isBn ? 'এই সেবার কোনো লোকেশন স্থানাঙ্ক পাওয়া যায়নি।' : 'No GPS coordinates found for this service.', confirmButtonColor: '#ef4444' });
            return;
        }

        var title = isBn ? (nameBn || nameEn) : nameEn;
        currentServiceCoords = { lat: nLat, lng: nLng, title: title, address: address };

        var titleEl = document.getElementById('mapModalTitle');
        if (titleEl) titleEl.textContent = title;

        var addrEl = document.getElementById('mapModalAddress');
        if (addrEl) addrEl.textContent = address || (isBn ? 'ঠিকানা উপলব্ধ নেই' : 'Address not specified');

        var coordsEl = document.getElementById('mapModalCoords');
        if (coordsEl) coordsEl.textContent = 'GPS: ' + nLat.toFixed(5) + ', ' + nLng.toFixed(5);

        isRouteActive = true;
        var routeBadge = document.getElementById('mapRouteBadge');
        if (routeBadge) routeBadge.style.display = 'none';

        var toggleRouteText = document.getElementById('modalToggleRouteText');
        if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট লুকান' : 'Hide Route';

        var isGovt = sector === 'govt';
        var sectorBadge = document.getElementById('mapModalSectorBadge');
        if (sectorBadge) {
            if (isGovt) {
                sectorBadge.textContent = isBn ? '🏛️ সরকারি' : 'Govt';
                sectorBadge.style.background = 'rgba(59, 130, 246, 0.1)';
                sectorBadge.style.color = '#2563eb';
            } else {
                sectorBadge.textContent = isBn ? '🏥 বেসরকারি' : 'Private';
                sectorBadge.style.background = 'rgba(16, 185, 129, 0.1)';
                sectorBadge.style.color = '#059669';
            }
        }

        var distBadge = '';
        if (btnEl) {
            var card = btnEl.closest('.service-card-item');
            if (card) {
                var badgeEl = card.querySelector('.distance-badge');
                if (badgeEl) distBadge = badgeEl.textContent.trim();
            }
        }
        var mapDistBadge = document.getElementById('mapModalDistanceBadge');
        if (mapDistBadge) {
            if (distBadge) {
                mapDistBadge.textContent = distBadge;
                mapDistBadge.style.display = 'inline-block';
            } else {
                mapDistBadge.style.display = 'none';
            }
        }

        var callBtn = document.getElementById('mapModalCallBtn');
        var phoneText = document.getElementById('mapModalPhoneText');
        if (callBtn) {
            if (phone) {
                callBtn.href = 'tel:' + phone;
                callBtn.style.display = 'flex';
                if (phoneText) phoneText.textContent = (isBn ? 'কল দিন: ' : 'Call: ') + phone;
            } else {
                callBtn.style.display = 'none';
            }
        }

        var originParam = window.currentUserCoords ? ('&origin=' + window.currentUserCoords.lat + ',' + window.currentUserCoords.lng) : '';
        var directionUrl = 'https://www.google.com/maps/dir/?api=1' + originParam + '&destination=' + nLat + ',' + nLng + '&travelmode=driving';
        var getDirBtn = document.getElementById('getDirectionBtn');
        if (getDirBtn) getDirBtn.href = directionUrl;

        var modalEl = document.getElementById('mapPopupModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            if (!mapModalInstance) {
                mapModalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            }
            mapModalInstance.show();
        }

        setTimeout(function() {
            if (leafletMap) {
                if (currentRouteLayer) { leafletMap.removeLayer(currentRouteLayer); currentRouteLayer = null; }
                if (currentRouteOutline) { leafletMap.removeLayer(currentRouteOutline); currentRouteOutline = null; }
                if (currentUserMarker) { leafletMap.removeLayer(currentUserMarker); currentUserMarker = null; }
            }
            initOrUpdateServiceMap(nLat, nLng, title, address);
            drawRouteFromCurrentLocation(true);
        }, 180);
    }

    function drawRouteFromCurrentLocation(focusOnRoute) {
        if (typeof focusOnRoute === 'undefined') focusOnRoute = true;
        var isBn = localStorage.getItem('app_lang') === 'bn';

        if (!window.currentUserCoords) {
            try {
                var saved = sessionStorage.getItem('user_coords');
                if (saved) window.currentUserCoords = JSON.parse(saved);
            } catch(e) {}
        }

        var badgeText = document.getElementById('mapRouteBadgeText');
        var routeBadge = document.getElementById('mapRouteBadge');
        var toggleRouteText = document.getElementById('modalToggleRouteText');

        if (!window.currentUserCoords) {
            if (navigator.geolocation) {
                if (badgeText) badgeText.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (isBn ? 'আপনার অবস্থান খোঁজা হচ্ছে...' : 'Locating you...');
                if (routeBadge) routeBadge.style.display = 'flex';

                navigator.geolocation.getCurrentPosition(function(position) {
                    window.currentUserCoords = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    try {
                        sessionStorage.setItem('user_coords', JSON.stringify(window.currentUserCoords));
                    } catch(e) {}
                    drawRouteFromCurrentLocation(true);
                }, function() {
                    try {
                        var raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                        var cached = raw ? JSON.parse(raw) : null;
                        if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                            window.currentUserCoords = { lat: cached.lat, lng: cached.lng };
                            drawRouteFromCurrentLocation(true);
                            return;
                        }
                    } catch (e) {}
                    if (routeBadge) routeBadge.style.display = 'none';
                    if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট দেখুন' : 'Show Route';
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            } else {
                if (routeBadge) routeBadge.style.display = 'none';
                if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট দেখুন' : 'Show Route';
            }
            return;
        }

        if (!currentServiceCoords || !leafletMap) return;

        var uLat = window.currentUserCoords.lat;
        var uLng = window.currentUserCoords.lng;
        var sLat = currentServiceCoords.lat;
        var sLng = currentServiceCoords.lng;

        if (currentUserMarker) {
            leafletMap.removeLayer(currentUserMarker);
        }
        var userIcon = L.divIcon({
            className: 'custom-user-pin',
            html: '<div class="user-pulse-marker" title="Your Location"><div class="user-pulse-dot"></div><div class="user-pulse-ring"></div></div>',
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });
        currentUserMarker = L.marker([uLat, uLng], { icon: userIcon }).addTo(leafletMap);
        currentUserMarker.bindPopup('<div class="p-1 fw-bold text-primary small">' + (isBn ? '📍 আপনার বর্তমান অবস্থান' : '📍 Your Current Location') + '</div>');

        var directionUrl = 'https://www.google.com/maps/dir/?api=1&origin=' + uLat + ',' + uLng + '&destination=' + sLat + ',' + sLng + '&travelmode=driving';
        var getDirBtn = document.getElementById('getDirectionBtn');
        if (getDirBtn) getDirBtn.href = directionUrl;

        if (currentRouteLayer) leafletMap.removeLayer(currentRouteLayer);
        if (currentRouteOutline) leafletMap.removeLayer(currentRouteOutline);

        if (badgeText) badgeText.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (isBn ? 'রুট তৈরি হচ্ছে...' : 'Calculating road route...');
        if (routeBadge) routeBadge.style.display = 'flex';

        var osrmUrl = 'https://router.project-osrm.org/route/v1/driving/' + uLng + ',' + uLat + ';' + sLng + ',' + sLat + '?overview=full&geometries=geojson';

        fetch(osrmUrl)
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data && data.routes && data.routes.length > 0) {
                    var route = data.routes[0];
                    var coords = route.geometry.coordinates.map(function(c) { return [c[1], c[0]]; });
                    var distKm = (route.distance / 1000).toFixed(1);
                    var durationMin = Math.round(route.duration / 60);

                    currentRouteOutline = L.polyline(coords, {
                        color: '#1d4ed8',
                        weight: 8,
                        opacity: 0.35,
                        lineJoin: 'round'
                    }).addTo(leafletMap);

                    currentRouteLayer = L.polyline(coords, {
                        color: '#2563eb',
                        weight: 5,
                        opacity: 0.95,
                        lineJoin: 'round'
                    }).addTo(leafletMap);

                    var infoText = isBn 
                        ? ('🚗 দূরত্ব: ' + distKm + ' কিমি • প্রায় ' + durationMin + ' মিনিট ড্রাইভ')
                        : ('🚗 Distance: ' + distKm + ' km • ~' + durationMin + ' mins drive');
                    if (badgeText) badgeText.textContent = infoText;
                    var modalDistBadge = document.getElementById('mapModalDistanceBadge');
                    if (modalDistBadge) {
                        modalDistBadge.textContent = distKm + (isBn ? ' কিমি' : ' km');
                        modalDistBadge.style.display = 'inline-block';
                    }
                    if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট লুকান' : 'Hide Route';
                    isRouteActive = true;

                    if (focusOnRoute) {
                        leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
                    }
                } else {
                    fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn);
                }
            })
            .catch(function(err) {
                fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn);
            });
    }

    function fallbackDashedRoute(uLat, uLng, sLat, sLng, isBn) {
        var latlngs = [[uLat, uLng], [sLat, sLng]];
        currentRouteLayer = L.polyline(latlngs, {
            color: '#2563eb',
            weight: 4,
            dashArray: '8, 8',
            opacity: 0.85
        }).addTo(leafletMap);

        var straightDist = calculateDistance(uLat, uLng, sLat, sLng);
        var infoText = isBn 
            ? ('📍 সরলরেখা দূরত্ব: ' + straightDist.toFixed(1) + ' কিমি')
            : ('📍 Direct Distance: ' + straightDist.toFixed(1) + ' km');
        var badgeText = document.getElementById('mapRouteBadgeText');
        if (badgeText) badgeText.textContent = infoText;

        var toggleRouteText = document.getElementById('modalToggleRouteText');
        if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট লুকান' : 'Hide Route';
        isRouteActive = true;

        leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
    }

    function toggleRouteInModal() {
        var isBn = localStorage.getItem('app_lang') === 'bn';
        var routeBadge = document.getElementById('mapRouteBadge');
        var toggleRouteText = document.getElementById('modalToggleRouteText');

        if (isRouteActive) {
            if (currentRouteLayer) { leafletMap.removeLayer(currentRouteLayer); currentRouteLayer = null; }
            if (currentRouteOutline) { leafletMap.removeLayer(currentRouteOutline); currentRouteOutline = null; }
            if (currentUserMarker) { leafletMap.removeLayer(currentUserMarker); currentUserMarker = null; }
            if (routeBadge) routeBadge.style.display = 'none';
            if (toggleRouteText) toggleRouteText.textContent = isBn ? 'রুট দেখুন' : 'Show Route';
            isRouteActive = false;

            if (currentServiceCoords) {
                leafletMap.setView([currentServiceCoords.lat, currentServiceCoords.lng], 16);
                if (leafletMarker) leafletMarker.openPopup();
            }
        } else {
            drawRouteFromCurrentLocation(true);
        }
    }

    function calculateDistance(lat1, lon1, lat2, lon2) {
        var aLat = Number(lat1), aLon = Number(lon1), bLat = Number(lat2), bLon = Number(lon2);
        if (!isFinite(aLat) || !isFinite(aLon) || !isFinite(bLat) || !isFinite(bLon)) return null;
        if (aLat < -90 || aLat > 90 || bLat < -90 || bLat > 90 || aLon < -180 || aLon > 180 || bLon < -180 || bLon > 180) return null;
        if ((aLat === 0 && aLon === 0) || (bLat === 0 && bLon === 0)) return null;
        var R = 6371;
        var dLat = (bLat - aLat) * Math.PI / 180;
        var dLon = (bLon - aLon) * Math.PI / 180;
        var a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(aLat * Math.PI / 180) * Math.cos(bLat * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        var straightDist = R * c;
        return straightDist * 1.35;
    }

    function updateDistrictDropdown(divisionKey) {
        var isBn = localStorage.getItem('app_lang') === 'bn';
        var select = document.getElementById('districtFilterSelect');
        if (!select) return;

        select.innerHTML = '';

        var allLabel = isBn ? 'সব জেলা' : 'All Districts';
        if (divisionKey !== 'all' && divisionsData[divisionKey]) {
            var divName = isBn ? divisionsData[divisionKey].bn : divisionsData[divisionKey].en;
            allLabel = isBn ? (divName + ' বিভাগের সকল জেলা') : ('All Districts in ' + divName);
        }

        var defaultOpt = document.createElement('option');
        defaultOpt.value = 'all';
        defaultOpt.textContent = allLabel;
        select.appendChild(defaultOpt);

        if (divisionKey === 'all') {
            Object.entries(divisionsData).forEach(function(entry) {
                var dKey = entry[0];
                var dObj = entry[1];
                var optGroup = document.createElement('optgroup');
                optGroup.label = isBn ? dObj.bn : dObj.en;
                Object.entries(dObj.districts).forEach(function(distEntry) {
                    var distKey = distEntry[0];
                    var distObj = distEntry[1];
                    var opt = document.createElement('option');
                    opt.value = distKey;
                    opt.textContent = isBn ? (distObj.bn + ' (' + distObj.en + ')') : (distObj.en + ' (' + distObj.bn + ')');
                    optGroup.appendChild(opt);
                });
                select.appendChild(optGroup);
            });
        } else if (divisionsData[divisionKey]) {
            Object.entries(divisionsData[divisionKey].districts).forEach(function(distEntry) {
                var distKey = distEntry[0];
                var distObj = distEntry[1];
                var opt = document.createElement('option');
                opt.value = distKey;
                opt.textContent = isBn ? (distObj.bn + ' (' + distObj.en + ')') : (distObj.en + ' (' + distObj.bn + ')');
                select.appendChild(opt);
            });
        }

        if (currentDistrictFilter && currentDistrictFilter !== 'all') {
            select.value = currentDistrictFilter;
        } else {
            select.value = 'all';
        }

        if (typeof select._rawSelect2Sync === 'function') {
            select._rawSelect2Sync();
        }
    }

    var directoryMap = null;
    var directoryMarkersLayer = null;
    var currentDirectoryView = 'list';

    window.copyServicePhone = function(phone, btnEl) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(phone).then(function() {
            var icon = btnEl.querySelector('i');
            if (icon) {
                icon.className = 'fa-solid fa-check text-success';
                setTimeout(function() {
                    icon.className = 'fa-regular fa-copy';
                }, 1500);
            }
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                var tip = bootstrap.Tooltip.getInstance(btnEl);
                var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
                if (tip) {
                    var origTitle = btnEl.getAttribute('data-bs-original-title') || btnEl.getAttribute('title') || '';
                    btnEl.setAttribute('data-bs-original-title', isBn ? 'কপি হয়েছে!' : 'Copied!');
                    tip.show();
                    setTimeout(function() {
                        btnEl.setAttribute('data-bs-original-title', origTitle);
                        tip.hide();
                    }, 1200);
                }
            }
        });
    };

    function getServiceBasePath(serviceType) {
        var t = (typeof serviceType !== 'undefined' && serviceType) ? serviceType : currentServiceType;
        return t && t !== 'all' ? ('/services/' + t) : '/services';
    }

    function buildServicesUrl() {
        var searchInput = document.getElementById('realtimeSearch');
        var searchValue = (searchInput ? searchInput.value : '').trim();
        var urlParams = new URLSearchParams();
        if (currentDivisionFilter !== 'all') urlParams.set('division', currentDivisionFilter);
        if (currentDistrictFilter !== 'all') urlParams.set('district', currentDistrictFilter);
        if (currentChipFilter !== 'all') urlParams.set('sector', currentChipFilter);
        if (searchValue !== '') urlParams.set('search', searchValue);
        if (currentDirectoryView === 'map') urlParams.set('view', 'map');
        var qs = urlParams.toString();
        return getServiceBasePath() + (qs ? '?' + qs : '');
    }

    function syncUrlState() {
        var nextUrl = buildServicesUrl();
        var preservedState = (window.history.state && typeof window.history.state === 'object')
            ? Object.assign({}, window.history.state, { proyojonUrl: nextUrl })
            : { proyojonUrl: nextUrl };
        window.history.replaceState(preservedState, '', nextUrl);
    }

    window.selectServiceType = function(newType, event) {
        if (event && (event.metaKey || event.ctrlKey || event.shiftKey || event.button === 1)) {
            return true;
        }
        if (event) event.preventDefault();
        if (newType === currentServiceType) return false;

        currentServiceType = newType;
        var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';

        document.querySelectorAll('.service-cat-link').forEach(function(link) {
            var linkType = link.getAttribute('data-service-type');
            var isActive = linkType === newType;
            link.classList.toggle('btn-danger', isActive);
            link.classList.toggle('text-white', isActive);
            link.classList.toggle('shadow-sm', isActive);
            link.classList.toggle('service-cat-pill', !isActive);

            var icon = link.querySelector('i');
            if (icon) {
                var defaultColor = icon.getAttribute('data-default-icon-color');
                if (defaultColor) {
                    icon.classList.toggle('text-white', isActive);
                    icon.classList.toggle(defaultColor, !isActive);
                }
            }

            var badge = link.querySelector('.badge');
            if (badge) {
                badge.classList.toggle('bg-white', isActive);
                badge.classList.toggle('text-danger', isActive);
                badge.classList.toggle('bg-secondary', !isActive);
                badge.classList.toggle('bg-opacity-10', !isActive);
                badge.classList.toggle('text-muted', !isActive);
            }

            if (isActive) {
                var tBn = link.getAttribute('data-title-bn');
                var tEn = link.getAttribute('data-title-en');
                var titleEl = document.getElementById('servicesPageTitle');
                var breadEl = document.getElementById('servicesBreadcrumbActive');
                if (titleEl && tBn && tEn) {
                    titleEl.setAttribute('data-bn', tBn);
                    titleEl.setAttribute('data-en', tEn);
                    titleEl.textContent = isBn ? tBn : tEn;
                }
                if (breadEl && tBn) {
                    breadEl.textContent = isBn ? tBn : tEn;
                }
            }
        });

        applyServiceFilters();
        return false;
    };

    window.switchDirectoryView = function(mode) {
        currentDirectoryView = mode;
        var listEl = document.getElementById('serviceListContainer');
        var mapEl = document.getElementById('servicesDirectoryMapContainer');
        var loadMoreEl = document.getElementById('servicesLoadMoreWrapper');
        var btnList = document.getElementById('btnListViewMode');
        var btnMap = document.getElementById('btnMapViewMode');

        if (mode === 'map') {
            if (listEl) listEl.classList.add('d-none');
            if (loadMoreEl) loadMoreEl.style.setProperty('display', 'none', 'important');
            if (mapEl) mapEl.classList.remove('d-none');
            if (btnList) btnList.classList.remove('active');
            if (btnMap) btnMap.classList.add('active');
            syncUrlState();
            loadAllMapMarkers();
        } else {
            if (listEl) listEl.classList.remove('d-none');
            if (loadMoreEl) {
                loadMoreEl.style.setProperty('display', totalMatchedServices > 0 ? 'flex' : 'none', 'important');
            }
            if (mapEl) mapEl.classList.add('d-none');
            if (btnList) btnList.classList.add('active');
            if (btnMap) btnMap.classList.remove('active');
            syncUrlState();
        }
    };

    async function loadAllMapMarkers() {
        var searchInput = document.getElementById('realtimeSearch');
        var searchValue = (searchInput ? searchInput.value : '').trim();
        var counterTextEl = document.getElementById('directoryMapCounterText');
        var progressTrack = document.getElementById('servicesProgressTrack');
        var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';

        if (progressTrack) progressTrack.classList.add('is-loading');
        if (counterTextEl) {
            counterTextEl.textContent = isBn ? 'লোড হচ্ছে...' : 'Loading...';
        }

        if (typeof axios === 'undefined') {
            if (progressTrack) progressTrack.classList.remove('is-loading');
            renderDirectoryMapMarkers();
            return;
        }

        try {
            var params = {
                for_map: 1,
                division: currentDivisionFilter,
                district: currentDistrictFilter,
                sector: currentChipFilter
            };
            if (searchValue !== '') params.search = searchValue;
            if (isDistanceSorted && window.currentUserCoords) {
                params.lat = window.currentUserCoords.lat;
                params.lng = window.currentUserCoords.lng;
            }
            var res = await axios.get(getServiceBasePath(), {
                params: params,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            renderDirectoryMapMarkers(res.data.markers || []);
        } catch (e) {
            renderDirectoryMapMarkers();
        } finally {
            if (progressTrack) progressTrack.classList.remove('is-loading');
        }
    }

    function renderDirectoryMapMarkers(markersData) {
        if (typeof L === 'undefined') return;
        var mapDiv = document.getElementById('servicesDirectoryMap');
        if (!mapDiv) return;

        if (!directoryMap) {
            directoryMap = L.map('servicesDirectoryMap').setView([23.8103, 90.4125], 7);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(directoryMap);
            directoryMarkersLayer = L.layerGroup().addTo(directoryMap);
        }

        directoryMarkersLayer.clearLayers();
        var items = markersData;
        if (!items) {
            items = [];
            document.querySelectorAll('#serviceListContainer .service-card-item').forEach(function(el) {
                var lat = parseFloat(el.getAttribute('data-lat'));
                var lng = parseFloat(el.getAttribute('data-lng'));
                if (!isNaN(lat) && !isNaN(lng)) {
                    items.push({
                        name: el.getAttribute('data-name') || '',
                        address: el.getAttribute('data-address') || '',
                        phone: el.getAttribute('data-phone') || '',
                        lat: lat,
                        lng: lng
                    });
                }
            });
        }

        var bounds = [];
        items.forEach(function(item) {
            var marker = L.marker([item.lat, item.lng]);
            var popupHtml = '<div style="min-width: 180px;">' +
                '<div style="font-weight: 700; font-size: 0.9rem; margin-bottom: 4px; color: #0f172a;">' + item.name + '</div>' +
                (item.address ? '<div style="font-size: 0.78rem; color: #475569; margin-bottom: 6px;">' + item.address + '</div>' : '') +
                '<a href="tel:' + item.phone + '" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-bold text-white text-decoration-none">কল করুন • ' + item.phone + '</a>' +
                '</div>';
            marker.bindPopup(popupHtml);
            directoryMarkersLayer.addLayer(marker);
            bounds.push([item.lat, item.lng]);
        });

        var counterTextEl = document.getElementById('directoryMapCounterText');
        if (counterTextEl) {
            var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
            counterTextEl.textContent = isBn
                ? (items.length + 'টি লোকেশন ম্যাপে দেখানো হচ্ছে')
                : (items.length + ' locations on map');
        }

        setTimeout(function() {
            directoryMap.invalidateSize();
            if (bounds.length > 0) {
                directoryMap.fitBounds(bounds, { padding: [36, 36], maxZoom: 14 });
            }
        }, 120);
    }

    function getPerPageForViewport() {
        return window.innerWidth < 992 ? 12 : 18;
    }

    window.clearSingleFilter = function(filterKey) {
        if (filterKey === 'division') {
            currentDivisionFilter = 'all';
            currentDistrictFilter = 'all';
            var divSelect = document.getElementById('divisionFilterSelect');
            if (divSelect) {
                divSelect.value = 'all';
                if (typeof divSelect._rawSelect2Sync === 'function') divSelect._rawSelect2Sync();
            }
            updateDistrictDropdown('all');
        } else if (filterKey === 'district') {
            currentDistrictFilter = 'all';
            var distSelect = document.getElementById('districtFilterSelect');
            if (distSelect) {
                distSelect.value = 'all';
                if (typeof distSelect._rawSelect2Sync === 'function') distSelect._rawSelect2Sync();
            }
        } else if (filterKey === 'sector') {
            currentChipFilter = 'all';
            document.querySelectorAll('.service-chip').forEach(function(c) { c.classList.remove('active'); });
            var allChip = document.querySelector('.service-chip[data-filter="all"]');
            if (allChip) allChip.classList.add('active');
        } else if (filterKey === 'search') {
            var searchInput = document.getElementById('realtimeSearch');
            if (searchInput) searchInput.value = '';
        } else if (filterKey === 'gps') {
            isDistanceSorted = false;
            var autoBtn = document.getElementById('autoDetectLocationBtn');
            if (autoBtn) autoBtn.classList.remove('active-gps');
            var btnText = document.getElementById('autoDetectBtnText');
            var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
            if (btnText) btnText.textContent = isBn ? 'নিকটস্থ (GPS)' : 'Nearest (GPS)';
        }
        applyServiceFilters();
    };

    function renderActiveFilterChips(searchValue) {
        var bar = document.getElementById('activeFiltersSummaryBar');
        var container = document.getElementById('activeFilterChipsContainer');
        if (!bar || !container) return;

        var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
        var chips = [];

        if (currentDivisionFilter !== 'all') {
            var divLabel = divisionsData[currentDivisionFilter]
                ? (isBn ? divisionsData[currentDivisionFilter].bn + ' বিভাগ' : divisionsData[currentDivisionFilter].en + ' Division')
                : currentDivisionFilter;
            chips.push({ key: 'division', label: divLabel });
        }
        if (currentDistrictFilter !== 'all') {
            var distLabel = currentDistrictFilter;
            if (divisionsData[currentDivisionFilter] && divisionsData[currentDivisionFilter].districts[currentDistrictFilter]) {
                distLabel = isBn
                    ? divisionsData[currentDivisionFilter].districts[currentDistrictFilter].bn
                    : divisionsData[currentDivisionFilter].districts[currentDistrictFilter].en;
            }
            chips.push({ key: 'district', label: distLabel });
        }
        if (currentChipFilter !== 'all') {
            var sectorMap = {
                govt: isBn ? 'সরকারি' : 'Govt',
                private: isBn ? 'বেসরকারি' : 'Private',
                '247': isBn ? '২৪/৭ খোলা' : '24/7 Open'
            };
            chips.push({ key: 'sector', label: sectorMap[currentChipFilter] || currentChipFilter });
        }
        if (searchValue.length > 0) {
            chips.push({ key: 'search', label: '"' + searchValue + '"' });
        }
        if (isDistanceSorted) {
            chips.push({ key: 'gps', label: isBn ? 'দূরত্ব অনুযায়ী (GPS)' : 'Nearest (GPS)' });
        }

        if (chips.length === 0) {
            bar.classList.add('d-none');
            container.innerHTML = '';
            return;
        }

        bar.classList.remove('d-none');
        var iconMap = {
            division: 'fa-map',
            district: 'fa-location-dot',
            sector: 'fa-sliders',
            search: 'fa-magnifying-glass',
            gps: 'fa-location-crosshairs'
        };
        var clsMap = {
            division: '',
            district: '',
            sector: 'chip-sector',
            search: 'chip-search',
            gps: 'chip-gps'
        };
        var html = chips.map(function(ch) {
            var iconCls = iconMap[ch.key] || 'fa-filter';
            var chipCls = clsMap[ch.key] || '';
            return '<button type="button" onclick="clearSingleFilter(\'' + ch.key + '\')" class="active-filter-chip ' + chipCls + '">' +
                '<i class="fa-solid ' + iconCls + '" style="font-size: 0.68rem;"></i>' +
                '<span>' + ch.label + '</span>' +
                '<span class="chip-close-x"><i class="fa-solid fa-xmark"></i></span>' +
                '</button>';
        }).join('');
        if (chips.length >= 2) {
            html += '<button type="button" onclick="resetAllServiceFilters()" class="active-filter-chip chip-clear-all">' +
                '<i class="fa-solid fa-rotate-left" style="font-size: 0.68rem;"></i>' +
                '<span>' + (isBn ? 'সব মুছুন' : 'Clear all') + '</span>' +
                '</button>';
        }
        container.innerHTML = html;
    }

    function updateFilterUiState() {
        var searchInput = document.getElementById('realtimeSearch');
        var searchValue = (searchInput ? searchInput.value : '').trim();
        var clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn) {
            clearBtn.style.display = searchValue.length > 0 ? 'inline-block' : 'none';
        }

        var resetBtn = document.getElementById('resetFiltersBtn');
        if (resetBtn) {
            var shouldShowReset = currentDivisionFilter !== 'all' || currentDistrictFilter !== 'all' || currentChipFilter !== 'all' || searchValue.length > 0 || isDistanceSorted;
            resetBtn.style.display = shouldShowReset ? 'inline-flex' : 'none';
        }
        var mobileToggleBtn = document.getElementById('mobileFiltersToggleBtn');
        var hasSecondaryFilters = currentDivisionFilter !== 'all' || currentDistrictFilter !== 'all' || currentChipFilter !== 'all';
        if (mobileToggleBtn) {
            mobileToggleBtn.classList.toggle('has-active-filters', hasSecondaryFilters);
        }
        var floatingFilterBtn = document.getElementById('mobileFloatingFilterBtn');
        if (floatingFilterBtn) {
            var hasAnyMobileFilter = hasSecondaryFilters || searchValue.length > 0 || isDistanceSorted;
            floatingFilterBtn.classList.toggle('has-active-filters', hasAnyMobileFilter);
        }
        renderActiveFilterChips(searchValue);
        updateLocationBannerText();
    }

    async function fetchServicesFromServer(page, append) {
        if (typeof page === 'undefined') page = 1;
        if (typeof append === 'undefined') append = false;

        var container = document.getElementById('serviceListContainer');
        var noResult = document.getElementById('noResultFound');
        var loadMoreWrapper = document.getElementById('servicesLoadMoreWrapper');
        var loadMoreBtn = document.getElementById('loadMoreServicesBtn');
        var counterEl = document.getElementById('servicesResultCounter');
        var searchInput = document.getElementById('realtimeSearch');
        var searchValue = (searchInput ? searchInput.value : '').trim();

        if (!container || typeof axios === 'undefined') return;

        if (activeFilterController) {
            activeFilterController.abort();
        }
        activeFilterController = new AbortController();

        var params = {
            page: page,
            per_page: getPerPageForViewport(),
            division: currentDivisionFilter,
            district: currentDistrictFilter,
            sector: currentChipFilter
        };
        if (searchValue !== '') params.search = searchValue;
        if (isDistanceSorted && window.currentUserCoords) {
            params.lat = window.currentUserCoords.lat;
            params.lng = window.currentUserCoords.lng;
        }

        var progressTrack = document.getElementById('servicesProgressTrack');
        var skeletonGrid = document.getElementById('servicesSkeletonGrid');

        if (progressTrack) progressTrack.classList.add('is-loading');

        if (append && loadMoreBtn) {
            loadMoreBtn.disabled = true;
            loadMoreBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>লোড হচ্ছে...</span>';
        } else {
            if (currentDirectoryView !== 'map' && skeletonGrid) {
                container.classList.add('d-none');
                skeletonGrid.classList.remove('d-none');
                if (noResult) noResult.style.display = 'none';
            } else {
                container.style.opacity = '0.55';
            }
        }

        var cacheKey = null;
        if (!append && page === 1) {
            cacheKey = 'proyojon_svc_cache_' + getServiceBasePath() + '_' + currentDivisionFilter + '_' + currentDistrictFilter + '_' + currentChipFilter + '_' + searchValue + '_' + (isDistanceSorted && window.currentUserCoords ? (window.currentUserCoords.lat.toFixed(3) + '_' + window.currentUserCoords.lng.toFixed(3)) : 'nocoord');
            try {
                var rawCached = sessionStorage.getItem(cacheKey);
                if (rawCached) {
                    var cachedObj = JSON.parse(rawCached);
                    if (cachedObj && cachedObj.ts && (Date.now() - cachedObj.ts) < 300000 && cachedObj.data) {
                        var cData = cachedObj.data;
                        container.innerHTML = cData.html || '';
                        shownServicesCount = container.querySelectorAll('.service-card-item').length;
                        currentServicePage = cData.current_page || 1;
                        totalMatchedServices = Number(cData.total || 0);
                        if (cData.counts) {
                            var cAllC = document.getElementById('countAll');
                            var cGovtC = document.getElementById('countGovt');
                            var cPrivC = document.getElementById('countPrivate');
                            var c247C = document.getElementById('count247');
                            if (cAllC) cAllC.textContent = cData.counts.all;
                            if (cGovtC) cGovtC.textContent = cData.counts.govt;
                            if (cPrivC) cPrivC.textContent = cData.counts.private;
                            if (c247C) c247C.textContent = cData.counts['247'];
                        }
                        if (counterEl) counterEl.textContent = totalMatchedServices;
                        if (noResult) {
                            if (totalMatchedServices === 0) noResult.style.setProperty('display', 'block', 'important');
                            else noResult.style.setProperty('display', 'none', 'important');
                        }
                        if (loadMoreWrapper) {
                            var showLoadMoreC = totalMatchedServices > 0 && currentDirectoryView !== 'map';
                            loadMoreWrapper.style.setProperty('display', showLoadMoreC ? 'flex' : 'none', 'important');
                        }
                        if (loadMoreBtn) loadMoreBtn.classList.toggle('d-none', !cData.has_more);
                        if (typeof changeLang === 'function') changeLang(localStorage.getItem('app_lang') || 'bn');
                        updateFilterUiState();
                        if (progressTrack) progressTrack.classList.remove('is-loading');
                        if (skeletonGrid) skeletonGrid.classList.add('d-none');
                        if (currentDirectoryView !== 'map') container.classList.remove('d-none');
                        container.style.opacity = '1';
                        document.dispatchEvent(new CustomEvent('proyojon:data-ready'));
                        return;
                    }
                }
            } catch (e) {}
        }

        try {
            var res = await axios.get(getServiceBasePath(), {
                params: params,
                signal: activeFilterController.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            var data = res.data;
            if (cacheKey && data) {
                try {
                    sessionStorage.setItem(cacheKey, JSON.stringify({ ts: Date.now(), data: data }));
                } catch (e) {}
            }

            if (append) {
                container.insertAdjacentHTML('beforeend', data.html);
                shownServicesCount = container.querySelectorAll('.service-card-item').length;
            } else {
                container.innerHTML = data.html;
                shownServicesCount = container.querySelectorAll('.service-card-item').length;
            }

            currentServicePage = data.current_page;
            totalMatchedServices = data.total;

            if (data.counts) {
                var cAll = document.getElementById('countAll');
                var cGovt = document.getElementById('countGovt');
                var cPriv = document.getElementById('countPrivate');
                var c247 = document.getElementById('count247');
                if (cAll) cAll.textContent = data.counts.all;
                if (cGovt) cGovt.textContent = data.counts.govt;
                if (cPriv) cPriv.textContent = data.counts.private;
                if (c247) c247.textContent = data.counts['247'];
            }

            if (data.categoryCounts) {
                var ccAll = document.getElementById('catCountAll');
                var ccAmb = document.getElementById('catCountAmbulance');
                var ccFire = document.getElementById('catCountFireService');
                var ccHosp = document.getElementById('catCountHospital');
                var ccPhar = document.getElementById('catCountPharmacy');
                var ccPol = document.getElementById('catCountPolice');
                if (ccAll) ccAll.textContent = data.totalAllServices ?? 0;
                if (ccAmb) ccAmb.textContent = data.categoryCounts.ambulance ?? 0;
                if (ccFire) ccFire.textContent = data.categoryCounts.fire_service ?? 0;
                if (ccHosp) ccHosp.textContent = data.categoryCounts.hospital ?? 0;
                if (ccPhar) ccPhar.textContent = data.categoryCounts.pharmacy ?? 0;
                if (ccPol) ccPol.textContent = data.categoryCounts.police ?? 0;
            }

            if (counterEl) {
                var isBn = (localStorage.getItem('app_lang') || 'bn') === 'bn';
                counterEl.textContent = isBn
                    ? (shownServicesCount + ' / ' + totalMatchedServices + 'টি সেবা দেখানো হচ্ছে')
                    : ('Showing ' + shownServicesCount + ' / ' + totalMatchedServices + ' services');
            }

            if (loadMoreWrapper) {
                var showLoadMore = totalMatchedServices > 0 && currentDirectoryView !== 'map';
                loadMoreWrapper.style.setProperty('display', showLoadMore ? 'flex' : 'none', 'important');
            }

            if (loadMoreBtn) {
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = '<i class="fa-solid fa-angles-down"></i> <span class="lang" data-en="Load More Services" data-bn="আরও সেবা দেখুন">আরও সেবা দেখুন</span>';
                loadMoreBtn.classList.toggle('d-none', !data.has_more);
            }

            if (noResult) {
                noResult.style.display = totalMatchedServices === 0 ? 'block' : 'none';
            }

            syncUrlState();

            if (typeof changeLang === 'function') {
                changeLang(localStorage.getItem('app_lang') || 'bn');
            }
            if (currentDirectoryView === 'map') {
                loadAllMapMarkers();
            }
            updateFilterUiState();
        } catch (err) {
            if (err.name !== 'CanceledError' && err.code !== 'ERR_CANCELED') {
                container.style.opacity = '1';
            }
        } finally {
            container.style.opacity = '1';
            if (progressTrack) progressTrack.classList.remove('is-loading');
            if (skeletonGrid) skeletonGrid.classList.add('d-none');
            if (currentDirectoryView !== 'map') container.classList.remove('d-none');
            document.dispatchEvent(new CustomEvent('proyojon:data-ready'));
        }
    }

    window.loadMoreServices = function() {
        fetchServicesFromServer(currentServicePage + 1, true);
    };

    function applyServiceFilters() {
        updateFilterUiState();
        fetchServicesFromServer(1, false);
    }

    function updateLocationBannerText() {
        var isBn = localStorage.getItem('app_lang') === 'bn';
        var bannerText = '';

        if (currentDivisionFilter === 'all' && currentDistrictFilter === 'all') {
            if (isDistanceSorted) {
                bannerText = isBn ? 'আপনার অবস্থান অনুযায়ী নিকটস্থ সেবা' : 'Sorted by nearest to your location';
            } else {
                bannerText = isBn ? 'সমগ্র বাংলাদেশ (৬৪ জেলা)' : 'All Bangladesh (64 Districts)';
            }
        } else {
            var divLabel = currentDivisionFilter;
            if (divisionsData[currentDivisionFilter]) {
                divLabel = isBn ? divisionsData[currentDivisionFilter].bn : divisionsData[currentDivisionFilter].en;
            }

            if (currentDistrictFilter !== 'all') {
                var distLabel = currentDistrictFilter;
                if (divisionsData[currentDivisionFilter] && divisionsData[currentDivisionFilter].districts[currentDistrictFilter]) {
                    distLabel = isBn ? divisionsData[currentDivisionFilter].districts[currentDistrictFilter].bn : divisionsData[currentDivisionFilter].districts[currentDistrictFilter].en;
                }
                bannerText = isBn ? ('📍 ' + distLabel + ' জেলা, ' + divLabel + ' বিভাগ') : ('📍 ' + distLabel + ' District, ' + divLabel + ' Division');
            } else {
                bannerText = isBn ? ('📍 ' + divLabel + ' বিভাগ (সকল জেলা)') : ('📍 ' + divLabel + ' Division (All Districts)');
            }

            if (isDistanceSorted) {
                bannerText += isBn ? ' • দূরত্ব অনুযায়ী সাজানো' : ' • Distance Sorted';
            }
        }

        var bannerEl = document.getElementById('userLocationBannerText');
        if (bannerEl) bannerEl.textContent = bannerText;
    }

    function performAutoLocationSort(userTriggered) {
        if (typeof userTriggered === 'undefined') userTriggered = false;
        var isBn = localStorage.getItem('app_lang') === 'bn';
        var autoBtn = document.getElementById('autoDetectLocationBtn');
        var btnText = document.getElementById('autoDetectBtnText');

        if (userTriggered && btnText) {
            btnText.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (isBn ? 'সনাক্ত করা হচ্ছে...' : 'Locating...');
        }

        if (!navigator.geolocation) {
            if (userTriggered) {
                if (window.showAppLocationToast) {
                    window.showAppLocationToast(
                        isBn ? 'জিপিএস সেবা নেই' : 'GPS Not Available',
                        isBn ? 'আপনার ডিভাইসে লোকেশন সনাক্তকরণ সমর্থিত নয়।' : 'Geolocation is not supported on your device.',
                        'warning'
                    );
                }
                if (btnText) btnText.textContent = isBn ? 'আমার এলাকা (নিকটস্থ)' : 'Auto Detect (Nearest)';
            }
            return;
        }

        var gpsPromise = typeof window.getSmartLocation === 'function'
            ? window.getSmartLocation(true)
            : new Promise(function(resolve) {
                navigator.geolocation.getCurrentPosition(
                    function(p) { resolve({ lat: p.coords.latitude, lng: p.coords.longitude }); },
                    function() { resolve(null); },
                    { enableHighAccuracy: true, timeout: 7500, maximumAge: 30000 }
                );
            });

        gpsPromise.then(function(coords) {
            if (coords && typeof coords.lat === 'number' && typeof coords.lng === 'number' && !coords.stale) {
                window.currentUserCoords = { lat: coords.lat, lng: coords.lng };
                if (autoBtn) autoBtn.classList.add('active-gps');
                if (btnText) btnText.textContent = isBn ? 'কাছাকাছি সাজানো' : 'Nearest First';
                isDistanceSorted = true;
                applyServiceFilters();

                if (typeof axios !== 'undefined') {
                    axios.get('/services', {
                        params: { detect_location: 1, lat: coords.lat, lng: coords.lng },
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    }).then(function(locRes) {
                        if (locRes.data && locRes.data.division && locRes.data.division !== 'all' && window.saveSmartLocationRegion) {
                            window.saveSmartLocationRegion(locRes.data.division, locRes.data.district || 'all');
                        }
                    }).catch(function() {});
                }
                return;
            }

            var progressTrackEl = document.getElementById('servicesProgressTrack');
            var skeletonGridEl = document.getElementById('servicesSkeletonGrid');
            var listEl = document.getElementById('serviceListContainer');
            if (progressTrackEl) progressTrackEl.classList.remove('is-loading');
            if (skeletonGridEl) skeletonGridEl.classList.add('d-none');
            if (listEl && currentDirectoryView !== 'map') listEl.classList.remove('d-none');

            try {
                var raw = localStorage.getItem('proyojon_user_location') || localStorage.getItem('user_coords');
                var cached = raw ? JSON.parse(raw) : null;
                if (cached && typeof cached.lat === 'number' && typeof cached.lng === 'number') {
                    window.currentUserCoords = { lat: cached.lat, lng: cached.lng };
                    isDistanceSorted = true;
                    if (autoBtn) autoBtn.classList.add('active-gps');
                    if (btnText) btnText.textContent = isBn ? 'কাছাকাছি সাজানো' : 'Nearest First';
                    applyServiceFilters();
                    return;
                }
            } catch (e) {}

            if (userTriggered && window.showAppLocationToast) {
                window.showAppLocationToast(
                    isBn ? 'লোকেশন পাওয়া যায়নি' : 'Location Not Found',
                    isBn ? 'লোকেশন অ্যাক্সেস পাওয়া যায়নি। অনুগ্রহ করে অ্যাপ সেটিংসে লোকেশন পারমিশন দিন।' : 'Location permission denied. Please allow location access in app settings.',
                    'warning'
                );
            }
            if (btnText) btnText.textContent = isBn ? 'আমার এলাকা (নিকটস্থ)' : 'Auto Detect (Nearest)';
        });
    }

    function sortCardsByCoordinates(userLat, userLng) {
        var isBn = localStorage.getItem('app_lang') === 'bn';
        var cards = Array.from(document.querySelectorAll('.service-card-item'));
        var withLocation = [];
        var withoutLocation = [];
        var userValid = window.isValidGeoCoords ? window.isValidGeoCoords(userLat, userLng) : (isFinite(userLat) && isFinite(userLng) && Math.abs(userLat) <= 90 && Math.abs(userLng) <= 180 && !(userLat === 0 && userLng === 0));

        cards.forEach(function(card) {
            var cLat = parseFloat(card.getAttribute('data-lat'));
            var cLng = parseFloat(card.getAttribute('data-lng'));
            var dist = userValid ? calculateDistance(userLat, userLng, cLat, cLng) : null;
            if (dist !== null && isFinite(dist) && dist >= 0 && dist <= 1000) {
                card.dataset.distance = dist;
                var distText = isBn ? (dist.toFixed(1) + ' km দূরে') : (dist.toFixed(1) + ' km away');
                var distBadge = card.querySelector('.distance-badge');
                if (distBadge) {
                    distBadge.innerHTML = '<i class="fa-solid fa-location-arrow me-1 text-primary"></i> ' + distText;
                    distBadge.style.display = 'inline-flex';
                }
                withLocation.push(card);
            } else {
                var hiddenBadge = card.querySelector('.distance-badge');
                if (hiddenBadge) hiddenBadge.style.display = 'none';
                withoutLocation.push(card);
            }
        });

        withLocation.sort(function(a, b) {
            return parseFloat(a.dataset.distance) - parseFloat(b.dataset.distance);
        });
        withoutLocation.sort(function(a, b) {
            return (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || '');
        });

        var container = document.getElementById('serviceListContainer');
        if (container) {
            container.querySelectorAll('.list-divider-wrapper').forEach(function(el) { el.remove(); });
            withLocation.forEach(function(card) { container.appendChild(card); });

            if (withLocation.length > 0 && withoutLocation.length > 0) {
                var dividerText = isBn ? 'অন্যান্য সেবাসমূহ' : 'Other Services';
                var dividerWrapper = document.createElement('div');
                dividerWrapper.className = 'col-12 my-2 text-center list-divider-wrapper';
                dividerWrapper.innerHTML = '<span class="list-divider-text bg-light px-3 py-1 rounded-pill border">' + dividerText + '</span>';
                container.appendChild(dividerWrapper);
            }

            withoutLocation.forEach(function(card) { container.appendChild(card); });
        }
    }

    function resetAllFilters() {
        currentDivisionFilter = 'all';
        currentDistrictFilter = 'all';
        currentChipFilter = 'all';
        isDistanceSorted = false;

        var searchInput = document.getElementById('realtimeSearch');
        if (searchInput) searchInput.value = '';

        document.querySelectorAll('.division-pill').forEach(function(pill) {
            pill.classList.remove('active');
        });
        var allDivPill = document.querySelector('.division-pill[data-division="all"]');
        if (allDivPill) allDivPill.classList.add('active');

        document.querySelectorAll('.service-chip').forEach(function(chip) {
            chip.classList.remove('active');
        });
        var allChip = document.querySelector('.service-chip[data-filter="all"]');
        if (allChip) allChip.classList.add('active');

        var autoBtn = document.getElementById('autoDetectLocationBtn');
        if (autoBtn) autoBtn.classList.remove('active-gps');

        var isBn = localStorage.getItem('app_lang') === 'bn';
        var btnText = document.getElementById('autoDetectBtnText');
        if (btnText) btnText.textContent = isBn ? 'নিকটস্থ (GPS)' : 'Nearest (GPS)';

        var divSelect = document.getElementById('divisionFilterSelect');
        if (divSelect) {
            divSelect.value = 'all';
            if (typeof divSelect._rawSelect2Sync === 'function') {
                divSelect._rawSelect2Sync();
            }
        }

        updateDistrictDropdown('all');
        applyServiceFilters();
    }

    function enableHorizontalDragScroll(el) {
        if (!el || el.dataset.dragBound) return;
        el.dataset.dragBound = '1';
        var isDown = false;
        var startX = 0;
        var scrollLeft = 0;
        var dragged = false;

        el.addEventListener('mousedown', function(e) {
            isDown = true;
            dragged = false;
            el.classList.add('is-dragging');
            startX = e.pageX - el.offsetLeft;
            scrollLeft = el.scrollLeft;
        });
        window.addEventListener('mouseup', function() {
            if (!isDown) return;
            isDown = false;
            el.classList.remove('is-dragging');
        });
        el.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            var x = e.pageX - el.offsetLeft;
            var walk = (x - startX) * 1.4;
            if (Math.abs(walk) > 4) dragged = true;
            el.scrollLeft = scrollLeft - walk;
        });
        el.addEventListener('click', function(e) {
            if (dragged) {
                e.preventDefault();
                e.stopPropagation();
                dragged = false;
            }
        }, true);
        el.addEventListener('wheel', function(e) {
            if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                el.scrollLeft += e.deltaY;
                e.preventDefault();
            }
        }, { passive: false });
    }

    function closeAllRawSelect2(exceptWrapper) {
        document.querySelectorAll('.raw-s2.is-open').forEach(function(w) {
            if (exceptWrapper && w === exceptWrapper) return;
            w.classList.remove('is-open');
        });
    }

    function initRawSelect2(selectEl, searchPlaceholder) {
        if (!selectEl) return;
        if (selectEl.dataset.rawS2Bound === '1' && typeof selectEl._rawSelect2Sync === 'function') {
            selectEl._rawSelect2Sync();
            return;
        }
        if (selectEl.nextElementSibling && selectEl.nextElementSibling.classList.contains('raw-s2')) {
            selectEl.nextElementSibling.remove();
        }
        selectEl.dataset.rawS2Bound = '1';
        selectEl.classList.add('d-none');

        var wrapper = document.createElement('div');
        wrapper.className = 'raw-s2';

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'raw-s2-trigger';
        trigger.innerHTML = '<span class="raw-s2-label"></span><span class="raw-s2-chevron"></span>';

        var dropdown = document.createElement('div');
        dropdown.className = 'raw-s2-dropdown';

        var searchWrap = document.createElement('div');
        searchWrap.className = 'raw-s2-search-wrap';
        searchWrap.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i>';

        var searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.className = 'raw-s2-search';
        searchInput.placeholder = searchPlaceholder || 'খুঁজুন...';
        searchWrap.appendChild(searchInput);

        var list = document.createElement('div');
        list.className = 'raw-s2-list';

        dropdown.appendChild(searchWrap);
        dropdown.appendChild(list);
        wrapper.appendChild(trigger);
        wrapper.appendChild(dropdown);
        selectEl.parentNode.insertBefore(wrapper, selectEl.nextSibling);

        function updateTriggerLabel() {
            var selectedOpt = selectEl.options[selectEl.selectedIndex];
            var labelEl = trigger.querySelector('.raw-s2-label');
            if (labelEl) {
                labelEl.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';
            }
        }

        function renderOptions(filterText) {
            var q = (filterText || '').trim().toLowerCase();
            list.innerHTML = '';
            var totalVisible = 0;

            function createOptionBtn(opt) {
                var text = (opt.textContent || '').trim();
                if (q && text.toLowerCase().indexOf(q) === -1) return null;
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'raw-s2-option' + (opt.value === selectEl.value ? ' is-selected' : '');
                btn.setAttribute('data-value', opt.value);
                btn.innerHTML = '<span>' + text + '</span>' + (opt.value === selectEl.value ? '<i class="fa-solid fa-check small"></i>' : '');
                btn.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    selectEl.value = opt.value;
                    updateTriggerLabel();
                    wrapper.classList.remove('is-open');
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                });
                totalVisible++;
                return btn;
            }

            Array.from(selectEl.children).forEach(function(child) {
                if (child.tagName === 'OPTGROUP') {
                    var groupOpts = [];
                    Array.from(child.children).forEach(function(opt) {
                        var btn = createOptionBtn(opt);
                        if (btn) groupOpts.push(btn);
                    });
                    if (groupOpts.length > 0) {
                        var grp = document.createElement('div');
                        grp.className = 'raw-s2-group';
                        grp.textContent = child.getAttribute('label') || '';
                        list.appendChild(grp);
                        groupOpts.forEach(function(b) { list.appendChild(b); });
                    }
                } else if (child.tagName === 'OPTION') {
                    var btn = createOptionBtn(child);
                    if (btn) list.appendChild(btn);
                }
            });

            if (totalVisible === 0) {
                var empty = document.createElement('div');
                empty.className = 'raw-s2-empty';
                empty.textContent = 'কোনো ফলাফল পাওয়া যায়নি';
                list.appendChild(empty);
            }
        }

        selectEl._rawSelect2Sync = function() {
            updateTriggerLabel();
            renderOptions(searchInput.value);
        };

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            var isOpen = wrapper.classList.contains('is-open');
            closeAllRawSelect2(wrapper);
            if (!isOpen) {
                searchInput.value = '';
                renderOptions('');
                wrapper.classList.add('is-open');
                setTimeout(function() { searchInput.focus(); }, 15);
            } else {
                wrapper.classList.remove('is-open');
            }
        });

        searchInput.addEventListener('input', function() {
            renderOptions(searchInput.value);
        });

        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                wrapper.classList.remove('is-open');
                trigger.focus();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                var firstOpt = list.querySelector('.raw-s2-option');
                if (firstOpt) firstOpt.click();
            }
        });

        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        updateTriggerLabel();
        renderOptions('');
    }

    function initSearchableSelects() {
        initRawSelect2(document.getElementById('divisionFilterSelect'), 'বিভাগ খুঁজুন...');
        initRawSelect2(document.getElementById('districtFilterSelect'), 'জেলা খুঁজুন...');
    }

    function syncServiceFiltersFromUrl() {
        var params = new URLSearchParams(window.location.search);
        currentDivisionFilter = params.get('division') || 'all';
        currentDistrictFilter = params.get('district') || 'all';
        currentChipFilter = params.get('sector') || 'all';
        var viewMode = params.get('view') || 'list';
        var q = params.get('search') || '';

        var searchInput = document.getElementById('realtimeSearch');
        if (searchInput) searchInput.value = q;

        var divSelect = document.getElementById('divisionFilterSelect');
        if (divSelect) divSelect.value = currentDivisionFilter;

        document.querySelectorAll('.service-chip').forEach(function(chip) {
            var f = chip.getAttribute('data-filter') || 'all';
            chip.classList.toggle('active', f === currentChipFilter);
        });

        if (viewMode === 'map') {
            setTimeout(function() { switchDirectoryView('map'); }, 40);
        }
    }

    function updateCategoryScrollButtons() {
        var row = document.getElementById('categoryPillsScroll');
        var leftBtn = document.getElementById('catScrollLeftBtn');
        var rightBtn = document.getElementById('catScrollRightBtn');
        if (!row || !leftBtn || !rightBtn) return;

        var maxScroll = row.scrollWidth - row.clientWidth;
        if (maxScroll <= 4) {
            leftBtn.classList.add('d-none');
            rightBtn.classList.add('d-none');
            return;
        }
        leftBtn.classList.toggle('d-none', row.scrollLeft <= 4);
        rightBtn.classList.toggle('d-none', row.scrollLeft >= maxScroll - 4);
    }

    function openCompactSearch() {
        var toggleBtn = document.getElementById('toggleSearchBtn');
        var searchBox = document.getElementById('compactSearchBox');
        var searchInput = document.getElementById('realtimeSearch');
        if (toggleBtn) toggleBtn.classList.add('d-none');
        if (searchBox) {
            searchBox.classList.remove('d-none');
            searchBox.classList.add('is-open');
        }
        if (searchInput) {
            setTimeout(function() { searchInput.focus(); }, 20);
        }
        setTimeout(updateCategoryScrollButtons, 50);
    }

    function closeCompactSearch() {
        var toggleBtn = document.getElementById('toggleSearchBtn');
        var searchBox = document.getElementById('compactSearchBox');
        if (searchBox) {
            searchBox.classList.add('d-none');
            searchBox.classList.remove('is-open');
        }
        if (toggleBtn) toggleBtn.classList.remove('d-none');
        setTimeout(updateCategoryScrollButtons, 50);
    }

    function openMobileFilterSheet() {
        var sheet = document.getElementById('servicesFilterBar');
        var backdrop = document.getElementById('mobileFilterSheetBackdrop');
        var frame = document.querySelector('.inner-page-container');
        if (frame) frame.classList.add('has-mobile-sheet');
        if (backdrop) backdrop.classList.add('is-open');
        if (sheet) sheet.classList.add('mobile-sheet-open');
        var activeCat = document.querySelector('#categoryPillsScroll .service-cat-link.btn-danger');
        if (activeCat) {
            setTimeout(function() {
                activeCat.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }, 180);
        }
    }

    function closeMobileFilterSheet() {
        var sheet = document.getElementById('servicesFilterBar');
        var backdrop = document.getElementById('mobileFilterSheetBackdrop');
        var frame = document.querySelector('.inner-page-container');
        if (sheet) sheet.classList.remove('mobile-sheet-open');
        if (backdrop) backdrop.classList.remove('is-open');
        if (frame) frame.classList.remove('has-mobile-sheet');
    }

    function initServicesView() {
        if (!document.getElementById('serviceListContainer')) return;

        syncServiceFiltersFromUrl();

        var savedLang = localStorage.getItem('app_lang') || 'bn';
        if (typeof changeLang === 'function') changeLang(savedLang);
        
        var isBn = savedLang === 'bn';
        var searchInput = document.getElementById('realtimeSearch');
        if (searchInput) {
            searchInput.placeholder = isBn ? searchInput.getAttribute('data-bn') : searchInput.getAttribute('data-en');
        }

        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                var title = isBn ? el.getAttribute('data-bn-title') : el.getAttribute('data-en-title');
                if (title) el.setAttribute('title', title);
                bootstrap.Tooltip.getOrCreateInstance(el);
            });
        }

        updateDistrictDropdown(currentDivisionFilter);
        initSearchableSelects();
        var catScrollRow = document.getElementById('categoryPillsScroll');
        enableHorizontalDragScroll(catScrollRow);
        enableHorizontalDragScroll(document.getElementById('sectorChipsScroll'));
        if (catScrollRow && !catScrollRow.dataset.scrollNavBound) {
            catScrollRow.dataset.scrollNavBound = 'true';
            catScrollRow.addEventListener('scroll', updateCategoryScrollButtons, { passive: true });
        }
        var activeCatPill = document.querySelector('#categoryPillsScroll .service-cat-link.btn-danger');
        if (activeCatPill) {
            activeCatPill.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
        var searchValNow = (searchInput ? searchInput.value : '').trim();
        if (searchValNow.length > 0) {
            openCompactSearch();
        } else {
            closeCompactSearch();
        }
        setTimeout(updateCategoryScrollButtons, 60);
        updateFilterUiState();

        if (currentDivisionFilter && currentDivisionFilter !== 'all') {
            document.querySelectorAll('.division-pill').forEach(function(pill) {
                pill.classList.remove('active');
            });
            var activePill = document.querySelector('.division-pill[data-division="' + currentDivisionFilter + '"]');
            if (activePill) activePill.classList.add('active');
        }

        var modalEl = document.getElementById('mapPopupModal');
        if (modalEl && !modalEl.dataset.listenerAttached) {
            modalEl.dataset.listenerAttached = 'true';
            modalEl.addEventListener('shown.bs.modal', function() {
                if (leafletMap) {
                    leafletMap.invalidateSize();
                    if (isRouteActive && currentRouteLayer) {
                        leafletMap.fitBounds(currentRouteLayer.getBounds(), { padding: [40, 40] });
                    }
                }
            });
        }

        window.__proyojonDataPending = true;

        function showInitialSkeleton() {
            var listEl = document.getElementById('serviceListContainer');
            var skelEl = document.getElementById('servicesSkeletonGrid');
            var progEl = document.getElementById('servicesProgressTrack');
            if (progEl) progEl.classList.add('is-loading');
            if (currentDirectoryView !== 'map' && skelEl && listEl) {
                listEl.classList.add('d-none');
                skelEl.classList.remove('d-none');
            }
        }

        function applyResolvedCoordsAndFetch(coords) {
            window.currentUserCoords = { lat: coords.lat, lng: coords.lng };
            var autoBtn = document.getElementById('autoDetectLocationBtn');
            var btnText = document.getElementById('autoDetectBtnText');
            if (autoBtn) autoBtn.classList.add('active-gps');
            if (btnText) btnText.textContent = isBn ? 'কাছাকাছি সাজানো' : 'Nearest First';
            isDistanceSorted = true;

            if (currentDivisionFilter === 'all' && currentDistrictFilter === 'all' && coords.division && coords.division !== 'all') {
                currentDivisionFilter = coords.division;
                currentDistrictFilter = coords.district || 'all';
                var divSelect = document.getElementById('divisionFilterSelect');
                if (divSelect) {
                    divSelect.value = currentDivisionFilter;
                    if (typeof divSelect._rawSelect2Sync === 'function') divSelect._rawSelect2Sync();
                }
                updateDistrictDropdown(currentDivisionFilter);
                var distSelect = document.getElementById('districtFilterSelect');
                if (distSelect && currentDistrictFilter !== 'all') {
                    distSelect.value = currentDistrictFilter;
                    if (typeof distSelect._rawSelect2Sync === 'function') distSelect._rawSelect2Sync();
                }
            }
            fetchServicesFromServer(1, false);
        }

        var smartLocPromise = typeof window.getSmartLocation === 'function'
            ? window.getSmartLocation(false)
            : Promise.resolve(null);

        smartLocPromise.then(function(coords) {
            if (coords && typeof coords.lat === 'number' && typeof coords.lng === 'number') {
                applyResolvedCoordsAndFetch(coords);
            }
        });

        if (!window._proyojonSilentGpsBound) {
            window._proyojonSilentGpsBound = true;
            document.addEventListener('proyojon:gps-updated', function(ev) {
                var fresh = ev && ev.detail;
                if (!fresh || typeof fresh.lat !== 'number' || typeof fresh.lng !== 'number') return;
                window.currentUserCoords = { lat: fresh.lat, lng: fresh.lng };
                if (typeof sortCardsByCoordinates === 'function') {
                    sortCardsByCoordinates(fresh.lat, fresh.lng);
                }
            });
        }
    }

    document.addEventListener('click', function(e) {
        var divPill = e.target.closest('.division-pill');
        if (divPill) {
            document.querySelectorAll('.division-pill').forEach(function(p) { p.classList.remove('active'); });
            divPill.classList.add('active');
            currentDivisionFilter = divPill.getAttribute('data-division') || 'all';
            currentDistrictFilter = 'all';
            updateDistrictDropdown(currentDivisionFilter);
        initSearchableSelects();
        enableHorizontalDragScroll(document.getElementById('categoryPillsScroll'));
        enableHorizontalDragScroll(document.getElementById('sectorChipsScroll'));
            applyServiceFilters();
            divPill.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            return;
        }

        var autoBtn = e.target.closest('#autoDetectLocationBtn');
        if (autoBtn) {
            performAutoLocationSort(true);
            return;
        }

        var resetBtn = e.target.closest('#resetFiltersBtn');
        if (resetBtn) {
            resetAllFilters();
            return;
        }

        var chip = e.target.closest('.service-chip');
        if (chip) {
            document.querySelectorAll('.service-chip').forEach(function(c) { c.classList.remove('active'); });
            chip.classList.add('active');
            currentChipFilter = chip.getAttribute('data-filter') || 'all';
            applyServiceFilters();
            return;
        }

        var toggleSearch = e.target.closest('#toggleSearchBtn');
        if (toggleSearch) {
            openCompactSearch();
            return;
        }

        var catLeft = e.target.closest('#catScrollLeftBtn');
        if (catLeft) {
            var row = document.getElementById('categoryPillsScroll');
            if (row) row.scrollBy({ left: -220, behavior: 'smooth' });
            return;
        }

        var catRight = e.target.closest('#catScrollRightBtn');
        if (catRight) {
            var row = document.getElementById('categoryPillsScroll');
            if (row) row.scrollBy({ left: 220, behavior: 'smooth' });
            return;
        }

        var clearBtn = e.target.closest('#clearSearchBtn');
        if (clearBtn) {
            var searchInput = document.getElementById('realtimeSearch');
            if (searchInput && searchInput.value.trim() !== '') {
                searchInput.value = '';
                searchInput.focus();
                applyServiceFilters();
            } else {
                closeCompactSearch();
            }
            return;
        }
    });

    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'divisionFilterSelect') {
            currentDivisionFilter = e.target.value || 'all';
            currentDistrictFilter = 'all';
            updateDistrictDropdown(currentDivisionFilter);
        initSearchableSelects();
        enableHorizontalDragScroll(document.getElementById('categoryPillsScroll'));
        enableHorizontalDragScroll(document.getElementById('sectorChipsScroll'));
            applyServiceFilters();
            return;
        }
        if (e.target && e.target.id === 'districtFilterSelect') {
            currentDistrictFilter = e.target.value;
            if (currentDistrictFilter !== 'all') {
                Object.entries(divisionsData).forEach(function(entry) {
                    var dKey = entry[0];
                    var dObj = entry[1];
                    if (dObj.districts && dObj.districts[currentDistrictFilter]) {
                        currentDivisionFilter = dKey;
                        var divSelect = document.getElementById('divisionFilterSelect');
                        if (divSelect) {
                            divSelect.value = dKey;
                            if (typeof divSelect._rawSelect2Sync === 'function') {
                                divSelect._rawSelect2Sync();
                            }
                        }
                    }
                });
            }
            applyServiceFilters();
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target && e.target.id === 'realtimeSearch') {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function() {
                applyServiceFilters();
            }, 300);
        }
    });

    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            var searchInput = document.getElementById('realtimeSearch');
            if (searchInput) {
                e.preventDefault();
                openCompactSearch();
            }
        } else if (e.key === 'Escape' && document.activeElement && document.activeElement.id === 'realtimeSearch') {
            if (document.activeElement.value.trim() === '') {
                closeCompactSearch();
            }
        }
    });

    window.addEventListener('resize', updateCategoryScrollButtons, { passive: true });

    if (!window.__servicesLifecycleBound) {
        window.__servicesLifecycleBound = true;

        document.addEventListener('click', function() {
            closeAllRawSelect2();
        });

        document.addEventListener('turbo:before-cache', function() {
            if (!document.getElementById('serviceListContainer')) return;
            if (typeof closeMobileFilterSheet === 'function') closeMobileFilterSheet();
            closeAllRawSelect2();
        });

        document.addEventListener('turbo:load', initServicesView);
    }
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        initServicesView();
    } else {
        document.addEventListener('DOMContentLoaded', initServicesView);
    }
</script>
@endsection
