<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Bogura;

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
                'name_bn' => 'শহীদ জিয়াউর রহমান মেডিকেল কলেজ হাসপাতাল, বগুড়া',
                'name_en' => 'Shaheed Ziaur Rahman Medical College Hospital (SZRMCH)',
                'phone' => '01976-499535',
                'address' => 'Silimpur, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8259637',
                'lng' => '89.3543216',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'মোহাম্মদ আলী জেলা হাসপাতাল (২৫০ শয্যা), বগুড়া',
                'name_en' => 'Mohammad Ali District Hospital (250-Bed), Bogura',
                'phone' => '01730-324803',
                'address' => 'Bogura Sadar, Bogura',
                'division' => 'Rajshahi',
                'district' => 'Bogura',
                'lat' => '24.8356985',
                'lng' => '89.3737493',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
