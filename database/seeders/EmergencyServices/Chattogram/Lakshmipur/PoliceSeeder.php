<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Lakshmipur;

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
                'name_bn' => 'লক্ষ্মীপুর সদর মডেল থানা',
                'name_en' => 'Lakshmipur Sadar Model Police Station',
                'phone' => '01320-111976',
                'address' => 'Lakshmipur Sadar, Lakshmipur',
                'division' => 'Chattogram',
                'district' => 'Lakshmipur',
                'lat' => '22.939579',
                'lng' => '90.8278648',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
