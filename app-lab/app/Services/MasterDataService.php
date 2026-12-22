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
        ]);

        if (! $lab->exists) {
            $lab->is_active = true;
        }

        $lab->save();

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
        ]);

        if (! $computer->exists) {
            $computer->is_active = true;
        }

        $computer->save();

        return $computer->refresh();
    }

    public function isSupervisor(User $user): bool
    {
        return $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }

    /**
     * Aktifkan atau nonaktifkan ruang lab.
     */
    public function setLabActive(User $actor, Lab $lab, bool $active): Lab
    {
        $this->authorize($actor);

        $lab->forceFill(['is_active' => $active])->save();

        return $lab->refresh();
    }

    /**
     * Aktifkan atau nonaktifkan unit PC.
     */
    public function setComputerActive(User $actor, Computer $computer, bool $active): Computer
    {
        $this->authorize($actor);

        $computer->forceFill(['is_active' => $active])->save();

        return $computer->refresh();
    }

    private function authorize(User $actor): void
    {
        if (! $this->isSupervisor($actor)) {
            throw new AuthorizationException('Hanya Kepala Lab atau Super Admin yang dapat mengubah master data.');
        }
    }
}
