<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Jamalpur;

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
                'name_bn' => 'জামালপুর সদর থানা',
                'name_en' => 'Jamalpur Sadar Police Station',
                'phone' => '01320-105179',
                'address' => 'Jamalpur Sadar, Jamalpur',
                'division' => 'Mymensingh',
                'district' => 'Jamalpur',
                'lat' => '24.9390002',
                'lng' => '89.9366144',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
