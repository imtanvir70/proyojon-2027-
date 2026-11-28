<?php

namespace Database\Seeders\EmergencyServices\Barishal;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Barishal\Barishal\PoliceSeeder as BarishalPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barishal\HospitalSeeder as BarishalHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barishal\AmbulanceSeeder as BarishalAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barishal\FireServiceSeeder as BarishalFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barishal\PharmacySeeder as BarishalPharmacySeeder;
use Database\Seeders\EmergencyServices\Barishal\Bhola\PoliceSeeder as BholaPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Bhola\HospitalSeeder as BholaHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Bhola\AmbulanceSeeder as BholaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Bhola\FireServiceSeeder as BholaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Bhola\PharmacySeeder as BholaPharmacySeeder;
use Database\Seeders\EmergencyServices\Barishal\Patuakhali\PoliceSeeder as PatuakhaliPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Patuakhali\HospitalSeeder as PatuakhaliHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Patuakhali\AmbulanceSeeder as PatuakhaliAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Patuakhali\FireServiceSeeder as PatuakhaliFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Patuakhali\PharmacySeeder as PatuakhaliPharmacySeeder;
use Database\Seeders\EmergencyServices\Barishal\Pirojpur\PoliceSeeder as PirojpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Pirojpur\HospitalSeeder as PirojpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Pirojpur\AmbulanceSeeder as PirojpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Pirojpur\FireServiceSeeder as PirojpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Pirojpur\PharmacySeeder as PirojpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Barishal\Jhalokati\PoliceSeeder as JhalokatiPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Jhalokati\HospitalSeeder as JhalokatiHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Jhalokati\AmbulanceSeeder as JhalokatiAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Jhalokati\FireServiceSeeder as JhalokatiFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Jhalokati\PharmacySeeder as JhalokatiPharmacySeeder;
use Database\Seeders\EmergencyServices\Barishal\Barguna\PoliceSeeder as BargunaPoliceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barguna\HospitalSeeder as BargunaHospitalSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barguna\AmbulanceSeeder as BargunaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barguna\FireServiceSeeder as BargunaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Barishal\Barguna\PharmacySeeder as BargunaPharmacySeeder;

class BarishalDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BarishalPoliceSeeder::class,
            BarishalHospitalSeeder::class,
            BarishalAmbulanceSeeder::class,
            BarishalFireServiceSeeder::class,
            BarishalPharmacySeeder::class,
            BholaPoliceSeeder::class,
            BholaHospitalSeeder::class,
            BholaAmbulanceSeeder::class,
            BholaFireServiceSeeder::class,
            BholaPharmacySeeder::class,
            PatuakhaliPoliceSeeder::class,
            PatuakhaliHospitalSeeder::class,
            PatuakhaliAmbulanceSeeder::class,
            PatuakhaliFireServiceSeeder::class,
            PatuakhaliPharmacySeeder::class,
            PirojpurPoliceSeeder::class,
            PirojpurHospitalSeeder::class,
            PirojpurAmbulanceSeeder::class,
            PirojpurFireServiceSeeder::class,
            PirojpurPharmacySeeder::class,
            JhalokatiPoliceSeeder::class,
            JhalokatiHospitalSeeder::class,
            JhalokatiAmbulanceSeeder::class,
            JhalokatiFireServiceSeeder::class,
            JhalokatiPharmacySeeder::class,
            BargunaPoliceSeeder::class,
            BargunaHospitalSeeder::class,
            BargunaAmbulanceSeeder::class,
            BargunaFireServiceSeeder::class,
            BargunaPharmacySeeder::class,
        ]);
    }
}