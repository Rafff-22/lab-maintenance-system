<?php

namespace App\Livewire\Users;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithDemoRole;

    public string $q = '';

    public string $roleFilter = 'all';

    public string $statusFilter = 'all';

    public ?string $editingId = null;

    public array $pendingRoles = [];

    /** Perubahan role pada sesi demo (tanpa database). */
    public array $assigned = [];

    public function mount(): void
    {
        $this->role = $this->resolveDemoRole();

        if (request('user')) {
            $this->openEditor((string) request('user'));
        }
    }

    public function openEditor(string $id): void
    {
        $this->editingId = $id;

        foreach ($this->users() as $user) {
            if ($user['id'] === $id) {
                $this->pendingRoles = $this->assigned[$id]['roles'] ?? $user['roles'];
                break;
            }
        }
    }

    public function closeEditor(): void
    {
        $this->editingId = null;
        $this->pendingRoles = [];
    }

    public function toggleRole(string $role): void
    {
        if (in_array($role, $this->pendingRoles, true)) {
            $this->pendingRoles = array_values(array_diff($this->pendingRoles, [$role]));
        } else {
            $this->pendingRoles[] = $role;
        }
    }

    public function saveRoles(): void
    {
        if (! $this->editingId) {
            return;
        }

        $this->validate(['pendingRoles' => 'required|array|min:1'], [
            'pendingRoles.required' => 'Pilih minimal satu role untuk pengguna ini.',
        ]);

        $this->assigned[$this->editingId] = ['roles' => array_values($this->pendingRoles), 'status' => 'active'];
        $this->dispatch('notify', message: 'Role pengguna berhasil diperbarui.', type: 'success');
        $this->closeEditor();
    }

    public function setStatus(string $id, string $status): void
    {
        $this->assigned[$id] = [
            'roles' => $this->assigned[$id]['roles'] ?? [],
            'status' => $status,
        ];
        $this->dispatch('notify', message: 'Status pengguna diperbarui.', type: 'info');
    }

    public function render()
    {
        $users = $this->users();

        if ($this->roleFilter !== 'all') {
            $users = array_values(array_filter($users, fn (array $user) => in_array($this->roleFilter, $user['roles'], true)));
        }
        if ($this->statusFilter !== 'all') {
            $users = array_values(array_filter($users, fn (array $user) => $user['status'] === $this->statusFilter));
        }
        if (trim($this->q) !== '') {
            $needle = mb_strtolower(trim($this->q));
            $users = array_values(array_filter($users, fn (array $user) => str_contains(mb_strtolower($user['name'].' '.$user['email'].' '.$user['username'].' '.$user['lab']), $needle)));
        }

        $editing = null;
        foreach ($this->users() as $user) {
            if ($user['id'] === $this->editingId) {
                $editing = $user;
                break;
            }
        }

        return view('livewire.users.index', [
            'users' => $users,
            'pending' => array_values(array_filter($this->users(), fn (array $user) => $user['status'] === 'pending')),
            'editing' => $editing,
            'roles' => MockData::roles(),
            'stats' => MockData::stats(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Manajemen Pengguna',
            'subtitle' => 'Kelola akun dan penetapan role',
            'page' => 'users.index',
        ]);
    }

    private function users(): array
    {
        return array_map(function (array $user) {
            if (isset($this->assigned[$user['id']])) {
                $user['roles'] = $this->assigned[$user['id']]['roles'];
                $user['status'] = $this->assigned[$user['id']]['status'];
            }

            return $user;
        }, MockData::users());
    }
}
