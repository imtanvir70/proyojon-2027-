<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Joypurhat;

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
                'name_bn' => 'জয়পুরহাট ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Joypurhat 250-Bed General Hospital',
                'phone' => '01711-303318',
                'address' => 'Joypurhat Sadar, Joypurhat',
                'division' => 'Rajshahi',
                'district' => 'Joypurhat',
                'lat' => '25.0954903',
                'lng' => '89.042542',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
