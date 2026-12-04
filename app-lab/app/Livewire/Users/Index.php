<?php

namespace App\Livewire\Users;

use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public string $q = '';

    public string $roleFilter = 'all';

    public string $statusFilter = 'all';

    public ?string $editingId = null;

    /** @var array<int, string> */
    public array $pendingRoles = [];

    /** Halaman ini hanya dapat diakses Super Admin. */
    public string $role = Role::SUPER_ADMIN;

    public function mount(): void
    {
        if (request('user')) {
            $this->openEditor((string) request('user'));
        }
    }

    public function openEditor(string $id): void
    {
        $user = User::query()->with('roles')->find($id);

        if (! $user) {
            return;
        }

        $this->editingId = (string) $user->id;
        $this->pendingRoles = $user->roles->pluck('name')->all();
    }

    public function closeEditor(): void
    {
        $this->editingId = null;
        $this->pendingRoles = [];
        $this->resetValidation('pendingRoles');
    }

    public function toggleRole(string $role): void
    {
        if (in_array($role, $this->pendingRoles, true)) {
            $this->pendingRoles = array_values(array_diff($this->pendingRoles, [$role]));
        } else {
            $this->pendingRoles[] = $role;
        }
    }

    public function saveRoles(UserService $users): void
    {
        Gate::authorize('manage', User::class);

        $this->validate([
            'pendingRoles' => ['required', 'array', 'min:1'],
            'pendingRoles.*' => ['string', Rule::exists('roles', 'name')],
        ], [
            'pendingRoles.required' => 'Pilih minimal satu role untuk pengguna ini.',
            'pendingRoles.min' => 'Pilih minimal satu role untuk pengguna ini.',
            'pendingRoles.*.exists' => 'Role yang dipilih tidak dikenal.',
        ]);

        $user = User::query()->findOrFail($this->editingId);

        $users->assignRoles($user, $this->pendingRoles);

        $this->dispatch('notify', message: 'Role pengguna berhasil diperbarui.', type: 'success');
        $this->closeEditor();
    }

    public function setStatus(string $id, string $status, UserService $users): void
    {
        Gate::authorize('manage', User::class);

        $user = User::query()->findOrFail($id);

        $users->updateStatus($user, $status);

        $this->dispatch('notify', message: 'Status pengguna diperbarui.', type: 'info');
    }

    public function render()
    {
        $query = User::query()->with('roles');

        if ($this->roleFilter !== 'all') {
            $query->whereHas('roles', fn ($roles) => $roles->where('name', $this->roleFilter));
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if (trim($this->q) !== '') {
            $needle = '%'.trim($this->q).'%';

            $query->where(function ($search) use ($needle) {
                $search->where('name', 'like', $needle)
                    ->orWhere('email', 'like', $needle)
                    ->orWhere('username', 'like', $needle);
            });
        }

        $users = $query->orderBy('name')->get()
            ->map(fn (User $user) => $this->toArray($user))
            ->all();

        $pending = User::query()->with('roles')
            ->where('status', User::STATUS_PENDING)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => $this->toArray($user))
            ->all();

        $editing = null;

        if ($this->editingId !== null) {
            $editingUser = User::query()->with('roles')->find($this->editingId);
            $editing = $editingUser ? $this->toArray($editingUser) : null;
        }

        return view('livewire.users.index', [
            'users' => $users,
            'pending' => $pending,
            'editing' => $editing,
            'roles' => $this->roleOptions(),
            'stats' => [
                'users_active' => User::query()->where('status', User::STATUS_ACTIVE)->count(),
                'users_pending' => count($pending),
            ],
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Manajemen Pengguna',
            'subtitle' => 'Kelola akun dan penetapan role',
            'page' => 'users.index',
        ]);
    }

    /**
     * Bentuk array dipertahankan agar view Fase 2 tidak perlu diubah.
     *
     * @return array<string, mixed>
     */
    private function toArray(User $user): array
    {
        return [
            'id' => (string) $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name')->all(),
            'status' => $user->status,
            'last_login' => $user->last_login_at?->toIso8601String(),
            'lab' => '—',
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function roleOptions(): array
    {
        return Role::query()->orderBy('id')->get()
            ->mapWithKeys(fn (Role $role) => [
                $role->name => ['label' => $role->label, 'name' => $role->name],
            ])
            ->all();
    }
}
