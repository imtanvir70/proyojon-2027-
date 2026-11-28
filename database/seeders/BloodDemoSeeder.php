<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BloodDemoSeeder extends Seeder
{
    public function run()
    {
        $donors = [
            ['name' => 'ডা. আসিফুর রহমান', 'blood_group' => 'A+', 'phone' => '01711002233', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
            ['name' => 'মো. তৌহিদুল ইসলাম', 'blood_group' => 'A+', 'phone' => '01812345678', 'address' => 'Chattogram', 'last_donation_date' => Carbon::now()->subMonths(5)->toDateString()],
            ['name' => 'তাসনিম হক', 'blood_group' => 'A-', 'phone' => '01911223344', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(6)->toDateString()],
            ['name' => 'নাজমুল হাসান', 'blood_group' => 'B+', 'phone' => '01712334455', 'address' => 'Sylhet', 'last_donation_date' => Carbon::now()->subMonths(3)->toDateString()],
            ['name' => 'ফারহানা আকতার', 'blood_group' => 'B+', 'phone' => '01611224466', 'address' => 'Rajshahi', 'last_donation_date' => Carbon::now()->subMonths(7)->toDateString()],
            ['name' => 'সাদমান সাকিব', 'blood_group' => 'B-', 'phone' => '01799887766', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
            ['name' => 'আরিফুল হক', 'blood_group' => 'O+', 'phone' => '01511223344', 'address' => 'Khulna', 'last_donation_date' => Carbon::now()->subMonths(5)->toDateString()],
            ['name' => 'তাহমিনা সুলতানা', 'blood_group' => 'O+', 'phone' => '01822334455', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
            ['name' => 'মেহেদী হাসান', 'blood_group' => 'O-', 'phone' => '01733445566', 'address' => 'Mymensingh', 'last_donation_date' => Carbon::now()->subMonths(6)->toDateString()],
            ['name' => 'নুসরাত জাহান', 'blood_group' => 'O-', 'phone' => '01933445566', 'address' => 'Cumilla', 'last_donation_date' => Carbon::now()->subMonths(8)->toDateString()],
            ['name' => 'শাকিল আহমেদ', 'blood_group' => 'AB+', 'phone' => '01644556677', 'address' => 'Bogura', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
            ['name' => 'শাহরিয়ার কবির', 'blood_group' => 'AB+', 'phone' => '01755667788', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(5)->toDateString()],
            ['name' => 'ইমরান খান', 'blood_group' => 'AB-', 'phone' => '01866778899', 'address' => 'Barishal', 'last_donation_date' => Carbon::now()->subMonths(6)->toDateString()],
            ['name' => 'সায়মা করিম', 'blood_group' => 'AB-', 'phone' => '01977889900', 'address' => 'Dhaka', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
            ['name' => 'তানভীর হোসেন', 'blood_group' => 'O+', 'phone' => '01311223344', 'address' => 'Rangpur', 'last_donation_date' => Carbon::now()->subMonths(5)->toDateString()],
            ['name' => 'রুমানা আফরোজ', 'blood_group' => 'A+', 'phone' => '01788990011', 'address' => 'Gazipur', 'last_donation_date' => Carbon::now()->subMonths(4)->toDateString()],
        ];

        foreach ($donors as $d) {
            DB::table('blood_donors')->updateOrInsert(
                ['phone' => $d['phone']],
                array_merge($d, ['is_active' => 1, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        $requests = [
            [
                'patient_name' => 'সালমা বেগম (৬২)',
                'blood_group' => 'O+',
                'bags_needed' => 2,
                'urgency' => 'জরুরি',
                'hospital_name' => 'ঢাকা মেডিকেল কলেজ হাসপাতাল (DMCH), জরুরি আইসিইউ',
                'lat' => 23.7258,
                'lng' => 90.3976,
                'phone' => '01712345678',
                'note' => 'ওপেন হার্ট সার্জারির জন্য জরুরি রক্ত প্রয়োজন। ব্লাড ব্যাংক রিলিজ স্লিপ রেডি।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(1),
                'updated_at' => Carbon::now()->subHours(1),
            ],
            [
                'patient_name' => 'শিশু আরিয়ান (৫)',
                'blood_group' => 'B+',
                'bags_needed' => 1,
                'urgency' => 'জরুরি',
                'hospital_name' => 'বঙ্গবন্ধু শেখ মুজিব মেডিকেল বিশ্ববিদ্যালয় (BSMMU), কেবিন-৪০৪',
                'lat' => 23.7388,
                'lng' => 90.3956,
                'phone' => '01823456789',
                'note' => 'থ্যালাসেমিয়া নিয়মিত রক্ত গ্রহণ। রক্তদাতার যাতায়াত খরচ প্রদান করা হবে।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(3),
            ],
            [
                'patient_name' => 'রফিকুল ইসলাম (৪৫)',
                'blood_group' => 'A+',
                'bags_needed' => 3,
                'urgency' => 'জরুরি',
                'hospital_name' => 'জাতীয় হৃদরোগ ইনস্টিটিউট ও হাসপাতাল, সিসিইউ-২',
                'lat' => 23.7709,
                'lng' => 90.3703,
                'phone' => '01934567890',
                'note' => 'বাইপাস সার্জারি চলাকালীন প্লাটিলেট ও ফ্রেশ ব্লাড দরকার।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(5),
                'updated_at' => Carbon::now()->subHours(5),
            ],
            [
                'patient_name' => 'ফাতেমা তুজ জোহরা (২৮)',
                'blood_group' => 'AB+',
                'bags_needed' => 2,
                'urgency' => 'সাধারণ',
                'hospital_name' => 'শহীদ সোহরাওয়ার্দী মেডিকেল কলেজ হাসপাতাল, গাইনি ও প্রসূতি',
                'lat' => 23.7699,
                'lng' => 90.3713,
                'phone' => '01645678901',
                'note' => 'সিজারিয়ান ডেলিভারির পূর্বপ্রস্তুতি হিসেবে ২ ব্যাগ রক্ত মজুদ রাখতে হবে।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(8),
                'updated_at' => Carbon::now()->subHours(8),
            ],
            [
                'patient_name' => 'জাহিদ হাসান (৩৫)',
                'blood_group' => 'A-',
                'bags_needed' => 2,
                'urgency' => 'জরুরি',
                'hospital_name' => 'কুর্মিটোলা জেনারেল হাসপাতাল, ঢাকা',
                'lat' => 23.8223,
                'lng' => 90.4125,
                'phone' => '01756789012',
                'note' => 'রোড ট্রাফিক অ্যাক্সিডেন্ট ট্রমা কেয়ার। দুর্লভ গ্রুপ হওয়ায় দ্রুত সাহায্য প্রয়োজন।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(11),
                'updated_at' => Carbon::now()->subHours(11),
            ],
            [
                'patient_name' => 'মোঃ মোজাম্মেল হক (৫৮)',
                'blood_group' => 'O-',
                'bags_needed' => 1,
                'urgency' => 'জরুরি',
                'hospital_name' => 'চট্টগ্রাম মেডিকেল কলেজ হাসপাতাল, ওয়ার্ড-১২',
                'lat' => 22.3592,
                'lng' => 91.8215,
                'phone' => '01867890123',
                'note' => 'কিডনি ডায়ালাইসিস পরবর্তী জটিলতা। জরুরি ভিত্তিতে ১ ব্যাগ ও-নেগেটিভ প্রয়োজন।',
                'is_active' => 1,
                'created_at' => Carbon::now()->subHours(16),
                'updated_at' => Carbon::now()->subHours(16),
            ],
        ];

        foreach ($requests as $r) {
            DB::table('blood_requests')->updateOrInsert(
                ['phone' => $r['phone'], 'patient_name' => $r['patient_name']],
                $r
            );
        }
    }
}