<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jhenaidah;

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
                'name_bn' => 'ঝিনাইদহ সদর থানা',
                'name_en' => 'Jhenaidah Sadar Police Station',
                'phone' => '01320-144174',
                'address' => 'Jhenaidah Sadar, Jhenaidah',
                'division' => 'Khulna',
                'district' => 'Jhenaidah',
                'lat' => '23.5464353',
                'lng' => '89.1740238',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
