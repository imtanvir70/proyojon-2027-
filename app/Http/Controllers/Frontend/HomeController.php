<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmergencyService;
use App\Models\TrafficAlert;
use App\Models\MissingAlert;
use App\Models\BloodRequest;
use App\Models\BloodDonor;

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

        // 2. Query Emergency Services using MySQL Haversine Calculation
        $haversine = "(6371 * acos(least(greatest(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)), -1), 1)))";

        $emergencyServices = EmergencyService::selectRaw("*, {$haversine} AS distance", [(float)$userLat, (float)$userLng, (float)$userLat])
            ->where('is_active', 1)
            ->whereIn('type', ['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'])
            ->orderBy('distance', 'asc')
            ->limit(10)
            ->get();

        // 3. Compute nearest item for each specific type for the 5-card Proximity row
        $types = ['police', 'ambulance', 'fire_service', 'hospital', 'pharmacy'];
        $defaultNearest = [];

        foreach ($types as $type) {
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

        // 4. Live Community Feeds: Traffic Alerts & Missing Alerts
        $trafficAlerts = TrafficAlert::active()->with('user')->orderBy('upvotes', 'desc')->orderBy('created_at', 'desc')->take(6)->get();
        $missingAlerts = MissingAlert::active()->with(['user', 'sightings'])->orderBy('created_at', 'desc')->take(6)->get();

        // 5. Blood Network: Urgent Blood Requests & Recent Donors
        $bloodRequests = BloodRequest::active()->orderBy('id', 'desc')->take(6)->get();
        $recentDonors = BloodDonor::active()->orderBy('id', 'desc')->take(6)->get();

        // 6. Platform Overview Counts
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
        $allEmergencyServices = EmergencyService::active()->whereIn('type', $types)->get();

        return view('frontend.home', compact(
            'bloodRequests',
            'recentDonors',
            'trafficAlerts',
            'missingAlerts',
            'counts',
            'popularDistricts',
            'allEmergencyServices',
            'emergencyServices',
            'defaultNearest',
            'defaultLocationName',
            'userLat',
            'userLng'
        ));
    }
}