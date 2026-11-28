<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Rangamati;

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
                'name_bn' => 'রাঙ্গামাটি সদর ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Rangamati Sadar Fire Service Station',
                'phone' => '01820-326200',
                'address' => 'Rangamati Sadar, Rangamati',
                'division' => 'Chattogram',
                'district' => 'Rangamati',
                'lat' => '22.6493249',
                'lng' => '92.1849708',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
