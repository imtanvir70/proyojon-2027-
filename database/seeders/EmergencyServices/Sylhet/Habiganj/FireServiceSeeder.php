<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Habiganj;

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
                'name_bn' => 'হবিগঞ্জ ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Habiganj Fire Service & Civil Defence Station',
                'phone' => '01901-023677',
                'address' => 'Habiganj Sadar, Habiganj',
                'division' => 'Sylhet',
                'district' => 'Habiganj',
                'lat' => '24.3705442',
                'lng' => '91.4162345',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
