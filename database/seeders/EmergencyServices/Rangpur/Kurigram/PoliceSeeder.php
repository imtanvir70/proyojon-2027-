<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Kurigram;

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
                'name_bn' => 'কুড়িগ্রাম সদর থানা',
                'name_en' => 'Kurigram Sadar Police Station',
                'phone' => '01320-133386',
                'address' => 'Kurigram Sadar, Kurigram',
                'division' => 'Rangpur',
                'district' => 'Kurigram',
                'lat' => '25.8062989',
                'lng' => '89.6367945',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
