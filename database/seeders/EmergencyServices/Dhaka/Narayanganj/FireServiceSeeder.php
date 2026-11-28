<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Narayanganj;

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
                'name_bn' => 'হাজীগঞ্জ ফায়ার স্টেশন',
                'name_en' => 'Hajiganj Fire Station, Narayanganj',
                'phone' => '01901-020830',
                'address' => 'Siddhirganj - Adamjee Road, Hajiganj, Narayanganj - 1432',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6333694',
                'lng' => '90.5141409',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'বন্দর ফায়ার স্টেশন',
                'name_en' => 'Bandar Fire Station, Narayanganj',
                'phone' => '01901-020850',
                'address' => 'Legaras Road No. 2, Bandar, Narayanganj - 1410',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.615521',
                'lng' => '90.509392',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
