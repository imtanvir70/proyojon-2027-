<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://code.jquery.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="theme-color" content="#dc2626">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="প্রয়োজন - বিপদের বন্ধু">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}">
    <link rel="shortcut icon" href="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/proyojon-web-logo.png') }}?v={{ @filemtime(public_path('icons/proyojon-web-logo.png')) }}">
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
    
    <link rel="stylesheet" href="{{ asset('css/proyojon-core.css') }}?v={{ @filemtime(public_path('css/proyojon-core.css')) }}">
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

    <script src="{{ asset('js/proyojon-shell.js') }}?v={{ @filemtime(public_path('js/proyojon-shell.js')) }}" defer></script>

    @yield('js')
</body>
</html>
