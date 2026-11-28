<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Rangpur;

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
                'name_bn' => 'কোতোয়ালী থানা, রংপুর',
                'name_en' => 'Kotwali Police Station, Rangpur',
                'phone' => '01320-131381',
                'address' => 'Rangpur Sadar, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.7478166',
                'lng' => '89.2503669',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'বদরগঞ্জ থানা, রংপুর',
                'name_en' => 'Badarganj Police Station, Rangpur',
                'phone' => '01320-131433',
                'address' => 'Badarganj, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.675592',
                'lng' => '89.0555709',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'মিঠাপুকুর থানা, রংপুর',
                'name_en' => 'Mithapukur Police Station, Rangpur',
                'phone' => '01320-131485',
                'address' => 'Mithapukur, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.5736426',
                'lng' => '89.2734968',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পীরগঞ্জ থানা, রংপুর',
                'name_en' => 'Pirganj Police Station, Rangpur',
                'phone' => '01320-131511',
                'address' => 'Pirganj, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.4177049',
                'lng' => '89.3041036',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'তারাগঞ্জ থানা, রংপুর',
                'name_en' => 'Taraganj Police Station, Rangpur',
                'phone' => '01320-131459',
                'address' => 'Taraganj, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.8150896',
                'lng' => '89.009172',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
