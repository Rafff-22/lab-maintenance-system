<?php

namespace App\Livewire\Sla;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithDemoRole;

    public array $policies = [];

    public function mount(): void
    {
        $this->role = $this->resolveDemoRole();
        $this->policies = MockData::slaPolicies();
    }

    public function save(): void
    {
        $this->validate([
            'policies.*.days' => 'required|integer|min:1|max:30',
            'policies.*.warning' => 'required|integer|min:10|max:100',
        ], [
            'policies.*.days.min' => 'Target SLA minimal 1 hari kerja.',
            'policies.*.warning.min' => 'Ambang peringatan minimal 10%.',
        ]);

        $this->dispatch('notify', message: 'Kebijakan SLA berhasil disimpan.', type: 'success');
    }

    public function resetDefaults(): void
    {
        $this->policies = MockData::slaPolicies();
        $this->dispatch('notify', message: 'Kebijakan SLA dikembalikan ke nilai awal.', type: 'info');
    }

    public function render()
    {
        return view('livewire.sla.index', [
            'policies' => $this->policies,
            'priorityMeta' => MockData::priorityMeta(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Pengaturan SLA',
            'subtitle' => 'Kebijakan target layanan',
            'page' => 'sla.index',
        ]);
    }
}
