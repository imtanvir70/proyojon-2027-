<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request, $type = null)
    {
        if (empty($type) || $type === 'all') {
            $type = 'all';
            $titleEn = 'All Emergency Services';
            $titleBn = 'সকল জরুরি সেবা';
        } else {
            $titleEn = ucfirst(str_replace('_', ' ', $type));
            $titleBn = match($type) {
                'ambulance' => 'অ্যাম্বুলেন্স',
                'fire_service' => 'ফায়ার সার্ভিস',
                'hospital' => 'হাসপাতাল',
                'pharmacy' => 'ফার্মেসি',
                'police' => 'পুলিশ',
                'blood_donor' => 'রক্তদাতা',
                default => $titleEn
            };
        }

        $divisionsData = [
            'Dhaka' => [
                'en' => 'Dhaka',
                'bn' => 'ঢাকা',
                'icon' => 'fa-city',
                'districts' => [
                    'Dhaka' => ['en' => 'Dhaka', 'bn' => 'ঢাকা'],
                    'Gazipur' => ['en' => 'Gazipur', 'bn' => 'গাজীপুর'],
                    'Narayanganj' => ['en' => 'Narayanganj', 'bn' => 'নারায়ণগঞ্জ'],
                    'Tangail' => ['en' => 'Tangail', 'bn' => 'টাঙ্গাইল'],
                    'Narsingdi' => ['en' => 'Narsingdi', 'bn' => 'নরসিংদী'],
                    'Faridpur' => ['en' => 'Faridpur', 'bn' => 'ফরিদপুর'],
                    'Kishoreganj' => ['en' => 'Kishoreganj', 'bn' => 'কিশোরগঞ্জ'],
                    'Manikganj' => ['en' => 'Manikganj', 'bn' => 'মানিকগঞ্জ'],
                    'Munshiganj' => ['en' => 'Munshiganj', 'bn' => 'মুন্সীগঞ্জ'],
                    'Gopalganj' => ['en' => 'Gopalganj', 'bn' => 'গোপালগঞ্জ'],
                    'Madaripur' => ['en' => 'Madaripur', 'bn' => 'মাদারীপুর'],
                    'Rajbari' => ['en' => 'Rajbari', 'bn' => 'রাজবাড়ী'],
                    'Shariatpur' => ['en' => 'Shariatpur', 'bn' => 'শরীয়তপুর'],
                ]
            ],
            'Chattogram' => [
                'en' => 'Chattogram',
                'bn' => 'চট্টগ্রাম',
                'icon' => 'fa-water',
                'districts' => [
                    'Chattogram' => ['en' => 'Chattogram', 'bn' => 'চট্টগ্রাম'],
                    "Cox's Bazar" => ['en' => "Cox's Bazar", 'bn' => 'কক্সবাজার'],
                    'Cumilla' => ['en' => 'Cumilla', 'bn' => 'কুমিল্লা'],
                    'Feni' => ['en' => 'Feni', 'bn' => 'ফেনী'],
                    'Brahmanbaria' => ['en' => 'Brahmanbaria', 'bn' => 'ব্রাহ্মণবাড়িয়া'],
                    'Noakhali' => ['en' => 'Noakhali', 'bn' => 'নোয়াখালী'],
                    'Chandpur' => ['en' => 'Chandpur', 'bn' => 'চাঁদপুর'],
                    'Lakshmipur' => ['en' => 'Lakshmipur', 'bn' => 'লক্ষ্মীপুর'],
                    'Rangamati' => ['en' => 'Rangamati', 'bn' => 'রাঙ্গামাটি'],
                    'Khagrachhari' => ['en' => 'Khagrachhari', 'bn' => 'খাগড়াছড়ি'],
                    'Bandarban' => ['en' => 'Bandarban', 'bn' => 'বান্দরবান'],
                ]
            ],
            'Rajshahi' => [
                'en' => 'Rajshahi',
                'bn' => 'রাজশাহী',
                'icon' => 'fa-wheat-awn',
                'districts' => [
                    'Rajshahi' => ['en' => 'Rajshahi', 'bn' => 'রাজশাহী'],
                    'Bogura' => ['en' => 'Bogura', 'bn' => 'বগুড়া'],
                    'Pabna' => ['en' => 'Pabna', 'bn' => 'পাবনা'],
                    'Sirajganj' => ['en' => 'Sirajganj', 'bn' => 'সিরাজগঞ্জ'],
                    'Naogaon' => ['en' => 'Naogaon', 'bn' => 'নওগাঁ'],
                    'Natore' => ['en' => 'Natore', 'bn' => 'নাটোর'],
                    'Chapai Nawabganj' => ['en' => 'Chapai Nawabganj', 'bn' => 'চাঁপাইনবাবগঞ্জ'],
                    'Joypurhat' => ['en' => 'Joypurhat', 'bn' => 'জয়পুরহাট'],
                ]
            ],
            'Khulna' => [
                'en' => 'Khulna',
                'bn' => 'খুলনা',
                'icon' => 'fa-tree',
                'districts' => [
                    'Khulna' => ['en' => 'Khulna', 'bn' => 'খুলনা'],
                    'Jashore' => ['en' => 'Jashore', 'bn' => 'যশোর'],
                    'Kushtia' => ['en' => 'Kushtia', 'bn' => 'কুষ্টিয়া'],
                    'Jhenaidah' => ['en' => 'Jhenaidah', 'bn' => 'ঝিনাইদহ'],
                    'Satkhira' => ['en' => 'Satkhira', 'bn' => 'সাতক্ষীরা'],
                    'Bagerhat' => ['en' => 'Bagerhat', 'bn' => 'বাগেরহাট'],
                    'Chuadanga' => ['en' => 'Chuadanga', 'bn' => 'চুয়াডাঙ্গা'],
                    'Magura' => ['en' => 'Magura', 'bn' => 'মাগুরা'],
                    'Meherpur' => ['en' => 'Meherpur', 'bn' => 'মেহেরপুর'],
                    'Narail' => ['en' => 'Narail', 'bn' => 'নড়াইল'],
                ]
            ],
            'Barishal' => [
                'en' => 'Barishal',
                'bn' => 'বরিশাল',
                'icon' => 'fa-sailboat',
                'districts' => [
                    'Barishal' => ['en' => 'Barishal', 'bn' => 'বরিশাল'],
                    'Patuakhali' => ['en' => 'Patuakhali', 'bn' => 'পটুয়াখালী'],
                    'Bhola' => ['en' => 'Bhola', 'bn' => 'ভোলা'],
                    'Pirojpur' => ['en' => 'Pirojpur', 'bn' => 'পিরোজপুর'],
                    'Barguna' => ['en' => 'Barguna', 'bn' => 'বরগুনা'],
                    'Jhalokati' => ['en' => 'Jhalokati', 'bn' => 'ঝালকাঠি'],
                ]
            ],
            'Sylhet' => [
                'en' => 'Sylhet',
                'bn' => 'সিলেট',
                'icon' => 'fa-mug-hot',
                'districts' => [
                    'Sylhet' => ['en' => 'Sylhet', 'bn' => 'সিলেট'],
                    'Moulvibazar' => ['en' => 'Moulvibazar', 'bn' => 'মৌলভীবাজার'],
                    'Habiganj' => ['en' => 'Habiganj', 'bn' => 'হবিগঞ্জ'],
                    'Sunamganj' => ['en' => 'Sunamganj', 'bn' => 'সুনামগঞ্জ'],
                ]
            ],
            'Rangpur' => [
                'en' => 'Rangpur',
                'bn' => 'রংপুর',
                'icon' => 'fa-sun',
                'districts' => [
                    'Rangpur' => ['en' => 'Rangpur', 'bn' => 'রংপুর'],
                    'Dinajpur' => ['en' => 'Dinajpur', 'bn' => 'দিনাজপুর'],
                    'Gaibandha' => ['en' => 'Gaibandha', 'bn' => 'গাইবান্ধা'],
                    'Kurigram' => ['en' => 'Kurigram', 'bn' => 'কুড়িগ্রাম'],
                    'Nilphamari' => ['en' => 'Nilphamari', 'bn' => 'নীলফামারী'],
                    'Lalmonirhat' => ['en' => 'Lalmonirhat', 'bn' => 'লালমনিরহাট'],
                    'Thakurgaon' => ['en' => 'Thakurgaon', 'bn' => 'ঠাকুরগাঁও'],
                    'Panchagarh' => ['en' => 'Panchagarh', 'bn' => 'পঞ্চগড়'],
                ]
            ],
            'Mymensingh' => [
                'en' => 'Mymensingh',
                'bn' => 'ময়মনসিংহ',
                'icon' => 'fa-mountain-sun',
                'districts' => [
                    'Mymensingh' => ['en' => 'Mymensingh', 'bn' => 'ময়মনসিংহ'],
                    'Jamalpur' => ['en' => 'Jamalpur', 'bn' => 'জামালপুর'],
                    'Netrokona' => ['en' => 'Netrokona', 'bn' => 'নেত্রকোণা'],
                    'Sherpur' => ['en' => 'Sherpur', 'bn' => 'শেরপুর'],
                ]
            ]
        ];

        $isMobileUa = preg_match('/(android|iphone|ipad|mobile)/i', $request->userAgent() ?? '');
        $defaultPerPage = $isMobileUa ? 12 : 18;
        $perPage = $request->filled('per_page') ? max(6, min(36, $request->integer('per_page'))) : $defaultPerPage;

        $selectedDivision = $request->division ?? 'all';
        $selectedDistrict = $request->district ?? 'all';
        $selectedSector = $request->sector ?? 'all';
        $searchQuery = trim((string) $request->search);
        $userLat = is_numeric($request->lat) ? (float) $request->lat : null;
        $userLng = is_numeric($request->lng) ? (float) $request->lng : null;
        if ($userLat !== null && $userLng !== null && ($userLat < -90 || $userLat > 90 || $userLng < -180 || $userLng > 180 || ($userLat == 0.0 && $userLng == 0.0))) {
            $userLat = null;
            $userLng = null;
        }

        if ($request->boolean('detect_location') && $userLat !== null && $userLng !== null) {
            $locCacheKey = 'service:detect_loc:v1:' . round($userLat, 3) . ':' . round($userLng, 3);
            $payload = \Illuminate\Support\Facades\Cache::remember($locCacheKey, now()->addMinutes(15), function () use ($userLat, $userLng) {
                $nearest = DB::table('emergency_services')
                    ->where('is_active', 1)
                    ->whereNotNull('lat')
                    ->whereNotNull('lng')
                    ->selectRaw(
                        'division, district, (6371 * acos(LEAST(1, GREATEST(-1, cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))))) as distance_km',
                        [$userLat, $userLng, $userLat]
                    )
                    ->orderBy('distance_km', 'asc')
                    ->first();

                return [
                    'division' => $nearest->division ?? 'all',
                    'district' => $nearest->district ?? 'all',
                    'distance_km' => $nearest ? round((float) $nearest->distance_km, 2) : null,
                ];
            });

            return response()->json($payload);
        }

        $govtSql = "(sector = 'govt' OR (sector IS NULL AND (type IN ('police', 'fire_service') OR LOWER(name_en) REGEXP 'govt|government|suhrawardy|kurmitola|bsmmu|dhaka medical|sir salimullah|mugda medical|nicvd|nitor|nins|nidch|nimh|tuberculosis hospital')))";
        $open247Sql = "(type IN ('police', 'fire_service', 'ambulance') OR LOWER(name_en) REGEXP 'emergency|hospital|icu|ambulance|24/7|central')";

        $baseQuery = DB::table('emergency_services')->where('is_active', 1);

        if ($type !== 'all') {
            $baseQuery->where('type', $type);
        }

        if ($searchQuery !== '') {
            $baseQuery->where(function ($sub) use ($searchQuery) {
                $sub->where('name_en', 'like', '%' . $searchQuery . '%')
                    ->orWhere('name_bn', 'like', '%' . $searchQuery . '%')
                    ->orWhere('address', 'like', '%' . $searchQuery . '%')
                    ->orWhere('district', 'like', '%' . $searchQuery . '%')
                    ->orWhere('phone', 'like', '%' . $searchQuery . '%');
            });
        }

        if ($selectedDivision !== 'all' && $selectedDivision !== '') {
            $baseQuery->where('division', $selectedDivision);
        }

        if ($selectedDistrict !== 'all' && $selectedDistrict !== '') {
            $baseQuery->where('district', $selectedDistrict);
        }

        $sectorCountsRow = (clone $baseQuery)
            ->selectRaw("COUNT(*) as total_all, SUM(CASE WHEN {$govtSql} THEN 1 ELSE 0 END) as total_govt, SUM(CASE WHEN NOT {$govtSql} THEN 1 ELSE 0 END) as total_private, SUM(CASE WHEN {$open247Sql} THEN 1 ELSE 0 END) as total_247")
            ->first();

        $sectorCounts = [
            'all' => (int) ($sectorCountsRow->total_all ?? 0),
            'govt' => (int) ($sectorCountsRow->total_govt ?? 0),
            'private' => (int) ($sectorCountsRow->total_private ?? 0),
            '247' => (int) ($sectorCountsRow->total_247 ?? 0),
        ];

        $query = clone $baseQuery;

        if ($selectedSector === 'govt') {
            $query->whereRaw($govtSql);
        } elseif ($selectedSector === 'private') {
            $query->whereRaw("NOT {$govtSql}");
        } elseif ($selectedSector === '247') {
            $query->whereRaw($open247Sql);
        }

        if ($userLat !== null && $userLng !== null) {
            $query->selectRaw(
                'emergency_services.*, (CASE WHEN lat IS NOT NULL AND lng IS NOT NULL THEN (6371 * acos(LEAST(1, GREATEST(-1, cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))))) ELSE 999999 END) as distance_km',
                [$userLat, $userLng, $userLat]
            )->orderBy('distance_km', 'asc');
        } else {
            $query->select('emergency_services.*')
                ->orderByRaw("FIELD(type, 'ambulance', 'fire_service', 'hospital', 'pharmacy', 'police')")
                ->orderBy('name_en', 'asc');
        }

        $services = $query->paginate($perPage)->withQueryString();

        $cacheVer = Cache::get('services_cache_version', 1);
        $canCacheCounts = ($searchQuery === '');
        $canCache = ($searchQuery === '' && $userLat === null && $userLng === null);
        $coordKey = ($userLat !== null && $userLng !== null) ? round($userLat, 3) . ':' . round($userLng, 3) : 'nocoord';
        $cacheTtl = now()->addMinutes(15);
        $gpsCacheTtl = now()->addMinutes(5);

        $catCountsKey = "svc:v{$cacheVer}:cat_counts:{$selectedDivision}:{$selectedDistrict}";
        $computeCatCounts = function () use ($selectedDivision, $selectedDistrict, $searchQuery) {
            $catCountsQuery = DB::table('emergency_services')->where('is_active', 1);
            if ($selectedDivision !== 'all' && $selectedDivision !== '') {
                $catCountsQuery->where('division', $selectedDivision);
            }
            if ($selectedDistrict !== 'all' && $selectedDistrict !== '') {
                $catCountsQuery->where('district', $selectedDistrict);
            }
            if ($searchQuery !== '') {
                $catCountsQuery->where(function ($sub) use ($searchQuery) {
                    $sub->where('name_en', 'like', '%' . $searchQuery . '%')
                        ->orWhere('name_bn', 'like', '%' . $searchQuery . '%')
                        ->orWhere('address', 'like', '%' . $searchQuery . '%')
                        ->orWhere('district', 'like', '%' . $searchQuery . '%')
                        ->orWhere('phone', 'like', '%' . $searchQuery . '%');
                });
            }
            return $catCountsQuery
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->pluck('total', 'type')
                ->toArray();
        };
        $categoryCounts = $canCacheCounts ? Cache::remember($catCountsKey, $cacheTtl, $computeCatCounts) : $computeCatCounts();
        $totalAllServices = array_sum($categoryCounts);

        if ($request->ajax() || $request->wantsJson()) {
            if ($request->boolean('for_map')) {
                $mapKey = "svc:v{$cacheVer}:map:{$type}:{$selectedDivision}:{$selectedDistrict}:{$selectedSector}";
                $computeMap = function () use ($query) {
                    return (clone $query)
                        ->whereNotNull('lat')
                        ->whereNotNull('lng')
                        ->limit(500)
                        ->get()
                        ->map(function ($s) {
                            return [
                                'id' => $s->id,
                                'type' => $s->type,
                                'sector' => $s->sector ?? 'private',
                                'name' => $s->name_bn ?: $s->name_en,
                                'name_en' => $s->name_en,
                                'address' => $s->address ?? '',
                                'phone' => $s->phone ?? '',
                                'lat' => (float) $s->lat,
                                'lng' => (float) $s->lng,
                            ];
                        })->values();
                };
                $mapMarkers = $canCache ? Cache::remember($mapKey, $cacheTtl, $computeMap) : $computeMap();

                return response()->json([
                    'markers' => $mapMarkers,
                    'total' => $mapMarkers->count(),
                ]);
            }

            $pageNum = max(1, $request->integer('page', 1));
            $ajaxKey = "svc:v{$cacheVer}:ajax:{$type}:{$selectedDivision}:{$selectedDistrict}:{$selectedSector}:{$coordKey}:p{$pageNum}:pp{$perPage}";
            $computeAjaxPayload = function () use ($services, $divisionsData, $type, $sectorCounts, $categoryCounts, $totalAllServices) {
                $html = view('frontend.partials.service_cards', compact('services', 'divisionsData', 'type'))->render();
                $markers = $services->getCollection()->filter(function ($s) {
                    return !empty($s->lat) && !empty($s->lng);
                })->map(function ($s) {
                    return [
                        'id' => $s->id,
                        'type' => $s->type,
                        'sector' => $s->sector ?? 'private',
                        'name' => $s->name_bn ?: $s->name_en,
                        'name_en' => $s->name_en,
                        'address' => $s->address ?? '',
                        'phone' => $s->phone ?? '',
                        'lat' => (float) $s->lat,
                        'lng' => (float) $s->lng,
                    ];
                })->values();

                return [
                    'html' => $html,
                    'markers' => $markers,
                    'total' => $services->total(),
                    'showing' => $services->lastItem() ?? 0,
                    'current_page' => $services->currentPage(),
                    'last_page' => $services->lastPage(),
                    'has_more' => $services->hasMorePages(),
                    'counts' => $sectorCounts,
                    'categoryCounts' => $categoryCounts,
                    'totalAllServices' => $totalAllServices,
                ];
            };

            $payload = $canCacheCounts
                ? Cache::remember($ajaxKey, $coordKey === 'nocoord' ? $cacheTtl : $gpsCacheTtl, $computeAjaxPayload)
                : $computeAjaxPayload();
            return response()->json($payload);
        }

        $divCountsKey = "svc:v{$cacheVer}:div_counts:{$type}";
        $divisionCounts = Cache::remember($divCountsKey, $cacheTtl, function () use ($type) {
            $divisionCountsQuery = DB::table('emergency_services')->where('is_active', 1);
            if ($type !== 'all') {
                $divisionCountsQuery->where('type', $type);
            }
            return $divisionCountsQuery
                ->select('division', DB::raw('count(*) as total'))
                ->groupBy('division')
                ->pluck('total', 'division')
                ->toArray();
        });

        return view('frontend.services', compact(
            'services',
            'type',
            'titleEn',
            'titleBn',
            'divisionsData',
            'divisionCounts',
            'categoryCounts',
            'sectorCounts',
            'totalAllServices',
            'selectedDivision',
            'selectedDistrict',
            'selectedSector',
            'searchQuery',
            'perPage'
        ));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'নতুন সেবা যোগ করতে অনুগ্রহ করে আগে লগইন করুন।',
                'login_url' => route('login'),
            ], 401);
        }

        $validated = $request->validate([
            'type' => 'required|in:ambulance,fire_service,hospital,pharmacy,police',
            'name_bn' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'phone' => 'required|string|min:5|max:30',
            'division' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);

        $cleanPhone = preg_replace('/\D+/', '', $validated['phone']);
        $nameBn = trim($validated['name_bn']);
        $nameEn = trim($validated['name_en'] ?? '') ?: $nameBn;

        $duplicate = DB::table('emergency_services')
            ->where('type', $validated['type'])
            ->where(function ($q) use ($cleanPhone, $validated, $nameBn, $nameEn) {
                if (strlen($cleanPhone) >= 6) {
                    $q->whereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . substr($cleanPhone, -10)]);
                }
                $q->orWhere(function ($sub) use ($validated, $nameBn, $nameEn) {
                    $sub->where('district', $validated['district'])
                        ->where(function ($nameQ) use ($nameBn, $nameEn) {
                            $nameQ->where('name_bn', $nameBn)
                                  ->orWhere('name_en', $nameEn);
                        });
                });
            })
            ->first();

        if ($duplicate) {
            $msg = $duplicate->is_active
                ? 'এই সেবাটি ইতোমধ্যেই ডিরেক্টরিতে তালিকাভুক্ত আছে।'
                : 'এই সেবাটি ইতোমধ্যেই জমা দেওয়া হয়েছে এবং অ্যাডমিন যাচাইয়ের অপেক্ষায় আছে।';
            return response()->json([
                'status' => 'duplicate',
                'message' => $msg,
            ], 422);
        }

        DB::table('emergency_services')->insert([
            'type' => $validated['type'],
            'name_bn' => $nameBn,
            'name_en' => $nameEn,
            'phone' => trim($validated['phone']),
            'division' => $validated['division'],
            'district' => $validated['district'],
            'address' => trim($validated['address']),
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'is_active' => 0,
            'submitted_by' => Auth::id(),
            'verification_status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'ধন্যবাদ! আপনার তথ্যটি সফলভাবে জমা হয়েছে। অ্যাডমিন যাচাই করার পর এটি ডিরেক্টরিতে প্রকাশিত হবে।',
        ]);
    }
}
