<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Netrokona;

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
                'name_bn' => 'নেত্রকোণা মডেল (সদর) থানা',
                'name_en' => 'Netrokona Model (Sadar) Police Station',
                'phone' => '01320-104185',
                'address' => 'Netrokona Sadar, Netrokona',
                'division' => 'Mymensingh',
                'district' => 'Netrokona',
                'lat' => '24.8724',
                'lng' => '90.7282748',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
