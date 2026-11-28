<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Jamalpur;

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
                'name_bn' => '২৫০ শয্যা জামালপুর জেনারেল হাসপাতাল',
                'name_en' => '250-Bed Jamalpur General Hospital',
                'phone' => '01701-248208',
                'address' => 'Jamalpur Sadar, Jamalpur',
                'division' => 'Mymensingh',
                'district' => 'Jamalpur',
                'lat' => '24.9412434',
                'lng' => '89.9341812',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'জামালপুর সেন্ট্রাল হাসপাতাল লিমিটেড',
                'name_en' => 'Jamalpur Central Hospital Limited',
                'phone' => '01746-023077',
                'address' => 'Amlapara, Medical Road, Jamalpur',
                'division' => 'Mymensingh',
                'district' => 'Jamalpur',
                'lat' => '24.9332852',
                'lng' => '89.9422072',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'হযরত শাহজামাল (রহ.) জেনারেল হাসপাতাল লিমিটেড, জামালপুর',
                'name_en' => 'Hazrat Shahjamal (R.A) General Hospital Ltd, Jamalpur',
                'phone' => '01703-429851',
                'address' => 'Pach Rastar Mor, Noyapara, Jamalpur',
                'division' => 'Mymensingh',
                'district' => 'Jamalpur',
                'lat' => '24.9252032',
                'lng' => '89.9389933',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
