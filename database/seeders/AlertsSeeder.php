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
                'photo_path' => null,
                'last_seen_location' => 'Mirpur Section-1, Near Muktijoddha Market',
                'lat' => 23.8015,
                'lng' => 90.3542,
                'contact_phone' => '01711223344',
                'reward' => '৳ 20,000',
                'status' => 'active',
            ]);

            MissingAlertSighting::create([
                'missing_alert_id' => $m1->id,
                'reporter_phone' => '01899112233',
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
                'photo_path' => null,
                'last_seen_location' => 'Uttara Sector 11, Park Side Parking',
                'lat' => 23.8759,
                'lng' => 90.3892,
                'contact_phone' => '01912345678',
                'reward' => '৳ 15,000',
                'status' => 'active',
            ]);

            $m3 = MissingAlert::create([
                'user_id' => 1,
                'category' => 'pet',
                'title' => 'Lost Golden Persian Cat (Name: Mochi)',
                'identifier' => 'Fluffy golden fur, wearing red bell collar, very friendly, microchipped',
                'photo_path' => null,
                'last_seen_location' => 'Gulshan 2, Road 71',
                'lat' => 23.7925,
                'lng' => 90.4150,
                'contact_phone' => '01799887766',
                'reward' => '৳ 5,000',
                'status' => 'active',
            ]);
        }
    }
}

