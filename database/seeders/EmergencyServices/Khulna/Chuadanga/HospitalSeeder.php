<?php

namespace Database\Seeders\EmergencyServices\Khulna\Chuadanga;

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
                'name_bn' => 'চুয়াডাঙ্গা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Chuadanga General (Sadar) Hospital',
                'phone' => '01712-945343',
                'address' => 'Chuadanga Sadar, Chuadanga',
                'division' => 'Khulna',
                'district' => 'Chuadanga',
                'lat' => '23.6356794',
                'lng' => '88.8473986',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
