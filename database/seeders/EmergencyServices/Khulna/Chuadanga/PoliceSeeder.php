<?php

namespace Database\Seeders\EmergencyServices\Khulna\Chuadanga;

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
                'name_bn' => 'চুয়াডাঙ্গা সদর থানা',
                'name_en' => 'Chuadanga Sadar Police Station',
                'phone' => '01320-148169',
                'address' => 'Chuadanga Sadar, Chuadanga',
                'division' => 'Khulna',
                'district' => 'Chuadanga',
                'lat' => '23.6449862',
                'lng' => '88.8444435',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
