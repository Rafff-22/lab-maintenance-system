<?php

namespace App\Livewire\Master;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithDemoRole;

    public string $tab = 'labs';

    public string $labFilter = 'all';

    public string $conditionFilter = 'all';

    public string $q = '';

    /** Salinan master data agar perubahan demo langsung terlihat di UI. */
    public array $labsData = [];

    public array $computersData = [];

    public bool $showLabModal = false;

    public bool $showPcModal = false;

    public ?string $editingPc = null;

    public array $labForm = ['name' => '', 'location' => '', 'capacity' => 30];

    public array $pcForm = ['code' => '', 'lab_id' => '', 'spec' => '', 'condition' => 'normal', 'status' => 'normal'];

    public function mount(): void
    {
        $this->role = $this->resolveDemoRole();
        $this->tab = in_array(request('tab'), ['labs', 'pcs'], true) ? request('tab') : 'labs';
        $this->labFilter = request('lab', 'all');
        $this->labsData = MockData::labs();
        $this->computersData = MockData::computers();
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function openLab(string $labId): void
    {
        $this->labFilter = $labId;
        $this->tab = 'pcs';
    }

    public function openLabModal(): void
    {
        $this->resetValidation();
        $this->labForm = ['name' => '', 'location' => '', 'capacity' => 30];
        $this->showLabModal = true;
    }

    public function openPcModal(?string $code = null, ?string $labId = null): void
    {
        $this->resetValidation();
        $this->editingPc = $code;

        if ($code) {
            $computer = collect($this->computersData)->firstWhere('code', $code);
            $this->pcForm = [
                'code' => $computer['code'],
                'lab_id' => $computer['lab_id'],
                'spec' => $computer['spec'],
                'condition' => $computer['condition'],
                'status' => $computer['status'],
            ];
        } else {
            $this->pcForm = [
                'code' => 'PC-'.str_pad((string) (count($this->computersData) + 1), 2, '0', STR_PAD_LEFT),
                'lab_id' => $labId ?: ($this->labFilter !== 'all' ? $this->labFilter : ($this->labsData[0]['id'] ?? '')),
                'spec' => 'Intel Core i5-11400 · RAM 16 GB · SSD 512 GB · Monitor 24"',
                'condition' => 'normal',
                'status' => 'normal',
            ];
        }

        $this->showPcModal = true;
    }

    public function closeModals(): void
    {
        $this->showLabModal = false;
        $this->showPcModal = false;
        $this->editingPc = null;
        $this->resetValidation();
    }

    public function saveLab(): void
    {
        $this->validate([
            'labForm.name' => 'required|min:3|max:60',
            'labForm.location' => 'required|min:3|max:80',
            'labForm.capacity' => 'required|integer|min:1|max:100',
        ], [
            'labForm.name.required' => 'Nama lab wajib diisi.',
            'labForm.location.required' => 'Lokasi lab wajib diisi.',
            'labForm.capacity.required' => 'Kapasitas lab wajib diisi.',
        ]);

        $next = count($this->labsData) + 1;
        while (in_array('lab-'.$next, array_column($this->labsData, 'id'), true)) {
            $next++;
        }

        $this->labsData[] = [
            'id' => 'lab-'.$next,
            'name' => $this->labForm['name'],
            'location' => $this->labForm['location'],
            'capacity' => (int) $this->labForm['capacity'],
            'pc_start' => 0,
            'pc_end' => 0,
        ];

        $this->closeModals();
        $this->dispatch('notify', message: 'Ruang lab berhasil ditambahkan.', type: 'success');
    }

    public function savePc(): void
    {
        $this->validate([
            'pcForm.code' => ['required', 'regex:/^PC-\d{2,3}$/'],
            'pcForm.lab_id' => 'required',
            'pcForm.spec' => 'required|min:5|max:120',
            'pcForm.condition' => 'required|in:normal,rusak_permanen',
            'pcForm.status' => 'required|in:normal,rusak',
        ], [
            'pcForm.code.required' => 'Kode PC wajib diisi.',
            'pcForm.code.regex' => 'Kode PC harus berformat PC-01 sampai PC-999.',
            'pcForm.lab_id.required' => 'Pilih ruang lab terlebih dahulu.',
            'pcForm.spec.required' => 'Spesifikasi PC wajib diisi.',
        ]);

        $code = mb_strtoupper(trim($this->pcForm['code']));
        $lab = collect($this->labsData)->firstWhere('id', $this->pcForm['lab_id']);

        if (! $lab) {
            $this->addError('pcForm.lab_id', 'Ruang lab tidak ditemukan.');

            return;
        }

        if (! $this->editingPc && collect($this->computersData)->contains(fn (array $pc) => $pc['code'] === $code)) {
            $this->addError('pcForm.code', 'Kode '.$code.' sudah dipakai. Kode PC harus unik.');

            return;
        }

        $existing = $this->editingPc
            ? collect($this->computersData)->firstWhere('code', $this->editingPc)
            : null;

        // Peran non-supervisor tidak boleh mengubah kondisi aset yang sudah ada.
        $condition = $this->canSetPermanent()
            ? $this->pcForm['condition']
            : ($existing['condition'] ?? 'normal');
        $status = $condition === 'rusak_permanen' ? 'rusak' : $this->pcForm['status'];

        if ($this->editingPc) {
            foreach ($this->computersData as $index => $computer) {
                if ($computer['code'] === $this->editingPc) {
                    $this->computersData[$index] = array_merge($computer, [
                        'lab_id' => $lab['id'],
                        'lab' => $lab['name'],
                        'spec' => $this->pcForm['spec'],
                        'condition' => $condition,
                        'status' => $status,
                    ]);
                    break;
                }
            }
            $message = 'Unit '.$this->editingPc.' berhasil diperbarui.';
        } else {
            $this->computersData[] = [
                'code' => $code,
                'lab' => $lab['name'],
                'lab_id' => $lab['id'],
                'spec' => $this->pcForm['spec'],
                'condition' => $condition,
                'status' => $status,
            ];
            $message = 'Unit '.$code.' berhasil ditambahkan.';
        }

        $this->closeModals();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function render()
    {
        $computers = $this->computersData;

        if ($this->labFilter !== 'all') {
            $computers = array_values(array_filter($computers, fn (array $pc) => $pc['lab_id'] === $this->labFilter));
        }
        if ($this->conditionFilter !== 'all') {
            $computers = array_values(array_filter($computers, fn (array $pc) => $pc['condition'] === $this->conditionFilter));
        }
        if (trim($this->q) !== '') {
            $needle = mb_strtolower(trim($this->q));
            $computers = array_values(array_filter($computers, fn (array $pc) => str_contains(mb_strtolower($pc['code'].' '.$pc['lab'].' '.$pc['spec']), $needle)));
        }

        return view('livewire.master.index', [
            'labs' => $this->labsData,
            'computers' => $computers,
            'allComputers' => $this->computersData,
            'stats' => MockData::stats(),
            'activeTicketMap' => collect(MockData::tickets())->filter(fn (array $ticket) => MockData::isActive($ticket))->keyBy('computer'),
            'canSetPermanent' => $this->canSetPermanent(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Master Lab & PC',
            'subtitle' => 'Data laboratorium dan unit komputer',
            'page' => 'master.index',
        ]);
    }

    private function canSetPermanent(): bool
    {
        return in_array($this->role, ['kepala_lab', 'super_admin'], true);
    }
}
