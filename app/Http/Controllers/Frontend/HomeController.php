<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\EmergencyService;
use App\Models\TrafficAlert;
use App\Models\MissingAlert;
use App\Models\BloodRequest;
use App\Models\BloodDonor;
use App\Models\ServiceCategory;
use App\Models\Hotline;

class HomeController extends Controller
{
    private $popularDistricts = [
        'Dhaka', 'Chattogram', 'Rajshahi', 'Khulna', 'Barishal', 'Sylhet', 'Rangpur', 'Mymensingh',
        'Gazipur', 'Narayanganj', 'Cumilla', 'Bogura', 'Cox\'s Bazar', 'Kushtia', 'Dinajpur', 'Feni'
    ];

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        if (empty($lat1) || empty($lon1) || empty($lat2) || empty($lon2)) return 9999;
        $lat1 = (float) $lat1;
        $lon1 = (float) $lon1;
        $lat2 = (float) $lat2;
        $lon2 = (float) $lon2;
        
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return round($earthRadius * $c, 1);
    }

    public function index(Request $request)
    {
        // 1. Retrieve user coordinates from request query / session, fallback to Dhaka Center (23.8103, 90.4125)
        $userLat = $request->query('lat', session('user_lat', 23.8103));
        $userLng = $request->query('lng', session('user_lng', 90.4125));
        $defaultLocationName = $request->query('loc', session('user_loc_name', 'Mirpur, Dhaka'));

        // Store in session if passed
        if ($request->has('lat') && $request->has('lng')) {
            session([
                'user_lat' => (float)$userLat,
                'user_lng' => (float)$userLng,
                'user_loc_name' => $defaultLocationName,
            ]);
        }

        // 2. Query Dynamic Service Categories & Hotlines from Database
        $serviceCategories = ServiceCategory::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $hotlines = Hotline::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        // Build dynamic serviceIconMap from service_categories table
        $serviceIconMap = [];
        foreach ($serviceCategories as $cat) {
            $serviceIconMap[$cat->slug] = [
                'name' => $cat->name_bn,
                'en' => $cat->name_en,
                'subtitle_bn' => $cat->subtitle_bn,
                'subtitle_en' => $cat->subtitle_en,
                'icon' => $cat->icon,
                'color' => $cat->color,
                'bg_color' => $cat->bg_color ?? 'bg-blue-soft',
                'url' => $cat->link_url ?: url('/services/' . $cat->slug),
                'show_in_nearby' => (bool)$cat->show_in_nearby,
            ];
        }

        // 3. Query Emergency Services using MySQL Haversine Calculation
        $haversine = "(6371 * acos(least(greatest(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)), -1), 1)))";

        $nearbyTypes = $serviceCategories->where('show_in_nearby', true)->pluck('slug')->toArray();
        if (empty($nearbyTypes)) {
            $nearbyTypes = ['ambulance', 'fire_service', 'hospital', 'pharmacy', 'police'];
        }

        $emergencyServices = EmergencyService::selectRaw("*, {$haversine} AS distance", [(float)$userLat, (float)$userLng, (float)$userLat])
            ->where('is_active', 1)
            ->whereIn('type', $nearbyTypes)
            ->orderBy('distance', 'asc')
            ->limit(10)
            ->get();

        // 4. Compute nearest item for each specific active type for Proximity display
        $defaultNearest = [];

        foreach ($nearbyTypes as $type) {
            $nearest = EmergencyService::selectRaw("*, {$haversine} AS distance", [(float)$userLat, (float)$userLng, (float)$userLat])
                ->where('is_active', 1)
                ->where('type', $type)
                ->orderBy('distance', 'asc')
                ->first();

            if ($nearest) {
                $nearest->distance_km = round($nearest->distance, 1);
                $defaultNearest[$type] = $nearest;
            } else {
                $defaultNearest[$type] = null;
            }
        }

        // 5. Live Community Feeds: Traffic Alerts & Missing Alerts
        $trafficAlerts = TrafficAlert::active()->with('user')->orderBy('upvotes', 'desc')->orderBy('created_at', 'desc')->take(6)->get();
        $missingAlerts = MissingAlert::active()->with(['user', 'sightings'])->orderBy('created_at', 'desc')->take(6)->get();

        // 6. Blood Network: Urgent Blood Requests & Recent Donors
        $bloodRequests = BloodRequest::active()->orderBy('id', 'desc')->take(6)->get();
        $recentDonors = BloodDonor::active()->orderBy('id', 'desc')->take(6)->get();

        // 7. Platform Overview Counts
        $counts = [
            'police' => EmergencyService::active()->where('type', 'police')->count(),
            'ambulance' => EmergencyService::active()->where('type', 'ambulance')->count(),
            'fire_service' => EmergencyService::active()->where('type', 'fire_service')->count(),
            'hospital' => EmergencyService::active()->where('type', 'hospital')->count(),
            'pharmacy' => EmergencyService::active()->where('type', 'pharmacy')->count(),
            'donors' => BloodDonor::active()->count(),
            'requests' => BloodRequest::active()->count(),
            'traffic' => TrafficAlert::active()->count(),
            'missing' => MissingAlert::active()->count(),
            'total_services' => EmergencyService::active()->count(),
        ];

        $popularDistricts = $this->popularDistricts;

        return view('frontend.home', compact(
            'serviceCategories',
            'hotlines',
            'serviceIconMap',
            'nearbyTypes',
            'bloodRequests',
            'recentDonors',
            'trafficAlerts',
            'missingAlerts',
            'counts',
            'popularDistricts',
            'emergencyServices',
            'defaultNearest',
            'defaultLocationName',
            'userLat',
            'userLng'
        ));
    }

    public function nearbyServices(Request $request)
    {
        $userLat = (float) $request->query('lat', 23.8103);
        $userLng = (float) $request->query('lng', 90.4125);
        if ($userLat < -90 || $userLat > 90 || $userLng < -180 || $userLng > 180 || ($userLat == 0.0 && $userLng == 0.0)) {
            $userLat = 23.8103;
            $userLng = 90.4125;
        }
        $cacheKey = 'home:nearby:v1:' . round($userLat, 3) . ':' . round($userLng, 3);

        $nearestByType = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($userLat, $userLng) {
            $haversine = "(6371 * acos(least(greatest(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)), -1), 1)))";
            $types = ['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'];
            $result = [];

            foreach ($types as $type) {
                $item = EmergencyService::selectRaw("id, type, name_bn, name_en, address, phone, lat, lng, {$haversine} AS distance", [$userLat, $userLng, $userLat])
                    ->where('is_active', 1)
                    ->where('type', $type)
                    ->whereNotNull('lat')
                    ->whereNotNull('lng')
                    ->orderBy('distance', 'asc')
                    ->first();

                if ($item) {
                    $result[$type] = [
                        'id' => $item->id,
                        'type' => $item->type,
                        'name_bn' => $item->name_bn,
                        'name_en' => $item->name_en,
                        'address' => $item->address,
                        'phone' => $item->phone,
                        'lat' => (float) $item->lat,
                        'lng' => (float) $item->lng,
                        'distance_calc' => round((float) $item->distance, 1),
                    ];
                }
            }

            return $result;
        });

        return response()->json([
            'status' => 'success',
            'nearest' => $nearestByType,
        ]);
    }

    public function map()
    {
        $cached = Cache::remember('live_map:v1:markers', now()->addMinutes(10), function() {
            $markers = [];
            $counts = [
                'all' => 0,
                'hospital' => 0,
                'police' => 0,
                'fire_service' => 0,
                'ambulance' => 0,
                'pharmacy' => 0,
                'traffic' => 0,
                'missing' => 0,
            ];

            $services = EmergencyService::active()
                ->whereNotNull('lat')
                ->whereNotNull('lng')
                ->get(['type', 'name_bn', 'name_en', 'address', 'phone', 'lat', 'lng']);

            foreach ($services as $s) {
                $markers[] = [
                    'type' => $s->type,
                    'title' => $s->name_bn ?: $s->name_en,
                    'subtitle' => $s->address,
                    'phone' => $s->phone,
                    'lat' => (float) $s->lat,
                    'lng' => (float) $s->lng,
                ];
                if (isset($counts[$s->type])) {
                    $counts[$s->type]++;
                }
            }

            $traffics = TrafficAlert::active()
                ->whereNotNull('lat')
                ->whereNotNull('lng')
                ->get(['road_name', 'city', 'lat', 'lng']);

            foreach ($traffics as $t) {
                $markers[] = [
                    'type' => 'traffic',
                    'title' => $t->road_name,
                    'subtitle' => $t->city,
                    'phone' => null,
                    'lat' => (float) $t->lat,
                    'lng' => (float) $t->lng,
                ];
                $counts['traffic']++;
            }

            $missings = MissingAlert::active()
                ->whereNotNull('lat')
                ->whereNotNull('lng')
                ->get(['title', 'last_seen_location', 'contact_phone', 'lat', 'lng']);

            foreach ($missings as $m) {
                $markers[] = [
                    'type' => 'missing',
                    'title' => $m->title,
                    'subtitle' => $m->last_seen_location,
                    'phone' => $m->contact_phone,
                    'lat' => (float) $m->lat,
                    'lng' => (float) $m->lng,
                ];
                $counts['missing']++;
            }

            $counts['all'] = count($markers);

            return [
                'mapMarkers' => $markers,
                'counts' => $counts,
            ];
        });

        return view('frontend.map', $cached);
    }
}