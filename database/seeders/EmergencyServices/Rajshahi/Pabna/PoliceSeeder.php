<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Pabna;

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
                'name_bn' => 'পাবনা সদর থানা, পাবনা',
                'name_en' => 'Pabna Sadar Police Station, Pabna',
                'phone' => '01320-128551',
                'address' => 'Pabna Sadar, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '24.0088832',
                'lng' => '89.2399393',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ঈশ্বরদী থানা, পাবনা',
                'name_en' => 'Ishwardi Police Station, Pabna',
                'phone' => '01320-128612',
                'address' => 'Ishwardi, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '24.1229717',
                'lng' => '89.06527',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'বেড়া মডেল থানা, পাবনা',
                'name_en' => 'Bera Model Police Station, Pabna',
                'phone' => '01320-128768',
                'address' => 'Bera, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '24.0816328',
                'lng' => '89.6315646',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
