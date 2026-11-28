<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Bandarban;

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
                'name_bn' => 'বান্দরবান সদর হাসপাতাল',
                'name_en' => 'Bandarban Sadar Hospital',
                'phone' => '01730-324765',
                'address' => 'Bandarban Sadar, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '22.1894232',
                'lng' => '92.2265427',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'আলীকদম উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Alikadam Upazila Health Complex',
                'phone' => '01730-324824',
                'address' => 'Alikadam, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '21.6523607',
                'lng' => '92.3119346',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'থানচি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Thanchi Upazila Health Complex',
                'phone' => '01552-140401',
                'address' => 'Thanchi, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '21.8238195',
                'lng' => '92.4383495',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'রোয়াংছড়ি উপজেলা স্বাস্থ্য কমপ্লেক্স',
                'name_en' => 'Rowangchhari Upazila Health Complex',
                'phone' => '01811-444605',
                'address' => 'Rowangchhari, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '22.1781073',
                'lng' => '92.3370693',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
