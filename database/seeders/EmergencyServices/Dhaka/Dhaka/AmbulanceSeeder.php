<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Dhaka;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class AmbulanceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'আল-মারকাজুল ইসলামী অ্যাম্বুলেন্স সার্ভিস',
                'name_en' => 'Al-Markazul Islami Ambulance Service',
                'phone' => '01995-559999',
                'address' => '21/17 Babar Road, Mohammadpur, Dhaka - 1207',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7708738',
                'lng' => '90.3666821',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'আল-আমিন অ্যাম্বুলেন্স সার্ভিস',
                'name_en' => 'Al Amin Ambulance Service',
                'phone' => '01789-595813',
                'address' => '43/R/5 Panthapath, Dhaka - 1205',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7505356',
                'lng' => '90.3900843',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'আদ্-দ্বীন হাসপাতাল অ্যাম্বুলেন্স সার্ভিস',
                'name_en' => 'Ad-din Hospital Ambulance Service',
                'phone' => '01713-488411',
                'address' => '2 Bara Moghbazar, Outer Circular Road, Dhaka - 1217',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7488457',
                'lng' => '90.4052352',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'সেন্ট্রাল হসপিটাল অ্যাম্বুলেন্স',
                'name_en' => 'Central Hospital Ambulance',
                'phone' => '01733-972986',
                'address' => 'House 2, Road 5, Green Road, Dhanmondi, Dhaka - 1205',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7433306',
                'lng' => '90.3841799',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'ইব্রাহিম কার্ডিয়াক অ্যাম্বুলেন্স সার্ভিস',
                'name_en' => 'Ibrahim Cardiac Ambulance Service',
                'phone' => '01713-003004',
                'address' => '122 Kazi Nazrul Islam Avenue, Shahbagh, Dhaka - 1000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7391345',
                'lng' => '90.3964427',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'ইসলামী ব্যাংক সেন্ট্রাল হাসপাতাল অ্যাম্বুলেন্স (কাকরাইল)',
                'name_en' => 'Islami Bank Central Hospital Ambulance, Kakrail',
                'phone' => '02-9360331',
                'address' => '30 Anjuman Mofidul Islam Road, Kakrail, Dhaka - 1000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7375744',
                'lng' => '90.4098236',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'ইসলামী ব্যাংক হাসপাতাল অ্যাম্বুলেন্স (মিরপুর)',
                'name_en' => 'Islami Bank Hospital Ambulance, Mirpur',
                'phone' => '01786-073455',
                'address' => 'Plot 31, Block D, Section 11, Mirpur, Dhaka - 1216',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.8195104',
                'lng' => '90.3654856',
                'is_active' => 1,
            ],
            [
                'type' => 'ambulance',
                'sector' => 'private',
                'name_bn' => 'ইসলামী ব্যাংক হাসপাতাল অ্যাম্বুলেন্স (মতিঝিল)',
                'name_en' => 'Islami Bank Hospital Ambulance, Motijheel',
                'phone' => '01923-820100',
                'address' => '24/B Outer Circular Road, Motijheel, Dhaka - 1217',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'lat' => '23.7418769',
                'lng' => '90.4174733',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
