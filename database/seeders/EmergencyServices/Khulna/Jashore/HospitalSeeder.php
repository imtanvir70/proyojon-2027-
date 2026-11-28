<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jashore;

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
                'name_bn' => 'যশোর ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Jashore 250-Bed General Hospital',
                'phone' => '01701-248224',
                'address' => 'Hospital Road, Jashore',
                'division' => 'Khulna',
                'district' => 'Jashore',
                'lat' => '23.1689124',
                'lng' => '89.2090257',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'কুইন্স হাসপাতাল প্রা. লি., যশোর',
                'name_en' => 'Queens Hospital Pvt. Ltd., Jashore',
                'phone' => '01716-016650',
                'address' => 'Jail Road, Jashore',
                'division' => 'Khulna',
                'district' => 'Jashore',
                'lat' => '23.1683418',
                'lng' => '89.211389',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
