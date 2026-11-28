<?php

namespace Database\Seeders\EmergencyServices\Mymensingh;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Mymensingh\Mymensingh\PoliceSeeder as MymensinghPoliceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Mymensingh\HospitalSeeder as MymensinghHospitalSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Mymensingh\AmbulanceSeeder as MymensinghAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Mymensingh\FireServiceSeeder as MymensinghFireServiceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Mymensingh\PharmacySeeder as MymensinghPharmacySeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Jamalpur\PoliceSeeder as JamalpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Jamalpur\HospitalSeeder as JamalpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Jamalpur\AmbulanceSeeder as JamalpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Jamalpur\FireServiceSeeder as JamalpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Jamalpur\PharmacySeeder as JamalpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Sherpur\PoliceSeeder as SherpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Sherpur\HospitalSeeder as SherpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Sherpur\AmbulanceSeeder as SherpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Sherpur\FireServiceSeeder as SherpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Sherpur\PharmacySeeder as SherpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Netrokona\PoliceSeeder as NetrokonaPoliceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Netrokona\HospitalSeeder as NetrokonaHospitalSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Netrokona\AmbulanceSeeder as NetrokonaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Netrokona\FireServiceSeeder as NetrokonaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\Netrokona\PharmacySeeder as NetrokonaPharmacySeeder;

class MymensinghDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MymensinghPoliceSeeder::class,
            MymensinghHospitalSeeder::class,
            MymensinghAmbulanceSeeder::class,
            MymensinghFireServiceSeeder::class,
            MymensinghPharmacySeeder::class,
            JamalpurPoliceSeeder::class,
            JamalpurHospitalSeeder::class,
            JamalpurAmbulanceSeeder::class,
            JamalpurFireServiceSeeder::class,
            JamalpurPharmacySeeder::class,
            SherpurPoliceSeeder::class,
            SherpurHospitalSeeder::class,
            SherpurAmbulanceSeeder::class,
            SherpurFireServiceSeeder::class,
            SherpurPharmacySeeder::class,
            NetrokonaPoliceSeeder::class,
            NetrokonaHospitalSeeder::class,
            NetrokonaAmbulanceSeeder::class,
            NetrokonaFireServiceSeeder::class,
            NetrokonaPharmacySeeder::class,
        ]);
    }
}