<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Noakhali;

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
                'name_bn' => 'কোম্পানীগঞ্জ থানা, নোয়াখালী',
                'name_en' => 'Companiganj Police Station, Noakhali',
                'phone' => '01320-111085',
                'address' => 'Basurhat, Companiganj, Noakhali',
                'division' => 'Chattogram',
                'district' => 'Noakhali',
                'lat' => '22.8716833',
                'lng' => '91.2774314',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
