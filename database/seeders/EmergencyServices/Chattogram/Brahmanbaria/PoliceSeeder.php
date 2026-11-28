<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria;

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
                'name_bn' => 'আশুগঞ্জ থানা, ব্রাহ্মণবাড়িয়া',
                'name_en' => 'Ashuganj Police Station, Brahmanbaria',
                'phone' => '01320-115007',
                'address' => 'Ashuganj, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '24.0374262',
                'lng' => '91.0123757',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'সরাইল থানা, ব্রাহ্মণবাড়িয়া',
                'name_en' => 'Sarail Police Station, Brahmanbaria',
                'phone' => '01320-115033',
                'address' => 'Sarail, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '24.0695343',
                'lng' => '91.1124496',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
