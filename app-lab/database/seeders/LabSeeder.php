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
            ['name' => 'Lab Komputer 1', 'capacity' => 30],
            ['name' => 'Lab Jaringan', 'capacity' => 24],
            ['name' => 'Lab Multimedia', 'capacity' => 20],
            ['name' => 'Lab Pemrograman', 'capacity' => 30],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(['name' => $lab['name']], ['capacity' => $lab['capacity']]);
        }
    }
}
