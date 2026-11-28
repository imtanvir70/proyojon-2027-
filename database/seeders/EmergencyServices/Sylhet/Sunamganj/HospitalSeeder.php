<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sunamganj;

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
                'name_bn' => 'সুনামগঞ্জ ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Sunamganj 250-Bed District Sadar Hospital',
                'phone' => '02-996600980',
                'address' => 'Sunamganj Sadar, Sunamganj',
                'division' => 'Sylhet',
                'district' => 'Sunamganj',
                'lat' => '25.0651231',
                'lng' => '91.410647',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
