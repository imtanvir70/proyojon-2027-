<?php

namespace Database\Seeders\EmergencyServices\Chattogram;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Chattogram\Chattogram\PoliceSeeder as ChattogramPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chattogram\HospitalSeeder as ChattogramHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chattogram\AmbulanceSeeder as ChattogramAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chattogram\FireServiceSeeder as ChattogramFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chattogram\PharmacySeeder as ChattogramPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\CoxsBazar\PoliceSeeder as CoxsBazarPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\CoxsBazar\HospitalSeeder as CoxsBazarHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\CoxsBazar\AmbulanceSeeder as CoxsBazarAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\CoxsBazar\FireServiceSeeder as CoxsBazarFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\CoxsBazar\PharmacySeeder as CoxsBazarPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Rangamati\PoliceSeeder as RangamatiPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Rangamati\HospitalSeeder as RangamatiHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Rangamati\AmbulanceSeeder as RangamatiAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Rangamati\FireServiceSeeder as RangamatiFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Rangamati\PharmacySeeder as RangamatiPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Khagrachhari\PoliceSeeder as KhagrachhariPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Khagrachhari\HospitalSeeder as KhagrachhariHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Khagrachhari\AmbulanceSeeder as KhagrachhariAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Khagrachhari\FireServiceSeeder as KhagrachhariFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Khagrachhari\PharmacySeeder as KhagrachhariPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Bandarban\PoliceSeeder as BandarbanPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Bandarban\HospitalSeeder as BandarbanHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Bandarban\AmbulanceSeeder as BandarbanAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Bandarban\FireServiceSeeder as BandarbanFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Bandarban\PharmacySeeder as BandarbanPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Feni\PoliceSeeder as FeniPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Feni\HospitalSeeder as FeniHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Feni\AmbulanceSeeder as FeniAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Feni\FireServiceSeeder as FeniFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Feni\PharmacySeeder as FeniPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Comilla\PoliceSeeder as ComillaPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Comilla\HospitalSeeder as ComillaHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Comilla\AmbulanceSeeder as ComillaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Comilla\FireServiceSeeder as ComillaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Comilla\PharmacySeeder as ComillaPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Noakhali\PoliceSeeder as NoakhaliPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Noakhali\HospitalSeeder as NoakhaliHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Noakhali\AmbulanceSeeder as NoakhaliAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Noakhali\FireServiceSeeder as NoakhaliFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Noakhali\PharmacySeeder as NoakhaliPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Lakshmipur\PoliceSeeder as LakshmipurPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Lakshmipur\HospitalSeeder as LakshmipurHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Lakshmipur\AmbulanceSeeder as LakshmipurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Lakshmipur\FireServiceSeeder as LakshmipurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Lakshmipur\PharmacySeeder as LakshmipurPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chandpur\PoliceSeeder as ChandpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chandpur\HospitalSeeder as ChandpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chandpur\AmbulanceSeeder as ChandpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chandpur\FireServiceSeeder as ChandpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Chandpur\PharmacySeeder as ChandpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria\PoliceSeeder as BrahmanbariaPoliceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria\HospitalSeeder as BrahmanbariaHospitalSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria\AmbulanceSeeder as BrahmanbariaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria\FireServiceSeeder as BrahmanbariaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria\PharmacySeeder as BrahmanbariaPharmacySeeder;

class ChattogramDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ChattogramPoliceSeeder::class,
            ChattogramHospitalSeeder::class,
            ChattogramAmbulanceSeeder::class,
            ChattogramFireServiceSeeder::class,
            ChattogramPharmacySeeder::class,
            CoxsBazarPoliceSeeder::class,
            CoxsBazarHospitalSeeder::class,
            CoxsBazarAmbulanceSeeder::class,
            CoxsBazarFireServiceSeeder::class,
            CoxsBazarPharmacySeeder::class,
            RangamatiPoliceSeeder::class,
            RangamatiHospitalSeeder::class,
            RangamatiAmbulanceSeeder::class,
            RangamatiFireServiceSeeder::class,
            RangamatiPharmacySeeder::class,
            KhagrachhariPoliceSeeder::class,
            KhagrachhariHospitalSeeder::class,
            KhagrachhariAmbulanceSeeder::class,
            KhagrachhariFireServiceSeeder::class,
            KhagrachhariPharmacySeeder::class,
            BandarbanPoliceSeeder::class,
            BandarbanHospitalSeeder::class,
            BandarbanAmbulanceSeeder::class,
            BandarbanFireServiceSeeder::class,
            BandarbanPharmacySeeder::class,
            FeniPoliceSeeder::class,
            FeniHospitalSeeder::class,
            FeniAmbulanceSeeder::class,
            FeniFireServiceSeeder::class,
            FeniPharmacySeeder::class,
            ComillaPoliceSeeder::class,
            ComillaHospitalSeeder::class,
            ComillaAmbulanceSeeder::class,
            ComillaFireServiceSeeder::class,
            ComillaPharmacySeeder::class,
            NoakhaliPoliceSeeder::class,
            NoakhaliHospitalSeeder::class,
            NoakhaliAmbulanceSeeder::class,
            NoakhaliFireServiceSeeder::class,
            NoakhaliPharmacySeeder::class,
            LakshmipurPoliceSeeder::class,
            LakshmipurHospitalSeeder::class,
            LakshmipurAmbulanceSeeder::class,
            LakshmipurFireServiceSeeder::class,
            LakshmipurPharmacySeeder::class,
            ChandpurPoliceSeeder::class,
            ChandpurHospitalSeeder::class,
            ChandpurAmbulanceSeeder::class,
            ChandpurFireServiceSeeder::class,
            ChandpurPharmacySeeder::class,
            BrahmanbariaPoliceSeeder::class,
            BrahmanbariaHospitalSeeder::class,
            BrahmanbariaAmbulanceSeeder::class,
            BrahmanbariaFireServiceSeeder::class,
            BrahmanbariaPharmacySeeder::class,
        ]);
    }
}