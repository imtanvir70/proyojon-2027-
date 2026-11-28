<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat;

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
                'name_bn' => 'লালমনিরহাট সদর থানা',
                'name_en' => 'Lalmonirhat Sadar Police Station',
                'phone' => '01320-134371',
                'address' => 'Lalmonirhat Sadar, Lalmonirhat',
                'division' => 'Rangpur',
                'district' => 'Lalmonirhat',
                'lat' => '25.9158622',
                'lng' => '89.4489948',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
