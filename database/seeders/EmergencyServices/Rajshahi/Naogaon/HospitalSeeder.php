<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Naogaon;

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
                'name_bn' => 'নওগাঁ ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Naogaon 250-Bed District Sadar Hospital',
                'phone' => '01730-324810',
                'address' => 'Naogaon Sadar, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '24.8229356',
                'lng' => '88.9384476',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
