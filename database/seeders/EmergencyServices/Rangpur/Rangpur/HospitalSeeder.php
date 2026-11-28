<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Rangpur;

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
                'name_bn' => 'রংপুর মেডিকেল কলেজ হাসপাতাল (রমেক)',
                'name_en' => 'Rangpur Medical College Hospital (RMCH)',
                'phone' => '01765-910182',
                'address' => 'Medical East Gate, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.7673241',
                'lng' => '89.2327154',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
