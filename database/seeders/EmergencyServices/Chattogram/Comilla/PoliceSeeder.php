<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Comilla;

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
                'name_bn' => 'চৌদ্দগ্রাম থানা, কুমিল্লা',
                'name_en' => 'Chauddagram Police Station, Comilla',
                'phone' => '01320-114022',
                'address' => 'Chauddagram, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.2228189',
                'lng' => '91.3146479',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'বরুড়া থানা, কুমিল্লা',
                'name_en' => 'Barura Police Station, Comilla',
                'phone' => '01320-114204',
                'address' => 'Barura, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.3753325',
                'lng' => '91.0525482',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মুরাদনগর থানা, কুমিল্লা',
                'name_en' => 'Muradnagar Police Station, Comilla',
                'phone' => '01320-114256',
                'address' => 'Muradnagar, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.6375841',
                'lng' => '90.9312437',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
