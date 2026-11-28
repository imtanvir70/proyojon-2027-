<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Gazipur;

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
                'name_bn' => 'শহীদ তাজউদ্দীন আহমদ মেডিকেল কলেজ হাসপাতাল',
                'name_en' => 'Shaheed Tajuddin Ahmad Medical College Hospital',
                'phone' => '01730-324777',
                'address' => 'Chhayabithi, Joydebpur, Gazipur - 1700',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.0097257',
                'lng' => '90.4236421',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শহীদ আহসান উল্লাহ মাস্টার জেনারেল হাসপাতাল (টঙ্গী)',
                'name_en' => 'Shaheed Ahsan Ullah Master General Hospital, Tongi',
                'phone' => '01730-324821',
                'address' => 'Cherag Ali, Tongi, Gazipur - 1710',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.8935476',
                'lng' => '90.4030017',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শ্রীপুর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Sreepur Upazila Health Complex',
                'phone' => '01730-324482',
                'address' => 'Sreepur, Gazipur - 1740',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.2005371',
                'lng' => '90.4785541',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'তাইরুন্নেছা মেমোরিয়াল মেডিকেল কলেজ ও হাসপাতাল',
                'name_en' => 'Tairunnessa Memorial Medical College & Hospital',
                'phone' => '01914-213134',
                'address' => 'Kunia, Gazipura, Tongi, Gazipur - 1712',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.930253',
                'lng' => '90.3889222',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
