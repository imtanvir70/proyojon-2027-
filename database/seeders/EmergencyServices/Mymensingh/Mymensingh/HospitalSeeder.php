<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Mymensingh;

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
                'name_bn' => 'ময়মনসিংহ মেডিকেল কলেজ হাসপাতাল (মমেক)',
                'name_en' => 'Mymensingh Medical College Hospital (MMCH)',
                'phone' => '01701-248110',
                'address' => 'Charpara, Mymensingh',
                'division' => 'Mymensingh',
                'district' => 'Mymensingh',
                'lat' => '24.7429322',
                'lng' => '90.40919',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
