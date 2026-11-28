<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Naogaon;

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
                'name_bn' => 'নওগাঁ সদর মডেল থানা',
                'name_en' => 'Naogaon Sadar Model Police Station',
                'phone' => '01320-123590',
                'address' => 'Naogaon Sadar, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '24.8249409',
                'lng' => '88.9298507',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পত্নীতলা থানা, নওগাঁ',
                'name_en' => 'Patnitala Police Station, Naogaon',
                'phone' => '01320-123746',
                'address' => 'Patnitala, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '25.0483827',
                'lng' => '88.7503485',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'রাণীনগর থানা, নওগাঁ',
                'name_en' => 'Raninagar Police Station, Naogaon',
                'phone' => '01320-123616',
                'address' => 'Raninagar, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '24.7414574',
                'lng' => '88.9685412',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ধামইরহাট থানা, নওগাঁ',
                'name_en' => 'Dhamoirhat Police Station, Naogaon',
                'phone' => '01320-123668',
                'address' => 'Dhamoirhat, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '25.1500534',
                'lng' => '88.8535467',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
