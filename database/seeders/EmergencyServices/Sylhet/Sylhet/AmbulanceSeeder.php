<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sylhet;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class AmbulanceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Sylhet Ambulance entries here
            // Format:
            // [
            //     'type'       => 'ambulance',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Sylhet',
            //     'district'   => 'Sylhet',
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