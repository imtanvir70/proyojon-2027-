<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

class BloodController extends Controller
{
    private $districts = [
        'Bagerhat', 'Bandarban', 'Barguna', 'Barishal', 'Bhola', 'Bogura', 'Brahmanbaria', 'Chandpur', 'Chattogram', 'Chuadanga', 'Cox\'s Bazar', 'Cumilla', 'Dhaka', 'Dinajpur', 'Faridpur', 'Feni', 'Gaibandha', 'Gazipur', 'Gopalganj', 'Habiganj', 'Jamalpur', 'Jashore', 'Jhalokati', 'Jhenaidah', 'Joypurhat', 'Khagrachhari', 'Khulna', 'Kishoreganj', 'Kurigram', 'Kushtia', 'Lakshmipur', 'Lalmonirhat', 'Madaripur', 'Magura', 'Manikganj', 'Meherpur', 'Moulvibazar', 'Munshiganj', 'Mymensingh', 'Naogaon', 'Narail', 'Narayanganj', 'Narsingdi', 'Natore', 'Netrokona', 'Nilphamari', 'Noakhali', 'Pabna', 'Panchagarh', 'Patuakhali', 'Pirojpur', 'Rajbari', 'Rajshahi', 'Rangamati', 'Rangpur', 'Satkhira', 'Shariatpur', 'Sherpur', 'Sirajganj', 'Sunamganj', 'Sylhet', 'Tangail', 'Thakurgaon'
    ];

    public function index()
    {
        Carbon::setLocale('bn');
        $titleEn = 'Blood Bank';
        $titleBn = 'ব্লাড ব্যাংক';

        $cachedData = Cache::remember('blood:v1:index_data', now()->addMinutes(10), function() {
            $donors = DB::table('blood_donors')->where('is_active', 1)->get()->map(function($r) {
                return (array) $r;
            })->all();
            $requests = DB::table('blood_requests')
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get()->map(function($r) {
                    return (array) $r;
                })->all();
            return [
                'allDonors' => $donors,
                'recentRequests' => $requests,
            ];
        });

        $allDonors = collect($cachedData['allDonors'])->map(function($r) {
            return (object) $r;
        });
        
        $groupCounts = [
            'A+'  => $allDonors->where('blood_group', 'A+')->count(),
            'A-'  => $allDonors->where('blood_group', 'A-')->count(),
            'B+'  => $allDonors->where('blood_group', 'B+')->count(),
            'B-'  => $allDonors->where('blood_group', 'B-')->count(),
            'O+'  => $allDonors->where('blood_group', 'O+')->count(),
            'O-'  => $allDonors->where('blood_group', 'O-')->count(),
            'AB+' => $allDonors->where('blood_group', 'AB+')->count(),
            'AB-' => $allDonors->where('blood_group', 'AB-')->count(),
        ];

        $eligibleDonors = $allDonors->filter(function($donor) {
            if (empty($donor->last_donation_date)) return true;
            return Carbon::parse($donor->last_donation_date)->diffInDays(now()) >= 90;
        });

        $recentRequests = collect($cachedData['recentRequests'])->map(function($r) {
            return (object) $r;
        });

        $totalDonorsCount = $allDonors->count();
        $readyDonorsCount = $eligibleDonors->count();
        $totalRequestsCount = $recentRequests->count();
        $totalBagsNeeded = $recentRequests->sum('bags_needed');

        $districts = $this->districts;

        $userId = auth()->id() ?? session('user_id');
        $currentUser = null;
        $isUserDonor = false;
        if ($userId) {
            $currentUser = DB::table('users')->where('id', $userId)->first();
            if ($currentUser && !empty($currentUser->phone)) {
                $isUserDonor = DB::table('blood_donors')->where('phone', $currentUser->phone)->exists();
            }
        }

        return view('frontend.blood.index', compact('groupCounts', 'eligibleDonors', 'recentRequests', 'districts', 'titleEn', 'titleBn', 'totalDonorsCount', 'readyDonorsCount', 'totalRequestsCount', 'totalBagsNeeded', 'currentUser', 'isUserDonor'));
    }

