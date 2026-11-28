<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Comilla;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'কুমিল্লা মেডিকেল কলেজ হাসপাতাল',
                'name_en' => 'Comilla Medical College Hospital',
                'phone' => '02-334405562',
                'address' => 'Kuchaitoli, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.4515975',
                'lng' => '91.2022664',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
