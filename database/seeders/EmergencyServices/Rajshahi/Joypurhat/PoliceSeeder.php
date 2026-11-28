<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Joypurhat;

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
                'name_bn' => 'জয়পুরহাট সদর থানা',
                'name_en' => 'Joypurhat Sadar Police Station',
                'phone' => '01320-127569',
                'address' => 'Joypurhat Sadar, Joypurhat',
                'division' => 'Rajshahi',
                'district' => 'Joypurhat',
                'lat' => '25.1029596',
                'lng' => '89.0233969',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কালাই থানা, জয়পুরহাট',
                'name_en' => 'Kalai Police Station, Joypurhat',
                'phone' => '01320-127647',
                'address' => 'Kalai, Joypurhat',
                'division' => 'Rajshahi',
                'district' => 'Joypurhat',
                'lat' => '25.0666353',
                'lng' => '89.1623632',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
