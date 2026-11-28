<?php

namespace Database\Seeders\EmergencyServices\Barishal\Pirojpur;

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
                'name_bn' => 'পিরোজপুর জেলা (সদর) হাসপাতাল',
                'name_en' => 'Pirojpur District (Sadar) Hospital',
                'phone' => '01701-248193',
                'address' => 'Pirojpur Sadar, Pirojpur',
                'division' => 'Barishal',
                'district' => 'Pirojpur',
                'lat' => '22.5783',
                'lng' => '89.9764492',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
