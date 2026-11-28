<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Dinajpur;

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
                'name_bn' => 'দিনাজপুর ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Dinajpur 250-Bed General Hospital',
                'phone' => '01701-248239',
                'address' => 'Dinajpur Sadar, Dinajpur',
                'division' => 'Rangpur',
                'district' => 'Dinajpur',
                'lat' => '25.6256582',
                'lng' => '88.6371367',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'জিয়া হার্ট ফাউন্ডেশন হাসপাতাল অ্যান্ড রিসার্চ ইনস্টিটিউট, দিনাজপুর',
                'name_en' => 'Zia Heart Foundation Hospital & Research Institute, Dinajpur',
                'phone' => '0531-65735',
                'address' => 'Dinajpur Sadar, Dinajpur',
                'division' => 'Rangpur',
                'district' => 'Dinajpur',
                'lat' => '25.6201273',
                'lng' => '88.6461105',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
