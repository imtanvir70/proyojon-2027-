<?php

namespace Database\Seeders\EmergencyServices\Khulna\Narail;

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
                'name_bn' => 'নড়াইল সদর থানা',
                'name_en' => 'Narail Sadar Police Station',
                'phone' => '01320-146170',
                'address' => 'Narail Sadar, Narail',
                'division' => 'Khulna',
                'district' => 'Narail',
                'lat' => '23.1704801',
                'lng' => '89.5077415',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
