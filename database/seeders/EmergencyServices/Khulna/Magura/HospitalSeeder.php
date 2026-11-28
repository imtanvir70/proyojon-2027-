<?php

namespace Database\Seeders\EmergencyServices\Khulna\Magura;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'মাগুরা ২৫০ শয্যা সদর হাসপাতাল',
                'name_en' => 'Magura 250-Bed Sadar Hospital',
                'phone' => '01701-248228',
                'address' => 'Magura Sadar, Magura',
                'division' => 'Khulna',
                'district' => 'Magura',
                'lat' => '23.4863527',
                'lng' => '89.4217504',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
