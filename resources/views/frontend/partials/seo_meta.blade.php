@php
    $seoPath = trim(request()->path(), '/');
    $seoCanonical = url()->current();
    $seoDefaultImage = asset('icons/proyojon-web-logo.png');
    if (!file_exists(public_path('icons/proyojon-web-logo.png'))) {
        $seoDefaultImage = asset('icons/icon-512.png');
    }

    $seoMap = [
        '' => [
            'title' => 'Proyojon: প্রয়োজন - বিপদের বন্ধু | জরুরি সেবা ও ব্লাড ব্যাংক',
            'desc' => 'প্রয়োজন - বিপদের বন্ধু (Proyojon) বাংলাদেশের ২৪/৭ জরুরি সেবা প্ল্যাটফর্ম। নিকটস্থ অ্যাম্বুলেন্স, হাসপাতাল, ফায়ার সার্ভিস, পুলিশ থানা, ব্লাড ডোনার, জরুরি রক্তের আবেদন, লাইভ ট্রাফিক ও নিখোঁজ সংবাদ খুঁজুন।',
            'keywords' => 'প্রয়োজন, বিপদের বন্ধু, প্রয়োজন বিপদের বন্ধু, Proyojon, Proyojon App, Proyojon Bipoder Bondhu, জরুরি সেবা, Emergency Services Bangladesh, অ্যাম্বুলেন্স, Ambulance Dhaka, ব্লাড ব্যাংক, Blood Donor Bangladesh, রক্তদান, হাসপাতাল, ফায়ার সার্ভিস, পুলিশ থানা, ৯৯৯, 999 Bangladesh, নিখোঁজ সংবাদ, Missing Alert BD, ঢাকা ট্রাফিক আপডেট',
        ],
        'services' => [
            'title' => 'জরুরি সেবা ডিরেক্টরি (Emergency Services Directory) — অ্যাম্বুলেন্স, হাসপাতাল, পুলিশ, ফায়ার সার্ভিস | Proyojon',
            'desc' => 'বাংলাদেশের ৬৪ জেলার সরকারি ও বেসরকারি অ্যাম্বুলেন্স, ২৪/৭ হাসপাতাল, ফায়ার সার্ভিস, ফার্মেসি ও পুলিশ থানার নাম্বার ও ঠিকানা খুঁজুন। Find verified emergency services near you in Bangladesh.',
            'keywords' => 'জরুরি সেবা, Emergency Services BD, Ambulance Number Bangladesh, Hospital Emergency Dhaka, Fire Service Number, Police Station Contact, Pharmacy 24/7, প্রয়োজন সার্ভিস',
        ],
        'blood' => [
            'title' => 'ব্লাড ব্যাংক ও রক্তদাতা নেটওয়ার্ক (Blood Bank & Donors) | প্রয়োজন (Proyojon)',
            'desc' => 'বাংলাদেশের ৬৪ জেলার প্রস্তুত রক্তদাতা খুঁজুন ও জরুরি রক্তের আবেদন পোস্ট করুন। A+, A-, B+, B-, O+, O-, AB+, AB- রক্তের গ্রুপ অনুযায়ী দ্রুত ডোনার যোগাযোগ।',
            'keywords' => 'ব্লাড ব্যাংক, রক্তদাতা, রক্তের আবেদন, Blood Bank Bangladesh, Blood Donor Dhaka, Urgent Blood Request BD, Proyojon Blood, প্রয়োজন রক্তদান',
        ],
        'missing' => [
            'title' => 'জরুরি সন্ধান ও নিখোঁজ সংবাদ (Emergency Missing Alerts) | প্রয়োজন (Proyojon)',
            'desc' => 'নিখোঁজ ব্যক্তি, হারানো ডকুমেন্ট, গাড়ি বা জরুরি সন্ধান রিপোর্ট করুন এবং সন্ধান পেলে তথ্য দিন। Report and find missing persons or lost items in Bangladesh.',
            'keywords' => 'নিখোঁজ সংবাদ, জরুরি সন্ধান, Missing Person Bangladesh, Lost and Found BD, Proyojon Missing Alert, প্রয়োজন সন্ধান',
        ],
        'traffic' => [
            'title' => 'লাইভ ট্রাফিক আপডেট ও সড়ক সতর্কতা (Live Traffic Alerts) | প্রয়োজন (Proyojon)',
            'desc' => 'ঢাকা ও সারাদেশের রাস্তার জ্যাম, দুর্ঘটনা ও সড়ক অবরোধের লাইভ কমিউনিটি আপডেট দেখুন ও রিপোর্ট করুন। Real-time Dhaka traffic & road alerts.',
            'keywords' => 'লাইভ ট্রাফিক, ঢাকা ট্রাফিক আপডেট, Live Traffic Dhaka, Road Block Bangladesh, Proyojon Traffic, প্রয়োজন ট্রাফিক',
        ],
        'map' => [
            'title' => 'লাইভ ইমার্জেন্সি ম্যাপ (Live Emergency Map) | প্রয়োজন (Proyojon)',
            'desc' => 'ইন্টারেক্টিভ ম্যাপে আপনার আশেপাশের অ্যাম্বুলেন্স, হাসপাতাল, ফায়ার সার্ভিস, ফার্মেসি ও পুলিশ স্টেশনের অবস্থান দেখুন। Interactive emergency services map of Bangladesh.',
            'keywords' => 'লাইভ ম্যাপ, Emergency Map Bangladesh, Nearby Hospital Map Dhaka, Proyojon Map, প্রয়োজন ম্যাপ',
        ],
    ];

    $seoKey = '';
    if ($seoPath === '' || $seoPath === '/') {
        $seoKey = '';
    } elseif (str_starts_with($seoPath, 'services')) {
        $seoKey = 'services';
    } elseif (str_starts_with($seoPath, 'blood')) {
        $seoKey = 'blood';
    } elseif (str_starts_with($seoPath, 'missing')) {
        $seoKey = 'missing';
    } elseif (str_starts_with($seoPath, 'traffic')) {
        $seoKey = 'traffic';
    } elseif (str_starts_with($seoPath, 'map')) {
        $seoKey = 'map';
    }

    $seoDefaults = $seoMap[$seoKey] ?? $seoMap[''];
    $yieldedTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES, 'UTF-8');
    $seoTitle = $yieldedTitle ?: $seoDefaults['title'];
    $seoDesc = trim($__env->yieldContent('meta_description')) ?: $seoDefaults['desc'];
    $seoKeywords = trim($__env->yieldContent('meta_keywords')) ?: $seoDefaults['keywords'];
    $seoImage = trim($__env->yieldContent('og_image')) ?: $seoDefaultImage;
    $seoRobots = trim($__env->yieldContent('robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
@endphp
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="Proyojon — SolveIT BD">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="bn" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="en" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Proyojon: প্রয়োজন - বিপদের বন্ধু">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:locale" content="bn_BD">
    <meta property="og:locale:alternate" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    @verbatim
    <script type="application/ld+json">
    @endverbatim
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                'name' => 'Proyojon: প্রয়োজন - বিপদের বন্ধু',
                'alternateName' => ['প্রয়োজন', 'বিপদের বন্ধু', 'প্রয়োজন - বিপদের বন্ধু', 'Proyojon', 'Proyojon App', 'Proyojon Bipoder Bondhu', 'Proyojon Emergency & Blood Network'],
                'url' => url('/'),
                'logo' => $seoDefaultImage,
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Bangladesh',
                ],
            ],
            [
                '@type' => 'WebSite',
                'name' => 'প্রয়োজন | Proyojon',
                'alternateName' => ['Proyojon Emergency Response & Blood Network', 'প্রয়োজন জরুরি সেবা'],
                'url' => url('/'),
                'inLanguage' => ['bn', 'en'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => url('/services') . '?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    @yield('json_ld')
