<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Tangail;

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
                'name_bn' => 'টাঙ্গাইল সদর থানা',
                'name_en' => 'Tangail Sadar Police Station',
                'phone' => '01320-096391',
                'address' => 'Main Road, Tangail - 1900',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.246758',
                'lng' => '89.9137336',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কালিহাতী থানা',
                'name_en' => 'Kalihati Police Station',
                'phone' => '01320-096547',
                'address' => 'Tangail-Mymensingh Highway, Kalihati, Tangail - 1970',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.3845307',
                'lng' => '89.9898174',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মধুপুর থানা',
                'name_en' => 'Madhupur Police Station',
                'phone' => '01320-096599',
                'address' => 'Thana Road, Madhupur, Tangail - 1996',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.6051615',
                'lng' => '90.0259763',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'নাগরপুর থানা',
                'name_en' => 'Nagarpur Police Station',
                'phone' => '01320-096443',
                'address' => 'Nagarpur, Tangail - 1936',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.0617585',
                'lng' => '89.8797447',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গোপালপুর থানা',
                'name_en' => 'Gopalpur Police Station',
                'phone' => '01320-096651',
                'address' => 'Gopalpur - Madhupur Rd, Gopalpur, Tangail - 1990',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.562116',
                'lng' => '89.9285976',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
