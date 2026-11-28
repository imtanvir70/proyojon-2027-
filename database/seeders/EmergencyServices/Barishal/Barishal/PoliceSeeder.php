<?php

namespace Database\Seeders\EmergencyServices\Barishal\Barishal;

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
                'name_bn' => 'কোতোয়ালী মডেল থানা, বরিশাল',
                'name_en' => 'Kotwali Model Police Station, Barishal',
                'phone' => '01713-374284',
                'address' => 'Barishal Sadar, Barishal',
                'division' => 'Barishal',
                'district' => 'Barishal',
                'lat' => '22.7062473',
                'lng' => '90.3721085',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
