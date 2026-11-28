<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Lakshmipur;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'রামগঞ্জ আধুনিক হাসপাতাল, লক্ষ্মীপুর',
                'name_en' => 'Ramganj Adhunik Hospital, Lakshmipur',
                'phone' => '01785-840650',
                'address' => 'Ramganj, Lakshmipur',
                'division' => 'Chattogram',
                'district' => 'Lakshmipur',
                'lat' => '23.1030897',
                'lng' => '90.8601959',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
