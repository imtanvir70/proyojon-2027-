<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria;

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
                'name_bn' => 'আশুগঞ্জ উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Ashuganj Upazila Health Complex',
                'phone' => '01769-957374',
                'address' => 'Ashuganj, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '24.0296206',
                'lng' => '91.0070997',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'সরাইল উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Sarail Upazila Health Complex',
                'phone' => '01913-129628',
                'address' => 'Sarail, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '24.0711405',
                'lng' => '91.1182935',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'নাসিরনগর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Nasirnagar Upazila Health Complex',
                'phone' => '01701-248402',
                'address' => 'Nasirnagar, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '24.1940443',
                'lng' => '91.1962986',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'নবীনগর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Nabinagar Upazila Health Complex',
                'phone' => '01701-248401',
                'address' => 'Nabinagar, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '23.8862864',
                'lng' => '90.9676658',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
