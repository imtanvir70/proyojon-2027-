<?php

namespace Database\Seeders\EmergencyServices\Barishal\Pirojpur;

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
                'name_bn' => 'পিরোজপুর সদর থানা',
                'name_en' => 'Pirojpur Sadar Police Station',
                'phone' => '01320-153176',
                'address' => 'Pirojpur Sadar, Pirojpur',
                'division' => 'Barishal',
                'district' => 'Pirojpur',
                'lat' => '22.5793258',
                'lng' => '89.9720006',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
