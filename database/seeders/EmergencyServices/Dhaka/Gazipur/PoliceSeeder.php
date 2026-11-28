<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Gazipur;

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
                'name_bn' => 'গাজীপুর মেট্রোপলিটন পুলিশ সদর দপ্তর (জিএমপি)',
                'name_en' => 'Gazipur Metropolitan Police Headquarters (GMP)',
                'phone' => '01769-695555',
                'address' => 'Gazipur Road, Chandona, Gazipur - 1701',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.9913552',
                'lng' => '90.3945316',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গাজীপুর সদর থানা',
                'name_en' => 'Gazipur Sadar Thana',
                'phone' => '01320-070524',
                'address' => 'Joydebpur Road, Joydebpur, Gazipur - 1701',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '23.9999521',
                'lng' => '90.4197487',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কালিয়াকৈর থানা',
                'name_en' => 'Kaliakair Police Station',
                'phone' => '01320-092402',
                'address' => 'Kaliakair, Gazipur - 1750',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'lat' => '24.069461',
                'lng' => '90.218885',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
