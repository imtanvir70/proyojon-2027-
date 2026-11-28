<?php

namespace Database\Seeders\EmergencyServices\Barishal\Jhalokati;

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
                'name_bn' => 'ঝালকাঠি সদর থানা',
                'name_en' => 'Jhalokati Sadar Police Station',
                'phone' => '01320-154171',
                'address' => 'Jhalokati Sadar, Jhalokati',
                'division' => 'Barishal',
                'district' => 'Jhalokati',
                'lat' => '22.6388392',
                'lng' => '90.1977787',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
