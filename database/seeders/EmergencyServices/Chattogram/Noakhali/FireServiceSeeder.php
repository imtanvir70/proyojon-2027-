<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Noakhali;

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
                'name_bn' => 'মাইজদী (নোয়াখালী) ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Maijdee (Noakhali) Fire Service Station',
                'phone' => '01814-921927',
                'address' => 'Maijdee, Noakhali',
                'division' => 'Chattogram',
                'district' => 'Noakhali',
                'lat' => '22.8733559',
                'lng' => '91.0958643',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
