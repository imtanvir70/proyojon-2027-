<?php

namespace Database\Seeders\EmergencyServices\Khulna\Meherpur;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PoliceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মেহেরপুর সদর থানা',
                'name_en' => 'Meherpur Sadar Police Station',
                'phone' => '01713-374249',
                'address' => 'Meherpur Sadar, Meherpur',
                'division' => 'Khulna',
                'district' => 'Meherpur',
                'lat' => '23.7789572',
                'lng' => '88.6258536',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
