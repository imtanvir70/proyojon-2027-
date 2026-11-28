<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chandpur;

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
                'name_bn' => 'কচুয়া থানা, চাঁদপুর',
                'name_en' => 'Kachua Police Station, Chandpur',
                'phone' => '01320-116111',
                'address' => 'Kachua, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.3449966',
                'lng' => '90.8974197',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
