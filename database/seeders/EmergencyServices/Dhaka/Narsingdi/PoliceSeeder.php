<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Narsingdi;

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
                'name_bn' => 'শিবপুর মডেল থানা',
                'name_en' => 'Shibpur Police Station',
                'phone' => '01320-091428',
                'address' => 'High School Road, Shibpur, Narsingdi - 1620',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '24.0392566',
                'lng' => '90.7390387',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মনোহরদী থানা',
                'name_en' => 'Monohardi Police Station',
                'phone' => '01320-091453',
                'address' => 'Monohardi-Kapasia Road, Monohardi, Narsingdi - 1730',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '24.1415653',
                'lng' => '90.6968468',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'রায়পুরা থানা',
                'name_en' => 'Raipura Police Station',
                'phone' => '01733-373413',
                'address' => 'Baroicha-Raipura Road, Raipura, Narsingdi - 1630',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '23.9829242',
                'lng' => '90.8800179',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
