<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Rajshahi;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Rajshahi Pharmacy entries here
            // Format:
            // [
            //     'type'       => 'pharmacy',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Rajshahi',
            //     'district'   => 'Rajshahi',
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