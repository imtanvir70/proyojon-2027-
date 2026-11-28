<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Gazipur;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class FireServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'জয়দেবপুর ফায়ার স্টেশন (গাজীপুর সদর)',
                'name_en' => 'Joydebpur Fire Station, Gazipur',
                'phone' => '01901-020868',
                'address' => 'Dhaka City Bypass, Chandona, Kodda, Gazipur - 1700',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.977322',
                'lng' => '90.3770116',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'টঙ্গী ফায়ার স্টেশন',
                'name_en' => 'Tongi Fire Station',
                'phone' => '01901-020866',
                'address' => 'Modhumita Road, Cherag Ali, Tongi, Gazipur - 1710',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.889947',
                'lng' => '90.4022365',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কালিয়াকৈর ফায়ার স্টেশন',
                'name_en' => 'Kaliakair Fire Station',
                'phone' => '01901-020892',
                'address' => 'Chandra, Kaliakair, Gazipur - 1750',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.0604755',
                'lng' => '90.223707',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কোনাবাড়ী মডার্ণ ফায়ার স্টেশন',
                'name_en' => 'Konabari Modern Fire Station',
                'phone' => '01901-020878',
                'address' => 'Dhaka-Tangail Highway, Konabari, Gazipur - 1751',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.0092999',
                'lng' => '90.3100887',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কাপাসিয়া ফায়ার স্টেশন',
                'name_en' => 'Kapasia Fire Station',
                'phone' => '01901-020898',
                'address' => 'Monohordi-Kapasia Road, Kapasia, Gazipur',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.1188536',
                'lng' => '90.5676071',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
