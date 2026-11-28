<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Bogura;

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
                'name_bn' => 'বগুড়া ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Bogura Fire Service & Civil Defence Station',
                'phone' => '01901-022381',
                'address' => 'Bogura Sadar, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8312026',
                'lng' => '89.3761068',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সোনাতলা ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Sonatola Fire Service & Civil Defence Station',
                'phone' => '01901-022410',
                'address' => 'Sonatola, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '25.0442708',
                'lng' => '89.4909159',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সারিয়াকান্দি ফায়ার সার্ভিস স্টেশন, বগুড়া',
                'name_en' => 'Sariakandi Fire Service Station, Bogura',
                'phone' => '01901-022403',
                'address' => 'Sariakandi, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8822233',
                'lng' => '89.5466027',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'নন্দীগ্রাম ফায়ার সার্ভিস স্টেশন, বগুড়া',
                'name_en' => 'Nandigram Fire Service Station, Bogura',
                'phone' => '01901-022396',
                'address' => 'Nandigram, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.6474194',
                'lng' => '89.240354',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
