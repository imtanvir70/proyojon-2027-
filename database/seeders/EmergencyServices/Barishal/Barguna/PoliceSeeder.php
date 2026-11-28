<?php

namespace Database\Seeders\EmergencyServices\Barishal\Barguna;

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
                'name_bn' => 'বরগুনা সদর থানা',
                'name_en' => 'Barguna Sadar Police Station',
                'phone' => '01320-156161',
                'address' => 'Barguna Sadar, Barguna',
                'division' => 'Barishal',
                'district' => 'Barguna',
                'lat' => '22.1597753',
                'lng' => '90.1234725',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
