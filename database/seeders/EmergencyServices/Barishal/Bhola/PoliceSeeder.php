<?php

namespace Database\Seeders\EmergencyServices\Barishal\Bhola;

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
                'name_bn' => 'ভোলা সদর মডেল থানা',
                'name_en' => 'Bhola Sadar Model Police Station',
                'phone' => '01320-152181',
                'address' => 'Bhola Sadar, Bhola',
                'division' => 'Barishal',
                'district' => 'Bhola',
                'lat' => '22.6879439',
                'lng' => '90.6454521',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
