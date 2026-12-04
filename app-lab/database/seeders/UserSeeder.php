<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed akun Super Admin awal, akun demo tiap role, dan contoh akun pending.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Siti Nurhaliza',
                'username' => 'siti.nurhaliza',
                'email' => 'siti@lab.ac.id',
                'status' => User::STATUS_ACTIVE,
                'roles' => [Role::SUPER_ADMIN],
            ],
            [
                'name' => 'Rani Puspitasari',
                'username' => 'rani.puspita',
                'email' => 'rani@lab.ac.id',
                'status' => User::STATUS_ACTIVE,
                'roles' => [Role::ASISTEN],
            ],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi.santoso',
                'email' => 'budi@lab.ac.id',
                'status' => User::STATUS_ACTIVE,
                'roles' => [Role::TEKNISI],
            ],
            [
                'name' => 'Dr. Ahmad Fauzi',
                'username' => 'ahmad.fauzi',
                'email' => 'ahmad@lab.ac.id',
                'status' => User::STATUS_ACTIVE,
                'roles' => [Role::KEPALA_LAB],
            ],
            [
                'name' => 'Yoga Pratama',
                'username' => 'yoga.pratama',
                'email' => 'yoga@lab.ac.id',
                'status' => User::STATUS_PENDING,
                'roles' => [],
            ],
            [
                'name' => 'Lestari Wulandari',
                'username' => 'lestari.wulandari',
                'email' => 'lestari@lab.ac.id',
                'status' => User::STATUS_PENDING,
                'roles' => [],
            ],
            [
                'name' => 'Hendra Gunawan',
                'username' => 'hendra.gunawan',
                'email' => 'hendra@lab.ac.id',
                'status' => User::STATUS_INACTIVE,
                'roles' => [Role::TEKNISI],
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'username' => $account['username'],
                    'password' => 'password',
                    'status' => $account['status'],
                ],
            );

            $user->roles()->sync(
                Role::query()->whereIn('name', $account['roles'])->pluck('id'),
            );
        }
    }
}
