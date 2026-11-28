<?php

namespace Database\Seeders\EmergencyServices\Barishal\Patuakhali;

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
                'name_bn' => 'পটুয়াখালী সদর থানা',
                'name_en' => 'Patuakhali Sadar Police Station',
                'phone' => '01320-155181',
                'address' => 'Patuakhali Sadar, Patuakhali',
                'division' => 'Barishal',
                'district' => 'Patuakhali',
                'lat' => '22.3635872',
                'lng' => '90.340445',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
