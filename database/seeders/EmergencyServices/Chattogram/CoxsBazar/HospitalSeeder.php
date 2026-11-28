<?php

namespace Database\Seeders\EmergencyServices\Chattogram\CoxsBazar;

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
                'name_bn' => 'কক্সবাজার ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => "Cox's Bazar 250 Bed District Sadar Hospital",
                'phone' => '01730-324770',
                'address' => "Hospital Road, Cox's Bazar",
                'division' => 'Chattogram',
                'district' => "Cox's Bazar",
                'lat' => '21.4408043',
                'lng' => '91.9768903',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'ফুয়াদ আল-খতিব হাসপাতাল, কক্সবাজার',
                'name_en' => "Fouad Al-Khateeb Hospital, Cox's Bazar",
                'phone' => '01790-342233',
                'address' => "Main Road, Cox's Bazar",
                'division' => 'Chattogram',
                'district' => "Cox's Bazar",
                'lat' => '21.4417531',
                'lng' => '91.9760038',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
