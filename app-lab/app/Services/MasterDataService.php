<?php

namespace App\Services;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Operasi master data laboratorium dan unit PC.
 */
class MasterDataService
{
    /**
     * @param  array{name: string, location: string, capacity: int}  $data
     */
    public function saveLab(User $actor, array $data, ?Lab $lab = null): Lab
    {
        $this->authorize($actor);

        $lab ??= new Lab;

        $lab->fill([
            'name' => trim($data['name']),
            'location' => trim($data['location']),
            'capacity' => (int) $data['capacity'],
            'is_active' => true,
        ])->save();

        return $lab->refresh();
    }

    /**
     * @param  array{code: string, lab_id: int|string, specification: string, condition: string, status: string}  $data
     */
    public function saveComputer(User $actor, array $data, ?Computer $computer = null): Computer
    {
        $this->authorize($actor);

        $computer ??= new Computer;

        $condition = $data['condition'];

        // Kondisi rusak permanen hanya boleh diset Kepala Lab atau Super Admin.
        if ($condition === Computer::CONDITION_RUSAK_PERMANEN && ! $this->isSupervisor($actor)) {
            $condition = $computer->condition ?? Computer::CONDITION_NORMAL;
        }

        $status = $condition === Computer::CONDITION_RUSAK_PERMANEN
            ? Computer::STATUS_RUSAK
            : $data['status'];

        $computer->fill([
            'lab_id' => (int) $data['lab_id'],
            'code' => mb_strtoupper(trim($data['code'])),
            'specification' => trim($data['specification']),
            'condition' => $condition,
            'status' => $status,
            'is_active' => true,
        ])->save();

        return $computer->refresh();
    }

    public function isSupervisor(User $user): bool
    {
        return $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }

    private function authorize(User $actor): void
    {
        if (! $this->isSupervisor($actor)) {
            throw new AuthorizationException('Hanya Kepala Lab atau Super Admin yang dapat mengubah master data.');
        }
    }
}
