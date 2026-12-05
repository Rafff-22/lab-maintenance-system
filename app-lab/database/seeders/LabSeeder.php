<?php

namespace Database\Seeders;

use App\Models\Lab;
use Illuminate\Database\Seeder;

class LabSeeder extends Seeder
{
    /**
     * Seed ruang laboratorium.
     */
    public function run(): void
    {
        $labs = [
            ['name' => 'Lab Komputer 1', 'location' => 'Gedung A · Lantai 2', 'capacity' => 30],
            ['name' => 'Lab Jaringan', 'location' => 'Gedung A · Lantai 3', 'capacity' => 24],
            ['name' => 'Lab Multimedia', 'location' => 'Gedung B · Lantai 1', 'capacity' => 20],
            ['name' => 'Lab Pemrograman', 'location' => 'Gedung B · Lantai 2', 'capacity' => 30],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(
                ['name' => $lab['name']],
                ['location' => $lab['location'], 'capacity' => $lab['capacity'], 'is_active' => true],
            );
        }
    }
}
