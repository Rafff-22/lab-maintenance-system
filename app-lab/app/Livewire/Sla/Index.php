<?php

namespace App\Livewire\Sla;

use App\Models\Role;
use App\Models\SlaPolicy;
use App\Support\Ui;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Index extends Component
{
    /** @var array<int, array{priority: string, days: int, warning: int, label: string, example: string}> */
    public array $policies = [];

    public string $role = Role::KEPALA_LAB;

    public function mount(): void
    {
        Gate::authorize('manage-sla');

        $this->role = auth()->user()->dashboardRole() ?? Role::KEPALA_LAB;
        $this->policies = $this->loadPolicies();
    }

    public function save(): void
    {
        Gate::authorize('manage-sla');

        $this->validate([
            'policies.*.days' => ['required', 'integer', 'min:1', 'max:30'],
            'policies.*.warning' => ['required', 'integer', 'min:10', 'max:100'],
        ], [
            'policies.*.days.required' => 'Target SLA wajib diisi.',
            'policies.*.days.min' => 'Target SLA minimal 1 hari kerja.',
            'policies.*.days.max' => 'Target SLA maksimal 30 hari kerja.',
            'policies.*.warning.required' => 'Ambang peringatan wajib diisi.',
            'policies.*.warning.min' => 'Ambang peringatan minimal 10%.',
            'policies.*.warning.max' => 'Ambang peringatan maksimal 100%.',
        ]);

        foreach ($this->policies as $policy) {
            SlaPolicy::updateOrCreate(
                ['priority' => $policy['priority']],
                [
                    'target_working_days' => (int) $policy['days'],
                    'warning_percent' => (int) $policy['warning'],
                ],
            );
        }

        $this->policies = $this->loadPolicies();
        $this->dispatch('notify', message: 'Kebijakan SLA berhasil disimpan.', type: 'success');
    }

    public function resetDefaults(): void
    {
        Gate::authorize('manage-sla');

        $defaults = [
            'kritis' => ['days' => 1, 'warning' => 75],
            'tinggi' => ['days' => 2, 'warning' => 80],
            'sedang' => ['days' => 3, 'warning' => 80],
            'rendah' => ['days' => 5, 'warning' => 85],
        ];

        foreach ($defaults as $priority => $values) {
            SlaPolicy::updateOrCreate(
                ['priority' => $priority],
                [
                    'target_working_days' => $values['days'],
                    'warning_percent' => $values['warning'],
                ],
            );
        }

        $this->policies = $this->loadPolicies();
        $this->dispatch('notify', message: 'Kebijakan SLA dikembalikan ke nilai awal.', type: 'info');
    }

    public function render(): View
    {
        return view('livewire.sla.index', [
            'policies' => $this->policies,
            'priorityMeta' => Ui::priorityMeta(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Pengaturan SLA',
            'subtitle' => 'Kebijakan target layanan',
            'page' => 'sla.index',
        ]);
    }

    /**
     * @return array<int, array{priority: string, days: int, warning: int, label: string, example: string}>
     */
    private function loadPolicies(): array
    {
        $meta = Ui::priorityMeta();

        return SlaPolicy::query()
            ->orderByRaw("CASE priority WHEN 'kritis' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'sedang' THEN 3 WHEN 'rendah' THEN 4 ELSE 5 END")
            ->get()
            ->map(function (SlaPolicy $policy) use ($meta): array {
                $label = $meta[$policy->priority]['label'] ?? ucfirst($policy->priority);
                $threshold = max(1, (int) ceil($policy->target_working_days * (100 - $policy->warning_percent) / 100));

                return [
                    'priority' => $policy->priority,
                    'days' => $policy->target_working_days,
                    'warning' => $policy->warning_percent,
                    'label' => $label,
                    'example' => 'Target '.$policy->target_working_days.' hari kerja; penanda risiko muncul saat sisa ≤ '.$threshold.' hari kerja.',
                ];
            })
            ->all();
    }
}
