<?php

namespace Database\Seeders\EmergencyServices\Rajshahi;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Rajshahi\Rajshahi\PoliceSeeder as RajshahiPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Rajshahi\HospitalSeeder as RajshahiHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Rajshahi\AmbulanceSeeder as RajshahiAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Rajshahi\FireServiceSeeder as RajshahiFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Rajshahi\PharmacySeeder as RajshahiPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj\PoliceSeeder as ChapainawabganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj\HospitalSeeder as ChapainawabganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj\AmbulanceSeeder as ChapainawabganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj\FireServiceSeeder as ChapainawabganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj\PharmacySeeder as ChapainawabganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Naogaon\PoliceSeeder as NaogaonPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Naogaon\HospitalSeeder as NaogaonHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Naogaon\AmbulanceSeeder as NaogaonAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Naogaon\FireServiceSeeder as NaogaonFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Naogaon\PharmacySeeder as NaogaonPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Natore\PoliceSeeder as NatorePoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Natore\HospitalSeeder as NatoreHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Natore\AmbulanceSeeder as NatoreAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Natore\FireServiceSeeder as NatoreFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Natore\PharmacySeeder as NatorePharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Bogura\PoliceSeeder as BoguraPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Bogura\HospitalSeeder as BoguraHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Bogura\AmbulanceSeeder as BoguraAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Bogura\FireServiceSeeder as BoguraFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Bogura\PharmacySeeder as BoguraPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Sirajganj\PoliceSeeder as SirajganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Sirajganj\HospitalSeeder as SirajganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Sirajganj\AmbulanceSeeder as SirajganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Sirajganj\FireServiceSeeder as SirajganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Sirajganj\PharmacySeeder as SirajganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Pabna\PoliceSeeder as PabnaPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Pabna\HospitalSeeder as PabnaHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Pabna\AmbulanceSeeder as PabnaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Pabna\FireServiceSeeder as PabnaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Pabna\PharmacySeeder as PabnaPharmacySeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Joypurhat\PoliceSeeder as JoypurhatPoliceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Joypurhat\HospitalSeeder as JoypurhatHospitalSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Joypurhat\AmbulanceSeeder as JoypurhatAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Joypurhat\FireServiceSeeder as JoypurhatFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\Joypurhat\PharmacySeeder as JoypurhatPharmacySeeder;

class RajshahiDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RajshahiPoliceSeeder::class,
            RajshahiHospitalSeeder::class,
            RajshahiAmbulanceSeeder::class,
            RajshahiFireServiceSeeder::class,
            RajshahiPharmacySeeder::class,
            ChapainawabganjPoliceSeeder::class,
            ChapainawabganjHospitalSeeder::class,
            ChapainawabganjAmbulanceSeeder::class,
            ChapainawabganjFireServiceSeeder::class,
            ChapainawabganjPharmacySeeder::class,
            NaogaonPoliceSeeder::class,
            NaogaonHospitalSeeder::class,
            NaogaonAmbulanceSeeder::class,
            NaogaonFireServiceSeeder::class,
            NaogaonPharmacySeeder::class,
            NatorePoliceSeeder::class,
            NatoreHospitalSeeder::class,
            NatoreAmbulanceSeeder::class,
            NatoreFireServiceSeeder::class,
            NatorePharmacySeeder::class,
            BoguraPoliceSeeder::class,
            BoguraHospitalSeeder::class,
            BoguraAmbulanceSeeder::class,
            BoguraFireServiceSeeder::class,
            BoguraPharmacySeeder::class,
            SirajganjPoliceSeeder::class,
            SirajganjHospitalSeeder::class,
            SirajganjAmbulanceSeeder::class,
            SirajganjFireServiceSeeder::class,
            SirajganjPharmacySeeder::class,
            PabnaPoliceSeeder::class,
            PabnaHospitalSeeder::class,
            PabnaAmbulanceSeeder::class,
            PabnaFireServiceSeeder::class,
            PabnaPharmacySeeder::class,
            JoypurhatPoliceSeeder::class,
            JoypurhatHospitalSeeder::class,
            JoypurhatAmbulanceSeeder::class,
            JoypurhatFireServiceSeeder::class,
            JoypurhatPharmacySeeder::class,
        ]);
    }
}