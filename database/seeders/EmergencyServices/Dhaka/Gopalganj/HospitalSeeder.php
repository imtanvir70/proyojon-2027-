<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Gopalganj;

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
                'name_bn' => 'গোপালগঞ্জ ২৫০ শয্যা বিশিষ্ট জেনারেল হাসপাতাল',
                'name_en' => 'Gopalganj 250 Bed General Hospital',
                'phone' => '01730-324778',
                'address' => 'Bangabandhu Road, Gopalganj Sadar, Gopalganj - 8100',
                'division' => 'Dhaka',
                'district' => 'Gopalganj',
                'lat' => '22.9985088',
                'lng' => '89.8192735',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
