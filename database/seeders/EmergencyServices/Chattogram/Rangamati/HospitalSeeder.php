<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Rangamati;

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
                'name_bn' => 'রাঙ্গামাটি জেনারেল হাসপাতাল',
                'name_en' => 'Rangamati General Hospital',
                'phone' => '01710-604020',
                'address' => 'Rangamati Sadar, Rangamati',
                'division' => 'Chattogram',
                'district' => 'Rangamati',
                'lat' => '22.6578294',
                'lng' => '92.1692528',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
