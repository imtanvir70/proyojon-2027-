<?php

namespace Database\Seeders\EmergencyServices\Khulna\Bagerhat;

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
                'name_bn' => 'বাগেরহাট মডেল থানা',
                'name_en' => 'Bagerhat Model Police Station',
                'phone' => '01320-141179',
                'address' => 'Bagerhat Sadar, Bagerhat',
                'division' => 'Khulna',
                'district' => 'Bagerhat',
                'lat' => '22.6611475',
                'lng' => '89.794496',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'চিতলমারী থানা, বাগেরহাট',
                'name_en' => 'Chitalmari Police Station, Bagerhat',
                'phone' => '01320-141257',
                'address' => 'Chitalmari, Bagerhat',
                'division' => 'Khulna',
                'district' => 'Bagerhat',
                'lat' => '22.7880021',
                'lng' => '89.8779544',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মোংলা থানা, বাগেরহাট',
                'name_en' => 'Mongla Police Station, Bagerhat',
                'phone' => '01320-141361',
                'address' => 'Mongla, Bagerhat',
                'division' => 'Khulna',
                'district' => 'Bagerhat',
                'lat' => '22.4686364',
                'lng' => '89.6068448',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
