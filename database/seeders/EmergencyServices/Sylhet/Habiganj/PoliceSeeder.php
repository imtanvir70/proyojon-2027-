<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Habiganj;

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
                'name_bn' => 'হবিগঞ্জ সদর মডেল থানা',
                'name_en' => 'Habiganj Sadar Model Police Station',
                'phone' => '01320-118779',
                'address' => 'Habiganj Sadar, Habiganj',
                'division' => 'Sylhet',
                'district' => 'Habiganj',
                'lat' => '24.3732572',
                'lng' => '91.4159181',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
