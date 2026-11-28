<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sunamganj;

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
                'name_bn' => 'সুনামগঞ্জ সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Sunamganj Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023605',
                'address' => 'Shologhar, Sunamganj',
                'division' => 'Sylhet',
                'district' => 'Sunamganj',
                'lat' => '25.0708719',
                'lng' => '91.4093372',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
