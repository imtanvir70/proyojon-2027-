<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Sylhet;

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
                'name_bn' => 'শাহপরান (রহ.) থানা, সিলেট',
                'name_en' => 'Shahporan (Rh.) Police Station, Sylhet',
                'phone' => '01320-067740',
                'address' => 'Shahporan, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '24.872695',
                'lng' => '91.9261742',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'জৈন্তাপুর থানা, সিলেট',
                'name_en' => 'Jaintiapur Police Station, Sylhet',
                'phone' => '01320-118047',
                'address' => 'Jaintiapur, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '25.1360321',
                'lng' => '92.1227498',
                'is_active' => 1,
            ],
            [
                'type' => 'police',
                'sector' => 'govt',
                'name_bn' => 'গোয়াইনঘাট থানা, সিলেট',
                'name_en' => 'Gowainghat Police Station, Sylhet',
                'phone' => '01320-117969',
                'address' => 'Gowainghat, Sylhet',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'lat' => '25.0933053',
                'lng' => '91.9829041',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
