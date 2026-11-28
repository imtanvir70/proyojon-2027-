<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chandpur;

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
                'name_bn' => 'চাঁদপুর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন (উত্তর)',
                'name_en' => 'Chandpur North Fire Service & Civil Defence Station',
                'phone' => '01901-021755',
                'address' => 'Chandpur Sadar, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.2281641',
                'lng' => '90.6651131',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'ফায়ার সার্ভিস ও সিভিল ডিফেন্স জেলা কার্যালয়, চাঁদপুর',
                'name_en' => 'Fire Service & Civil Defence District Office, Chandpur',
                'phone' => '02-334485003',
                'address' => 'Chandpur Sadar, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.2284189',
                'lng' => '90.6651141',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'চাঁদপুর দক্ষিণ ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Chandpur South Fire Service & Civil Defence Station',
                'phone' => '01901-021757',
                'address' => 'Chandpur South, Chandpur',
                'division' => 'Chattogram',
                'district' => 'Chandpur',
                'lat' => '23.2263858',
                'lng' => '90.6438047',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
