<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Thakurgaon;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Thakurgaon Pharmacy entries here
            // Format:
            // [
            //     'type'       => 'pharmacy',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Rangpur',
            //     'district'   => 'Thakurgaon',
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