<?php

namespace Database\Seeders\EmergencyServices\Barishal\Jhalokati;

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
                'name_bn' => 'ঝালকাঠি সদর হাসপাতাল',
                'name_en' => 'Jhalokati Sadar Hospital',
                'phone' => '01701-248191',
                'address' => 'Jhalokati Sadar, Jhalokati',
                'division' => 'Barishal',
                'district' => 'Jhalokati',
                'lat' => '22.6438685',
                'lng' => '90.20631',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
