<?php

namespace App\Console\Commands;

use App\Services\LockService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tickets:release-expired-locks')]
#[Description('Lepas lock tiket yang melewati batas waktu tidak aktif')]
class ReleaseExpiredTicketLocks extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(LockService $locks): int
    {
        $released = $locks->releaseExpired();

        $this->info($released > 0
            ? $released.' lock tiket dilepas otomatis.'
            : 'Tidak ada lock tiket yang kedaluwarsa.');

        return self::SUCCESS;
    }
}
