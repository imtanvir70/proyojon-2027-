<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Chattogram;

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
                'name_bn' => 'চট্টগ্রাম মেডিকেল কলেজ হাসপাতাল (চমেক)',
                'name_en' => 'Chittagong Medical College Hospital (CMCH)',
                'phone' => '02-41356220',
                'address' => 'K.B. Fazlul Kader Road, Panchlaish, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3593346',
                'lng' => '91.830657',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'এভারকেয়ার হাসপাতাল চট্টগ্রাম',
                'name_en' => 'Evercare Hospital Chattogram',
                'phone' => '10663',
                'address' => 'Plot H1, Anannya R/A, Oxygen-Kuwaish Road, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.4019658',
                'lng' => '91.8497017',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'পার্কভিউ হাসপাতাল, চট্টগ্রাম',
                'name_en' => 'Parkview Hospital, Chattogram',
                'phone' => '10619',
                'address' => '94/103 Katalganj Road, Panchlaish, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.3632131',
                'lng' => '91.8357771',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'ম্যাক্স হাসপাতাল অ্যান্ড ডায়াগনস্টিকস, চট্টগ্রাম',
                'name_en' => 'Max Hospital & Diagnostics, Chattogram',
                'phone' => '01713-998166',
                'address' => '35/36 Mehedibag Road, Chattogram',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'lat' => '22.355143',
                'lng' => '91.8253382',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
