<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Rajbari;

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
                'name_bn' => 'রাজবাড়ী জেলা সদর হাসপাতাল',
                'name_en' => 'Rajbari District Sadar Hospital',
                'phone' => '01769-957196',
                'address' => 'Hospital Road, Rajbari - 7700',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7499925',
                'lng' => '89.6476795',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'গোয়ালন্দ উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Goalanda Upazila Health Complex',
                'phone' => '01701-248539',
                'address' => 'Dhaka-Faridpur Highway, Goalanda, Rajbari - 7710',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7240229',
                'lng' => '89.7466981',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'পাংশা উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Pangsha Upazila Health Complex',
                'phone' => '01730-324550',
                'address' => 'College Road, Pangsha, Rajbari - 7720',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7909362',
                'lng' => '89.425505',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'বালিয়াকান্দি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Baliakandi Upazila Health Complex',
                'phone' => '01701-248538',
                'address' => 'Rajbari - Baliakandi Road, Baliakandi, Rajbari',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.6320113',
                'lng' => '89.548978',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
