<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sunamganj;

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
                'name_bn' => 'সুনামগঞ্জ সদর মডেল থানা',
                'name_en' => 'Sunamganj Sadar Model Police Station',
                'phone' => '01320-120790',
                'address' => 'Sunamganj Sadar, Sunamganj',
                'division' => 'Sylhet',
                'district' => 'Sunamganj',
                'lat' => '25.0711203',
                'lng' => '91.400446',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
