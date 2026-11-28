<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Natore;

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
                'name_bn' => 'নাটোর সদর থানা, নাটোর',
                'name_en' => 'Natore Sadar Police Station, Natore',
                'phone' => '01320-124574',
                'address' => 'Natore Sadar, Natore',
                'division' => 'Rajshahi',
                'district' => 'Natore',
                'lat' => '24.4114835',
                'lng' => '88.9933516',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সিংড়া থানা, নাটোর',
                'name_en' => 'Singra Police Station, Natore',
                'phone' => '01320-124600',
                'address' => 'Singra, Natore',
                'division' => 'Rajshahi',
                'district' => 'Natore',
                'lat' => '24.5067718',
                'lng' => '89.1427666',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গুরুদাসপুর থানা, নাটোর',
                'name_en' => 'Gurudaspur Police Station, Natore',
                'phone' => '01320-124652',
                'address' => 'Gurudaspur, Natore',
                'division' => 'Rajshahi',
                'district' => 'Natore',
                'lat' => '24.3691666',
                'lng' => '89.2333728',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
