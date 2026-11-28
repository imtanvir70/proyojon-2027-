<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sylhet;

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
                'name_bn' => 'সিলেট এম এ জি ওসমানী মেডিকেল কলেজ হাসপাতাল',
                'name_en' => 'Sylhet M.A.G. Osmani Medical College Hospital',
                'phone' => '01701-248122',
                'address' => 'Medical College Road, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '24.9003678',
                'lng' => '91.8532444',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'মাউন্ট এডোরা হাসপাতাল, আখালিয়া, সিলেট',
                'name_en' => 'Mount Adora Hospital, Akhalia, Sylhet',
                'phone' => '01711-580147',
                'address' => 'Akhalia, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '24.909563',
                'lng' => '91.8441309',
                'is_active' => 1,
            ],
            [
                'type' => 'hospital',
                'sector' => 'private',
                'name_bn' => 'সিলেট ইম্পেরিয়াল হাসপাতাল লিমিটেড',
                'name_en' => 'Sylhet Imperial Hospital Ltd.',
                'phone' => '01325-064701',
                'address' => 'Subhanighat / Mirzajangal, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '24.8943462',
                'lng' => '91.8783304',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
