<?php

namespace Database\Seeders;

use App\Models\SlaPolicy;
use Illuminate\Database\Seeder;

class SlaPolicySeeder extends Seeder
{
    /**
     * Seed target SLA default per prioritas (hari kerja).
     */
    public function run(): void
    {
        $policies = [
            'kritis' => 1,
            'tinggi' => 2,
            'sedang' => 3,
            'rendah' => 5,
        ];

        foreach ($policies as $priority => $days) {
            SlaPolicy::updateOrCreate(
                ['priority' => $priority],
                ['target_working_days' => $days],
            );
        }
    }
}
