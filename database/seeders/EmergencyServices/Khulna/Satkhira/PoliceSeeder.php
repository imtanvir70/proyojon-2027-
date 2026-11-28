<?php

namespace Database\Seeders\EmergencyServices\Khulna\Satkhira;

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
                'name_bn' => 'সাতক্ষীরা সদর থানা',
                'name_en' => 'Satkhira Sadar Police Station',
                'phone' => '01320-142179',
                'address' => 'Satkhira Sadar, Satkhira',
                'division' => 'Khulna',
                'district' => 'Satkhira',
                'lat' => '22.7114887',
                'lng' => '89.0732839',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
