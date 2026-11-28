<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Gaibandha;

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
                'name_bn' => 'গোবিন্দগঞ্জ থানা, গাইবান্ধা',
                'name_en' => 'Gobindaganj Police Station, Gaibandha',
                'phone' => '01320-132485',
                'address' => 'Gobindaganj, Gaibandha',
                'division' => 'Rangpur',
                'district' => 'Gaibandha',
                'lat' => '25.1371293',
                'lng' => '89.3859711',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পলাশবাড়ী থানা, গাইবান্ধা',
                'name_en' => 'Palashbari Police Station, Gaibandha',
                'phone' => '01320-132454',
                'address' => 'Palashbari, Gaibandha',
                'division' => 'Rangpur',
                'district' => 'Gaibandha',
                'lat' => '25.2807363',
                'lng' => '89.3540189',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
