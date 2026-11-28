<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Sherpur;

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
                'name_bn' => '২৫০ শয্যা বিশিষ্ট জেলা সদর হাসপাতাল, শেরপুর',
                'name_en' => '250-Bed District Sadar Hospital, Sherpur',
                'phone' => '01730-324791',
                'address' => 'Narayanpur, Sherpur Sadar, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.01839',
                'lng' => '90.0250632',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'শেরপুর ডক্টরস হাসপাতাল',
                'name_en' => 'Sherpur Doctors Hospital',
                'phone' => '01772-226665',
                'address' => 'Sajbarkhila, Sherpur Town, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.0269453',
                'lng' => '90.0146311',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'শেরপুর এভার কেয়ার হাসপাতাল',
                'name_en' => 'Sherpur Ever Care Hospital',
                'phone' => '01891-773078',
                'address' => 'Hospital Road, Narayanpur, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.0195625',
                'lng' => '90.0190625',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'শেরপুর ইউনাইটেড (প্রা.) হাসপাতাল',
                'name_en' => 'Sherpur United (Pvt.) Hospital',
                'phone' => '01907-088200',
                'address' => 'Kalir Bazar, Bottala, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.0210915',
                'lng' => '90.017309',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
