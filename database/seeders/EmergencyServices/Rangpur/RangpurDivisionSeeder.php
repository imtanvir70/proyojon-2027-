<?php

namespace Database\Seeders\EmergencyServices\Rangpur;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Rangpur\Rangpur\PoliceSeeder as RangpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Rangpur\HospitalSeeder as RangpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Rangpur\AmbulanceSeeder as RangpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Rangpur\FireServiceSeeder as RangpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Rangpur\PharmacySeeder as RangpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Dinajpur\PoliceSeeder as DinajpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Dinajpur\HospitalSeeder as DinajpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Dinajpur\AmbulanceSeeder as DinajpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Dinajpur\FireServiceSeeder as DinajpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Dinajpur\PharmacySeeder as DinajpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Kurigram\PoliceSeeder as KurigramPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Kurigram\HospitalSeeder as KurigramHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Kurigram\AmbulanceSeeder as KurigramAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Kurigram\FireServiceSeeder as KurigramFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Kurigram\PharmacySeeder as KurigramPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Gaibandha\PoliceSeeder as GaibandhaPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Gaibandha\HospitalSeeder as GaibandhaHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Gaibandha\AmbulanceSeeder as GaibandhaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Gaibandha\FireServiceSeeder as GaibandhaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Gaibandha\PharmacySeeder as GaibandhaPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Nilphamari\PoliceSeeder as NilphamariPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Nilphamari\HospitalSeeder as NilphamariHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Nilphamari\AmbulanceSeeder as NilphamariAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Nilphamari\FireServiceSeeder as NilphamariFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Nilphamari\PharmacySeeder as NilphamariPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat\PoliceSeeder as LalmonirhatPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat\HospitalSeeder as LalmonirhatHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat\AmbulanceSeeder as LalmonirhatAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat\FireServiceSeeder as LalmonirhatFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat\PharmacySeeder as LalmonirhatPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Thakurgaon\PoliceSeeder as ThakurgaonPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Thakurgaon\HospitalSeeder as ThakurgaonHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Thakurgaon\AmbulanceSeeder as ThakurgaonAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Thakurgaon\FireServiceSeeder as ThakurgaonFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Thakurgaon\PharmacySeeder as ThakurgaonPharmacySeeder;
use Database\Seeders\EmergencyServices\Rangpur\Panchagarh\PoliceSeeder as PanchagarhPoliceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Panchagarh\HospitalSeeder as PanchagarhHospitalSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Panchagarh\AmbulanceSeeder as PanchagarhAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Panchagarh\FireServiceSeeder as PanchagarhFireServiceSeeder;
use Database\Seeders\EmergencyServices\Rangpur\Panchagarh\PharmacySeeder as PanchagarhPharmacySeeder;

class RangpurDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RangpurPoliceSeeder::class,
            RangpurHospitalSeeder::class,
            RangpurAmbulanceSeeder::class,
            RangpurFireServiceSeeder::class,
            RangpurPharmacySeeder::class,
            DinajpurPoliceSeeder::class,
            DinajpurHospitalSeeder::class,
            DinajpurAmbulanceSeeder::class,
            DinajpurFireServiceSeeder::class,
            DinajpurPharmacySeeder::class,
            KurigramPoliceSeeder::class,
            KurigramHospitalSeeder::class,
            KurigramAmbulanceSeeder::class,
            KurigramFireServiceSeeder::class,
            KurigramPharmacySeeder::class,
            GaibandhaPoliceSeeder::class,
            GaibandhaHospitalSeeder::class,
            GaibandhaAmbulanceSeeder::class,
            GaibandhaFireServiceSeeder::class,
            GaibandhaPharmacySeeder::class,
            NilphamariPoliceSeeder::class,
            NilphamariHospitalSeeder::class,
            NilphamariAmbulanceSeeder::class,
            NilphamariFireServiceSeeder::class,
            NilphamariPharmacySeeder::class,
            LalmonirhatPoliceSeeder::class,
            LalmonirhatHospitalSeeder::class,
            LalmonirhatAmbulanceSeeder::class,
            LalmonirhatFireServiceSeeder::class,
            LalmonirhatPharmacySeeder::class,
            ThakurgaonPoliceSeeder::class,
            ThakurgaonHospitalSeeder::class,
            ThakurgaonAmbulanceSeeder::class,
            ThakurgaonFireServiceSeeder::class,
            ThakurgaonPharmacySeeder::class,
            PanchagarhPoliceSeeder::class,
            PanchagarhHospitalSeeder::class,
            PanchagarhAmbulanceSeeder::class,
            PanchagarhFireServiceSeeder::class,
            PanchagarhPharmacySeeder::class,
        ]);
    }
}