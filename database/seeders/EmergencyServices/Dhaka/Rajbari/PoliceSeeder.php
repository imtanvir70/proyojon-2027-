<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Rajbari;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class PoliceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'রাজবাড়ী সদর থানা',
                'name_en' => 'Rajbari Sadar Police Station',
                'phone' => '01320-101369',
                'address' => 'Narayan Babu Road, Rajbari - 7700',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7564864',
                'lng' => '89.643572',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গোয়ালন্দ ঘাট থানা',
                'name_en' => 'Goalondaghat Police Station',
                'phone' => '01713-373601',
                'address' => 'Dhaka-Faridpur Highway, Goalanda, Rajbari - 7710',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7254637',
                'lng' => '89.7642088',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পাংশা মডেল থানা',
                'name_en' => 'Pangsha Police Station',
                'phone' => '01320-101395',
                'address' => 'Parnarayanpur, Pangsha, Rajbari - 7720',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7946155',
                'lng' => '89.4137292',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
