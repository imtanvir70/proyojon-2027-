<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrafficAlert;
use App\Models\MissingAlert;
use App\Models\MissingAlertSighting;
use Carbon\Carbon;

class AlertsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Traffic Alerts
        if (TrafficAlert::count() === 0) {
            TrafficAlert::create([
                'user_id' => 1,
                'category' => 'heavy_traffic',
                'road_name' => 'Mirpur-10 Roundabout to Kazipara',
                'city' => 'Dhaka',
                'note' => 'Severe gridlock due to metro rail rush hour. Vehicles moving at under 5 km/h.',
                'lat' => 23.8069,
                'lng' => 90.3685,
                'upvotes' => 14,
                'status' => 'active',
                'expires_at' => Carbon::now()->addHours(3),
            ]);

            TrafficAlert::create([
                'user_id' => 1,
                'category' => 'accident',
                'road_name' => 'Airport Road (Near Khilkhet Foot Overbridge)',
                'city' => 'Dhaka',
                'note' => 'Minor collision between a bus and private car blocking middle lane. Traffic moving slowly on outer lanes.',
                'lat' => 23.8322,
                'lng' => 90.4178,
                'upvotes' => 27,
                'status' => 'active',
                'expires_at' => Carbon::now()->addHours(2),
            ]);

            TrafficAlert::create([
                'user_id' => 1,
                'category' => 'waterlogging',
                'road_name' => 'Dhanmondi 27 (Mirpur Road intersection)',
                'city' => 'Dhaka',
                'note' => 'Knee-deep water on left lane following afternoon rain. Rickshaws and small sedans advised to detour.',
                'lat' => 23.7533,
                'lng' => 90.3769,
                'upvotes' => 9,
                'status' => 'active',
                'expires_at' => Carbon::now()->addHours(4),
            ]);

            TrafficAlert::create([
                'user_id' => 1,
                'category' => 'road_blocked',
                'road_name' => 'Shahbagh Intersection',
                'city' => 'Dhaka',
                'note' => 'Road blocked for student rally toward Matshya Bhaban. Use Katabon or Intercontinental route.',
                'lat' => 23.7385,
                'lng' => 90.3957,
                'upvotes' => 38,
                'status' => 'active',
                'expires_at' => Carbon::now()->addHours(5),
            ]);
        }

        // 2. Missing Alerts
        if (MissingAlert::count() === 0) {
            $m1 = MissingAlert::create([
                'user_id' => 1,
                'category' => 'person',
                'title' => 'Missing Elderly Man (Alzheimer Patient) - Md. Rafiqul Islam (72)',
                'identifier' => 'Age: 72, Height: 5\'5", Wearing white Punjabi & striped lungi, walks with a cane',
                'photo_path' => 'uploads/missing/missing_elderly_man.webp',
                'last_seen_location' => 'Mirpur Section-1, Near Muktijoddha Market',
                'lat' => 23.8015,
                'lng' => 90.3542,
                'contact_phone' => '01700000001',
                'reward' => null,
                'status' => 'active',
            ]);

            MissingAlertSighting::create([
                'missing_alert_id' => $m1->id,
                'reporter_phone' => '01800000001',
                'location_name' => 'Mirpur-2 Stadium Gate',
                'lat' => 23.8078,
                'lng' => 90.3621,
                'note' => 'Spotted an elderly gentleman fitting this description resting near a tea stall around 11:30 AM.',
            ]);

            $m2 = MissingAlert::create([
                'user_id' => 1,
                'category' => 'vehicle',
                'title' => 'Stolen Yamaha FZS V3 (Dark Matt Blue)',
                'identifier' => 'Registration: Dhaka Metro La-54-9218, Engine: G3J4E0918, Chassis: ME1RG042',
                'photo_path' => 'uploads/missing/missing_bike.webp',
                'last_seen_location' => 'Uttara Sector 11, Park Side Parking',
                'lat' => 23.8759,
                'lng' => 90.3892,
                'contact_phone' => '01900000002',
                'reward' => '৳ ১৫,০০০',
                'status' => 'active',
            ]);

            $m3 = MissingAlert::create([
                'user_id' => 1,
                'category' => 'pet',
                'title' => 'Lost Golden Persian Cat (Name: Mochi)',
                'identifier' => 'Fluffy golden fur, wearing red bell collar, very friendly, microchipped',
                'photo_path' => 'uploads/missing/missing_cat.webp',
                'last_seen_location' => 'Gulshan 2, Road 71',
                'lat' => 23.7925,
                'lng' => 90.4150,
                'contact_phone' => '01700000003',
                'reward' => null,
                'status' => 'active',
            ]);
        }

        $realisticMissing = [
            [
                'category' => 'person',
                'title' => 'নিখোঁজ কিশোর — রাফিউল ইসলাম (বয়স ১৪)',
                'identifier' => 'পরনে নীল স্কুল ইউনিফর্ম ও কালো ব্যাগ, উচ্চতা ৫ ফুট ২ ইঞ্চি, বাম গালে ছোট তিল আছে',
                'photo_path' => 'uploads/missing/missing_teen_boy.webp',
                'last_seen_location' => 'ধানমন্ডি ২৭, রাপা প্লাজার সামনে, ঢাকা',
                'lat' => 23.7531,
                'lng' => 90.3765,
                'contact_phone' => '01700000004',
                'reward' => null,
            ],
            [
                'category' => 'valuable',
                'title' => 'হারানো পাসপোর্ট, এনআইডি ও জরুরি কাগজপত্রের ফাইল',
                'identifier' => 'কালো রঙের লেদার ফোল্ডার, ভেতরে মোঃ সাদমান সাকিবের পাসপোর্ট, এনআইডি ও ২টি ব্যাংকের কার্ড',
                'photo_path' => 'uploads/missing/missing_passport.webp',
                'last_seen_location' => 'মতিঝিল শাপলা চত্বর থেকে কমলাপুর স্টেশন রোড, ঢাকা',
                'lat' => 23.7322,
                'lng' => 90.4228,
                'contact_phone' => '01800000005',
                'reward' => null,
            ],
            [
                'category' => 'vehicle',
                'title' => 'চুরি হওয়া সুজুকি জিক্সার এসএফ (কালো-লাল)',
                'identifier' => 'রেজিঃ চট্ট মেট্রো ল-১২-৮৮৪৫, ডান পাশের মিররে হালকা স্ক্র্যাচ আছে',
                'photo_path' => 'uploads/missing/missing_gixxer.webp',
                'last_seen_location' => 'জিইসি মোড়, সেন্ট্রাল প্লাজা পার্কিং, চট্টগ্রাম',
                'lat' => 22.3592,
                'lng' => 91.8215,
                'contact_phone' => '01900000006',
                'reward' => '৳ ২০,০০০',
            ],
            [
                'category' => 'person',
                'title' => 'নিখোঁজ বৃদ্ধা — আনোয়ারা বেগম (৬৮, স্মৃতিভ্রম রোগী)',
                'identifier' => 'পরনে সাদা সুতি শাড়ি ও হালকা গোলাপি চাদর, সিলেটি আঞ্চলিক ভাষায় কথা বলেন',
                'photo_path' => 'uploads/missing/missing_elderly_woman.webp',
                'last_seen_location' => 'জিন্দাবাজার পয়েন্ট, সিলেট',
                'lat' => 24.8963,
                'lng' => 91.8687,
                'contact_phone' => '01700000007',
                'reward' => null,
            ],
            [
                'category' => 'pet',
                'title' => 'হারানো সাদা দেশি ও পার্সিয়ান মিক্স বিড়াল (মিউ)',
                'identifier' => 'গলায় সবুজ বেল্ট ও ছোট ঘণ্টা, বাম কান হালকা বাদামী রঙের',
                'photo_path' => 'uploads/missing/missing_white_cat.webp',
                'last_seen_location' => 'বনানী ১১ নম্বর রোড, ঢাকা',
                'lat' => 23.7916,
                'lng' => 90.4043,
                'contact_phone' => '01600000008',
                'reward' => null,
            ],
            [
                'category' => 'valuable',
                'title' => 'হারানো ল্যাপটপ ব্যাগ (Dell Latitude ও বিশ্ববিদ্যালয়ের সার্টিফিকেট)',
                'identifier' => 'ধূসর রঙের ব্যাকপ্যাক, ভেতরে রাবি শিক্ষার্থী নুসরাত জাহানের একাডেমিক ট্রান্সক্রিপ্ট',
                'photo_path' => 'uploads/missing/missing_bag.webp',
                'last_seen_location' => 'সাহেব বাজার জিরো পয়েন্ট, রাজশাহী',
                'lat' => 24.3636,
                'lng' => 88.6241,
                'contact_phone' => '01500000009',
                'reward' => null,
            ],
        ];

        foreach ($realisticMissing as $item) {
            MissingAlert::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, [
                    'user_id' => 1,
                    'status' => 'active',
                ])
            );
        }
    }
}

