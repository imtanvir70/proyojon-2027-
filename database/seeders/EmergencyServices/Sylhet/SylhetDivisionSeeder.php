<?php

namespace Database\Seeders\EmergencyServices\Sylhet;

use Illuminate\Database\Seeder;
use Database\Seeders\EmergencyServices\Sylhet\Sylhet\PoliceSeeder as SylhetPoliceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sylhet\HospitalSeeder as SylhetHospitalSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sylhet\AmbulanceSeeder as SylhetAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sylhet\FireServiceSeeder as SylhetFireServiceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sylhet\PharmacySeeder as SylhetPharmacySeeder;
use Database\Seeders\EmergencyServices\Sylhet\Moulvibazar\PoliceSeeder as MoulvibazarPoliceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Moulvibazar\HospitalSeeder as MoulvibazarHospitalSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Moulvibazar\AmbulanceSeeder as MoulvibazarAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Moulvibazar\FireServiceSeeder as MoulvibazarFireServiceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Moulvibazar\PharmacySeeder as MoulvibazarPharmacySeeder;
use Database\Seeders\EmergencyServices\Sylhet\Habiganj\PoliceSeeder as HabiganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Habiganj\HospitalSeeder as HabiganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Habiganj\AmbulanceSeeder as HabiganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Habiganj\FireServiceSeeder as HabiganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Habiganj\PharmacySeeder as HabiganjPharmacySeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sunamganj\PoliceSeeder as SunamganjPoliceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sunamganj\HospitalSeeder as SunamganjHospitalSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sunamganj\AmbulanceSeeder as SunamganjAmbulanceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sunamganj\FireServiceSeeder as SunamganjFireServiceSeeder;
use Database\Seeders\EmergencyServices\Sylhet\Sunamganj\PharmacySeeder as SunamganjPharmacySeeder;

class SylhetDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SylhetPoliceSeeder::class,
            SylhetHospitalSeeder::class,
            SylhetAmbulanceSeeder::class,
            SylhetFireServiceSeeder::class,
            SylhetPharmacySeeder::class,
            MoulvibazarPoliceSeeder::class,
            MoulvibazarHospitalSeeder::class,
            MoulvibazarAmbulanceSeeder::class,
            MoulvibazarFireServiceSeeder::class,
            MoulvibazarPharmacySeeder::class,
            HabiganjPoliceSeeder::class,
            HabiganjHospitalSeeder::class,
            HabiganjAmbulanceSeeder::class,
            HabiganjFireServiceSeeder::class,
            HabiganjPharmacySeeder::class,
            SunamganjPoliceSeeder::class,
            SunamganjHospitalSeeder::class,
            SunamganjAmbulanceSeeder::class,
            SunamganjFireServiceSeeder::class,
            SunamganjPharmacySeeder::class,
        ]);
    }
}