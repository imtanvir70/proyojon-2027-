<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Khagrachhari;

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
                'name_bn' => 'পানছড়ি থানা, খাগড়াছড়ি',
                'name_en' => 'Panchhari Police Station, Khagrachhari',
                'phone' => '01320-110059',
                'address' => 'Panchhari, Khagrachhari',
                'division' => 'Chattogram',
                'district' => 'Khagrachhari',
                'lat' => '23.2959102',
                'lng' => '91.8981167',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
