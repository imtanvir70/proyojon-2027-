<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Shariatpur;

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
                'name_bn' => 'শরীয়তপুর সদর হাসপাতাল',
                'name_en' => 'Shariatpur Sadar Hospital',
                'phone' => '01730-324790',
                'address' => 'Shariatpur Main Road, Palong, Shariatpur - 8000',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.2118021',
                'lng' => '90.3488532',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'নড়িয়া উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Naria Upazila Health Complex',
                'phone' => '01716-609030',
                'address' => 'Mulfatganj, Naria, Shariatpur - 8020',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.3085294',
                'lng' => '90.4285328',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'ভেদরগঞ্জ উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Bhedarganj Upazila Health Complex',
                'phone' => '01730-324551',
                'address' => 'Bhedarganj - Shariatpur Road, Bhedarganj, Shariatpur',
                'division' => 'Dhaka',
                'district' => 'Shariatpur',
                'lat' => '23.1975301',
                'lng' => '90.4481613',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
