<?php

namespace Database\Seeders\EmergencyServices\Barishal\Patuakhali;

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
                'name_bn' => 'পটুয়াখালী সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Patuakhali Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023994',
                'address' => 'Patuakhali Sadar, Patuakhali',
                'division' => 'Barishal',
                'district' => 'Patuakhali',
                'lat' => '22.3639436',
                'lng' => '90.3318436',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
