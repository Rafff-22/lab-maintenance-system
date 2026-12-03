<?php

namespace App\Livewire\Tickets;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Create extends Component
{
    use InteractsWithDemoRole;

    public string $lab = 'lab-1';

    public string $computer = '';

    public string $priority = 'sedang';

    public string $description = '';

    public bool $submitted = false;

    public string $createdCode = '';

    public function mount(): void
    {
        $this->role = $this->resolveDemoRole();
    }

    public function updatedLab(): void
    {
        $this->computer = '';
    }

    public function submit(): void
    {
        $this->validate([
            'lab' => 'required',
            'computer' => 'required',
            'priority' => 'required|in:kritis,tinggi,sedang,rendah',
            'description' => 'required|min:20|max:1000',
        ], [
            'computer.required' => 'Pilih unit PC yang bermasalah.',
            'description.required' => 'Jelaskan gejala kerusakan yang terjadi.',
            'description.min' => 'Deskripsi minimal 20 karakter agar teknisi memahami masalah.',
        ]);

        if (MockData::activeTicketFor($this->computer)) {
            $this->addError('computer', 'PC ini masih memiliki tiket aktif. Tambahkan komentar pada tiket tersebut.');

            return;
        }

        foreach (MockData::computers() as $computer) {
            if ($computer['code'] === $this->computer && $computer['condition'] === 'rusak_permanen') {
                $this->addError('computer', 'PC berstatus rusak permanen. Laporan tidak dapat dibuat sampai kondisinya dikembalikan.');

                return;
            }
        }

        $this->createdCode = 'TK-2026-'.str_pad((string) (count(MockData::tickets()) + 1), 3, '0', STR_PAD_LEFT);
        $this->submitted = true;
    }

    public function createAnother(): void
    {
        $this->reset(['computer', 'description', 'priority', 'submitted', 'createdCode']);
        $this->priority = 'sedang';
    }

    public function render()
    {
        $computers = array_values(array_filter(MockData::computers(), fn (array $computer) => $computer['lab_id'] === $this->lab));
        $selected = null;

        foreach (MockData::computers() as $computer) {
            if ($computer['code'] === $this->computer) {
                $selected = $computer;
                break;
            }
        }

        return view('livewire.tickets.create', [
            'labs' => MockData::labs(),
            'computers' => $computers,
            'selected' => $selected,
            'activeTicket' => $this->computer ? MockData::activeTicketFor($this->computer) : null,
            'priorities' => MockData::priorityMeta(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Lapor Kerusakan',
            'subtitle' => 'Buat laporan baru',
            'page' => 'tickets.create',
        ]);
    }
}
