<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Feni;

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
                'name_bn' => 'ফেনী মডেল থানা, ফেনী',
                'name_en' => 'Feni Model Police Station, Feni',
                'phone' => '01320-112976',
                'address' => 'Feni Sadar, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '23.0116432',
                'lng' => '91.3984408',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পরশুরাম মডেল থানা, ফেনী',
                'name_en' => 'Parshuram Model Police Station, Feni',
                'phone' => '01320-113106',
                'address' => 'Parshuram, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '23.2172127',
                'lng' => '91.4455226',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ফুলগাজী থানা, ফেনী',
                'name_en' => 'Fulgazi Police Station, Feni',
                'phone' => '01320-113080',
                'address' => 'Fulgazi, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '23.149899',
                'lng' => '91.4308645',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
