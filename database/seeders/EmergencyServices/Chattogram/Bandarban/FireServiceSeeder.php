<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Bandarban;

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
                'name_bn' => 'ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন, বান্দরবান',
                'name_en' => 'Bandarban Fire Service & Civil Defence Station',
                'phone' => '01550-601761',
                'address' => 'Bandarban Sadar, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '22.1947519',
                'lng' => '92.2230433',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
