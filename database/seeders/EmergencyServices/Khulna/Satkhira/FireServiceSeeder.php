<?php

namespace Database\Seeders\EmergencyServices\Khulna\Satkhira;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class FireServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সাতক্ষীরা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Satkhira Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022796',
                'address' => 'Satkhira Sadar, Satkhira',
                'division' => 'Khulna',
                'district' => 'Satkhira',
                'lat' => '22.7077748',
                'lng' => '89.0772895',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
