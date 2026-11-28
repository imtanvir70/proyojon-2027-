<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Narsingdi;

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
                'name_bn' => 'নরসিংদী সদর হাসপাতাল',
                'name_en' => 'Narsingdi Sadar Hospital',
                'phone' => '01730-324787',
                'address' => 'Narsingdi-Raipura Road, Narsingdi - 1602',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '23.9201435',
                'lng' => '90.7184538',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => '১০০ শয্যা বিশিষ্ট জেলা হাসপাতাল, নরসিংদী',
                'name_en' => '100 Bed District Hospital Narsingdi',
                'phone' => '02-9463517',
                'address' => 'Dhaka-Sylhet Highway, Narsingdi - 1600',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '23.9297554',
                'lng' => '90.7027687',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শিবপুর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Shibpur Upazila Health Complex',
                'phone' => '01730-324538',
                'address' => 'Hospital Road, Shibpur, Narsingdi - 1620',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '24.0372456',
                'lng' => '90.7325735',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'হযরত শাহজালাল জেনারেল হাসপাতাল',
                'name_en' => 'Hazrat Shahjalal General Hospital',
                'phone' => '01712-849124',
                'address' => 'Dhaka-Sylhet Highway, Narsingdi - 1600',
                'division' => 'Dhaka',
                'district' => 'Narsingdi',
                'lat' => '23.9278126',
                'lng' => '90.7018607',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
