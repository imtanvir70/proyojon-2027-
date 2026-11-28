<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Manikganj;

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
                'name_bn' => 'মানিকগঞ্জ ২৫০ শয্যা বিশিষ্ট জেলা হাসপাতাল',
                'name_en' => 'Manikganj 250 Bed District Hospital',
                'phone' => '01715-646362',
                'address' => 'Manikganj Sadar, Manikganj - 1800',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.869257',
                'lng' => '90.0005109',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'সিংগাইর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Singair Upazila Health Complex',
                'phone' => '01726-921286',
                'address' => 'Kashimnagar - Singair Highway, Singair, Manikganj - 1820',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.8137908',
                'lng' => '90.1490043',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
