<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Tangail;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'কুমুদিনী হাসপাতাল (মির্জাপুর)',
                'name_en' => 'Kumudini Hospital, Mirzapur',
                'phone' => '02-7633545',
                'address' => 'Mirzapur, Tangail - 1940',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.0974792',
                'lng' => '90.093821',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'মধুপুর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Madhupur Upazila Health Complex',
                'phone' => '01730-324567',
                'address' => 'Dhaka - Jamalpur Hwy, Madhupur, Tangail - 1996',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.6088738',
                'lng' => '90.0259569',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'নাগরপুর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Nagarpur Upazila Health Complex',
                'phone' => '01730-324568',
                'address' => 'Nagarpur, Tangail - 1936',
                'division' => 'Dhaka',
                'district' => 'Tangail',
                'lat' => '24.0507025',
                'lng' => '89.8738267',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
