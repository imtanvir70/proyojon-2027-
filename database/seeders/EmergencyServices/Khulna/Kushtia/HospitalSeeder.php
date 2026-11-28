<?php

namespace Database\Seeders\EmergencyServices\Khulna\Kushtia;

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
                'name_bn' => 'কুষ্টিয়া ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Kushtia 250-Bed General Hospital',
                'phone' => '01717-077871',
                'address' => 'Kushtia Sadar, Kushtia',
                'division' => 'Khulna',
                'district' => 'Kushtia',
                'lat' => '23.9001724',
                'lng' => '89.1243002',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
