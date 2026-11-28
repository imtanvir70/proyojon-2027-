<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj;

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
                'name_bn' => 'চাঁপাইনবাবগঞ্জ সদর মডেল থানা',
                'name_en' => 'Chapai Nawabganj Sadar Model Police Station',
                'phone' => '01713-373819',
                'address' => 'Chapai Nawabganj Sadar, Chapai Nawabganj',
                'division' => 'Rajshahi',
                'district' => 'Chapai Nawabganj',
                'lat' => '24.5995126',
                'lng' => '88.268706',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'শিবগঞ্জ থানা, চাঁপাইনবাবগঞ্জ',
                'name_en' => 'Shibganj Police Station, Chapai Nawabganj',
                'phone' => '01320-125595',
                'address' => 'Shibganj, Chapai Nawabganj',
                'division' => 'Rajshahi',
                'district' => 'Chapai Nawabganj',
                'lat' => '24.6827898',
                'lng' => '88.1556147',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
