<?php

namespace Database\Seeders\EmergencyServices\Barishal\Patuakhali;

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
                'name_bn' => 'পটুয়াখালী ২৫০ শয্যা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Patuakhali 250-Bed General (Sadar) Hospital',
                'phone' => '01701-248192',
                'address' => 'Patuakhali Sadar, Patuakhali',
                'division' => 'Barishal',
                'district' => 'Patuakhali',
                'lat' => '22.3620187',
                'lng' => '90.3345063',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
