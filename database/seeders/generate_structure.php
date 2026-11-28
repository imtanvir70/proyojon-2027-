<?php

/**
 * Seeder Structure Generator
 * Run: php database/seeders/generate_structure.php
 *
 * Creates:
 *   database/seeders/EmergencyServices/{Division}/{District}/{Type}Seeder.php
 *   database/seeders/EmergencyServices/{Division}/{Division}DivisionSeeder.php
 *   Updates: database/seeders/RealEmergencyServicesSeeder.php
 */

$divisions = [
    'Dhaka' => [
        'Dhaka', 'Gazipur', 'Narayanganj', 'Narsingdi',
        'Manikganj', 'Munshiganj', 'Rajbari', 'Faridpur',
        'Gopalganj', 'Madaripur', 'Shariatpur', 'Kishoreganj', 'Tangail',
    ],
    'Chattogram' => [
        'Chattogram', 'CoxsBazar', 'Rangamati', 'Khagrachhari',
        'Bandarban', 'Feni', 'Comilla', 'Noakhali',
        'Lakshmipur', 'Chandpur', 'Brahmanbaria',
    ],
    'Rajshahi' => [
        'Rajshahi', 'Chapainawabganj', 'Naogaon', 'Natore',
        'Bogura', 'Sirajganj', 'Pabna', 'Joypurhat',
    ],
    'Khulna' => [
        'Khulna', 'Bagerhat', 'Satkhira', 'Jashore',
        'Narail', 'Magura', 'Jhenaidah', 'Kushtia',
        'Meherpur', 'Chuadanga',
    ],
    'Barishal' => [
        'Barishal', 'Bhola', 'Patuakhali', 'Pirojpur',
        'Jhalokati', 'Barguna',
    ],
    'Sylhet' => [
        'Sylhet', 'Moulvibazar', 'Habiganj', 'Sunamganj',
    ],
    'Rangpur' => [
        'Rangpur', 'Dinajpur', 'Kurigram', 'Gaibandha',
        'Nilphamari', 'Lalmonirhat', 'Thakurgaon', 'Panchagarh',
    ],
    'Mymensingh' => [
        'Mymensingh', 'Jamalpur', 'Sherpur', 'Netrokona',
    ],
];

$types = ['Police', 'Hospital', 'Ambulance', 'FireService', 'Pharmacy'];

$typeToValue = [
    'Police'      => 'police',
    'Hospital'    => 'hospital',
    'Ambulance'   => 'ambulance',
    'FireService' => 'fire_service',
    'Pharmacy'    => 'pharmacy',
];

$base = __DIR__;

// ─── Type Seeder Template ─────────────────────────────────────────────────────
function typeSeederContent(string $division, string $district, string $type, string $typeValue): string
{
    $ns = "Database\\Seeders\\EmergencyServices\\{$division}\\{$district}";
    $class = "{$type}Seeder";

    return <<<PHP
<?php

namespace {$ns};

use Illuminate\\Database\\Seeder;
use App\\Models\\EmergencyService;

class {$class} extends Seeder
{
    public function run(): void
    {
        \$services = [
            // Add verified {$district} {$type} entries here
            // Format:
            // [
            //     'type'       => '{$typeValue}',
            //     'name_bn'    => '',
            //     'name_en'    => '',
            //     'phone'      => '',
            //     'address'    => '',
            //     'division'   => '{$division}',
            //     'district'   => '{$district}',
            //     'lat'        => '',
            //     'lng'        => '',
            //     'is_active'  => 1,
            // ],
        ];

        foreach (\$services as \$data) {
            EmergencyService::firstOrCreate(['phone' => \$data['phone']], \$data);
        }
    }
}
PHP;
}

// ─── District Division Seeder Template ───────────────────────────────────────
function divisionSeederContent(string $division, array $districts, array $types): string
{
    $ns = "Database\\Seeders\\EmergencyServices\\{$division}";
    $class = "{$division}DivisionSeeder";

    $uses = [];
    $calls = [];
    foreach ($districts as $district) {
        foreach ($types as $type) {
            $fqn = "Database\\Seeders\\EmergencyServices\\{$division}\\{$district}\\{$type}Seeder";
            $alias = "{$district}{$type}Seeder";
            $uses[] = "use {$fqn} as {$alias};";
            $calls[] = "            {$alias}::class,";
        }
    }

    $usesBlock = implode("\n", $uses);
    $callsBlock = implode("\n", $calls);

    return <<<PHP
<?php

namespace {$ns};

use Illuminate\\Database\\Seeder;
{$usesBlock}

class {$class} extends Seeder
{
    public function run(): void
    {
        \$this->call([
{$callsBlock}
        ]);
    }
}
PHP;
}

// ─── Main Seeder Template ─────────────────────────────────────────────────────
function mainSeederContent(array $divisions): string
{
    $uses = [];
    $calls = [];
    foreach (array_keys($divisions) as $division) {
        $fqn = "Database\\Seeders\\EmergencyServices\\{$division}\\{$division}DivisionSeeder";
        $uses[] = "use {$fqn};";
        $calls[] = "            {$division}DivisionSeeder::class,";
    }

    $usesBlock = implode("\n", $uses);
    $callsBlock = implode("\n", $calls);

    return <<<PHP
<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;
use App\\Models\\EmergencyService;
{$usesBlock}

class RealEmergencyServicesSeeder extends Seeder
{
    public function run(): void
    {
        EmergencyService::query()->delete();

        \$this->call([
{$callsBlock}
        ]);

        \$this->command->info('RealEmergencyServicesSeeder complete. Total in DB: ' . EmergencyService::count());
    }
}
PHP;
}

// ─── Generate Files ───────────────────────────────────────────────────────────
$created = 0;

foreach ($divisions as $division => $districts) {
    foreach ($districts as $district) {
        $dir = "{$base}/EmergencyServices/{$division}/{$district}";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        foreach ($types as $type) {
            $file = "{$dir}/{$type}Seeder.php";
            if (!file_exists($file)) {
                file_put_contents($file, typeSeederContent($division, $district, $type, $typeToValue[$type]));
                $created++;
                echo "  created: EmergencyServices/{$division}/{$district}/{$type}Seeder.php\n";
            } else {
                echo "  exists:  EmergencyServices/{$division}/{$district}/{$type}Seeder.php\n";
            }
        }
    }

    // Division orchestrator
    $divDir = "{$base}/EmergencyServices/{$division}";
    $divFile = "{$divDir}/{$division}DivisionSeeder.php";
    if (!file_exists($divFile)) {
        file_put_contents($divFile, divisionSeederContent($division, $districts, $types));
        $created++;
        echo "  created: EmergencyServices/{$division}/{$division}DivisionSeeder.php\n";
    } else {
        echo "  exists:  EmergencyServices/{$division}/{$division}DivisionSeeder.php\n";
    }
}

// Main seeder
$mainFile = "{$base}/RealEmergencyServicesSeeder.php";
file_put_contents($mainFile, mainSeederContent($divisions));
echo "  updated: RealEmergencyServicesSeeder.php\n";
$created++;

echo "\nDone. {$created} files created/updated.\n";
