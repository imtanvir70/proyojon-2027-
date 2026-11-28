<?php

namespace Database\Seeders\EmergencyServices\Chattogram\CoxsBazar;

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
                'name_bn' => 'কক্সবাজার ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => "Cox's Bazar Fire Service & Civil Defence Station",
                'phone' => '01901-021607',
                'address' => "Cox's Bazar Sadar, Cox's Bazar",
                'division' => 'Chattogram',
                'district' => "Cox's Bazar",
                'lat' => '21.4433165',
                'lng' => '91.9777492',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কক্সবাজার ফায়ার সার্ভিস ও সিভিল ডিফেন্স (জেলা কার্যালয়)',
                'name_en' => "Cox's Bazar Fire Service & Civil Defence (District Office)",
                'phone' => '02-333347004',
                'address' => "Link Road / Sadar, Cox's Bazar",
                'division' => 'Chattogram',
                'district' => "Cox's Bazar",
                'lat' => '21.432171',
                'lng' => '91.975307',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
