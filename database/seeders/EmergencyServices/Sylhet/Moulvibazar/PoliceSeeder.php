<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Moulvibazar;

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
                'name_bn' => 'মৌলভীবাজার সদর থানা',
                'name_en' => 'Moulvibazar Sadar Police Station',
                'phone' => '01320-119775',
                'address' => 'Moulvibazar Sadar, Moulvibazar',
                'division' => 'Sylhet',
                'district' => 'Moulvibazar',
                'lat' => '24.4794993',
                'lng' => '91.7657941',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
