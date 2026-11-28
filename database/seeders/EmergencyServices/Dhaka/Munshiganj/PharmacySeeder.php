<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Munshiganj;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Munshiganj Pharmacy entries here
            // Format:
            // [
            //     'type'       => 'pharmacy',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Dhaka',
            //     'district'   => 'Munshiganj',
            //     'lat'        => '',
            //     'lng'        => '',
            //     'is_active'  => 1,
            // ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}