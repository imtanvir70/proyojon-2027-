<?php

namespace Database\Seeders\EmergencyServices\Khulna\Kushtia;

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
                'name_bn' => 'কুষ্টিয়া সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Kushtia Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022877',
                'address' => 'Kushtia Sadar, Kushtia',
                'division' => 'Khulna',
                'district' => 'Kushtia',
                'lat' => '23.9093985',
                'lng' => '89.1258857',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
