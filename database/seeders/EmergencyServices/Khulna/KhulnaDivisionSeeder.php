<?php

namespace Database\Seeders\EmergencyServices\Khulna;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Khulna\Khulna\PoliceSeeder as KhulnaPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Khulna\HospitalSeeder as KhulnaHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Khulna\AmbulanceSeeder as KhulnaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Khulna\FireServiceSeeder as KhulnaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Khulna\PharmacySeeder as KhulnaPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Bagerhat\PoliceSeeder as BagerhatPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Bagerhat\HospitalSeeder as BagerhatHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Bagerhat\AmbulanceSeeder as BagerhatAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Bagerhat\FireServiceSeeder as BagerhatFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Bagerhat\PharmacySeeder as BagerhatPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Satkhira\PoliceSeeder as SatkhiraPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Satkhira\HospitalSeeder as SatkhiraHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Satkhira\AmbulanceSeeder as SatkhiraAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Satkhira\FireServiceSeeder as SatkhiraFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Satkhira\PharmacySeeder as SatkhiraPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Jashore\PoliceSeeder as JashorePoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jashore\HospitalSeeder as JashoreHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jashore\AmbulanceSeeder as JashoreAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jashore\FireServiceSeeder as JashoreFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jashore\PharmacySeeder as JashorePharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Narail\PoliceSeeder as NarailPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Narail\HospitalSeeder as NarailHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Narail\AmbulanceSeeder as NarailAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Narail\FireServiceSeeder as NarailFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Narail\PharmacySeeder as NarailPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Magura\PoliceSeeder as MaguraPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Magura\HospitalSeeder as MaguraHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Magura\AmbulanceSeeder as MaguraAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Magura\FireServiceSeeder as MaguraFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Magura\PharmacySeeder as MaguraPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Jhenaidah\PoliceSeeder as JhenaidahPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jhenaidah\HospitalSeeder as JhenaidahHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jhenaidah\AmbulanceSeeder as JhenaidahAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jhenaidah\FireServiceSeeder as JhenaidahFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Jhenaidah\PharmacySeeder as JhenaidahPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Kushtia\PoliceSeeder as KushtiaPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Kushtia\HospitalSeeder as KushtiaHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Kushtia\AmbulanceSeeder as KushtiaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Kushtia\FireServiceSeeder as KushtiaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Kushtia\PharmacySeeder as KushtiaPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Meherpur\PoliceSeeder as MeherpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Meherpur\HospitalSeeder as MeherpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Meherpur\AmbulanceSeeder as MeherpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Meherpur\FireServiceSeeder as MeherpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Meherpur\PharmacySeeder as MeherpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Khulna\Chuadanga\PoliceSeeder as ChuadangaPoliceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Chuadanga\HospitalSeeder as ChuadangaHospitalSeeder;
use Database\Seeders\EmergencyServices\Khulna\Chuadanga\AmbulanceSeeder as ChuadangaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Chuadanga\FireServiceSeeder as ChuadangaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Khulna\Chuadanga\PharmacySeeder as ChuadangaPharmacySeeder;

class KhulnaDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KhulnaPoliceSeeder::class,
            KhulnaHospitalSeeder::class,
            KhulnaAmbulanceSeeder::class,
            KhulnaFireServiceSeeder::class,
            KhulnaPharmacySeeder::class,
            BagerhatPoliceSeeder::class,
            BagerhatHospitalSeeder::class,
            BagerhatAmbulanceSeeder::class,
            BagerhatFireServiceSeeder::class,
            BagerhatPharmacySeeder::class,
            SatkhiraPoliceSeeder::class,
            SatkhiraHospitalSeeder::class,
            SatkhiraAmbulanceSeeder::class,
            SatkhiraFireServiceSeeder::class,
            SatkhiraPharmacySeeder::class,
            JashorePoliceSeeder::class,
            JashoreHospitalSeeder::class,
            JashoreAmbulanceSeeder::class,
            JashoreFireServiceSeeder::class,
            JashorePharmacySeeder::class,
            NarailPoliceSeeder::class,
            NarailHospitalSeeder::class,
            NarailAmbulanceSeeder::class,
            NarailFireServiceSeeder::class,
            NarailPharmacySeeder::class,
            MaguraPoliceSeeder::class,
            MaguraHospitalSeeder::class,
            MaguraAmbulanceSeeder::class,
            MaguraFireServiceSeeder::class,
            MaguraPharmacySeeder::class,
            JhenaidahPoliceSeeder::class,
            JhenaidahHospitalSeeder::class,
            JhenaidahAmbulanceSeeder::class,
            JhenaidahFireServiceSeeder::class,
            JhenaidahPharmacySeeder::class,
            KushtiaPoliceSeeder::class,
            KushtiaHospitalSeeder::class,
            KushtiaAmbulanceSeeder::class,
            KushtiaFireServiceSeeder::class,
            KushtiaPharmacySeeder::class,
            MeherpurPoliceSeeder::class,
            MeherpurHospitalSeeder::class,
            MeherpurAmbulanceSeeder::class,
            MeherpurFireServiceSeeder::class,
            MeherpurPharmacySeeder::class,
            ChuadangaPoliceSeeder::class,
            ChuadangaHospitalSeeder::class,
            ChuadangaAmbulanceSeeder::class,
            ChuadangaFireServiceSeeder::class,
            ChuadangaPharmacySeeder::class,
        ]);
    }
}