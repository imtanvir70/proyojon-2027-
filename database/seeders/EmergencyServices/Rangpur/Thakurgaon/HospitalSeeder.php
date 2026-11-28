<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Thakurgaon;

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
                'name_bn' => 'ঠাকুরগাঁও ২৫০ শয্যা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Thakurgaon 250-Bed General (Sadar) Hospital',
                'phone' => '01701-248245',
                'address' => 'Thakurgaon Sadar, Thakurgaon',
                'division' => 'Rangpur',
                'district' => 'Thakurgaon',
                'lat' => '26.0305929',
                'lng' => '88.4758423',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
