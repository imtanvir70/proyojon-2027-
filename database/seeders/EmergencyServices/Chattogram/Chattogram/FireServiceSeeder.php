<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chattogram;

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
                'name_bn' => 'আগ্রাবাদ ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Agrabad Fire Service & Civil Defence Station',
                'phone' => '01719-992670',
                'address' => 'Agrabad, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3354239',
                'lng' => '91.8131908',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'চন্দনপুরা ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Chandanpura Fire Service Station',
                'phone' => '031-619575',
                'address' => 'Chandanpura, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3499469',
                'lng' => '91.8387401',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সিইপিজেড ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'CEPZ Fire Service Station',
                'phone' => '01818-105624',
                'address' => 'CEPZ, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.2928911',
                'lng' => '91.781137',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সীতাকুণ্ড ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Sitakunda Fire Service Station',
                'phone' => '01901-021589',
                'address' => 'Sitakunda, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.607786',
                'lng' => '91.6653109',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'পটিয়া ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Patiya Fire Service Station',
                'phone' => '01901-021601',
                'address' => 'Patiya, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.290646',
                'lng' => '91.9851006',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কুমিরা ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Kumira Fire Service Station',
                'phone' => '03042-51213',
                'address' => 'Kumira, Sitakunda, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.5273431',
                'lng' => '91.7028507',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'লামারবাজার ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Lamarbazar Fire Service Station',
                'phone' => '031-630233',
                'address' => 'Lamarbazar, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3353992',
                'lng' => '91.8503908',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সাতকানিয়া ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Satkania Fire Service Station',
                'phone' => '03036-56500',
                'address' => 'Satkania, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.0978074',
                'lng' => '92.0740661',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
