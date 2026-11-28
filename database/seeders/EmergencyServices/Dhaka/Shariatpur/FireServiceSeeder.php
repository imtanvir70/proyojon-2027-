<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Shariatpur;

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
                'name_bn' => 'জাজিরা ফায়ার স্টেশন',
                'name_en' => 'Zajira Fire Station',
                'phone' => '01901-021066',
                'address' => 'Zajira-Shariatpur Road, Zajira, Shariatpur - 8020',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.3277492',
                'lng' => '90.3032202',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
