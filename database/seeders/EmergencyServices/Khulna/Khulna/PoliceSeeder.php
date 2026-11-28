<?php

namespace Database\Seeders\EmergencyServices\Khulna\Khulna;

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
                'name_bn' => 'খুলনা সদর (কোতোয়ালী) থানা',
                'name_en' => 'Khulna Sadar (Kotowali) Police Station',
                'phone' => '01320-058382',
                'address' => 'Kotowali, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8171427',
                'lng' => '89.564834',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সোনাডাঙ্গা মডেল থানা, খুলনা',
                'name_en' => 'Sonadanga Model Police Station, Khulna',
                'phone' => '01320-058409',
                'address' => 'Sonadanga, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8160088',
                'lng' => '89.5437543',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'খালিশপুর থানা, খুলনা',
                'name_en' => 'Khalishpur Police Station, Khulna',
                'phone' => '01320-058512',
                'address' => 'Khalishpur, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8492173',
                'lng' => '89.5411553',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'দিঘলিয়া থানা, খুলনা',
                'name_en' => 'Dighalia Police Station, Khulna',
                'phone' => '01713-374104',
                'address' => 'Dighalia, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8907078',
                'lng' => '89.5344141',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
