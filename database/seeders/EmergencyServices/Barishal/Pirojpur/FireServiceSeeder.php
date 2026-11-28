<?php

namespace Database\Seeders\EmergencyServices\Barishal\Pirojpur;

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
                'name_bn' => 'পিরোজপুর সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Pirojpur Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023904',
                'address' => 'Pirojpur Sadar, Pirojpur',
                'division' => 'Barishal',
                'district' => 'Pirojpur',
                'lat' => '22.5792912',
                'lng' => '89.9871781',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
