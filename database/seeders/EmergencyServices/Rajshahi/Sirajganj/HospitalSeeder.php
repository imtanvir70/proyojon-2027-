<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Sirajganj;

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
                'name_bn' => 'সিরাজগঞ্জ ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Sirajganj 250-Bed General Hospital',
                'phone' => '01712-021071',
                'address' => 'Sirajganj Sadar, Sirajganj',
                'division' => 'Rajshahi',
                'district' => 'Sirajganj',
                'lat' => '24.4586368',
                'lng' => '89.7110436',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'খাজা ইউনুস আলী মেডিকেল কলেজ ও হাসপাতাল, সিরাজগঞ্জ',
                'name_en' => 'Khwaja Yunus Ali Medical College and Hospital, Sirajganj',
                'phone' => '0751-63761',
                'address' => 'Enayetpur, Sirajganj',
                'division' => 'Rajshahi',
                'district' => 'Sirajganj',
                'lat' => '24.2267292',
                'lng' => '89.7034322',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
