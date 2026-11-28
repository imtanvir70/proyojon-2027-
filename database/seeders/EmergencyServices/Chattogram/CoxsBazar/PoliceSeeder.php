<?php

namespace Database\Seeders\EmergencyServices\Chattogram\CoxsBazar;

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
                'name_bn' => 'কক্সবাজার সদর মডেল থানা',
                'name_en' => "Cox's Bazar Sadar Model Police Station",
                'phone' => '01320-108476',
                'address' => "Cox's Bazar Sadar, Cox's Bazar",
                'division' => 'Chattogram',
                'district' => "Cox's Bazar",
                'lat' => '21.4448649',
                'lng' => '91.9735666',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
