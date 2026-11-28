<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Mymensingh;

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
                'name_bn' => 'ময়মনসিংহ ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Mymensingh Fire Service & Civil Defence Station',
                'phone' => '01901-024217',
                'address' => 'Mymensingh Sadar, Mymensingh',
                'division' => 'Mymensingh',
                'district' => 'Mymensingh',
                'lat' => '24.722179',
                'lng' => '90.4006641',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
