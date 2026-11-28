<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Narayanganj;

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
                'name_bn' => 'নারায়ণগঞ্জ সদর মডেল থানা',
                'name_en' => 'Narayanganj Sadar Model Police Station',
                'phone' => '01320-090377',
                'address' => 'Tan Bazar Road, Noyamati, Narayanganj - 1400',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6152024',
                'lng' => '90.5049092',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ফতুল্লা মডেল থানা',
                'name_en' => 'Fatullah Model Police Station',
                'phone' => '01320-090403',
                'address' => 'Dhaka-Narayanganj Link Road, Fatullah, Narayanganj - 1401',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.638351',
                'lng' => '90.473056',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সিদ্ধিরগঞ্জ থানা',
                'name_en' => 'Siddhirganj Police Station',
                'phone' => '01320-090429',
                'address' => 'Siddhirganj - Adamjee Road, Narayanganj - 1432',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6717659',
                'lng' => '90.5181421',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সোনারগাঁও থানা',
                'name_en' => 'Sonargaon Police Station',
                'phone' => '01320-090533',
                'address' => 'Sonargaon Road, Krishna Para, Sonargaon, Narayanganj - 1440',
                'division' => 'Dhaka',
                'district' => 'Narayanganj',
                'lat' => '23.6451059',
                'lng' => '90.6109202',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
