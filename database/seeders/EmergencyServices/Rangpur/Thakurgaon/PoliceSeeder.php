<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Thakurgaon;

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
                'name_bn' => 'ঠাকুরগাঁও সদর থানা',
                'name_en' => 'Thakurgaon Sadar Police Station',
                'phone' => '01320-137376',
                'address' => 'Thakurgaon Sadar, Thakurgaon',
                'division' => 'Rangpur',
                'district' => 'Thakurgaon',
                'lat' => '26.0348714',
                'lng' => '88.4612792',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
