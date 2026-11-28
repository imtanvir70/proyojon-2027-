<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Habiganj;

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
                'name_bn' => 'হবিগঞ্জ ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Habiganj 250-Bed District Sadar Hospital',
                'phone' => '01730-324817',
                'address' => 'Habiganj Sadar, Habiganj',
                'division' => 'Sylhet',
                'district' => 'Habiganj',
                'lat' => '24.3735429',
                'lng' => '91.4176425',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'দ্য ল্যাব এইড হাসপাতাল, হবিগঞ্জ',
                'name_en' => 'The Lab Aid Hospital, Habiganj',
                'phone' => '01710-662996',
                'address' => 'Habiganj Sadar, Habiganj',
                'division' => 'Sylhet',
                'district' => 'Habiganj',
                'lat' => '24.3723066',
                'lng' => '91.4137366',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
