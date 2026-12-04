<?php

namespace Tests\Feature\Services;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

abstract class TicketDomainTestCase extends TestCase
{
    use RefreshDatabase;

    protected int $ticketSequence = 0;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }

        foreach (['kritis' => 1, 'tinggi' => 2, 'sedang' => 3, 'rendah' => 5] as $priority => $days) {
            SlaPolicy::create(['priority' => $priority, 'target_working_days' => $days]);
        }

        config(['tickets.lock_timeout_minutes' => 30]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function userWithRole(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->roles()->attach(Role::query()->where('name', $role)->value('id'));

        return $user;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function computer(array $attributes = []): Computer
    {
        $lab = Lab::create([
            'name' => 'Lab Test '.Str::random(8),
            'capacity' => 30,
        ]);

        return Computer::create(array_merge([
            'lab_id' => $lab->id,
            'code' => 'PC-TEST',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_NORMAL,
        ], $attributes));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function ticket(Computer $computer, User $reporter, array $attributes = []): Ticket
    {
        $this->ticketSequence++;

        return Ticket::create(array_merge([
            'code' => 'TK-2026-'.str_pad((string) $this->ticketSequence, 3, '0', STR_PAD_LEFT),
            'computer_id' => $computer->id,
            'reporter_id' => $reporter->id,
            'description' => 'PC tidak mau menyala.',
            'priority' => Ticket::PRIORITY_SEDANG,
            'status' => Ticket::STATUS_OPEN,
            'reported_at' => now(),
        ], $attributes));
    }

    protected function assertValidationError(callable $callback, string $field, string $message): void
    {
        try {
            $callback();
        } catch (ValidationException $exception) {
            $this->assertSame($message, $exception->errors()[$field][0] ?? null);

            return;
        }

        $this->fail('Expected ValidationException was not thrown.');
    }
}
