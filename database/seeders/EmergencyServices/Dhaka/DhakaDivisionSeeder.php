<?php

namespace Database\Seeders\EmergencyServices\Dhaka;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Dhaka\Dhaka\PoliceSeeder as DhakaPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Dhaka\HospitalSeeder as DhakaHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Dhaka\AmbulanceSeeder as DhakaAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Dhaka\FireServiceSeeder as DhakaFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Dhaka\PharmacySeeder as DhakaPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gazipur\PoliceSeeder as GazipurPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gazipur\HospitalSeeder as GazipurHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gazipur\AmbulanceSeeder as GazipurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gazipur\FireServiceSeeder as GazipurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gazipur\PharmacySeeder as GazipurPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narayanganj\PoliceSeeder as NarayanganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narayanganj\HospitalSeeder as NarayanganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narayanganj\AmbulanceSeeder as NarayanganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narayanganj\FireServiceSeeder as NarayanganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narayanganj\PharmacySeeder as NarayanganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narsingdi\PoliceSeeder as NarsingdiPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narsingdi\HospitalSeeder as NarsingdiHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narsingdi\AmbulanceSeeder as NarsingdiAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narsingdi\FireServiceSeeder as NarsingdiFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Narsingdi\PharmacySeeder as NarsingdiPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Manikganj\PoliceSeeder as ManikganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Manikganj\HospitalSeeder as ManikganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Manikganj\AmbulanceSeeder as ManikganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Manikganj\FireServiceSeeder as ManikganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Manikganj\PharmacySeeder as ManikganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Munshiganj\PoliceSeeder as MunshiganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Munshiganj\HospitalSeeder as MunshiganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Munshiganj\AmbulanceSeeder as MunshiganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Munshiganj\FireServiceSeeder as MunshiganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Munshiganj\PharmacySeeder as MunshiganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Rajbari\PoliceSeeder as RajbariPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Rajbari\HospitalSeeder as RajbariHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Rajbari\AmbulanceSeeder as RajbariAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Rajbari\FireServiceSeeder as RajbariFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Rajbari\PharmacySeeder as RajbariPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Faridpur\PoliceSeeder as FaridpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Faridpur\HospitalSeeder as FaridpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Faridpur\AmbulanceSeeder as FaridpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Faridpur\FireServiceSeeder as FaridpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Faridpur\PharmacySeeder as FaridpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gopalganj\PoliceSeeder as GopalganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gopalganj\HospitalSeeder as GopalganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gopalganj\AmbulanceSeeder as GopalganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gopalganj\FireServiceSeeder as GopalganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Gopalganj\PharmacySeeder as GopalganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Madaripur\PoliceSeeder as MadaripurPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Madaripur\HospitalSeeder as MadaripurHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Madaripur\AmbulanceSeeder as MadaripurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Madaripur\FireServiceSeeder as MadaripurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Madaripur\PharmacySeeder as MadaripurPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Shariatpur\PoliceSeeder as ShariatpurPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Shariatpur\HospitalSeeder as ShariatpurHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Shariatpur\AmbulanceSeeder as ShariatpurAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Shariatpur\FireServiceSeeder as ShariatpurFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Shariatpur\PharmacySeeder as ShariatpurPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Kishoreganj\PoliceSeeder as KishoreganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Kishoreganj\HospitalSeeder as KishoreganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Kishoreganj\AmbulanceSeeder as KishoreganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Kishoreganj\FireServiceSeeder as KishoreganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Kishoreganj\PharmacySeeder as KishoreganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Dhaka\Tangail\PoliceSeeder as TangailPoliceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Tangail\HospitalSeeder as TangailHospitalSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Tangail\AmbulanceSeeder as TangailAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Tangail\FireServiceSeeder as TangailFireServiceSeeder;
use Database\Seeders\EmergencyServices\Dhaka\Tangail\PharmacySeeder as TangailPharmacySeeder;

class DhakaDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DhakaPoliceSeeder::class,
            DhakaHospitalSeeder::class,
            DhakaAmbulanceSeeder::class,
            DhakaFireServiceSeeder::class,
            DhakaPharmacySeeder::class,
            GazipurPoliceSeeder::class,
            GazipurHospitalSeeder::class,
            GazipurAmbulanceSeeder::class,
            GazipurFireServiceSeeder::class,
            GazipurPharmacySeeder::class,
            NarayanganjPoliceSeeder::class,
            NarayanganjHospitalSeeder::class,
            NarayanganjAmbulanceSeeder::class,
            NarayanganjFireServiceSeeder::class,
            NarayanganjPharmacySeeder::class,
            NarsingdiPoliceSeeder::class,
            NarsingdiHospitalSeeder::class,
            NarsingdiAmbulanceSeeder::class,
            NarsingdiFireServiceSeeder::class,
            NarsingdiPharmacySeeder::class,
            ManikganjPoliceSeeder::class,
            ManikganjHospitalSeeder::class,
            ManikganjAmbulanceSeeder::class,
            ManikganjFireServiceSeeder::class,
            ManikganjPharmacySeeder::class,
            MunshiganjPoliceSeeder::class,
            MunshiganjHospitalSeeder::class,
            MunshiganjAmbulanceSeeder::class,
            MunshiganjFireServiceSeeder::class,
            MunshiganjPharmacySeeder::class,
            RajbariPoliceSeeder::class,
            RajbariHospitalSeeder::class,
            RajbariAmbulanceSeeder::class,
            RajbariFireServiceSeeder::class,
            RajbariPharmacySeeder::class,
            FaridpurPoliceSeeder::class,
            FaridpurHospitalSeeder::class,
            FaridpurAmbulanceSeeder::class,
            FaridpurFireServiceSeeder::class,
            FaridpurPharmacySeeder::class,
            GopalganjPoliceSeeder::class,
            GopalganjHospitalSeeder::class,
            GopalganjAmbulanceSeeder::class,
            GopalganjFireServiceSeeder::class,
            GopalganjPharmacySeeder::class,
            MadaripurPoliceSeeder::class,
            MadaripurHospitalSeeder::class,
            MadaripurAmbulanceSeeder::class,
            MadaripurFireServiceSeeder::class,
            MadaripurPharmacySeeder::class,
            ShariatpurPoliceSeeder::class,
            ShariatpurHospitalSeeder::class,
            ShariatpurAmbulanceSeeder::class,
            ShariatpurFireServiceSeeder::class,
            ShariatpurPharmacySeeder::class,
            KishoreganjPoliceSeeder::class,
            KishoreganjHospitalSeeder::class,
            KishoreganjAmbulanceSeeder::class,
            KishoreganjFireServiceSeeder::class,
            KishoreganjPharmacySeeder::class,
            TangailPoliceSeeder::class,
            TangailHospitalSeeder::class,
            TangailAmbulanceSeeder::class,
            TangailFireServiceSeeder::class,
            TangailPharmacySeeder::class,
        ]);
    }
}