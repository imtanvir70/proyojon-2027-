<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Manikganj;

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
                'name_bn' => 'মানিকগঞ্জ সদর ফায়ার স্টেশন',
                'name_en' => 'Manikganj Sadar Fire Station',
                'phone' => '01901-020946',
                'address' => 'Beutha Road, Manikganj - 1800',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.8515734',
                'lng' => '90.0017254',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সিংগাইর ফায়ার স্টেশন',
                'name_en' => 'Singair Fire Station',
                'phone' => '01901-020954',
                'address' => 'Singair, Manikganj - 1820',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.810165',
                'lng' => '90.1305067',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'ঘিওর ফায়ার স্টেশন',
                'name_en' => 'Ghior Fire Station',
                'phone' => '01901-020948',
                'address' => 'Ghior, Manikganj',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.8895437',
                'lng' => '89.8769566',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
