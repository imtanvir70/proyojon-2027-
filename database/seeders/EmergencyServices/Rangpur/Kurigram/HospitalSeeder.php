<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Kurigram;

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
                'name_bn' => 'কুড়িগ্রাম ২৫০ শয্যা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Kurigram 250-Bed General (Sadar) Hospital',
                'phone' => '01701-248241',
                'address' => 'Kurigram Sadar, Kurigram',
                'division' => 'Rangpur',
                'district' => 'Kurigram',
                'lat' => '25.8083678',
                'lng' => '89.6451388',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
