<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Pabna;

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
                'name_bn' => 'পাবনা ২৫০ শয্যা জেনারেল হাসপাতাল (সদর হাসপাতাল)',
                'name_en' => 'Pabna 250 Bed General Hospital (Sadar Hospital)',
                'phone' => '01730-324813',
                'address' => 'Pabna Sadar, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '24.0166141',
                'lng' => '89.2447365',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'বেড়া উপজেলা স্বাস্থ্য কমপ্লেক্স, পাবনা',
                'name_en' => 'Bera Upazila Health Complex, Pabna',
                'phone' => '01730-324690',
                'address' => 'Bera, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '24.077227',
                'lng' => '89.614898',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
