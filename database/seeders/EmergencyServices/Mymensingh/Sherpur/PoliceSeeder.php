<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Sherpur;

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
                'name_bn' => 'শেরপুর সদর থানা',
                'name_en' => 'Sherpur Sadar Police Station',
                'phone' => '01320-106169',
                'address' => 'Sherpur Sadar, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.011936',
                'lng' => '90.0179266',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
