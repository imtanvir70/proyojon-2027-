<?php

namespace Database\Seeders\EmergencyServices\Khulna\Khulna;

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
                'name_bn' => 'খুলনা মেডিকেল কলেজ হাসপাতাল',
                'name_en' => 'Khulna Medical College Hospital (KMCH)',
                'phone' => '041-760350',
                'address' => 'Boyra, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8289396',
                'lng' => '89.5374634',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'খুলনা সদর হাসপাতাল (জেনারেল হাসপাতাল)',
                'name_en' => 'Khulna Sadar Hospital (General Hospital)',
                'phone' => '02477-723433',
                'address' => 'Sadar Hospital Road, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8173748',
                'lng' => '89.5676428',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
