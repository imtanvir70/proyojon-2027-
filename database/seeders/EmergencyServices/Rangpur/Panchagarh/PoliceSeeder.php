<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Panchagarh;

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
                'name_bn' => 'পঞ্চগড় সদর থানা',
                'name_en' => 'Panchagarh Sadar Police Station',
                'phone' => '01320-138371',
                'address' => 'Panchagarh Sadar, Panchagarh',
                'division' => 'Rangpur',
                'district' => 'Panchagarh',
                'lat' => '26.3325069',
                'lng' => '88.5541601',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
