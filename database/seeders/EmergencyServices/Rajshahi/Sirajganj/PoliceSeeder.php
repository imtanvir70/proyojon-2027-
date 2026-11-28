<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Sirajganj;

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
                'name_bn' => 'সিরাজগঞ্জ সদর থানা',
                'name_en' => 'Sirajganj Sadar Police Station',
                'phone' => '01320-129590',
                'address' => 'Sirajganj Sadar, Sirajganj',
                'division' => 'Rajshahi',
                'district' => 'Sirajganj',
                'lat' => '24.4580649',
                'lng' => '89.700946',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
