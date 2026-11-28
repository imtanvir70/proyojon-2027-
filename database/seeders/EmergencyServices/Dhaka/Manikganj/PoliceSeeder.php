<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Manikganj;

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
                'name_bn' => 'মানিকগঞ্জ সদর থানা',
                'name_en' => 'Manikganj Sadar Police Station',
                'phone' => '01320-094380',
                'address' => 'Gongadhorpotti Road, Manikganj - 1800',
                'division' => 'Dhaka',
                'district' => 'Manikganj',
                'lat' => '23.8617159',
                'lng' => '90.0013367',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
