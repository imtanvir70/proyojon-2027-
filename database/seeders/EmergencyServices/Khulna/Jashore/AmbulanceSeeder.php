<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jashore;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class AmbulanceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Jashore Ambulance entries here
            // Format:
            // [
            //     'type'       => 'ambulance',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Khulna',
            //     'district'   => 'Jashore',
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