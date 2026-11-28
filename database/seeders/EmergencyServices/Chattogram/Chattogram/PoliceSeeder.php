<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chattogram;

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
                'name_bn' => 'কোতোয়ালী থানা, চট্টগ্রাম',
                'name_en' => 'Kotowali Police Station, Chattogram',
                'phone' => '01320-052593',
                'address' => 'Kotowali, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3337607',
                'lng' => '91.8370357',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পাঁচলাইশ মডেল থানা, চট্টগ্রাম',
                'name_en' => 'Panchlaish Model Police Station, Chattogram',
                'phone' => '01320-052470',
                'address' => 'Panchlaish, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.362801',
                'lng' => '91.8341989',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পাহাড়তলী থানা, চট্টগ্রাম',
                'name_en' => 'Pahartali Police Station, Chattogram',
                'phone' => '01320-052797',
                'address' => 'Pahartali, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3580307',
                'lng' => '91.7890971',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'হালিশহর থানা, চট্টগ্রাম',
                'name_en' => 'Halishahar Police Station, Chattogram',
                'phone' => '01320-052770',
                'address' => 'Halishahar, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3427802',
                'lng' => '91.7759989',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পতেঙ্গা মডেল থানা, চট্টগ্রাম',
                'name_en' => 'Patenga Model Police Station, Chattogram',
                'phone' => '01320-052947',
                'address' => 'Patenga, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.2701371',
                'lng' => '91.7884465',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সিএমপি সদর দপ্তর, চট্টগ্রাম',
                'name_en' => 'CMP Headquarters, Chattogram',
                'phone' => '01320-057998',
                'address' => 'Dampara / Lal Dighi, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.335857',
                'lng' => '91.8376566',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সীতাকুণ্ড মডেল থানা, চট্টগ্রাম',
                'name_en' => 'Sitakunda Model Police Station, Chattogram',
                'phone' => '01320-107496',
                'address' => 'Sitakunda, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.6209708',
                'lng' => '91.6573173',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'হাটহাজারী মডেল থানা, চট্টগ্রাম',
                'name_en' => 'Hathazari Model Police Station, Chattogram',
                'phone' => '01320-107600',
                'address' => 'Hathazari, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.501565',
                'lng' => '91.8069187',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
