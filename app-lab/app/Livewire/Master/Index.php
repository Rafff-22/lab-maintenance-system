<?php

namespace App\Livewire\Master;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\Ticket;
use App\Services\MasterDataService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Index extends Component
{
    public string $tab = 'labs';

    public string $labFilter = 'all';

    public string $conditionFilter = 'all';

    public string $q = '';

    public bool $showLabModal = false;

    public bool $showPcModal = false;

    public ?string $editingLab = null;

    public ?string $editingPc = null;

    /** @var array{name: string, location: string, capacity: int} */
    public array $labForm = ['name' => '', 'location' => '', 'capacity' => 30];

    /** @var array{code: string, lab_id: string, spec: string, condition: string, status: string} */
    public array $pcForm = ['code' => '', 'lab_id' => '', 'spec' => '', 'condition' => 'normal', 'status' => 'normal'];

    public string $role = Role::TEKNISI;

    public function mount(): void
    {
        Gate::authorize('manage-master-data');

        $this->role = auth()->user()->dashboardRole() ?? Role::TEKNISI;
        $this->tab = in_array(request('tab'), ['labs', 'pcs'], true) ? request('tab') : 'labs';
        $this->labFilter = (string) request('lab', 'all');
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

    public function openLabModal(?string $labId = null): void
    {
        Gate::authorize('manage-master-data');

        $this->resetValidation();
        $this->editingLab = $labId;

        if ($labId) {
            $lab = Lab::query()->findOrFail($labId);
            $this->labForm = [
                'name' => $lab->name,
                'location' => $lab->location ?? '',
                'capacity' => $lab->capacity ?? 30,
            ];
        } else {
            $this->labForm = ['name' => '', 'location' => '', 'capacity' => 30];
        }

        $this->showLabModal = true;
    }

    public function openPcModal(?string $code = null, ?string $labId = null): void
    {
        Gate::authorize('manage-master-data');

        $this->resetValidation();
        $this->editingPc = $code;

        if ($code) {
            $computer = Computer::query()->where('code', $code)->firstOrFail();
            $this->pcForm = [
                'code' => $computer->code,
                'lab_id' => (string) $computer->lab_id,
                'spec' => $computer->specification,
                'condition' => $computer->condition,
                'status' => $computer->status,
            ];
        } else {
            $this->pcForm = [
                'code' => $this->nextCode(),
                'lab_id' => $labId ?: ($this->labFilter !== 'all' ? $this->labFilter : (string) Lab::query()->orderBy('name')->value('id')),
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
        $this->editingLab = null;
        $this->editingPc = null;
        $this->resetValidation();
    }

    public function saveLab(MasterDataService $master): void
    {
        Gate::authorize('manage-master-data');

        $this->validate([
            'labForm.name' => ['required', 'string', 'min:3', 'max:60'],
            'labForm.location' => ['required', 'string', 'min:3', 'max:80'],
            'labForm.capacity' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'labForm.name.required' => 'Nama lab wajib diisi.',
            'labForm.name.min' => 'Nama lab minimal 3 karakter.',
            'labForm.location.required' => 'Lokasi lab wajib diisi.',
            'labForm.capacity.required' => 'Kapasitas lab wajib diisi.',
            'labForm.capacity.integer' => 'Kapasitas lab harus berupa angka.',
        ]);

        $lab = $this->editingLab
            ? Lab::query()->findOrFail($this->editingLab)
            : null;

        $master->saveLab(auth()->user(), $this->labForm, $lab);

        $message = $this->editingLab
            ? 'Ruang lab '.trim($this->labForm['name']).' berhasil diperbarui.'
            : 'Ruang lab berhasil ditambahkan.';

        $this->closeModals();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function savePc(MasterDataService $master): void
    {
        Gate::authorize('manage-master-data');

        $this->validate([
            'pcForm.code' => ['required', 'string', 'regex:/^PC-\d{2,3}$/'],
            'pcForm.lab_id' => ['required', 'exists:labs,id'],
            'pcForm.spec' => ['required', 'string', 'min:5', 'max:160'],
            'pcForm.condition' => ['required', 'in:normal,rusak_permanen'],
            'pcForm.status' => ['required', 'in:normal,rusak'],
        ], [
            'pcForm.code.required' => 'Kode PC wajib diisi.',
            'pcForm.code.regex' => 'Kode PC harus berformat PC-01 sampai PC-999.',
            'pcForm.lab_id.required' => 'Pilih ruang lab terlebih dahulu.',
            'pcForm.lab_id.exists' => 'Ruang lab tidak ditemukan.',
            'pcForm.spec.required' => 'Spesifikasi PC wajib diisi.',
        ]);

        $code = mb_strtoupper(trim($this->pcForm['code']));
        $existing = Computer::query()->where('code', $code)->first();
        $editing = $this->editingPc
            ? Computer::query()->where('code', $this->editingPc)->firstOrFail()
            : null;

        if ($existing && $existing->id !== $editing?->id) {
            $this->addError('pcForm.code', 'Kode '.$code.' sudah dipakai. Kode PC harus unik.');

            return;
        }

        $computer = $editing;

        $master->saveComputer(auth()->user(), [
            'code' => $code,
            'lab_id' => $this->pcForm['lab_id'],
            'specification' => $this->pcForm['spec'],
            'condition' => $this->pcForm['condition'],
            'status' => $this->pcForm['status'],
        ], $computer);

        $message = $this->editingPc
            ? 'Unit '.$this->editingPc.' berhasil diperbarui.'
            : 'Unit '.$code.' berhasil ditambahkan.';

        $this->closeModals();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function toggleLab(string $labId, MasterDataService $master): void
    {
        Gate::authorize('manage-master-data');

        $lab = Lab::query()->findOrFail($labId);
        $updated = $master->setLabActive(auth()->user(), $lab, ! $lab->is_active);

        $this->dispatch(
            'notify',
            message: 'Lab '.$updated->name.' '.($updated->is_active ? 'diaktifkan.' : 'dinonaktifkan.'),
            type: 'success',
        );
    }

    public function toggleComputer(string $code, MasterDataService $master): void
    {
        Gate::authorize('manage-master-data');

        $computer = Computer::query()->where('code', $code)->firstOrFail();
        $updated = $master->setComputerActive(auth()->user(), $computer, ! $computer->is_active);

        $this->dispatch(
            'notify',
            message: 'Unit '.$updated->code.' '.($updated->is_active ? 'diaktifkan.' : 'dinonaktifkan.'),
            type: 'success',
        );
    }

    public function render(): View
    {
        $labs = $this->labs();
        $allComputers = $this->computers();
        $computers = $allComputers;

        if ($this->labFilter !== 'all') {
            $computers = array_values(array_filter($computers, fn (array $pc): bool => $pc['lab_id'] === $this->labFilter));
        }

        if ($this->conditionFilter !== 'all') {
            $computers = array_values(array_filter($computers, fn (array $pc): bool => $pc['condition'] === $this->conditionFilter));
        }

        if (trim($this->q) !== '') {
            $needle = mb_strtolower(trim($this->q));
            $computers = array_values(array_filter(
                $computers,
                fn (array $pc): bool => str_contains(mb_strtolower($pc['code'].' '.$pc['lab'].' '.$pc['spec']), $needle),
            ));
        }

        return view('livewire.master.index', [
            'labs' => $labs,
            'computers' => $computers,
            'allComputers' => $allComputers,
            'stats' => [
                'labs' => count($labs),
                'computers' => count($allComputers),
                'broken' => count(array_filter($allComputers, fn (array $pc): bool => $pc['status'] === 'rusak')),
                'permanent' => count(array_filter($allComputers, fn (array $pc): bool => $pc['condition'] === 'rusak_permanen')),
            ],
            'activeTicketMap' => $this->activeTicketMap(),
            'canSetPermanent' => Gate::allows('manage-master-data'),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Master Lab & PC',
            'subtitle' => 'Data laboratorium dan unit komputer',
            'page' => 'master.index',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function labs(): array
    {
        return Lab::query()
            ->withCount('computers')
            ->orderBy('name')
            ->get()
            ->map(fn (Lab $lab): array => [
                'id' => (string) $lab->id,
                'name' => $lab->name,
                'location' => $lab->location ?? '—',
                'capacity' => $lab->capacity,
                'units' => $lab->computers_count,
                'is_active' => $lab->is_active,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function computers(): array
    {
        return Computer::query()
            ->with('lab')
            ->orderBy('code')
            ->get()
            ->map(fn (Computer $computer): array => [
                'id' => (string) $computer->id,
                'code' => $computer->code,
                'lab_id' => (string) $computer->lab_id,
                'lab' => $computer->lab?->name ?? '—',
                'spec' => $computer->specification,
                'condition' => $computer->condition,
                'status' => $computer->status,
                'is_active' => $computer->is_active,
            ])
            ->all();
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function activeTicketMap(): array
    {
        return Ticket::query()
            ->with('computer')
            ->whereNotIn('status', [Ticket::STATUS_CLOSED, Ticket::STATUS_CANCELLED])
            ->orderByDesc('id')
            ->get()
            ->unique('computer_id')
            ->filter(fn (Ticket $ticket): bool => $ticket->computer !== null)
            ->mapWithKeys(fn (Ticket $ticket): array => [
                $ticket->computer->code => [
                    'code' => $ticket->code,
                    'status' => $ticket->status,
                ],
            ])
            ->all();
    }

    private function nextCode(): string
    {
        $max = Computer::query()
            ->pluck('code')
            ->map(fn (string $code): int => (int) preg_replace('/\D/', '', $code))
            ->max() ?? 0;

        return 'PC-'.str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }
}
