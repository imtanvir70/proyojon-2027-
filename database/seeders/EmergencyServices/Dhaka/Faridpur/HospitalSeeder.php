<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Faridpur;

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
                'name_bn' => 'ফরিদপুর মেডিকেল কলেজ হাসপাতাল',
                'name_en' => 'Faridpur Medical College Hospital',
                'phone' => '01715-012961',
                'address' => 'Faridpur-Bhanga Highway, Faridpur',
                'division' => 'Dhaka',
                'district' => 'Faridpur',
                'lat' => '23.5881291',
                'lng' => '89.8352581',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'ভাঙ্গা উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Bhanga Upazila Health Complex',
                'phone' => '01701-248488',
                'address' => 'Faridpur-Bhanga Highway, Bhanga, Faridpur - 7830',
                'division' => 'Dhaka',
                'district' => 'Faridpur',
                'lat' => '23.3821523',
                'lng' => '89.9800209',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
