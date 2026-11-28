<?php

namespace Database\Seeders\EmergencyServices\Khulna\Kushtia;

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
                'name_bn' => 'কুষ্টিয়া মডেল থানা',
                'name_en' => 'Kushtia Model Police Station',
                'phone' => '01713-374220',
                'address' => 'Kushtia Sadar, Kushtia',
                'division' => 'Khulna',
                'district' => 'Kushtia',
                'lat' => '23.908235',
                'lng' => '89.1278499',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
