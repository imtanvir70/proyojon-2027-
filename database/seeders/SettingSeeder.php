<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            'work_day_start'                       => '08:00:00',
            'work_day_end'                         => '07:30:00',
            'office_start'                         => '08:00:00',
            'late_count_after'                     => '08:00:00',
            'lunch_break_start'                    => '13:00:00',
            'lunch_break_end'                      => '14:00:00',
            'weekend_lunch_start'                  => '13:00:00',
            'weekend_lunch_end'                    => '14:00:00',
            'basic_duty_hours'                     => 8,
            'ot_round_minute'                      => 30,
            'overtime_rate_per_thousand_of_salary' => 5,
            'weekend'                              => 'friday',
            'signature'                            => 'Tanvir',
            'bonus_amount'                         => 500,
            'created_at'                           => now(),
            'updated_at'                           => now(),
        ]);
    }
}
