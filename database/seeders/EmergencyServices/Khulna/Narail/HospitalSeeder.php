<?php

namespace Database\Seeders\EmergencyServices\Khulna\Narail;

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
                'name_bn' => 'নড়াইল জেলা (সদর) হাসপাতাল',
                'name_en' => 'Narail District (Sadar) Hospital',
                'phone' => '01701-248230',
                'address' => 'Narail Sadar, Narail',
                'division' => 'Khulna',
                'district' => 'Narail',
                'lat' => '23.1721885',
                'lng' => '89.499297',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
