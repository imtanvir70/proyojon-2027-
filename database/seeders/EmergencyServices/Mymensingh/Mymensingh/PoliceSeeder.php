<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Mymensingh;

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
                'name_bn' => 'কোতোয়ালী মডেল থানা, ময়মনসিংহ',
                'name_en' => 'Kotwali Model Police Station, Mymensingh',
                'phone' => '01320-103191',
                'address' => 'Mymensingh Sadar, Mymensingh',
                'division' => 'Mymensingh',
                'district' => 'Mymensingh',
                'lat' => '24.7576475',
                'lng' => '90.4123025',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
