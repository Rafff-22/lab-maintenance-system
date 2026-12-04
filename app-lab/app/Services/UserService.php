<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserService
{
    /**
     * Tetapkan satu atau lebih role kepada user.
     *
     * User yang masih berstatus pending otomatis diaktifkan setelah role
     * ditetapkan, karena akun tanpa role tidak boleh mengakses fitur apa pun.
     *
     * @param  array<int, string>  $roleNames
     */
    public function assignRoles(User $user, array $roleNames): User
    {
        $roleNames = array_values(array_unique($roleNames));

        if ($roleNames === []) {
            throw ValidationException::withMessages([
                'pendingRoles' => 'Pilih minimal satu role untuk pengguna ini.',
            ]);
        }

        $roleIds = Role::query()->whereIn('name', $roleNames)->pluck('id');

        if ($roleIds->count() !== count($roleNames)) {
            throw ValidationException::withMessages([
                'pendingRoles' => 'Role yang dipilih tidak dikenal.',
            ]);
        }

        return DB::transaction(function () use ($user, $roleIds): User {
            $user->roles()->sync($roleIds);

            if ($user->isPending()) {
                $user->forceFill(['status' => User::STATUS_ACTIVE])->save();
            }

            return $user->refresh();
        });
    }

    /**
     * Ubah status akun user.
     */
    public function updateStatus(User $user, string $status): User
    {
        if (! in_array($status, [
            User::STATUS_PENDING,
            User::STATUS_ACTIVE,
            User::STATUS_INACTIVE,
        ], true)) {
            throw ValidationException::withMessages([
                'status' => 'Status akun tidak dikenal.',
            ]);
        }

        if ($status === User::STATUS_ACTIVE && $user->roles()->doesntExist()) {
            throw ValidationException::withMessages([
                'status' => 'Tetapkan role terlebih dahulu sebelum mengaktifkan akun.',
            ]);
        }

        $user->forceFill(['status' => $status])->save();

        return $user->refresh();
    }
}
