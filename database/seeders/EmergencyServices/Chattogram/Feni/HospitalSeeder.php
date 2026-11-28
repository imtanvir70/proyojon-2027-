<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Feni;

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
                'name_bn' => 'ফেনী ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Feni 250 Bed General Hospital',
                'phone' => '01730-324771',
                'address' => 'Feni Sadar, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '23.0299813',
                'lng' => '91.4058806',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'সোনাগাজী উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Sonagazi Upazila Health Complex',
                'phone' => '01701-248453',
                'address' => 'Sonagazi, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '22.8504651',
                'lng' => '91.3965956',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'দাগনভূঁইয়া উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Daganbhuiyan Upazila Health Complex',
                'phone' => '01730-324845',
                'address' => 'Daganbhuiyan, Feni',
                'division' => 'Chattogram',
                'district' => 'Feni',
                'lat' => '22.938362',
                'lng' => '91.3104378',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
