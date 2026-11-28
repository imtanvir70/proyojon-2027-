<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Panchagarh;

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
                'name_bn' => 'পঞ্চগড় আধুনিক সদর (জেনারেল) হাসপাতাল',
                'name_en' => 'Panchagarh Adhunik Sadar (General) Hospital',
                'phone' => '01730-324814',
                'address' => 'Panchagarh Sadar, Panchagarh',
                'division' => 'Rangpur',
                'district' => 'Panchagarh',
                'lat' => '26.3392356',
                'lng' => '88.5573101',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
