<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;
use Database\Seeders\EmergencyServices\Dhaka\DhakaDivisionSeeder;
use Database\Seeders\EmergencyServices\Chattogram\ChattogramDivisionSeeder;
use Database\Seeders\EmergencyServices\Rajshahi\RajshahiDivisionSeeder;
use Database\Seeders\EmergencyServices\Khulna\KhulnaDivisionSeeder;
use Database\Seeders\EmergencyServices\Barishal\BarishalDivisionSeeder;
use Database\Seeders\EmergencyServices\Sylhet\SylhetDivisionSeeder;
use Database\Seeders\EmergencyServices\Rangpur\RangpurDivisionSeeder;
use Database\Seeders\EmergencyServices\Mymensingh\MymensinghDivisionSeeder;

class RealEmergencyServicesSeeder extends Seeder
{
    public function run(): void
    {
        EmergencyService::query()->delete();

        $this->call([
            DhakaDivisionSeeder::class,
            ChattogramDivisionSeeder::class,
            RajshahiDivisionSeeder::class,
            KhulnaDivisionSeeder::class,
            BarishalDivisionSeeder::class,
            SylhetDivisionSeeder::class,
            RangpurDivisionSeeder::class,
            MymensinghDivisionSeeder::class,
        ]);

        $this->command->info('RealEmergencyServicesSeeder complete. Total in DB: ' . EmergencyService::count());
    }
}