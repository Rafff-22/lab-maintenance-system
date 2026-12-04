<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed master role sesuai PRD.
     */
    public function run(): void
    {
        $roles = [
            Role::ASISTEN => 'Asisten Lab',
            Role::TEKNISI => 'Teknisi',
            Role::KEPALA_LAB => 'Kepala Lab',
            Role::SUPER_ADMIN => 'Super Admin',
        ];

        foreach ($roles as $name => $label) {
            Role::updateOrCreate(['name' => $name], ['label' => $label]);
        }
    }
}
