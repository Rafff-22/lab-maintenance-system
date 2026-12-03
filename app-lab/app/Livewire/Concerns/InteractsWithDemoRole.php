<?php

namespace App\Livewire\Concerns;

use App\Support\MockData;

/**
 * Membaca peran demo dari query string `?as=` agar seluruh halaman
 * dapat dijelajahi tanpa autentikasi pada Fase 2.
 */
trait InteractsWithDemoRole
{
    public string $role = 'asisten';

    protected function resolveDemoRole(?string $role = null): string
    {
        return MockData::resolveRole($role ?? request()->query('as'));
    }
}
