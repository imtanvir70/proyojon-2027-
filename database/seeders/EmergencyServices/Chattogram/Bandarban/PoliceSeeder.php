<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Bandarban;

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
                'name_bn' => 'বান্দরবান সদর থানা',
                'name_en' => 'Bandarban Sadar Police Station',
                'phone' => '01711-351175',
                'address' => 'Bandarban Sadar, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '22.1944716',
                'lng' => '92.2163562',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'লামা থানা, বান্দরবান',
                'name_en' => 'Lama Police Station, Bandarban',
                'phone' => '01320-110580',
                'address' => 'Lama, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '21.7719849',
                'lng' => '92.198681',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'আলীকদম থানা, বান্দরবান',
                'name_en' => 'Alikadam Police Station, Bandarban',
                'phone' => '01320-110606',
                'address' => 'Alikadam, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '21.6529958',
                'lng' => '92.3092908',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'থানচি থানা, বান্দরবান',
                'name_en' => 'Thanchi Police Station, Bandarban',
                'phone' => '01320-110554',
                'address' => 'Thanchi, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '21.8170684',
                'lng' => '92.4399731',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'রোয়াংছড়ি থানা, বান্দরবান',
                'name_en' => 'Rowangchhari Police Station, Bandarban',
                'phone' => '01320-110502',
                'address' => 'Rowangchhari, Bandarban',
                'division' => 'Chattogram',
                'district' => 'Bandarban',
                'lat' => '22.1817861',
                'lng' => '92.3369014',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
