<?php

namespace Database\Seeders\EmergencyServices\Barishal\Barishal;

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
                'name_bn' => 'শের-ই-বাংলা মেডিকেল কলেজ হাসপাতাল (শেবাচিম), বরিশাল',
                'name_en' => 'Sher-e-Bangla Medical College Hospital (SBMCH), Barishal',
                'phone' => '0431-2173547',
                'address' => 'Band Road, Barishal',
                'division' => 'Barishal',
                'district' => 'Barishal',
                'lat' => '22.6869902',
                'lng' => '90.3621675',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
