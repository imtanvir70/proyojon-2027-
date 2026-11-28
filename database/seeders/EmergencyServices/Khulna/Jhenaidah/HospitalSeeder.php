<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jhenaidah;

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
                'name_bn' => 'ঝিনাইদহ ২৫০ শয্যা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Jhenaidah 250-Bed General (Sadar) Hospital',
                'phone' => '01701-248225',
                'address' => 'Jhenaidah Sadar, Jhenaidah',
                'division' => 'Khulna',
                'district' => 'Jhenaidah',
                'lat' => '23.5305',
                'lng' => '89.1725306',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
