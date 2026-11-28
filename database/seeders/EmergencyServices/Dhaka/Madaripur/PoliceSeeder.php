<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Madaripur;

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
                'name_bn' => 'শিবচর থানা',
                'name_en' => 'Shibchar Police Station',
                'phone' => '01320-098448',
                'address' => 'R862, Shibchar, Madaripur - 7930',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.3458165',
                'lng' => '90.1573831',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
