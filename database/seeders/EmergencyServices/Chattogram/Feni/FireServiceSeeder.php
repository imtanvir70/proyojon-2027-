<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Feni;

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
                'name_bn' => 'সোনাগাজী ফায়ার সার্ভিস স্টেশন, ফেনী',
                'name_en' => 'Sonagazi Fire Service Station, Feni',
                'phone' => '03325-76044',
                'address' => 'Sonagazi, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '22.8595123',
                'lng' => '91.3947859',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
