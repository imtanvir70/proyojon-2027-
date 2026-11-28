<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Kishoreganj;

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
                'name_bn' => 'কিশোরগঞ্জ সদর ফায়ার স্টেশন',
                'name_en' => 'Kishoreganj Sadar Fire Station',
                'phone' => '01901-021073',
                'address' => 'Eshakha Road, Akhrabazar, Kishoreganj - 2300',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.436166',
                'lng' => '90.7787831',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
