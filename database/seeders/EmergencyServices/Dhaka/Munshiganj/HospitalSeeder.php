<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Munshiganj;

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
                'name_bn' => 'মুন্সীগঞ্জ ২৫০ শয্যা বিশিষ্ট জেনারেল হাসপাতাল',
                'name_en' => 'Munshiganj General Hospital (250-Bed)',
                'phone' => '01730-324783',
                'address' => 'Bagmamudali Road, Munshiganj - 1502',
                'division' => 'Dhaka',
                'district' => 'Munshiganj',
                'lat' => '23.5543665',
                'lng' => '90.5309553',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'গজারিয়া উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Gazaria Upazila Health Complex',
                'phone' => '01701-248524',
                'address' => 'Gazaria, Munshiganj - 1510',
                'division' => 'Dhaka',
                'district' => 'Munshiganj',
                'lat' => '23.5529684',
                'lng' => '90.6529191',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'শ্রীনগর উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Sreenagar Upazila Health Complex',
                'phone' => '01711-016542',
                'address' => 'Sreenagar Road, Sreenagar, Munshiganj - 1550',
                'division' => 'Dhaka',
                'district' => 'Munshiganj',
                'lat' => '23.5501275',
                'lng' => '90.2901956',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
