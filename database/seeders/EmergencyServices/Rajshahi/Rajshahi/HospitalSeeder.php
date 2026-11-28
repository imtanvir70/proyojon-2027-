<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Rajshahi;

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
                'name_bn' => 'মোহনপুর উপজেলা স্বাস্থ্য কমপ্লেক্স, রাজশাহী',
                'name_en' => 'Mohanpur Upazila Health Complex, Rajshahi',
                'phone' => '01701-248686',
                'address' => 'Mohanpur, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.5551586',
                'lng' => '88.6469764',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'তানোর উপজেলা স্বাস্থ্য কমপ্লেক্স, রাজশাহী',
                'name_en' => 'Tanore Upazila Health Complex, Rajshahi',
                'phone' => '01701-248689',
                'address' => 'Tanore, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.5752483',
                'lng' => '88.5749686',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'গোদাগাড়ী উপজেলা স্বাস্থ্য কমপ্লেক্স, রাজশাহী',
                'name_en' => 'Godagari Upazila Health Complex, Rajshahi',
                'phone' => '01701-248685',
                'address' => 'Godagari, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.4737703',
                'lng' => '88.3239856',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'চারঘাট উপজেলা স্বাস্থ্য কমপ্লেক্স, রাজশাহী',
                'name_en' => 'Charghat Upazila Health Complex, Rajshahi',
                'phone' => '01701-248683',
                'address' => 'Charghat, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.2783802',
                'lng' => '88.7519524',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
