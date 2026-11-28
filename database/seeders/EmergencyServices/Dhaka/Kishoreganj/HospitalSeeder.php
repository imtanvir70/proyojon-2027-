<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Kishoreganj;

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
                'name_bn' => 'কিশোরগঞ্জ ২৫০ শয্যা বিশিষ্ট জেনারেল হাসপাতাল',
                'name_en' => 'Kishoreganj 250 Bed General Hospital',
                'phone' => '01730-324780',
                'address' => 'Mymensingh-Kishoreganj Road, Borpul, Kishoreganj - 2300',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.4433497',
                'lng' => '90.7758216',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'জহুরুল ইসলাম মেডিকেল কলেজ ও হাসপাতাল',
                'name_en' => 'Jahurul Islam Medical College & Hospital',
                'phone' => '01714-095802',
                'address' => 'Bhagalpur, Bajitpur, Kishoreganj - 2336',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.2002962',
                'lng' => '90.9177024',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
