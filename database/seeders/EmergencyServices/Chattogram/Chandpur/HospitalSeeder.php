<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chandpur;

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
                'name_bn' => 'চাঁদপুর ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Chandpur 250-Bed General Hospital',
                'phone' => '01701-248196',
                'address' => 'Chandpur Sadar, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.2233561',
                'lng' => '90.6531702',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'কচুয়া উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Kachua Upazila Health Complex',
                'phone' => '01730-324833',
                'address' => 'Kachua, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.3410847',
                'lng' => '90.8894731',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শাহরাস্তি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Shahrasti Upazila Health Complex',
                'phone' => '01683-764730',
                'address' => 'Shahrasti, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.22802',
                'lng' => '90.9492877',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
