<?php

namespace Database\Seeders\EmergencyServices\Khulna\Satkhira;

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
                'name_bn' => 'সাতক্ষীরা সদর (জেনারেল) হাসপাতাল',
                'name_en' => 'Satkhira Sadar (General) Hospital',
                'phone' => '01730-324802',
                'address' => 'Satkhira Sadar, Satkhira',
                'division' => 'Khulna',
                'district' => 'Satkhira',
                'lat' => '22.7225445',
                'lng' => '89.0686197',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'সিডিসি চেস্ট হাসপাতাল, সাতক্ষীরা',
                'name_en' => 'CDC Chest Hospital, Satkhira',
                'phone' => '01917-550026',
                'address' => 'Satkhira Sadar, Satkhira',
                'division' => 'Khulna',
                'district' => 'Satkhira',
                'lat' => '22.6911591',
                'lng' => '89.0761335',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
