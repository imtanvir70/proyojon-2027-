<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Khagrachhari;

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
                'name_bn' => 'পানছড়ি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Panchhari Upazila Health Complex',
                'phone' => '01730-324854',
                'address' => 'Panchhari, Khagrachhari',
                'division' => 'Chattogram',
                'district' => 'Khagrachhari',
                'lat' => '23.2972126',
                'lng' => '91.8999107',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'মাটিরাঙ্গা উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Matiranga Upazila Health Complex',
                'phone' => '01730-327069',
                'address' => 'Matiranga, Khagrachhari',
                'division' => 'Chattogram',
                'district' => 'Khagrachhari',
                'lat' => '23.0395169',
                'lng' => '91.8753994',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
