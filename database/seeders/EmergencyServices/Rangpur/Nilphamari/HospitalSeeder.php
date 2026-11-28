<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Nilphamari;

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
                'name_bn' => 'নীলফামারী ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Nilphamari 250-Bed General Hospital',
                'phone' => '01701-248243',
                'address' => 'Nilphamari Sadar, Nilphamari',
                'division' => 'Rangpur',
                'district' => 'Nilphamari',
                'lat' => '25.9306735',
                'lng' => '88.8453772',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'ডিমলা উপজেলা স্বাস্থ্য কমপ্লেক্স, নীলফামারী',
                'name_en' => 'Dimla Upazila Health Complex, Nilphamari',
                'phone' => '01730-324683',
                'address' => 'Dimla, Nilphamari',
                'division' => 'Rangpur',
                'district' => 'Nilphamari',
                'lat' => '26.1563388',
                'lng' => '88.9249713',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
