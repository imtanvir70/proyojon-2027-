<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Bogura;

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
                'name_bn' => 'সোনাতলা থানা, বগুড়া',
                'name_en' => 'Sonatola Police Station, Bogura',
                'phone' => '01320-126653',
                'address' => 'Sonatola, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '25.0374857',
                'lng' => '89.5016045',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সারিয়াকান্দি থানা, বগুড়া',
                'name_en' => 'Sariakandi Police Station, Bogura',
                'phone' => '01320-126705',
                'address' => 'Sariakandi, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8883297',
                'lng' => '89.5694105',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গাবতলী মডেল থানা, বগুড়া',
                'name_en' => 'Gabtali Model Police Station, Bogura',
                'phone' => '01320-126679',
                'address' => 'Gabtali, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8796451',
                'lng' => '89.4490665',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'শাজাহানপুর থানা, বগুড়া',
                'name_en' => 'Shajahanpur Police Station, Bogura',
                'phone' => '01320-126877',
                'address' => 'Shajahanpur, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.7761498',
                'lng' => '89.3946329',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'নন্দীগ্রাম থানা, বগুড়া',
                'name_en' => 'Nandigram Police Station, Bogura',
                'phone' => '01320-126851',
                'address' => 'Nandigram, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.6457232',
                'lng' => '89.2495781',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ধুনট থানা, বগুড়া',
                'name_en' => 'Dhunat Police Station, Bogura',
                'phone' => '01320-126825',
                'address' => 'Dhunat, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.6902936',
                'lng' => '89.5325445',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
