<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Noakhali;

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
                'name_bn' => 'সেনবাগ উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Senbagh Upazila Health Complex',
                'phone' => '01730-324864',
                'address' => 'Senbagh, Noakhali',
                'division' => 'Chattogram',
                'district' => 'Noakhali',
                'lat' => '22.9956182',
                'lng' => '91.2327521',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'চাটখিল উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Chatkhil Upazila Health Complex',
                'phone' => '01701-248466',
                'address' => 'Chatkhil, Noakhali',
                'division' => 'Chattogram',
                'district' => 'Noakhali',
                'lat' => '23.0601569',
                'lng' => '90.969302',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
