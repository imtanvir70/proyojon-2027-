<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Kishoreganj;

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
                'name_bn' => 'কিশোরগঞ্জ মডেল থানা',
                'name_en' => 'Kishoreganj Model Police Station',
                'phone' => '01320-095396',
                'address' => 'Mymensingh-Kishoreganj Road, Borpul, Kishoreganj - 2300',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.4379908',
                'lng' => '90.7803243',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'ভৈরব মডেল থানা',
                'name_en' => 'Bhairab Model Police Station',
                'phone' => '01320-095599',
                'address' => 'Dhaka - Sylhet Highway, Bhairab, Kishoreganj - 2350',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.0549657',
                'lng' => '90.9783277',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কুলিয়ারচর থানা',
                'name_en' => 'Kuliarchar Police Station',
                'phone' => '01320-095573',
                'address' => 'Bajitpur-Kuliarchar Road, Kuliarchar, Kishoreganj - 2336',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.1537264',
                'lng' => '90.9322581',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'কটিয়াদী মডেল থানা',
                'name_en' => 'Katiadi Model Police Station',
                'phone' => '01320-095521',
                'address' => 'Katiadi, Kishoreganj - 2330',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.244316',
                'lng' => '90.7982576',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'পাকুন্দিয়া থানা',
                'name_en' => 'Pakundia Police Station',
                'phone' => '01320-095500',
                'address' => 'Pakundia-Kishoreganj Road, Pakundia, Kishoreganj',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.3281776',
                'lng' => '90.6806454',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'হোসেনপুর থানা',
                'name_en' => 'Hossainpur Police Station',
                'phone' => '01320-095474',
                'address' => 'Nandail - Hossainpur Road, Hossainpur, Kishoreganj - 2320',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.4249428',
                'lng' => '90.6527404',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'করিমগঞ্জ মডেল থানা',
                'name_en' => 'Karimganj Model Police Station',
                'phone' => '01320-095422',
                'address' => 'Karimganj-Tarail Road, Karimganj, Kishoreganj - 2310',
                'division' => 'Dhaka',
                'district' => 'Kishoreganj',
                'lat' => '24.4706036',
                'lng' => '90.8691169',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
