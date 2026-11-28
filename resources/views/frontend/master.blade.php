<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#dc2626">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="প্রয়োজন - বিপদের বন্ধু">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v={{ @filemtime(public_path('favicon.png')) }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', 'Proyojon: প্রয়োজন - বিপদের বন্ধু | জরুরি সেবা ও ব্লাড ব্যাংক')</title>
    @include('frontend.partials.seo_meta')
    
    <script>
        let savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        if (window.Android && typeof window.Android.setSystemBarTheme === 'function') {
            try { window.Android.setSystemBarTheme(savedTheme === 'dark'); } catch (e) {}
        }
    </script>

    <!-- Vendor JavaScripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="{{ asset('js/turbo-bridge.js') }}?v={{ @filemtime(public_path('js/turbo-bridge.js')) }}" defer></script>
    <script src="{{ asset('js/pull-to-refresh.js') }}?v={{ @filemtime(public_path('js/pull-to-refresh.js')) }}" defer></script>

    <!-- Firebase App & Auth SDK (compat) & Safe Single Initialization -->
    <script src="https://www.gstatic.com/firebasejs/10.8.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.8.1/firebase-auth-compat.js"></script>
    <script>
        if (!window.firebaseApp && typeof firebase !== 'undefined') {
            const firebaseConfig = {
                apiKey: "{{ config('services.firebase.api_key') ?? env('FIREBASE_API_KEY') }}",
                authDomain: "{{ config('services.firebase.auth_domain') ?? env('FIREBASE_AUTH_DOMAIN') }}",
                projectId: "{{ config('services.firebase.project_id') ?? env('FIREBASE_PROJECT_ID') }}",
                storageBucket: "{{ config('services.firebase.storage_bucket') ?? env('FIREBASE_STORAGE_BUCKET') }}",
                messagingSenderId: "{{ config('services.firebase.messaging_sender_id') ?? env('FIREBASE_MESSAGING_SENDER_ID') }}",
                appId: "{{ config('services.firebase.app_id') ?? env('FIREBASE_APP_ID') }}"
            };
            
            // Only initialize if a valid apiKey exists (prevents auth/invalid-api-key crash)
            if (firebaseConfig.apiKey && firebaseConfig.apiKey !== 'null' && firebaseConfig.apiKey !== '') {
                try {
                    window.firebaseApp = firebase.initializeApp(firebaseConfig);
                    window.auth = firebase.auth();
                } catch (e) {
                    console.warn("Firebase Init Skipped:", e.message);
                }
            }
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/lib/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nav-bg: rgba(255, 255, 255, 0.9);
            --nav-inactive: #94a3b8;
            --nav-bg-dark: rgba(28, 28, 30, 0.9);
        }
        
        .leaflet-control-attribution { display: none !important; }
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
            color: #111111;
            font-family: 'Outfit', sans-serif;
            background-color: #fcfbfa;
            transition: background-color 0.3s, color 0.3s;
        }
        
        html[data-theme="dark"], html[data-theme="dark"] body {
            background-color: #0B0E14 !important;
            color: #F1F5F9 !important;
            --bs-body-color: #CBD5E1;
            --bs-body-bg: #0B0E14;
            --bs-secondary-color: #94A3B8;
            --bs-tertiary-color: #94A3B8;
            --bs-border-color: rgba(255, 255, 255, 0.08);
        }

        html[data-theme="dark"] .text-main {
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .text-sub {
            color: #94A3B8 !important;
        }
        html[data-theme="dark"] .text-dark:not(.badge):not(.btn),
        html[data-theme="dark"] .text-black:not(.badge):not(.btn) {
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .text-body {
            color: #CBD5E1 !important;
        }
        html[data-theme="dark"] .text-muted,
        html[data-theme="dark"] .text-secondary {
            color: #94A3B8 !important;
        }
        html[data-theme="dark"] .text-danger {
            color: #F87171 !important;
        }
        html[data-theme="dark"] .text-success {
            color: #34D399 !important;
        }
        html[data-theme="dark"] .text-primary {
            color: #60A5FA !important;
        }
        html[data-theme="dark"] .text-warning {
            color: #FBBF24 !important;
        }
        html[data-theme="dark"] .text-info {
            color: #38BDF8 !important;
        }
        html[data-theme="dark"] .bg-white:not(.btn):not(.btn-minimal-login):not(.badge) {
            background-color: #151922 !important;
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .badge.bg-white {
            background-color: #1D222E !important;
            color: #F87171 !important;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        html[data-theme="dark"] .bg-light,
        html[data-theme="dark"] .alert-light,
        html[data-theme="dark"] .table-light {
            background-color: #1D222E !important;
            color: #F1F5F9 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme="dark"] .badge.bg-light,
        html[data-theme="dark"] .badge.bg-light.text-dark {
            background-color: #1D222E !important;
            color: #F1F5F9 !important;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        html[data-theme="dark"] .bg-danger-subtle {
            background-color: rgba(239, 68, 68, 0.16) !important;
            color: #FCA5A5 !important;
            border-color: rgba(239, 68, 68, 0.28) !important;
        }
        html[data-theme="dark"] .bg-success-subtle {
            background-color: rgba(16, 185, 129, 0.16) !important;
            color: #6EE7B7 !important;
            border-color: rgba(16, 185, 129, 0.28) !important;
        }
        html[data-theme="dark"] .bg-warning-subtle {
            background-color: rgba(245, 158, 11, 0.16) !important;
            color: #FCD34D !important;
            border-color: rgba(245, 158, 11, 0.28) !important;
        }
        html[data-theme="dark"] .bg-primary-subtle {
            background-color: rgba(59, 130, 246, 0.16) !important;
            color: #93C5FD !important;
            border-color: rgba(59, 130, 246, 0.28) !important;
        }
        html[data-theme="dark"] .bg-secondary-subtle {
            background-color: rgba(148, 163, 184, 0.16) !important;
            color: #CBD5E1 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .bg-info-subtle {
            background-color: rgba(14, 165, 233, 0.16) !important;
            color: #7DD3FC !important;
            border-color: rgba(14, 165, 233, 0.28) !important;
        }
        html[data-theme="dark"] .badge.bg-warning,
        html[data-theme="dark"] .badge.bg-warning.text-dark {
            color: #0F172A !important;
        }
        html[data-theme="dark"] .btn-light,
        html[data-theme="dark"] .btn-light.text-dark,
        html[data-theme="dark"] .btn-light span {
            background-color: #1D222E !important;
            color: #F1F5F9 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
        }
        html[data-theme="dark"] .btn-light:hover {
            background-color: #272E3E !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .btn-dark {
            background-color: #1D222E !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .btn-dark:hover {
            background-color: #272E3E !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .btn-outline-secondary {
            border-color: rgba(255, 255, 255, 0.18) !important;
            color: #CBD5E1 !important;
            background-color: rgba(255, 255, 255, 0.04) !important;
        }
        html[data-theme="dark"] .btn-outline-secondary:hover {
            background-color: rgba(255, 255, 255, 0.12) !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .btn-outline-danger {
            color: #F87171 !important;
            border-color: rgba(248, 113, 113, 0.45) !important;
        }
        html[data-theme="dark"] .btn-outline-danger:hover {
            background-color: #DC2626 !important;
            border-color: #DC2626 !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .btn-outline-primary {
            color: #60A5FA !important;
            border-color: rgba(96, 165, 250, 0.45) !important;
        }
        html[data-theme="dark"] .btn-outline-primary:hover {
            background-color: #2563EB !important;
            border-color: #2563EB !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .btn-outline-success {
            color: #34D399 !important;
            border-color: rgba(52, 211, 153, 0.45) !important;
        }
        html[data-theme="dark"] .btn-outline-success:hover {
            background-color: #059669 !important;
            border-color: #059669 !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .form-control:not(.bg-transparent),
        html[data-theme="dark"] .form-select:not(.bg-transparent) {
            background-color: #1D222E !important;
            color: #F1F5F9 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme="dark"] .form-control.bg-transparent,
        html[data-theme="dark"] .form-select.bg-transparent {
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .form-control::placeholder,
        html[data-theme="dark"] textarea::placeholder {
            color: #94A3B8 !important;
            opacity: 1;
        }
        html[data-theme="dark"] select option {
            background-color: #151922;
            color: #F1F5F9;
        }
        html[data-theme="dark"] .dropdown-menu {
            background-color: #151922 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #F1F5F9 !important;
        }
        html[data-theme="dark"] .dropdown-item {
            color: #CBD5E1 !important;
        }
        html[data-theme="dark"] .dropdown-item:hover {
            background-color: #1D222E !important;
            color: #FFFFFF !important;
        }
        html[data-theme="dark"] .modal-content {
            background-color: #151922 !important;
            color: #F1F5F9 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme="dark"] .modal-header,
        html[data-theme="dark"] .modal-footer {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        html[data-theme="dark"] .vr {
            background-color: rgba(255, 255, 255, 0.16) !important;
            color: transparent !important;
        }
        html[data-theme="dark"] .leaflet-container {
            background-color: #0B0E14 !important;
        }
        html[data-theme="dark"] .leaflet-control-zoom-in,
        html[data-theme="dark"] .leaflet-control-zoom-out {
            background-color: #151922 !important;
            color: #F1F5F9 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
        }

        /* ========================================================
           APP VIEWPORT WRAPPER & INNER CURVED SCROLL FRAME (< 992px)
           ======================================================== */
        /* ========================================================
           FULL-WIDTH BODY FLOW (DESKTOP) & FIXED FRAME (MOBILE)
           ======================================================== */
        html, body {
            min-height: 100%;
            width: 100%;
            max-width: 100vw;
            box-sizing: border-box;
        }

        @media (max-width: 991.98px) {
            html, body {
                height: 100dvh !important;
                height: 100vh;
                overflow: hidden !important;
                position: fixed !important;
                width: 100%;
                top: 0;
                left: 0;
                margin: 0;
                padding: 0;
            }
            body {
                background-color: #ffffff;
            }
            [data-theme="dark"] body {
                background-color: #171C26 !important;
            }

            /* Transparent Fixed Top Header */
            .mobile-app-header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: calc(48px + env(safe-area-inset-top, 0px));
                z-index: 1040;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                padding-top: env(safe-area-inset-top, 0px);
                box-sizing: border-box;
                display: flex;
                align-items: center;
            }
            [data-theme="dark"] .mobile-app-header {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
            }

            .mobile-header-inner {
                width: 100%;
                max-width: 100%;
                height: 100%;
                box-sizing: border-box;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 12px;
            }
            .mobile-brand-badge {
                width: 28px;
                height: 28px;
                border-radius: 9px;
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.82rem;
                box-shadow: 0 3px 10px rgba(239, 68, 68, 0.28);
                flex-shrink: 0;
            }
            .mobile-nav-999-pill {
                height: 32px;
                padding: 0 11px;
                border-radius: 999px;
                background: rgba(239, 68, 68, 0.1);
                border: 1px solid rgba(239, 68, 68, 0.22);
                color: #dc2626 !important;
                font-weight: 800;
                font-size: 0.78rem;
                gap: 5px !important;
            }
            [data-theme="dark"] .mobile-nav-999-pill {
                background: rgba(239, 68, 68, 0.16);
                border-color: rgba(239, 68, 68, 0.3);
                color: #fca5a5 !important;
            }
            .mobile-999-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
                display: inline-block;
            }
            .mobile-nav-icon-btn {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.08);
                color: #2563eb;
                font-size: 0.85rem;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            }
            [data-theme="dark"] .mobile-nav-icon-btn {
                background: #1D222E;
                border-color: rgba(255, 255, 255, 0.08);
                color: #60a5fa;
            }

            .brand-title-bn {
                font-size: 1.58rem;
                font-weight: 900;
                letter-spacing: -0.6px;
                line-height: 1.3;
                margin-top: -2px;
                padding-bottom: 2px;
                display: inline-block;
                background: linear-gradient(120deg, #dc2626 0%, #e11d48 20%, #7c3aed 45%, #0284c7 70%, #f43f5e 90%, #dc2626 100%);
                background-size: 250% auto;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: brandGradientShift 5s ease-in-out infinite;
                filter: drop-shadow(0 1px 2px rgba(220, 38, 38, 0.12));
                user-select: none;
            }
            @keyframes brandGradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            [data-theme="dark"] .brand-title-bn {
                background: linear-gradient(120deg, #f87171 0%, #fb7185 20%, #c084fc 45%, #38bdf8 70%, #fb7185 90%, #f87171 100%);
                background-size: 250% auto;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: brandGradientShift 5s ease-in-out infinite;
                filter: drop-shadow(0 2px 10px rgba(248, 113, 113, 0.3));
            }

            /* FIXED MIDDLE FRAME: Increased height between header & dock with paper cutting inset shadow */
            .mobile-main-frame,
            .app-main-content > .inner-page-container,
            .app-main-content > .site-main-container:not(:has(.mobile-main-frame)) {
                position: fixed !important;
                top: calc(48px + env(safe-area-inset-top, 0px)) !important;
                bottom: calc(52px + env(safe-area-inset-bottom, 0px)) !important;
                left: 10px !important;
                right: 10px !important;
                background: #f1f5f9;
                border: 1.5px solid #e2e8f0;
                border-radius: 26px;
                box-shadow: 0px 0px 13px -8px inset, 0 8px 24px rgba(0, 0, 0, 0.04);
                margin: 0 !important;
                padding: 8px 12px 34px 12px !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch;
                overscroll-behavior-y: contain;
                box-sizing: border-box;
                z-index: 1020;
            }
            [data-theme="dark"] .mobile-main-frame,
            [data-theme="dark"] .app-main-content > .inner-page-container,
            [data-theme="dark"] .app-main-content > .site-main-container:not(:has(.mobile-main-frame)) {
                background: #0B0E14 !important;
                border: 1px solid rgba(255, 255, 255, 0.07) !important;
                box-shadow: inset 0 0 14px -4px rgba(0, 0, 0, 0.75), inset 0 2px 6px rgba(0, 0, 0, 0.55), 0 1px 0 rgba(255, 255, 255, 0.06) !important;
            }
            [data-theme="dark"] .bottom-nav {
                background: #171C26 !important;
            }

            .mobile-main-frame .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            .scroll-container, .nearby-mobile-swipe, .nearby-splide, .mobile-app-splide {
                max-width: calc(100% + 24px) !important;
            }

            /* Inner cards: double border depth, rounded-16, subtle drop shadow */
            .card,
            .app-card, 
            .nearby-card, 
            .service-grid-card, 
            .hotline-card, 
            .stat-card-box, 
            .scroll-item,
            .sos-btn-premium,
            .live-alert-soft,
            .helpline-card-tile,
            .family-strip-card,
            .utility-card {
                background: #ffffff;
                border: 1px solid rgba(0, 0, 0, 0.05);
                border-radius: 16px;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02);
            }
            [data-theme="dark"] .card,
            [data-theme="dark"] .app-card, 
            [data-theme="dark"] .nearby-card, 
            [data-theme="dark"] .service-grid-card, 
            [data-theme="dark"] .hotline-card, 
            [data-theme="dark"] .stat-card-box, 
            [data-theme="dark"] .scroll-item, 
            [data-theme="dark"] .sos-btn-premium, 
            [data-theme="dark"] .live-alert-soft,
            [data-theme="dark"] .helpline-card-tile,
            [data-theme="dark"] .family-strip-card,
            [data-theme="dark"] .utility-card {
                background-color: #1D222E !important;
                background: #1D222E !important;
                border: 1px solid rgba(255, 255, 255, 0.06) !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
                color: #f8fafc !important;
            }

            [data-theme="dark"] .helpline-card-tile:hover,
            [data-theme="dark"] .app-card:hover,
            [data-theme="dark"] .nearby-card:hover {
                background-color: #242b3b !important;
                background: #242b3b !important;
            }

            [data-theme="dark"] .mobile-info-notice-card {
                background: rgba(255, 255, 255, 0.04) !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
            }

            [data-theme="dark"] .text-main {
                color: #f8fafc !important;
            }
            [data-theme="dark"] .text-sub {
                color: #94a3b8 !important;
            }
            [data-theme="dark"] .text-dark:not(.badge):not(.btn) {
                color: #f8fafc !important;
            }
            [data-theme="dark"] .badge.bg-warning,
            [data-theme="dark"] .badge.bg-warning.text-dark {
                color: #0f172a !important;
            }
            [data-theme="dark"] .bg-light {
                background-color: rgba(255, 255, 255, 0.08) !important;
                color: #f1f5f9 !important;
            }
            [data-theme="dark"] .badge.bg-light.text-dark {
                background-color: rgba(255, 255, 255, 0.1) !important;
                color: #f8fafc !important;
            }
            [data-theme="dark"] .btn-dark {
                background-color: #2d3748 !important;
                border-color: rgba(255, 255, 255, 0.12) !important;
                color: #ffffff !important;
            }
            [data-theme="dark"] .btn-dark:hover {
                background-color: #3b475a !important;
                color: #ffffff !important;
            }
            [data-theme="dark"] .btn-outline-secondary {
                border-color: rgba(255, 255, 255, 0.2) !important;
                color: #cbd5e1 !important;
                background-color: rgba(255, 255, 255, 0.04) !important;
            }
            [data-theme="dark"] .btn-outline-secondary:hover {
                background-color: rgba(255, 255, 255, 0.12) !important;
                color: #ffffff !important;
            }

            .app-main-content {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto;
                padding: 0 !important;
                margin: 0 !important;
            }
        }

        /* ========================================================
           NATIVE MOBILE APP HEADER COMPONENTS
           ======================================================== */
        .mobile-header-inner {
            height: 100%;
            width: 100%;
        }
        .app-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .app-brand .brand-symbol {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 0.95rem;
            box-shadow: 0 3px 8px rgba(239, 68, 68, 0.3);
            flex-shrink: 0;
        }
        .app-brand .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #0f172a;
            line-height: 1;
        }
        [data-theme="dark"] .app-brand .brand-name {
            color: #ffffff;
        }
        .btn-location-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 100px;
            padding: 5px 10px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
            line-height: 1;
        }
        [data-theme="dark"] .btn-location-pill {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.08);
            color: #f1f5f9;
        }
        .btn-location-pill:active {
            transform: scale(0.96);
        }
        .btn-location-pill .location-text {
            max-width: 90px;
            display: inline-block;
            vertical-align: middle;
        }
        .btn-location-pill .micro-arrow {
            font-size: 0.6rem;
            opacity: 0.6;
        }
        .quick-util-group {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: rgba(0, 0, 0, 0.03);
            padding: 3px 4px;
            border-radius: 100px;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }
        [data-theme="dark"] .quick-util-group {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.06);
        }
        .btn-util {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
            line-height: 1;
        }
        [data-theme="dark"] .btn-util {
            color: #cbd5e1;
        }
        .btn-util:active {
            transform: scale(0.92);
            background: rgba(0, 0, 0, 0.06);
        }
        [data-theme="dark"] .btn-util:active {
            background: rgba(255, 255, 255, 0.1);
        }

        /* ========================================================
           NATIVE APP BOTTOM DOCK (5 Items) - TRANSPARENT FLOATING
           ======================================================== */
        .bottom-nav, .mobile-app-dock {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 52px;
            background: transparent !important;
            border-top: none !important;
            border-radius: 0;
            margin: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 0 6px;
            padding-bottom: env(safe-area-inset-bottom, 0px);
            box-shadow: none !important;
        }
        [data-theme="dark"] .bottom-nav,
        [data-theme="dark"] .mobile-app-dock {
            background: transparent !important;
            border-top: none !important;
            box-shadow: none !important;
        }

        .bottom-nav .nav-item {
            text-decoration: none;
            color: #64748b;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            height: 100%;
            padding: 2px 0;
            position: relative;
            background: transparent;
            border: none;
            cursor: pointer;
            gap: 2px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        [data-theme="dark"] .bottom-nav .nav-item {
            color: #94a3b8;
        }

        .bottom-nav .nav-icon-wrap {
            width: 44px;
            height: 26px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            color: #64748b;
        }
        [data-theme="dark"] .bottom-nav .nav-icon-wrap {
            color: #94a3b8;
        }

        .bottom-nav .nav-item i {
            font-size: 1.12rem;
            line-height: 1;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s ease;
        }
        .bottom-nav .nav-item .nav-label {
            display: block !important;
            font-size: 0.66rem;
            font-weight: 600;
            color: #64748b;
            line-height: 1.1;
            letter-spacing: -0.15px;
            transition: color 0.2s ease, font-weight 0.2s ease;
        }
        [data-theme="dark"] .bottom-nav .nav-item .nav-label {
            color: #94a3b8;
        }

        .bottom-nav .nav-item.active .nav-icon-wrap {
            background: rgba(220, 38, 38, 0.12);
            color: #dc2626 !important;
        }
        .bottom-nav .nav-item.active i {
            color: #dc2626 !important;
            transform: scale(1.05);
        }
        .bottom-nav .nav-item.active .nav-label {
            color: #dc2626 !important;
            font-weight: 800 !important;
        }

        [data-theme="dark"] .bottom-nav .nav-item.active .nav-icon-wrap {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171 !important;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active i {
            color: #f87171 !important;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active .nav-label {
            color: #f87171 !important;
            font-weight: 800 !important;
        }

        .bottom-nav .nav-item:active {
            transform: scale(0.92);
        }

        .bottom-nav .nav-profile-img {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid #cbd5e1;
            transition: 0.2s ease;
        }
        .bottom-nav .nav-item.active .nav-profile-img {
            border-color: #dc2626;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.25);
        }
        [data-theme="dark"] .bottom-nav .nav-profile-img {
            border-color: #475569;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active .nav-profile-img {
            border-color: #f87171;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.35);
        }

        /* Settings Modal & Options Styling */
        .settings-modal-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(91, 192, 222, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .settings-group-card {
            background: rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        [data-theme="dark"] .settings-group-card {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.08);
        }
        .settings-opt-btn {
            background: #ffffff;
            border: 1.5px solid rgba(0, 0, 0, 0.08);
            color: #334155;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }
        .settings-opt-btn:hover {
            border-color: #5bc0de;
        }
        .settings-opt-btn.active {
            background: #5bc0de !important;
            border-color: #5bc0de !important;
            color: #000000 !important;
            box-shadow: 0 3px 10px rgba(91, 192, 222, 0.35);
        }
        [data-theme="dark"] .settings-opt-btn {
            background: #1e2028;
            border-color: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
        }
        [data-theme="dark"] .settings-opt-btn.active {
            background: #182234 !important;
            border-color: #5bc0de !important;
            color: #5bc0de !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.6), 0 0 8px rgba(91, 192, 222, 0.3);
        }

        /* Mobile Header Settings Button & Dropdown */
        .btn-mobile-header-setting {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(0, 0, 0, 0.07);
            background: #ffffff;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            padding: 0;
            line-height: 1;
        }
        .btn-mobile-header-setting:hover {
            color: #dc2626;
            transform: rotate(30deg);
        }
        .btn-mobile-header-setting:active {
            transform: scale(0.92) rotate(60deg);
            background: rgba(0, 0, 0, 0.04);
        }
        [data-theme="dark"] .btn-mobile-header-setting {
            background: #1D222E;
            border-color: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }
        [data-theme="dark"] .btn-mobile-header-setting:hover {
            color: #f87171;
            transform: rotate(30deg);
        }
        [data-theme="dark"] .btn-mobile-header-setting:active {
            background: #252c3c;
            transform: scale(0.92) rotate(60deg);
        }

        .mobile-settings-dropdown {
            min-width: 210px;
            border-radius: 18px !important;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }
        [data-theme="dark"] .mobile-settings-dropdown {
            background: #1c1c21;
            border-color: rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
            color: #ffffff;
        }
        [data-theme="dark"] .mobile-settings-dropdown .dropdown-item {
            color: #f1f5f9;
        }
        [data-theme="dark"] .mobile-settings-dropdown .dropdown-item:hover,
        [data-theme="dark"] .mobile-settings-dropdown .dropdown-item:active {
            background: rgba(255, 255, 255, 0.07);
        }

        /* Responsive Optimization for <= 400px (iPhone SE, Compact Screens) */
        @media (max-width: 400px) {
            .mobile-header-inner {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .app-brand .brand-name {
                font-size: 1.12rem;
            }
            .app-brand .brand-symbol {
                width: 29px;
                height: 29px;
                font-size: 0.88rem;
            }
            .btn-location-pill {
                padding: 4px 7px;
                font-size: 0.74rem;
                gap: 4px;
            }
            .btn-location-pill .location-text {
                max-width: 58px;
            }
            .btn-util {
                width: 28px;
                height: 28px;
                font-size: 0.72rem;
            }
            .bottom-nav, .mobile-app-dock {
                width: 100%;
                height: 52px;
                padding: 0 4px;
                padding-bottom: env(safe-area-inset-bottom, 4px);
            }
            .bottom-nav .nav-item i {
                font-size: 1.05rem;
            }
            .bottom-nav .nav-item .nav-label {
                font-size: 0.64rem;
            }
            .bottom-nav .nav-profile-img {
                width: 20px;
                height: 20px;
            }
        }
        
        .bottom-sheet {
            border-top-left-radius: 32px !important;
            border-top-right-radius: 32px !important;
            background: #f8fafc !important;
            border: none !important;
            border-top: 1px solid rgba(255, 255, 255, 0.8) !important;
            box-shadow: 0 -12px 40px rgba(15, 23, 42, 0.16) !important;
            max-height: 85vh !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        [data-theme="dark"] .bottom-sheet {
            background: #151922 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 -12px 48px rgba(0, 0, 0, 0.7) !important;
            color: #fff !important;
        }
        .sheet-indicator {
            width: 44px;
            height: 4px;
            background: rgba(148, 163, 184, 0.4);
            border-radius: 99px;
            margin: 10px auto 14px auto;
        }
        [data-theme="dark"] .sheet-indicator {
            background: rgba(255, 255, 255, 0.2);
        }
        .btn-close-sheet {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: rgba(0, 0, 0, 0.05);
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-close-sheet:active {
            transform: scale(0.92);
            background: rgba(0, 0, 0, 0.1);
        }
        [data-theme="dark"] .btn-close-sheet {
            background: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
        }
        [data-theme="dark"] .btn-close-sheet:active {
            background: rgba(255, 255, 255, 0.18);
        }
        .service-sheet-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 13px 6px 11px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            text-decoration: none;
            transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s ease, background-color 0.15s ease;
            min-height: 94px;
        }
        .service-sheet-card:active {
            transform: scale(0.93);
            background-color: #f1f5f9;
        }
        .service-sheet-card.active {
            border-color: rgba(37, 99, 235, 0.4);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.12);
            background: #f0f7ff;
        }
        [data-theme="dark"] .service-sheet-card {
            background: #1c222e;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }
        [data-theme="dark"] .service-sheet-card:active {
            background-color: #242c3b;
        }
        [data-theme="dark"] .service-sheet-card.active {
            border-color: rgba(59, 130, 246, 0.4);
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.25);
            background: rgba(37, 99, 235, 0.12);
        }
        .service-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 8px;
            transition: transform 0.2s ease;
        }
        .service-sheet-card:hover .service-icon-box {
            transform: translateY(-2px);
        }
        .service-sheet-card:active .service-icon-box {
            transform: scale(0.95);
        }
        .bg-police {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(30, 64, 175, 0.2));
            color: #1d4ed8;
        }
        .bg-ambulance {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.12), rgba(2, 132, 199, 0.2));
            color: #0284c7;
        }
        .bg-fire {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(220, 38, 38, 0.2));
            color: #dc2626;
        }
        .bg-blood {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.12), rgba(225, 29, 72, 0.2));
            color: #e11d48;
        }
        .bg-hospital {
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.12), rgba(13, 148, 136, 0.2));
            color: #0d9488;
        }
        .bg-pharmacy {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(22, 163, 74, 0.2));
            color: #16a34a;
        }
        .bg-sos {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.12), rgba(147, 51, 234, 0.2));
            color: #9333ea;
        }
        .bg-hotlines {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(217, 119, 6, 0.2));
            color: #d97706;
        }
        .bg-traffic {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.12), rgba(234, 88, 12, 0.2));
            color: #ea580c;
        }
        .bg-missing {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.12), rgba(219, 39, 119, 0.2));
            color: #db2777;
        }
        .bg-map {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(79, 70, 229, 0.2));
            color: #4f46e5;
        }
        .bg-family {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.12), rgba(190, 18, 60, 0.2));
            color: #be123c;
        }
        [data-theme="dark"] .bg-police {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
        }
        [data-theme="dark"] .bg-ambulance {
            background: rgba(6, 182, 212, 0.2);
            color: #38bdf8;
        }
        [data-theme="dark"] .bg-fire {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        [data-theme="dark"] .bg-blood {
            background: rgba(244, 63, 94, 0.2);
            color: #fb7185;
        }
        [data-theme="dark"] .bg-hospital {
            background: rgba(20, 184, 166, 0.2);
            color: #2dd4bf;
        }
        [data-theme="dark"] .bg-pharmacy {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
        }
        [data-theme="dark"] .bg-sos {
            background: rgba(168, 85, 247, 0.2);
            color: #c084fc;
        }
        [data-theme="dark"] .bg-hotlines {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        [data-theme="dark"] .bg-traffic {
            background: rgba(249, 115, 22, 0.2);
            color: #fb923c;
        }
        [data-theme="dark"] .bg-missing {
            background: rgba(236, 72, 153, 0.2);
            color: #f472b6;
        }
        [data-theme="dark"] .bg-map {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
        }
        [data-theme="dark"] .bg-family {
            background: rgba(244, 63, 94, 0.2);
            color: #fb7185;
        }
        .service-card-title {
            font-size: 0.76rem;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        [data-theme="dark"] .service-card-title {
            color: #e2e8f0;
        }
        .service-grid-item {
            display: flex; flex-direction: column; align-items: center; text-decoration: none;
            color: inherit; padding: 18px 10px; border-radius: 20px; 
            background: rgba(255,255,255,0.6); border: 1px solid rgba(0,0,0,0.03); transition: 0.2s;
        }
        .service-grid-item.active {
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
            transform: scale(0.98);
        }
        .service-grid-item:active { transform: scale(0.95); background: rgba(0,0,0,0.04); }
        [data-theme="dark"] .service-grid-item { 
            background: rgba(255,255,255,0.03); color: #fff; border: 1px solid rgba(255,255,255,0.05);
        }
        [data-theme="dark"] .service-grid-item.active {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(59, 130, 246, 0.4);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
            transform: scale(0.98);
        }
        [data-theme="dark"] .service-grid-item:active { background: rgba(255,255,255,0.06); transform: scale(0.95); }
        .service-grid-item i { font-size: 2rem; margin-bottom: 12px; }
        
        .offcanvas-backdrop,
        .modal-backdrop {
            background-color: rgba(15, 23, 42, 0.52) !important;
            backdrop-filter: blur(4px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(4px) saturate(180%) !important;
            z-index: 1045 !important;
        }
        .offcanvas-backdrop.show,
        .modal-backdrop.show {
            opacity: 1 !important;
        }
        [data-theme="dark"] .offcanvas-backdrop,
        [data-theme="dark"] .modal-backdrop {
            background-color: rgba(5, 8, 15, 0.72) !important;
        }
        .offcanvas {
            z-index: 1050 !important;
        }
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1055 !important;
        }
        body.offcanvas-open,
        body.modal-open,
        body.sheet-open,
        body:has(.offcanvas.show),
        body:has(.modal.show) {
            overflow: hidden !important;
            touch-action: none !important;
            height: 100vh !important;
        }
        body.offcanvas-open .mobile-main-frame,
        body.modal-open .mobile-main-frame,
        body.sheet-open .mobile-main-frame,
        body:has(.offcanvas.show) .mobile-main-frame,
        body:has(.modal.show) .mobile-main-frame,
        .mobile-main-frame.scroll-locked,
        .inner-page-container.scroll-locked {
            overflow-y: hidden !important;
            touch-action: none !important;
            overscroll-behavior: none !important;
            pointer-events: none !important;
        }
        ::-webkit-scrollbar { display: none; }

        /* ========================================================
           UNIVERSAL NATIVE MOBILE APP (< 992px) RESPONSIVE ENGINE
           ======================================================== */
        * {
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }
        input, textarea, select {
            user-select: text;
        }
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
            width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .touch-press:active {
            transform: scale(0.97) !important;
            transition: transform 0.1s ease !important;
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 0 !important;
                padding-bottom: max(96px, env(safe-area-inset-bottom, 96px)) !important;
                -webkit-touch-callout: none;
            }

            /* Native Location Interactive Pill */
            .native-location-pill {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 6px 12px;
                border-radius: 100px;
                background: rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(0, 0, 0, 0.06);
                color: #0f172a;
                font-weight: 700;
                font-size: 0.8rem;
                cursor: pointer;
                transition: transform 0.1s ease, background 0.15s ease;
                line-height: 1;
            }
            .native-location-pill:active {
                transform: scale(0.96) !important;
                background: rgba(0, 0, 0, 0.08);
            }
            [data-theme="dark"] .native-location-pill {
                background: rgba(255, 255, 255, 0.08);
                border-color: rgba(255, 255, 255, 0.1);
                color: #f8fafc;
            }
            [data-theme="dark"] .native-location-pill:active {
                background: rgba(255, 255, 255, 0.15);
            }

            /* Native Touch Press Feedback */
            .btn:active, .top-back-btn:active, .nav-item:active, .app-card:active, .common-service-card:active, .top-btn:active, .nearby-card:active, .hotline-card:active, .sos-btn-premium:active, .touch-press:active {
                transform: scale(0.97) !important;
                transition: transform 0.1s ease !important;
            }

            /* Edge-to-Edge Container on Phones */
            .site-main-container {
                padding-left: 14px;
                padding-right: 14px;
            }

            /* Smooth Horizontal Filter Pills / Carousels */
            .filter-pills-scroll {
                display: flex !important;
                gap: 8px !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                scrollbar-width: none !important;
                padding: 4px 2px 8px 2px !important;
            }
            .filter-pills-scroll::-webkit-scrollbar {
                display: none !important;
            }

            /* Mobile FAB (Floating Action Button) */
            .mobile-fab {
                position: fixed;
                bottom: 88px;
                right: 18px;
                width: 52px;
                height: 52px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1025;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
                transition: transform 0.15s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .mobile-fab:active {
                transform: scale(0.9) !important;
            }

            /* Universal Native Bottom Sheet Drawer for ALL Modals (< 992px) */
            .modal {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .modal .modal-dialog,
            .modal.show .modal-dialog,
            .modal-dialog-centered.modal-dialog,
            .modal.show .modal-dialog-centered.modal-dialog {
                position: fixed !important;
                bottom: 0 !important;
                left: 0 !important;
                right: 0 !important;
                top: auto !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                height: auto !important;
                display: block !important;
                transform: translateY(100%) !important;
                transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1) !important;
                pointer-events: none;
            }
            .modal.show .modal-dialog,
            .modal.show .modal-dialog-centered.modal-dialog {
                transform: translateY(0) !important;
                pointer-events: auto;
            }
            .modal .modal-content {
                border-top-left-radius: 28px !important;
                border-top-right-radius: 28px !important;
                border-bottom-left-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                border: none !important;
                box-shadow: 0 -12px 40px rgba(0, 0, 0, 0.32) !important;
                max-height: 88vh !important;
                display: flex !important;
                flex-direction: column !important;
                background: #ffffff !important;
                overflow: hidden !important;
            }
            [data-theme="dark"] .modal .modal-content {
                background: #18191f !important;
                border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
                box-shadow: 0 -12px 40px rgba(0, 0, 0, 0.75) !important;
                color: #f8fafc !important;
            }
            .modal .modal-content::before {
                content: '';
                display: block;
                width: 44px;
                height: 5px;
                border-radius: 100px;
                background: rgba(0, 0, 0, 0.18);
                margin: 10px auto 4px auto;
                flex-shrink: 0;
            }
            [data-theme="dark"] .modal .modal-content::before {
                background: rgba(255, 255, 255, 0.22);
            }
            .modal .modal-header {
                padding-top: 4px !important;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
            }
            [data-theme="dark"] .modal .modal-header {
                border-bottom-color: rgba(255, 255, 255, 0.08) !important;
            }
            .modal .modal-body {
                overflow-y: auto !important;
                -webkit-overflow-scrolling: touch;
                padding-bottom: max(24px, env(safe-area-inset-bottom, 24px)) !important;
            }
            .sheet-drag-handle {
                display: none !important;
            }
        }

        /* ========================================================
           DESKTOP WEB LAYOUT & RESPONSIVE RULES (min-width: 992px)
           Mobile (< 992px) retains 100% of its exact original layout
           ======================================================== */
        @media (min-width: 992px) {
            html, body {
                height: auto !important;
                overflow-y: visible !important;
                overflow-x: clip !important;
                position: static !important;
                padding-bottom: 0 !important;
                background-color: #F8FAFC !important;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(239, 68, 68, 0.04) 0px, transparent 45%),
                    radial-gradient(at 100% 0%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
                    radial-gradient(at 50% 25%, rgba(245, 158, 11, 0.025) 0px, transparent 40%),
                    radial-gradient(at 90% 70%, rgba(16, 185, 129, 0.03) 0px, transparent 45%),
                    radial-gradient(at 10% 90%, rgba(99, 102, 241, 0.03) 0px, transparent 50%) !important;
                background-attachment: fixed !important;
                background-repeat: no-repeat !important;
            }
            [data-theme="dark"] body {
                background-color: #0B0E14 !important;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(239, 68, 68, 0.07) 0px, transparent 45%),
                    radial-gradient(at 100% 0%, rgba(59, 130, 246, 0.07) 0px, transparent 50%),
                    radial-gradient(at 50% 25%, rgba(245, 158, 11, 0.03) 0px, transparent 40%),
                    radial-gradient(at 80% 80%, rgba(16, 185, 129, 0.04) 0px, transparent 45%) !important;
            }
            .app-main-content {
                padding-top: 86px !important;
                padding-bottom: 0 !important;
                min-height: calc(100vh - 86px) !important;
                max-width: 1500px;
                margin: 0 auto;
                padding-left: 20px;
                padding-right: 20px;
            }

            .mobile-app-header, .app-header {
                display: none !important;
            }

            .bottom-nav, .mobile-app-dock {
                display: none !important;
            }

            .site-main-container {
                max-width: 1500px;
                margin: 0 auto;
                padding-left: 20px;
                padding-right: 20px;
            }

            /* Ultra-Clean Minimal Desktop Navbar */
            .desktop-navbar {
                position: fixed;
                top: 0; left: 0; right: 0;
                z-index: 1050;
                height: 66px;
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
                transition: all 0.25s ease;
            }
            [data-theme="dark"] .desktop-navbar {
                background: rgba(14, 14, 16, 0.9);
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
                box-shadow: 0 1px 15px rgba(0, 0, 0, 0.3);
            }
            .desktop-nav-inner {
                max-width: 1500px;
                margin: 0 auto;
                padding: 0 24px;
                height: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .desktop-brand-badge {
                width: 34px; height: 34px;
                border-radius: 10px;
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: #fff;
                display: flex; justify-content: center; align-items: center;
                font-size: 0.95rem;
                box-shadow: 0 4px 12px rgba(239, 68, 68, 0.28);
            }
            @keyframes desktopBrandFlow {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            .desktop-brand-title {
                font-size: 1.42rem;
                font-weight: 800;
                letter-spacing: -0.4px;
                line-height: 1.3;
                background: linear-gradient(90deg, #ef4444, #3b82f6, #ec4899, #ef4444);
                background-size: 200% auto;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                animation: desktopBrandFlow 6s linear infinite;
            }
            .desktop-nav-pill-group {
                background: rgba(15, 23, 42, 0.035);
                border: 1px solid rgba(15, 23, 42, 0.06);
                border-radius: 999px;
                padding: 4px;
                gap: 2px;
            }
            [data-theme="dark"] .desktop-nav-pill-group {
                background: rgba(255, 255, 255, 0.04);
                border-color: rgba(255, 255, 255, 0.06);
            }
            .nav-minimal-link {
                color: #475569;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.88rem;
                padding: 7px 14px;
                border-radius: 999px;
                white-space: nowrap;
                transition: all 0.18s ease;
            }
            [data-theme="dark"] .nav-minimal-link {
                color: #94a3b8;
            }
            .nav-minimal-link:hover {
                color: #0f172a;
                background: rgba(255, 255, 255, 0.7);
            }
            .nav-minimal-link.active {
                color: #0f172a;
                background: #ffffff;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.07);
            }
            [data-theme="dark"] .nav-minimal-link:hover {
                color: #ffffff;
                background: rgba(255, 255, 255, 0.06);
            }
            [data-theme="dark"] .nav-minimal-link.active {
                color: #ffffff;
                background: #1D222E;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
            }
            .desktop-nav-999-pill {
                height: 36px;
                padding: 0 14px;
                border-radius: 999px;
                background: rgba(239, 68, 68, 0.08);
                border: 1px solid rgba(239, 68, 68, 0.22);
                color: #dc2626 !important;
                font-weight: 700;
                font-size: 0.82rem;
                white-space: nowrap;
                transition: all 0.2s ease;
            }
            .desktop-nav-999-pill:hover {
                background: #ef4444;
                border-color: #ef4444;
                color: #ffffff !important;
                transform: translateY(-1px);
            }
            [data-theme="dark"] .desktop-nav-999-pill {
                background: rgba(239, 68, 68, 0.14);
                border-color: rgba(239, 68, 68, 0.32);
                color: #fca5a5 !important;
            }
            [data-theme="dark"] .desktop-nav-999-pill:hover {
                background: #ef4444;
                color: #ffffff !important;
            }
            .nav-999-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: currentColor;
                display: inline-block;
            }
            .nav-minimal-btn {
                height: 36px;
                background: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.08);
                color: #475569;
                font-weight: 600;
                font-size: 0.82rem;
                padding: 0 14px;
                border-radius: 999px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .nav-minimal-btn:hover {
                color: #0f172a;
                border-color: rgba(15, 23, 42, 0.2);
                background: #f8fafc;
            }
            [data-theme="dark"] .nav-minimal-btn {
                background: #151922;
                border-color: rgba(255, 255, 255, 0.08);
                color: #cbd5e1;
            }
            [data-theme="dark"] .nav-minimal-btn:hover {
                color: #ffffff;
                border-color: rgba(255, 255, 255, 0.2);
                background: #1D222E;
            }
            .btn-minimal-login {
                height: 36px;
                background: #0f172a;
                color: #ffffff !important;
                border-radius: 999px;
                padding: 0 18px;
                font-weight: 600;
                font-size: 0.85rem;
                transition: all 0.2s;
                text-decoration: none;
            }
            .btn-minimal-login:hover {
                background: #1e293b;
                transform: translateY(-1px);
            }
            [data-theme="dark"] .btn-minimal-login {
                background: #ffffff;
                color: #0f172a !important;
            }
            .nav-user-chip {
                height: 36px;
                background: rgba(0, 0, 0, 0.03);
                border: 1px solid rgba(0, 0, 0, 0.06);
                color: #1e293b;
                padding: 4px 12px 4px 5px;
                border-radius: 999px;
                transition: 0.2s;
            }
            [data-theme="dark"] .nav-user-chip {
                background: #151922;
                border-color: rgba(255, 255, 255, 0.08);
                color: #f1f5f9;
            }
            .desktop-dropdown-menu {
                border-radius: 18px;
                min-width: 264px;
                margin-top: 10px !important;
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(15, 23, 42, 0.08) !important;
                box-shadow: 0 20px 44px -10px rgba(15, 23, 42, 0.14), 0 4px 12px rgba(15, 23, 42, 0.04);
                transform-origin: top left;
            }
            .desktop-dropdown-menu.show {
                animation: ddPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            @keyframes ddPopIn {
                from { opacity: 0; scale: 0.95; }
                to { opacity: 1; scale: 1; }
            }
            .desktop-dropdown-menu.show > li {
                animation: ddItemSlide 0.22s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            @keyframes ddItemSlide {
                from { opacity: 0; transform: translateY(-4px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .desktop-dropdown-menu .dropdown-item {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 8px 10px;
                border-radius: 12px;
                color: #0f172a;
                transition: background-color 0.15s ease, transform 0.15s ease;
            }
            .desktop-dropdown-menu .dropdown-item:hover {
                background: rgba(15, 23, 42, 0.045);
                transform: translateX(2px);
            }
            .desktop-dropdown-menu .dd-icon-pill {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.88rem;
                flex-shrink: 0;
            }
            .desktop-dropdown-menu .dd-blue { background: rgba(59, 130, 246, 0.1); color: #2563eb; }
            .desktop-dropdown-menu .dd-red { background: rgba(239, 68, 68, 0.1); color: #dc2626; }
            .desktop-dropdown-menu .dd-cyan { background: rgba(6, 182, 212, 0.12); color: #0891b2; }
            .desktop-dropdown-menu .dd-green { background: rgba(16, 185, 129, 0.12); color: #059669; }
            .desktop-dropdown-menu .dd-amber { background: rgba(245, 158, 11, 0.14); color: #d97706; }
            .desktop-dropdown-menu .dd-title {
                font-size: 0.85rem;
                font-weight: 700;
                line-height: 1.25;
                color: #0f172a;
            }
            .desktop-dropdown-menu .dd-sub {
                font-size: 0.72rem;
                line-height: 1.25;
                color: #64748b;
                margin-top: 1px;
            }
            [data-theme="dark"] .desktop-dropdown-menu {
                background: rgba(21, 25, 34, 0.96) !important;
                border-color: rgba(255, 255, 255, 0.09) !important;
                box-shadow: 0 20px 44px -8px rgba(0, 0, 0, 0.65);
            }
            [data-theme="dark"] .desktop-dropdown-menu .dropdown-item {
                color: #f1f5f9;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dropdown-item:hover {
                background: rgba(255, 255, 255, 0.06) !important;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dd-title {
                color: #f1f5f9;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dd-sub {
                color: #94a3b8;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dd-blue { background: rgba(59, 130, 246, 0.18); color: #60a5fa; }
            [data-theme="dark"] .desktop-dropdown-menu .dd-red { background: rgba(239, 68, 68, 0.18); color: #f87171; }
            [data-theme="dark"] .desktop-dropdown-menu .dd-cyan { background: rgba(6, 182, 212, 0.18); color: #22d3ee; }
            [data-theme="dark"] .desktop-dropdown-menu .dd-green { background: rgba(16, 185, 129, 0.18); color: #34d399; }
            [data-theme="dark"] .desktop-dropdown-menu .dd-amber { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }

            /* Desktop Footer */
            .desktop-footer {
                background: #ffffff;
                border-top: 1px solid rgba(15, 23, 42, 0.07);
            }
            [data-theme="dark"] .desktop-footer {
                background: #0E121A;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }
            .footer-sos-card {
                background: #f8fafc;
                border: 1px solid rgba(15, 23, 42, 0.07);
                border-radius: 16px;
            }
            [data-theme="dark"] .footer-sos-card {
                background: #151922;
                border-color: rgba(255, 255, 255, 0.06);
            }
            .footer-sos-btn {
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
                border: none !important;
                color: #ffffff !important;
                min-height: 42px;
                box-shadow: 0 6px 18px rgba(239, 68, 68, 0.25);
                transition: all 0.2s ease;
            }
            .footer-sos-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 22px rgba(239, 68, 68, 0.35);
            }
            .footer-disclaimer-box {
                background: #f8fafc;
                border: 1px solid rgba(15, 23, 42, 0.06);
            }
            [data-theme="dark"] .footer-disclaimer-box {
                background: #151922;
                border-color: rgba(255, 255, 255, 0.06);
            }
            .footer-link {
                color: #64748b;
                transition: 0.2s;
            }
            .footer-link:hover {
                color: #ef4444;
            }
            [data-theme="dark"] .footer-link {
                color: #94a3b8;
            }
            [data-theme="dark"] .footer-link:hover {
                color: #f87171;
            }
        }

        /* Dual-Experience Native Mobile & SaaS Utility Classes */
        .bg-surface-blur {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        [data-theme="dark"] .bg-surface-blur {
            background: rgba(24, 24, 27, 0.88);
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        .filter-pills-scroll {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-bottom: 6px;
        }
        .filter-pills-scroll::-webkit-scrollbar {
            display: none;
        }
        .mobile-fab {
            position: fixed;
            bottom: 88px;
            right: 20px;
            z-index: 1025;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
            border-radius: 50px;
            padding: 12px 20px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .mobile-fab:active {
            transform: scale(0.95);
        }
        .inner-page-container {
            padding-bottom: 95px;
        }
        @media (min-width: 992px) {
            .inner-page-container {
                padding-bottom: 40px;
            }
        }
        .top-back-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            color: #0f172a;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
            transition: 0.2s;
        }
        [data-theme="dark"] .top-back-btn {
            background: #1c1c1e;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .top-back-btn:active {
            transform: scale(0.94);
        }
        /* ========================================================
           GLOBAL SITE-WIDE PROGRESS BAR & SKELETON LOADER (WEB + MOBILE)
           ======================================================== */
        #globalProgressBar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            z-index: 9999;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease;
            background: transparent;
            overflow: hidden;
        }
        #globalProgressBar.is-active {
            opacity: 1;
        }
        #globalProgressBar .global-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ef4444 0%, #f59e0b 35%, #3b82f6 70%, #ef4444 100%);
            background-size: 200% 100%;
            border-radius: 0 999px 999px 0;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.45);
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            animation: globalProgressGradient 1.4s linear infinite;
        }
        @keyframes globalProgressGradient {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        .global-skeleton-shimmer {
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: globalSkeletonShimmer 1.25s infinite linear;
            border-radius: 10px;
        }
        [data-theme="dark"] .global-skeleton-shimmer {
            background: linear-gradient(90deg, #1e2430 25%, #2a3242 50%, #1e2430 75%);
            background-size: 200% 100%;
        }
        @keyframes globalSkeletonShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .splide:not(.is-initialized) {
            visibility: visible !important;
            position: relative;
            min-height: 168px;
            overflow: hidden;
        }
        #mobileFirstAidSplide:not(.is-initialized) {
            min-height: 118px;
        }
        .splide:not(.is-initialized) .splide__track {
            opacity: 0;
            pointer-events: none;
        }
        .splide.is-initialized .splide__track {
            opacity: 1;
            transition: opacity 0.2s ease;
        }
        /* True Rounded-Pill Card Skeleton + Smooth Shimmer Wave */
        .splide:not(.is-initialized)::before {
            content: "";
            position: absolute;
            inset: 4px 10px;
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            background-color: #ffffff;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 100% 100%;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 160' preserveAspectRatio='none'%3E%3Crect x='16' y='16' width='36' height='36' rx='10' fill='%23e5e9f0'/%3E%3Crect x='62' y='24' width='86' height='20' rx='10' fill='%23edf1f6'/%3E%3Crect x='262' y='24' width='62' height='20' rx='10' fill='%23edf1f6'/%3E%3Crect x='16' y='66' width='230' height='15' rx='7.5' fill='%23e5e9f0'/%3E%3Crect x='16' y='89' width='168' height='11' rx='5.5' fill='%23eff3f8'/%3E%3Crect x='16' y='112' width='260' height='36' rx='18' fill='%23e5e9f0'/%3E%3Crect x='286' y='112' width='36' height='36' rx='18' fill='%23edf1f6'/%3E%3C/svg%3E");
            z-index: 2;
        }
        #mobileFirstAidSplide:not(.is-initialized)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 112' preserveAspectRatio='none'%3E%3Crect x='16' y='16' width='30' height='30' rx='15' fill='%23e5e9f0'/%3E%3Crect x='56' y='24' width='128' height='14' rx='7' fill='%23e5e9f0'/%3E%3Crect x='16' y='60' width='280' height='12' rx='6' fill='%23edf1f6'/%3E%3Crect x='16' y='80' width='210' height='12' rx='6' fill='%23eff3f8'/%3E%3C/svg%3E");
        }
        [data-theme="dark"] .splide:not(.is-initialized)::before {
            background-color: #1D222E;
            border-color: rgba(255, 255, 255, 0.07);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 160' preserveAspectRatio='none'%3E%3Crect x='16' y='16' width='36' height='36' rx='10' fill='%23293142'/%3E%3Crect x='62' y='24' width='86' height='20' rx='10' fill='%23232a39'/%3E%3Crect x='262' y='24' width='62' height='20' rx='10' fill='%23232a39'/%3E%3Crect x='16' y='66' width='230' height='15' rx='7.5' fill='%23293142'/%3E%3Crect x='16' y='89' width='168' height='11' rx='5.5' fill='%23232a39'/%3E%3Crect x='16' y='112' width='260' height='36' rx='18' fill='%23293142'/%3E%3Crect x='286' y='112' width='36' height='36' rx='18' fill='%23232a39'/%3E%3C/svg%3E");
        }
        [data-theme="dark"] #mobileFirstAidSplide:not(.is-initialized)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 112' preserveAspectRatio='none'%3E%3Crect x='16' y='16' width='30' height='30' rx='15' fill='%23293142'/%3E%3Crect x='56' y='24' width='128' height='14' rx='7' fill='%23293142'/%3E%3Crect x='16' y='60' width='280' height='12' rx='6' fill='%23232a39'/%3E%3Crect x='16' y='80' width='210' height='12' rx='6' fill='%23232a39'/%3E%3C/svg%3E");
        }
        /* Smooth Shimmer Wave */
        .splide:not(.is-initialized)::after {
            content: "";
            position: absolute;
            inset: 4px 10px;
            border-radius: 18px;
            background: linear-gradient(100deg, transparent 20%, rgba(255, 255, 255, 0.58) 50%, transparent 80%);
            background-size: 200% 100%;
            animation: globalSkeletonShimmer 1.35s infinite ease-in-out;
            pointer-events: none;
            z-index: 3;
        }
        [data-theme="dark"] .splide:not(.is-initialized)::after {
            background: linear-gradient(100deg, transparent 20%, rgba(255, 255, 255, 0.06) 50%, transparent 80%);
            background-size: 200% 100%;
        }

        #globalPageSkeleton {
            position: fixed;
            top: 66px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1035;
            background: rgba(252, 251, 250, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.16s ease, visibility 0.16s ease;
        }
        [data-theme="dark"] #globalPageSkeleton {
            background: rgba(11, 14, 20, 0.95);
        }
        #globalPageSkeleton.is-visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .global-skeleton-card {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }
        [data-theme="dark"] .global-skeleton-card {
            background: #171c26;
            border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.32);
        }
        @media (max-width: 991.98px) {
            #globalPageSkeleton {
                top: calc(48px + env(safe-area-inset-top, 0px));
                bottom: calc(52px + env(safe-area-inset-bottom, 0px));
                left: 10px;
                right: 10px;
                z-index: 1038;
                border-radius: 26px;
                border: 1.5px solid #e2e8f0;
                background: #f1f5f9;
                padding: 16px 12px 24px 12px;
                box-shadow: 0px 0px 13px -8px inset, 0 8px 24px rgba(0, 0, 0, 0.04);
            }
            [data-theme="dark"] #globalPageSkeleton {
                background: #0B0E14;
                border-color: rgba(255, 255, 255, 0.07);
                box-shadow: inset 0 0 14px -4px rgba(0, 0, 0, 0.75);
            }
            .global-skeleton-card {
                border-radius: 16px;
                padding: 14px;
            }
        }
        .mobile-ptr-indicator {
            width: 100%;
            height: 0;
            opacity: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
        }
        .mobile-ptr-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 15px 7px 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.04);
            transform: translateY(-10px) scale(0.9);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .mobile-ptr-indicator.ready .mobile-ptr-pill {
            border-color: rgba(239, 68, 68, 0.32);
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.16);
        }
        .mobile-ptr-ring-wrap {
            position: relative;
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mobile-ptr-svg {
            position: absolute;
            inset: 0;
            transform: rotate(-90deg);
        }
        .mobile-ptr-ring-bg {
            fill: none;
            stroke: rgba(15, 23, 42, 0.08);
            stroke-width: 2.2;
        }
        .mobile-ptr-ring-fg {
            fill: none;
            stroke: #ef4444;
            stroke-width: 2.2;
            stroke-linecap: round;
            transition: stroke 0.2s ease;
        }
        .mobile-ptr-arrow {
            font-size: 0.72rem;
            color: #dc2626;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .mobile-ptr-spinner {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2.2px solid rgba(239, 68, 68, 0.18);
            border-top-color: #ef4444;
            border-right-color: #ef4444;
            animation: mobilePtrSpin 0.7s linear infinite;
        }
        .mobile-ptr-text {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #0f172a;
            white-space: nowrap;
        }
        html[data-theme="dark"] .mobile-ptr-pill {
            background: rgba(29, 34, 46, 0.92);
            border-color: rgba(255, 255, 255, 0.09);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
        }
        html[data-theme="dark"] .mobile-ptr-indicator.ready .mobile-ptr-pill {
            border-color: rgba(248, 113, 113, 0.38);
            box-shadow: 0 10px 28px rgba(239, 68, 68, 0.22);
        }
        html[data-theme="dark"] .mobile-ptr-ring-bg {
            stroke: rgba(255, 255, 255, 0.12);
        }
        html[data-theme="dark"] .mobile-ptr-ring-fg {
            stroke: #f87171;
        }
        html[data-theme="dark"] .mobile-ptr-arrow {
            color: #f87171;
        }
        html[data-theme="dark"] .mobile-ptr-spinner {
            border-color: rgba(248, 113, 113, 0.22);
            border-top-color: #f87171;
            border-right-color: #f87171;
        }
        html[data-theme="dark"] .mobile-ptr-text {
            color: #f1f5f9;
        }
        @keyframes mobilePtrSpin {
            to { transform: rotate(360deg); }
        }
    </style>
    @yield('css')
</head>
<body>
    <!-- GLOBAL SITE-WIDE PROGRESS BAR -->
    <div id="globalProgressBar" aria-hidden="true">
        <div class="global-progress-fill" id="globalProgressFill"></div>
    </div>

    <!-- GLOBAL SITE-WIDE PAGE SKELETON OVERLAY (WEB + MOBILE) -->
    <div id="globalPageSkeleton" aria-hidden="true">
        <div class="site-main-container py-2 py-lg-4">
            <!-- Header / Hero Skeleton -->
            <div class="global-skeleton-card mb-3">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <div class="global-skeleton-shimmer flex-shrink-0" style="width: 46px; height: 46px; border-radius: 14px;"></div>
                        <div class="flex-grow-1">
                            <div class="global-skeleton-shimmer mb-2" style="width: 48%; max-width: 240px; height: 20px;"></div>
                            <div class="global-skeleton-shimmer" style="width: 72%; max-width: 360px; height: 13px;"></div>
                        </div>
                    </div>
                    <div class="d-none d-lg-flex gap-2">
                        <div class="global-skeleton-shimmer" style="width: 110px; height: 36px; border-radius: 999px;"></div>
                        <div class="global-skeleton-shimmer" style="width: 110px; height: 36px; border-radius: 999px;"></div>
                    </div>
                </div>
            </div>

            <!-- Filter Pills Skeleton -->
            <div class="d-flex align-items-center gap-2 overflow-hidden mb-3">
                <div class="global-skeleton-shimmer flex-shrink-0" style="width: 88px; height: 34px; border-radius: 999px;"></div>
                <div class="global-skeleton-shimmer flex-shrink-0" style="width: 104px; height: 34px; border-radius: 999px;"></div>
                <div class="global-skeleton-shimmer flex-shrink-0" style="width: 96px; height: 34px; border-radius: 999px;"></div>
                <div class="global-skeleton-shimmer flex-shrink-0 d-none d-sm-block" style="width: 112px; height: 34px; border-radius: 999px;"></div>
                <div class="global-skeleton-shimmer flex-shrink-0 d-none d-md-block" style="width: 100px; height: 34px; border-radius: 999px;"></div>
            </div>

            <!-- Cards Grid Skeleton (1 col Mobile, 2 col Tablet, 3 col Web) -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @for($sk = 0; $sk < 6; $sk++)
                <div class="col {{ $sk >= 3 ? 'd-none d-md-block' : '' }}">
                    <div class="global-skeleton-card h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="global-skeleton-shimmer" style="width: 90px; height: 24px; border-radius: 999px;"></div>
                            <div class="global-skeleton-shimmer" style="width: 54px; height: 22px; border-radius: 999px;"></div>
                        </div>
                        <div class="global-skeleton-shimmer mb-2" style="width: 80%; height: 20px;"></div>
                        <div class="global-skeleton-shimmer mb-3" style="width: 58%; height: 14px;"></div>
                        <div class="d-flex gap-2 mt-3">
                            <div class="global-skeleton-shimmer flex-grow-1" style="height: 38px; border-radius: 999px;"></div>
                            <div class="global-skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 50%;"></div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </div>
    @php
        $loggedUser = null;
        if(session()->has('user_id')){
            $loggedUser = \Illuminate\Support\Facades\DB::table('users')->where('id', session('user_id'))->first();
        }
    @endphp

    <!-- STICKY TOP HEADER (MOBILE) -->
    @include('frontend.partials.mobile_header')

    <!-- FIXED DESKTOP NAVBAR -->
    @include('frontend.partials.desktop_navbar')

    <!-- MAIN CONTENT (FULL-WIDTH NATURAL FLOW) -->
    <main class="app-main-content w-100">
        @yield('content')
    </main>

    @include('frontend.partials.footer')

    <!-- FIXED BOTTOM DOCK (MOBILE) -->
    @include('frontend.partials.mobile_dock')

    <!-- MOBILE SETTINGS BOTTOM SHEET MODAL -->
    @include('frontend.partials.mobile_settings_modal')

    @include('frontend.partials.sos_app_modal')

    @yield('modals')

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').catch(function() {});
            });
        }
    </script>

    <script>
        (function() {
            let preservedScrollTop = 0;
            let preservedContainer = null;
            function lockScrolling() {
                document.body.classList.add('sheet-open');
                document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(function(el) {
                    el.classList.add('scroll-locked');
                });
            }
            function unlockScrolling() {
                if (!document.querySelector('.offcanvas.show, .modal.show')) {
                    document.body.classList.remove('sheet-open');
                    document.querySelectorAll('.mobile-main-frame, .inner-page-container').forEach(function(el) {
                        el.classList.remove('scroll-locked');
                    });
                }
            }
            document.addEventListener('show.bs.offcanvas', function() {
                preservedContainer = document.querySelector('.mobile-main-frame, .inner-page-container');
                if (preservedContainer) {
                    preservedScrollTop = preservedContainer.scrollTop;
                }
                lockScrolling();
            });
            document.addEventListener('shown.bs.offcanvas', function() {
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
            document.addEventListener('hidden.bs.offcanvas', function() {
                unlockScrolling();
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
            document.addEventListener('show.bs.modal', function(e) {
                if (e.target && e.target.parentElement !== document.body) {
                    document.body.appendChild(e.target);
                }
                preservedContainer = document.querySelector('.mobile-main-frame, .inner-page-container');
                if (preservedContainer) {
                    preservedScrollTop = preservedContainer.scrollTop;
                }
                lockScrolling();
            });
            document.addEventListener('hidden.bs.modal', function() {
                unlockScrolling();
                if (preservedContainer && preservedScrollTop > 0) {
                    preservedContainer.scrollTop = preservedScrollTop;
                }
            });
        })();
    </script>

    @yield('js')
</body>
</html>