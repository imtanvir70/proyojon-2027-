<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Tangail;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class FireServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'টাঙ্গাইল সদর ফায়ার স্টেশন',
                'name_en' => 'Tangail Sadar Fire Station',
                'phone' => '01901-020962',
                'address' => 'Tangail - 1900',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.25061',
                'lng' => '89.9197565',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কালিহাতী ফায়ার স্টেশন',
                'name_en' => 'Kalihati Fire Station',
                'phone' => '01901-020970',
                'address' => 'Tangail-Mymensingh Highway, Kalihati, Tangail - 1970',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.381928',
                'lng' => '89.9826179',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'নাগরপুর ফায়ার স্টেশন',
                'name_en' => 'Nagarpur Fire Station',
                'phone' => '01901-020984',
                'address' => 'Nagarpur, Tangail - 1936',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.0654858',
                'lng' => '89.8800576',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
