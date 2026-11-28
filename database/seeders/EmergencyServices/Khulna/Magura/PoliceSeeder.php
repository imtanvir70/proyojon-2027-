<?php

namespace Database\Seeders\EmergencyServices\Khulna\Magura;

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
                'name_bn' => 'মাগুরা সদর থানা',
                'name_en' => 'Magura Sadar Police Station',
                'phone' => '01320-145170',
                'address' => 'Magura Sadar, Magura',
                'division' => 'Khulna',
                'district' => 'Magura',
                'lat' => '23.4909528',
                'lng' => '89.422574',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
