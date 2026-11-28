<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Dinajpur;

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
                'name_bn' => 'কোতোয়ালী থানা, দিনাজপুর',
                'name_en' => 'Kotwali Police Station, Dinajpur',
                'phone' => '01320-136391',
                'address' => 'Dinajpur Sadar, Dinajpur',
                'division' => 'Rangpur',
                'district' => 'Dinajpur',
                'lat' => '25.6362404',
                'lng' => '88.638884',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
