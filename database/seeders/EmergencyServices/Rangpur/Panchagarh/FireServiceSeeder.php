<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Panchagarh;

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
                'name_bn' => 'পঞ্চগড় সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Panchagarh Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023297',
                'address' => 'Panchagarh Sadar, Panchagarh',
                'division' => 'Rangpur',
                'district' => 'Panchagarh',
                'lat' => '26.3478708',
                'lng' => '88.5585205',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
