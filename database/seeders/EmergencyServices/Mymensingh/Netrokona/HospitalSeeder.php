<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Netrokona;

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
                'name_bn' => 'নেত্রকোণা জেলা সদর হাসপাতাল',
                'name_en' => 'Netrokona District Sadar Hospital',
                'phone' => '01730-324788',
                'address' => 'Netrokona Sadar, Netrokona',
                'division' => 'Mymensingh',
                'district' => 'Netrokona',
                'lat' => '24.8717249',
                'lng' => '90.7321918',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
