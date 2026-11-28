<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Gopalganj;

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
                'name_bn' => 'কাশিয়ানী থানা',
                'name_en' => 'Kashiani Police Station',
                'phone' => '01320-099433',
                'address' => 'Bhatiapara-Kashiani Road, Kashiani, Gopalganj - 8130',
                'division' => 'Dhaka',
                'district' => 'Gopalganj',
                'lat' => '23.236837',
                'lng' => '89.7172129',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
