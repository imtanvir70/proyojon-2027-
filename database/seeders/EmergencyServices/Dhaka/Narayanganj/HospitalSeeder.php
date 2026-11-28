<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Narayanganj;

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
                'name_bn' => 'নারায়ণগঞ্জ ৩০০ শয্যা বিশিষ্ট হাসপাতাল (খানপুর)',
                'name_en' => 'Narayanganj 300 Bed Hospital (Khanpur)',
                'phone' => '01764-414755',
                'address' => 'Hospital Road, Khanpur, Narayanganj - 1400',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6268062',
                'lng' => '90.5081212',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'নারায়ণগঞ্জ জেনারেল হাসপাতাল (ভিক্টোরিয়া)',
                'name_en' => 'Narayanganj General Hospital (Victoria)',
                'phone' => '01730-324784',
                'address' => 'Bangabandhu Sarak, Nitaiganj, Narayanganj - 1400',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6085809',
                'lng' => '90.5033151',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
