<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Madaripur;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'মাদারীপুর ২৫০ শয্যা বিশিষ্ট জেলা হাসপাতাল',
                'name_en' => 'Madaripur 250 Bed District Hospital',
                'phone' => '01730-324781',
                'address' => 'Dhaka - Madaripur Highway, Madaripur - 7900',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.1654132',
                'lng' => '90.2117735',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'রাজৈর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Rajoir Upazila Health Complex',
                'phone' => '01701-248516',
                'address' => 'Dhaka-Barishal Highway, Rajoir, Madaripur',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.2095082',
                'lng' => '90.0478776',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শিবচর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Shibchar Upazila Health Complex',
                'phone' => '01730-324507',
                'address' => 'R862, Shibchar, Madaripur - 7930',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.3431051',
                'lng' => '90.1705933',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'কালকিনি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Kalkini Upazila Health Complex',
                'phone' => '01617-044444',
                'address' => 'Z8604, Kalkini, Madaripur',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.0751001',
                'lng' => '90.2292064',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
