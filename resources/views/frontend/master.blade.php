<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Proyojon App')</title>
    
    <script data-turbo-eval="false">
        let savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <!-- Immutable Vendor JavaScripts (Loaded ONCE in <head>, Never re-evaluated by Turbo) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@7.3.0/dist/turbo.es2017-esm.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" data-turbo-eval="false">
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js" data-turbo-eval="false"></script>
    <script src="{{ asset('js/turbo-bridge.js') }}" defer></script>

    <!-- Firebase App & Auth SDK (compat) & Safe Single Initialization -->
    <script src="https://www.gstatic.com/firebasejs/10.8.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.8.1/firebase-auth-compat.js"></script>
    <script data-turbo-eval="false">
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
        
        [data-theme="dark"] html, [data-theme="dark"] body {
            background-color: #0a0a0a;
            color: #ffffff;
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
                background-color: #f1f4f8;
            }
            [data-theme="dark"] body {
                background-color: #0b0c10;
            }

            /* Transparent Fixed Top Header */
            .mobile-app-header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: 52px;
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
                box-sizing: border-box;
            }

            .brand-title-bn {
                color: #0e5b97;
                font-size: 1.65rem;
                font-weight: 800;
                letter-spacing: -0.5px;
                line-height: 1;
            }
            [data-theme="dark"] .brand-title-bn {
                color: #38bdf8;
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
                background: #f8fafc;
                border: 1.5px solid #e2e8f0;
                border-radius: 26px;
                box-shadow: 0px 0px 13px -8px inset, 0 8px 24px rgba(0, 0, 0, 0.04);
                margin: 0 !important;
                padding: 16px 12px 24px 12px !important;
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
                background: #141417;
                border: 1.5px solid rgba(255, 255, 255, 0.08);
                box-shadow: 0px 0px 13px -8px rgba(0, 0, 0, 0.8) inset, 0 8px 24px rgba(0, 0, 0, 0.4);
            }

            .mobile-main-frame .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            .scroll-container, .nearby-mobile-swipe, .nearby-splide, .mobile-app-splide {
                max-width: calc(100% + 24px) !important;
            }

            /* Inner cards: double border depth, rounded-16, subtle drop shadow */
            .app-card, 
            .nearby-card, 
            .service-grid-card, 
            .hotline-card, 
            .stat-card-box, 
            .scroll-item,
            .sos-btn-premium,
            .live-alert-soft {
                background: #ffffff !important;
                border: 1px solid rgba(0, 0, 0, 0.05) !important;
                border-radius: 16px !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02) !important;
            }
            [data-theme="dark"] .app-card,
            [data-theme="dark"] .nearby-card,
            [data-theme="dark"] .service-grid-card,
            [data-theme="dark"] .hotline-card,
            [data-theme="dark"] .stat-card-box,
            [data-theme="dark"] .scroll-item,
            [data-theme="dark"] .sos-btn-premium,
            [data-theme="dark"] .live-alert-soft {
                background: #1c1c21 !important;
                border: 1px solid rgba(255, 255, 255, 0.07) !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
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
            height: 56px;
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
            height: 60px;
            background: transparent !important;
            border-top: none !important;
            border-radius: 0;
            margin: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 0 10px;
            padding-bottom: env(safe-area-inset-bottom, 0px);
            box-shadow: none !important;
        }
        [data-theme="dark"] .bottom-nav,
        [data-theme="dark"] .mobile-app-dock {
            background: transparent !important;
            border-top: none !important;
            box-shadow: none !important;
        }

        /* Inactive items: Just clean icon, no label */
        .bottom-nav .nav-item {
            text-decoration: none;
            color: #64748b;
            display: inline-flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 10px;
            border-radius: 100px;
            position: relative;
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            gap: 6px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
        }
        [data-theme="dark"] .bottom-nav .nav-item {
            color: #94a3b8;
        }
        .bottom-nav .nav-item i {
            font-size: 1.18rem;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s ease;
        }
        .bottom-nav .nav-item .nav-label {
            display: none;
            font-size: 0.8rem;
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: -0.2px;
            line-height: 1;
        }

        /* ACTIVE ITEM: Expands into an elegant Capsule (Icon + Text Label) */
        .bottom-nav .nav-item.active {
            color: #000000 !important;
            background: #5bc0de !important;
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 3px 12px rgba(91, 192, 222, 0.45);
            padding: 0 14px;
            height: 36px;
        }
        .bottom-nav .nav-item.active i,
        .bottom-nav .nav-item.active i.text-danger {
            color: #000000 !important;
            font-size: 1.05rem;
        }
        .bottom-nav .nav-item.active .nav-label {
            display: inline-block !important;
            color: #000000 !important;
        }

        [data-theme="dark"] .bottom-nav .nav-item.active {
            color: #5bc0de !important;
            background: #182234 !important;
            border: 1.5px solid #5bc0de !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6), 0 0 10px rgba(91, 192, 222, 0.25) !important;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active i,
        [data-theme="dark"] .bottom-nav .nav-item.active i.text-danger {
            color: #5bc0de !important;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active .nav-label {
            color: #ffffff !important;
        }

        .bottom-nav .nav-item:active {
            transform: scale(0.93);
        }

        .bottom-nav .nav-profile-img {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid transparent;
            transition: 0.2s ease;
        }
        .bottom-nav .nav-item.active .nav-profile-img {
            border-color: #000000;
        }
        [data-theme="dark"] .bottom-nav .nav-item.active .nav-profile-img {
            border-color: #5bc0de !important;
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
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(0, 0, 0, 0.08);
            background: rgba(0, 0, 0, 0.04);
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.08rem;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 0;
            line-height: 1;
        }
        .btn-mobile-header-setting:active {
            transform: scale(0.92);
            background: rgba(0, 0, 0, 0.08);
        }
        [data-theme="dark"] .btn-mobile-header-setting {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.12);
            color: #f1f5f9;
        }
        [data-theme="dark"] .btn-mobile-header-setting:active {
            background: rgba(255, 255, 255, 0.16);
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
                height: 56px;
                padding: 0 4px;
                padding-bottom: env(safe-area-inset-bottom, 8px);
            }
            .bottom-nav .nav-item i {
                font-size: 1.05rem;
            }
            .bottom-nav .nav-item .nav-label,
            .bottom-nav .nav-center-action .nav-label {
                font-size: 0.58rem;
            }
            .bottom-nav .nav-center-jewel {
                width: 38px;
                height: 38px;
                font-size: 1rem;
                margin-top: -15px;
            }
            .bottom-nav .nav-profile-img {
                width: 22px;
                height: 22px;
            }
        }
        
        /* Bottom Sheet Soft Gradient styling */
        .bottom-sheet {
            border-top-left-radius: 35px; border-top-right-radius: 35px;
            background: linear-gradient(180deg, #fff5ec 0%, #ffffff 150px);
            border: none; box-shadow: 0 -10px 40px rgba(0,0,0,0.08);
        }
        [data-theme="dark"] .bottom-sheet {
            background: linear-gradient(180deg, #101726 0%, #111111 150px);
            box-shadow: 0 -10px 40px rgba(0,0,0,0.5); color: #fff;
        }
        .sheet-indicator {
            width: 40px; height: 5px; background: rgba(0,0,0,0.1); border-radius: 10px; margin: 12px auto 24px auto;
        }
        [data-theme="dark"] .sheet-indicator { background: rgba(255,255,255,0.2); }
        
        /* Service Grid Styles */
        .service-grid-item {
            display: flex; flex-direction: column; align-items: center; text-decoration: none;
            color: inherit; padding: 18px 10px; border-radius: 20px; 
            background: rgba(255,255,255,0.6); border: 1px solid rgba(0,0,0,0.03); transition: 0.2s;
        }
        
        /* Light Theme Active & Hover states */
        .service-grid-item.active {
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
            transform: scale(0.98);
        }
        .service-grid-item:active { transform: scale(0.95); background: rgba(0,0,0,0.04); }
        
        /* Dark Theme Default, Active & Hover states */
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
                overflow-y: auto !important;
                overflow-x: hidden !important;
                position: static !important;
                padding-bottom: 0 !important;
                background-color: #f7f9fc !important;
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
                background-color: #0b0c10 !important;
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
                max-width: 1240px;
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
                max-width: 1240px;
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
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 24px;
                height: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .desktop-brand-badge {
                width: 32px; height: 32px;
                border-radius: 9px;
                background: #ef4444;
                color: #fff;
                display: flex; justify-content: center; align-items: center;
                font-size: 0.95rem;
            }
            .desktop-brand-title {
                font-size: 1.35rem;
                font-weight: 800;
                letter-spacing: -0.4px;
                color: #0f172a;
            }
            [data-theme="dark"] .desktop-brand-title {
                color: #ffffff;
            }
            .nav-minimal-link {
                color: #475569;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.92rem;
                padding: 8px 12px;
                border-radius: 8px;
                transition: all 0.15s ease;
            }
            [data-theme="dark"] .nav-minimal-link {
                color: #94a3b8;
            }
            .nav-minimal-link:hover, .nav-minimal-link.active {
                color: #0f172a;
                background: rgba(0, 0, 0, 0.04);
            }
            [data-theme="dark"] .nav-minimal-link:hover, [data-theme="dark"] .nav-minimal-link.active {
                color: #ffffff;
                background: rgba(255, 255, 255, 0.06);
            }
            .nav-minimal-btn {
                background: transparent;
                border: 1px solid rgba(0, 0, 0, 0.06);
                color: #64748b;
                font-weight: 700;
                font-size: 0.8rem;
                padding: 6px 14px;
                border-radius: 100px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .nav-minimal-btn:hover {
                color: #0f172a;
                border-color: rgba(0, 0, 0, 0.2);
                background: rgba(0, 0, 0, 0.02);
            }
            [data-theme="dark"] .nav-minimal-btn {
                border-color: rgba(255, 255, 255, 0.08);
                color: #94a3b8;
            }
            [data-theme="dark"] .nav-minimal-btn:hover {
                color: #ffffff;
                border-color: rgba(255, 255, 255, 0.2);
                background: rgba(255, 255, 255, 0.04);
            }
            .btn-minimal-login {
                background: #0f172a;
                color: #ffffff !important;
                border-radius: 100px;
                padding: 8px 20px;
                font-weight: 600;
                font-size: 0.88rem;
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
                background: rgba(0, 0, 0, 0.03);
                border: 1px solid rgba(0, 0, 0, 0.05);
                color: #1e293b;
                padding: 4px 10px 4px 6px;
                border-radius: 100px;
                transition: 0.2s;
            }
            [data-theme="dark"] .nav-user-chip {
                background: rgba(255, 255, 255, 0.04);
                border-color: rgba(255, 255, 255, 0.08);
                color: #f1f5f9;
            }
            .desktop-dropdown-menu {
                border-radius: 14px;
                background: #ffffff;
                border: 1px solid rgba(0, 0, 0, 0.06) !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            }
            [data-theme="dark"] .desktop-dropdown-menu {
                background: #18181b;
                border-color: rgba(255, 255, 255, 0.08) !important;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dropdown-item {
                color: #f1f5f9;
            }
            [data-theme="dark"] .desktop-dropdown-menu .dropdown-item:hover {
                background: rgba(255, 255, 255, 0.06);
            }

            /* Desktop Footer */
            .desktop-footer {
                background: rgba(255, 255, 255, 0.7);
                border-top: 1px solid rgba(0, 0, 0, 0.05);
            }
            [data-theme="dark"] .desktop-footer {
                background: rgba(10, 10, 14, 0.7);
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }
            .footer-link {
                color: #64748b;
                transition: 0.2s;
            }
            .footer-link:hover {
                color: #3b82f6;
            }
            [data-theme="dark"] .footer-link {
                color: #94a3b8;
            }
            [data-theme="dark"] .footer-link:hover {
                color: #60a5fa;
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
    </style>
    @yield('css')
</head>
<body data-turbo-suppress-warning>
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
        @include('frontend.partials.footer')
    </main>

    <!-- FIXED BOTTOM DOCK (MOBILE) -->
    @include('frontend.partials.mobile_dock')

    <!-- MOBILE SETTINGS BOTTOM SHEET MODAL -->
    @include('frontend.partials.mobile_settings_modal')

    @yield('js')
</body>
</html>