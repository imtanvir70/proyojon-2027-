<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jashore;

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
                'name_bn' => 'কোতোয়ালী মডেল থানা, যশোর',
                'name_en' => 'Kotwali Model Police Station, Jashore',
                'phone' => '01320-143180',
                'address' => 'Jashore Sadar, Jashore',
                'division' => 'Khulna',
                'district' => 'Jashore',
                'lat' => '23.1655415',
                'lng' => '89.2137919',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