    public function donors(Request $request)
    {
        Carbon::setLocale('bn');
        $titleEn = 'All Donors';
        $titleBn = 'সকল রক্তদাতা';
        $districts = $this->districts;

        $query = DB::table('blood_donors')->where('is_active', 1);

        if ($request->group) {
            $query->where('blood_group', $request->group);
        }
        if ($request->district) {
            $query->where('address', $request->district);
        }

        $donors = $query->orderBy('id', 'desc')->get()->map(function($donor) {
            $donor->eligible = true;
            $donor->last_donated_text = 'নতুন ডোনার';
            if (!empty($donor->last_donation_date)) {
                $lastDate = Carbon::parse($donor->last_donation_date);
                $donor->last_donated_text = $lastDate->diffForHumans();
                if ($lastDate->diffInDays(now()) < 90) {
                    $donor->eligible = false;
                }
            }
            return $donor;
        });

        return view('frontend.blood.donors', compact('donors', 'districts', 'titleEn', 'titleBn'));
    }

    public function storeDonor(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json([
                'status' => 'auth_required',
                'message' => 'রক্তদাতা হিসেবে নিবন্ধন করতে অ্যাকাউন্টে লগইন থাকা বাধ্যতামূলক।',
                'redirect' => route('login')
            ], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'ইউজার অ্যাকাউন্ট পাওয়া যায়নি!'], 404);
        }

        $donorPhone = !empty($user->phone) ? $user->phone : $request->phone;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'blood_group' => 'required|string',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'সকল তথ্য সঠিকভাবে পূরণ করুন!']);
        }

        $existing = DB::table('blood_donors')->where('phone', $donorPhone)->first();
        if ($existing) {
            return response()->json(['status' => 'error', 'message' => 'আপনি ইতিমধ্যে রক্তদাতা হিসেবে নিবন্ধিত আছেন!']);
        }

        DB::table('blood_donors')->insert([
            'name' => $request->name ?: $user->name,
            'blood_group' => $request->blood_group,
            'phone' => $donorPhone,
            'address' => $request->address,
            'last_donation_date' => $request->last_donation_date,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (empty($user->phone) && !empty($request->phone)) {
            DB::table('users')->where('id', $userId)->update(['phone' => $request->phone]);
        }
        if (empty($user->blood_group) && !empty($request->blood_group)) {
            DB::table('users')->where('id', $userId)->update(['blood_group' => $request->blood_group]);
        }

        Cache::forget('blood:v1:index_data');

        return response()->json(['status' => 'success', 'message' => 'রক্তদাতা হিসেবে আপনি সফলভাবে নিবন্ধিত হয়েছেন!']);
    }

    public function requests()
    {
        Carbon::setLocale('bn');
        $titleEn = 'Blood Requests';
        $titleBn = 'রক্তের রিকোয়েস্ট';
        $requests = DB::table('blood_requests')->where('is_active', 1)->orderBy('id', 'desc')->get();
        return view('frontend.blood.requests', compact('requests', 'titleEn', 'titleBn'));
    }

    public function createRequest()
    {
        $titleEn = 'Post Blood Request';
        $titleBn = 'রক্তের রিকোয়েস্ট দিন';
        return view('frontend.blood.create_request', compact('titleEn', 'titleBn'));
    }

    public function storeRequest(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'blood_group' => 'required|string|max:10',
            'bags_needed' => 'required|integer|min:1',
            'hospital_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
        ]);

        $bloodGroup = trim((string) $request->blood_group);
        $bagsNeeded = (int) ($request->bags_needed ?: 1);
        $urgency = $request->urgency ?: 'জরুরি প্রয়োজন';
        $hospitalName = $request->hospital_name;
        $requesterId = auth()->id() ?? session('user_id');

        $requestId = DB::table('blood_requests')->insertGetId([
            'patient_name' => $request->patient_name,
            'blood_group' => $bloodGroup,
            'bags_needed' => $bagsNeeded,
            'urgency' => $urgency,
            'hospital_name' => $hospitalName,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'phone' => $request->phone,
            'note' => $request->note,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Cache::forget('blood:v1:index_data');

        $targetUrl = url('/blood/requests?highlight=' . $requestId);
        $title = "🩸 জরুরি {$bloodGroup} রক্তের প্রয়োজন!";
        $body = "{$hospitalName} — {$bagsNeeded} ব্যাগ {$bloodGroup} রক্ত প্রয়োজন ({$urgency})।";

        dispatch(function () use ($bloodGroup, $requesterId, $requestId, $targetUrl, $title, $body) {
            try {
                $userTokens = DB::table('users')
                    ->where('blood_group', $bloodGroup)
                    ->whereNotNull('fcm_token')
                    ->where('fcm_token', '!=', '')
                    ->when($requesterId, fn($q) => $q->where('id', '!=', $requesterId))
                    ->pluck('fcm_token')
                    ->toArray();

                $donorTokens = DB::table('blood_donors')
                    ->join('users', 'blood_donors.phone', '=', 'users.phone')
                    ->where('blood_donors.blood_group', $bloodGroup)
                    ->where('blood_donors.is_active', 1)
                    ->whereNotNull('users.fcm_token')
                    ->where('users.fcm_token', '!=', '')
                    ->when($requesterId, fn($q) => $q->where('users.id', '!=', $requesterId))
                    ->pluck('users.fcm_token')
                    ->toArray();

                $tokens = array_values(array_unique(array_merge($userTokens, $donorTokens)));
                if (empty($tokens)) {
                    return;
                }

                $message = CloudMessage::new()
                    ->withNotification(Notification::create($title, $body))
                    ->withData([
                        'type' => 'URGENT_BLOOD_REQUEST',
                        'request_id' => (string) $requestId,
                        'blood_group' => $bloodGroup,
                        'title' => $title,
                        'message' => $body,
                        'url' => $targetUrl,
                    ])
                    ->withAndroidConfig(AndroidConfig::fromArray([
                        'priority' => 'high',
                    ]));

                $messaging = Firebase::messaging();
                foreach (array_chunk($tokens, 500) as $chunk) {
                    $messaging->sendMulticast($message, $chunk);
                }
            } catch (\Throwable $e) {
                Log::warning('Blood request FCM dispatch failed: ' . $e->getMessage());
            }
        })->afterResponse();

        return response()->json(['status' => 'success', 'message' => 'রক্তের রিকোয়েস্ট সফলভাবে পোস্ট করা হয়েছে!']);
    }

    public function contactDonor(Request $request, $id)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json([
                'status' => 'auth_required',
                'message' => 'রক্তদাতার সাথে যোগাযোগ করতে লগইন করা আবশ্যক।',
                'redirect' => route('login')
            ], 401);
        }

        $donor = DB::table('blood_donors')->where('id', $id)->first();
        if (!$donor) {
            return response()->json([
                'status' => 'error',
                'message' => 'রক্তদাতার তথ্য পাওয়া যায়নি।'
            ], 404);
        }

        $actionType = in_array($request->action_type, ['call', 'whatsapp']) ? $request->action_type : 'call';
        $donorUserId = DB::table('users')->where('phone', $donor->phone)->value('id');

        DB::table('donor_contact_logs')->insert([
            'donor_id' => $donor->id,
            'donor_user_id' => $donorUserId,
            'viewer_user_id' => $userId,
            'action_type' => $actionType,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cleanPhone = preg_replace('/[^0-9+]/', '', $donor->phone);
        $whatsappDigits = ltrim(preg_replace('/[^0-9]/', '', $donor->phone), '0');
        if (substr($whatsappDigits, 0, 2) !== '88') {
            $whatsappDigits = '880' . ltrim($whatsappDigits, '88');
        }

        return response()->json([
            'status' => 'success',
            'phone' => $cleanPhone,
            'whatsapp_url' => 'https://wa.me/' . $whatsappDigits,
            'action_type' => $actionType,
            'message' => 'যোগাযোগের তথ্য প্রস্তুত।'
        ]);
    }

    public function donorProfile()
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            session(['url.intended' => url()->current()]);
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            session()->forget('user_id');
            return redirect()->route('login');
        }

        $donor = !empty($user->phone)
            ? DB::table('blood_donors')->where('phone', $user->phone)->first()
            : null;

        $daysSinceLastDonation = null;
        $isEligible = true;
        if ($donor && !empty($donor->last_donation_date)) {
            $daysSinceLastDonation = Carbon::parse($donor->last_donation_date)->diffInDays(Carbon::now());
            $isEligible = $daysSinceLastDonation >= 90;
        }

        $districts = $this->districts;
        $titleEn = 'Donor Profile';
        $titleBn = 'আমার ডোনার প্রোফাইল';

        return view('frontend.blood.donor_profile', compact(
            'user',
            'donor',
            'districts',
            'daysSinceLastDonation',
            'isEligible',
            'titleEn',
            'titleBn'
        ));
    }

    public function saveDonorProfile(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json([
                'status' => 'auth_required',
                'message' => 'ডোনার প্রোফাইল সেভ করতে লগইন করুন।',
                'redirect' => route('login')
            ], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'ইউজার অ্যাকাউন্ট পাওয়া যায়নি!'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'last_donation_date' => 'nullable|date|before_or_equal:today',
            'diseases' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first() ?: 'সকল তথ্য সঠিকভাবে পূরণ করুন!'
            ], 422);
        }

        $phone = trim($request->phone);
        $existingByUserPhone = !empty($user->phone)
            ? DB::table('blood_donors')->where('phone', $user->phone)->first()
            : null;
        $existingByNewPhone = DB::table('blood_donors')->where('phone', $phone)->first();

        if ($existingByNewPhone && (!$existingByUserPhone || $existingByNewPhone->id !== $existingByUserPhone->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'এই মোবাইল নম্বরটি ইতিমধ্যে অন্য একটি ডোনার প্রোফাইলে ব্যবহৃত হয়েছে!'
            ], 422);
        }

        $payload = [
            'name' => trim($request->name),
            'blood_group' => $request->blood_group,
            'phone' => $phone,
            'address' => trim($request->address),
            'last_donation_date' => $request->filled('last_donation_date') ? $request->last_donation_date : null,
            'diseases' => $request->filled('diseases') ? trim($request->diseases) : null,
            'is_active' => $request->boolean('is_active', true) ? 1 : 0,
            'updated_at' => now(),
        ];

        if ($existingByUserPhone) {
            DB::table('blood_donors')->where('id', $existingByUserPhone->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('blood_donors')->insert($payload);
        }

        $userUpdate = [
            'blood_group' => $request->blood_group,
            'updated_at' => now(),
        ];
        if (empty($user->phone)) {
            $userUpdate['phone'] = $phone;
        }
        DB::table('users')->where('id', $userId)->update($userUpdate);

        Cache::forget('blood:v1:index_data');

        return response()->json([
            'status' => 'success',
            'message' => $existingByUserPhone
                ? 'আপনার ডোনার প্রোফাইল সফলভাবে আপডেট হয়েছে!'
                : 'রক্তদাতা হিসেবে আপনার প্রোফাইল সফলভাবে যুক্ত হয়েছে!'
        ]);
    }

    public function deleteDonorProfile()
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!'], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if ($user && !empty($user->phone)) {
            DB::table('blood_donors')->where('phone', $user->phone)->delete();
            Cache::forget('blood:v1:index_data');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'আপনার ডোনার তালিকাভুক্তি মুছে ফেলা হয়েছে।'
        ]);
    }
}