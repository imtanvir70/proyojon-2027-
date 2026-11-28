<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Rangamati;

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
                'name_bn' => 'কাপ্তাই থানা, রাঙ্গামাটি',
                'name_en' => 'Kaptai Police Station, Rangamati',
                'phone' => '01320-109559',
                'address' => 'Kaptai, Rangamati',
                'division' => 'Chattogram',
                'district' => 'Rangamati',
                'lat' => '22.4992312',
                'lng' => '92.2180655',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কাউখালী (বেতবুনিয়া) থানা, রাঙ্গামাটি',
                'name_en' => 'Kawkhali (Betbunia) Police Station, Rangamati',
                'phone' => '01320-109533',
                'address' => 'Betbunia, Kawkhali, Rangamati',
                'division' => 'Chattogram',
                'district' => 'Rangamati',
                'lat' => '22.545833',
                'lng' => '92.0001193',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
