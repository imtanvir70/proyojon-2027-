<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Shariatpur;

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
                'name_bn' => 'পালং মডেল থানা (শরীয়তপুর সদর)',
                'name_en' => 'Palong Model Police Station (Shariatpur Sadar)',
                'phone' => '01320-100379',
                'address' => 'Kotowal Bari Road, Palong, Shariatpur - 8000',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.2187014',
                'lng' => '90.3486775',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'নড়িয়া থানা',
                'name_en' => 'Naria Police Station',
                'phone' => '01320-100405',
                'address' => 'Naria, Shariatpur - 8020',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.3024483',
                'lng' => '90.4059509',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
