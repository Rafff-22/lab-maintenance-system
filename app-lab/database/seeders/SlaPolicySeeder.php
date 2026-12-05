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
            'kritis' => ['days' => 1, 'warning' => 75],
            'tinggi' => ['days' => 2, 'warning' => 80],
            'sedang' => ['days' => 3, 'warning' => 80],
            'rendah' => ['days' => 5, 'warning' => 85],
        ];

        foreach ($policies as $priority => $policy) {
            SlaPolicy::updateOrCreate(
                ['priority' => $priority],
                [
                    'target_working_days' => $policy['days'],
                    'warning_percent' => $policy['warning'],
                ],
            );
        }
    }
}
