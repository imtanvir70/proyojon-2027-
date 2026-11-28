<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sylhet;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class FireServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'সিলেট সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন (গোটাটিকর)',
                'name_en' => 'Sylhet Sadar Fire Service & Civil Defence Station (Gotatikor)',
                'phone' => '01901-023615',
                'address' => 'Gotatikor, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '24.875016',
                'lng' => '91.8916502',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
