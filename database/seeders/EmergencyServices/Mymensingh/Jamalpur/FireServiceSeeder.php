<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Jamalpur;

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
                'name_bn' => 'জামালপুর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Jamalpur Fire Service & Civil Defence Station',
                'phone' => '01901-024275',
                'address' => 'Jamalpur Sadar, Jamalpur',
                'division' => 'Mymensingh',
                'district' => 'Jamalpur',
                'lat' => '24.9213043',
                'lng' => '89.9513439',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
