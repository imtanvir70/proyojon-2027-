<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Faridpur;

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
                'name_bn' => 'সদরপুর থানা',
                'name_en' => 'Sadarpur Police Station',
                'phone' => '01320-097536',
                'address' => 'Bhanga-Sadarpur Road, Sadarpur, Faridpur',
                'division' => 'Dhaka',
                'district' => 'Faridpur',
                'lat' => '23.4742471',
                'lng' => '90.0257296',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
