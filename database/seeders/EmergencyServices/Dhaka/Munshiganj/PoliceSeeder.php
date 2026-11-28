<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Munshiganj;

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
                'name_bn' => 'মুন্সীগঞ্জ সদর থানা',
                'name_en' => 'Munshiganj Sadar Police Station',
                'phone' => '01320-093374',
                'address' => 'Sadar Road, Munshiganj - 1502',
                'division' => 'Dhaka',
                'district' => 'Munshiganj',
                'lat' => '23.5533074',
                'lng' => '90.5342845',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'টংগীবাড়ী থানা',
                'name_en' => 'Tongibari Police Station',
                'phone' => '01320-093400',
                'address' => 'Tongibari-Hatimara Road, Tongibari, Munshiganj - 1520',
                'division' => 'Dhaka',
                'district' => 'Munshiganj',
                'lat' => '23.5111302',
                'lng' => '90.4685306',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
