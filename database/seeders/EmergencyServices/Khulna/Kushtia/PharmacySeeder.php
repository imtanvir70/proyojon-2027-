<?php

namespace Database\Seeders\EmergencyServices\Khulna\Kushtia;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Add verified Kushtia Pharmacy entries here
            // Format:
            // [
            //     'type'       => 'pharmacy',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => 'Khulna',
            //     'district'   => 'Kushtia',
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