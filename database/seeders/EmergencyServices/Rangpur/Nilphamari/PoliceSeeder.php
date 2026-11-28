<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Nilphamari;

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
                'name_bn' => 'নীলফামারী সদর থানা',
                'name_en' => 'Nilphamari Sadar Police Station',
                'phone' => '01320-135376',
                'address' => 'Nilphamari Sadar, Nilphamari',
                'division' => 'Rangpur',
                'district' => 'Nilphamari',
                'lat' => '25.9310621',
                'lng' => '88.8571436',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
