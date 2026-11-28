<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Rajshahi;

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
                'name_bn' => 'বোয়ালিয়া মডেল থানা, রাজশাহী',
                'name_en' => 'Boalia Model Police Station, Rajshahi',
                'phone' => '01320-061499',
                'address' => 'Boalia, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.3650372',
                'lng' => '88.6042272',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মতিহার থানা, রাজশাহী',
                'name_en' => 'Motihar Police Station, Rajshahi',
                'phone' => '01320-061623',
                'address' => 'Motihar, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.3604718',
                'lng' => '88.6281129',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কাশিয়াডাঙ্গা থানা, রাজশাহী',
                'name_en' => 'Kashiadanga Police Station, Rajshahi',
                'phone' => '01320-061889',
                'address' => 'Kashiadanga, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.3811677',
                'lng' => '88.5526813',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মোহনপুর মডেল থানা, রাজশাহী',
                'name_en' => 'Mohanpur Model Police Station, Rajshahi',
                'phone' => '01320-122646',
                'address' => 'Mohanpur, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.5473863',
                'lng' => '88.6465934',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গোদাগাড়ী মডেল থানা, রাজশাহী',
                'name_en' => 'Godagari Model Police Station, Rajshahi',
                'phone' => '01320-122594',
                'address' => 'Godagari, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.466418',
                'lng' => '88.3186072',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
