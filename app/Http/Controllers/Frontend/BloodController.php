<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BloodController extends Controller
{
    private $districts = [
        'Bagerhat', 'Bandarban', 'Barguna', 'Barishal', 'Bhola', 'Bogura', 'Brahmanbaria', 'Chandpur', 'Chattogram', 'Chuadanga', 'Cox\'s Bazar', 'Cumilla', 'Dhaka', 'Dinajpur', 'Faridpur', 'Feni', 'Gaibandha', 'Gazipur', 'Gopalganj', 'Habiganj', 'Jamalpur', 'Jashore', 'Jhalokati', 'Jhenaidah', 'Joypurhat', 'Khagrachhari', 'Khulna', 'Kishoreganj', 'Kurigram', 'Kushtia', 'Lakshmipur', 'Lalmonirhat', 'Madaripur', 'Magura', 'Manikganj', 'Meherpur', 'Moulvibazar', 'Munshiganj', 'Mymensingh', 'Naogaon', 'Narail', 'Narayanganj', 'Narsingdi', 'Natore', 'Netrokona', 'Nilphamari', 'Noakhali', 'Pabna', 'Panchagarh', 'Patuakhali', 'Pirojpur', 'Rajbari', 'Rajshahi', 'Rangamati', 'Rangpur', 'Satkhira', 'Shariatpur', 'Sherpur', 'Sirajganj', 'Sunamganj', 'Sylhet', 'Tangail', 'Thakurgaon'
    ];

    public function index()
    {
        $titleEn = 'Blood Bank';
        $titleBn = 'ব্লাড ব্যাংক';

        $allDonors = DB::table('blood_donors')->where('is_active', 1)->get();
        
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
        })->take(10);

        $recentRequests = DB::table('blood_requests')
            ->where('is_active', 1)
            ->where('created_at', '>=', now()->subHours(24))
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        $districts = $this->districts;

        return view('frontend.blood.index', compact('groupCounts', 'eligibleDonors', 'recentRequests', 'districts', 'titleEn', 'titleBn'));
    }

    public function donors(Request $request)
    {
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
            $donor->last_donated_text = 'Never Donated';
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
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'blood_group' => 'required|string',
            'phone' => 'required|string|unique:blood_donors,phone',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'এই নাম্বার দিয়ে ইতিমধ্যে একজন ডোনার আছেন!']);
        }

        DB::table('blood_donors')->insert([
            'name' => $request->name,
            'blood_group' => $request->blood_group,
            'phone' => $request->phone,
            'address' => $request->address,
            'last_donation_date' => $request->last_donation_date,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'রক্তদাতা হিসেবে সফলভাবে যুক্ত হয়েছেন!']);
    }

    public function requests()
    {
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
        DB::table('blood_requests')->insert([
            'patient_name' => $request->patient_name,
            'blood_group' => $request->blood_group,
            'bags_needed' => $request->bags_needed,
            'hospital_name' => $request->hospital_name,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'phone' => $request->phone,
            'note' => $request->note,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'রক্তের রিকোয়েস্ট সফলভাবে পোস্ট করা হয়েছে!']);
    }
}