<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Moulvibazar;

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
                'name_bn' => 'মৌলভীবাজার ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Moulvibazar Fire Service & Civil Defence Station',
                'phone' => '01901-023657',
                'address' => 'Moulvibazar Sadar, Moulvibazar',
                'division' => 'Sylhet',
                'district' => 'Moulvibazar',
                'lat' => '24.482532',
                'lng' => '91.7659039',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
