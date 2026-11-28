<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Khagrachhari;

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
                'name_bn' => 'খাগড়াছড়ি সদর ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Khagrachhari Sadar Fire Service Station',
                'phone' => '01901-021661',
                'address' => 'Khagrachhari Sadar, Khagrachhari',
                'division' => 'Chattogram',
                'district' => 'Khagrachhari',
                'lat' => '23.1080867',
                'lng' => '91.9704709',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
