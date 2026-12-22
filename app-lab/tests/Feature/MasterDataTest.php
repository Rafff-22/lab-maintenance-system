<?php

namespace Tests\Feature;

use App\Livewire\Master\Index;
use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\User;
use App\Services\MasterDataService;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }
    }

    public function test_assistant_and_technician_cannot_open_master_data(): void
    {
        $this->actingAs($this->userWithRole(Role::ASISTEN))
            ->get('/master')
            ->assertForbidden();

        $this->actingAs($this->userWithRole(Role::TEKNISI))
            ->get('/master')
            ->assertForbidden();
    }

    public function test_kepala_lab_and_super_admin_can_open_master_data(): void
    {
        $this->actingAs($this->userWithRole(Role::KEPALA_LAB))
            ->get('/master')
            ->assertOk()
            ->assertSee('Master Lab & PC');

        $this->actingAs($this->userWithRole(Role::SUPER_ADMIN))
            ->get('/master')
            ->assertOk()
            ->assertSee('Master Lab & PC');
    }

    public function test_master_data_can_be_deactivated_and_reactivated(): void
    {
        $head = $this->userWithRole(Role::KEPALA_LAB);
        $lab = Lab::create(['name' => 'Lab A', 'location' => 'Gedung A', 'capacity' => 30, 'is_active' => true]);
        $computer = Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-01',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_NORMAL,
            'is_active' => true,
        ]);

        $service = app(MasterDataService::class);

        $this->assertFalse($service->setComputerActive($head, $computer, false)->is_active);
        $this->assertFalse($computer->fresh()->is_active);

        $this->assertFalse($service->setLabActive($head, $lab, false)->is_active);
        $this->assertFalse($lab->fresh()->is_active);

        $this->assertTrue($service->setComputerActive($head, $computer, true)->is_active);
        $this->assertTrue($service->setLabActive($head, $lab, true)->is_active);
    }

    public function test_lab_can_be_edited_from_master_data_page(): void
    {
        $head = $this->userWithRole(Role::KEPALA_LAB);
        $lab = Lab::create(['name' => 'Lab Lama', 'location' => 'Gedung A', 'capacity' => 30, 'is_active' => true]);

        $this->actingAs($head);

        Livewire::test(Index::class)
            ->call('openLabModal', (string) $lab->id)
            ->set('labForm.name', 'Lab Baru')
            ->set('labForm.location', 'Gedung B')
            ->set('labForm.capacity', 40)
            ->call('saveLab')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('labs', [
            'id' => $lab->id,
            'name' => 'Lab Baru',
            'location' => 'Gedung B',
            'capacity' => 40,
        ]);
    }

    public function test_editing_a_computer_cannot_use_another_computers_code(): void
    {
        $head = $this->userWithRole(Role::KEPALA_LAB);
        $lab = Lab::create(['name' => 'Lab A', 'location' => 'Gedung A', 'capacity' => 30, 'is_active' => true]);

        Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-01',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_NORMAL,
            'is_active' => true,
        ]);

        Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-02',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_NORMAL,
            'is_active' => true,
        ]);

        $this->actingAs($head);

        Livewire::test(Index::class)
            ->call('openPcModal', 'PC-02')
            ->set('pcForm.code', 'PC-01')
            ->call('savePc')
            ->assertHasErrors(['pcForm.code']);

        $this->assertDatabaseHas('computers', ['code' => 'PC-02']);
        $this->assertDatabaseMissing('computers', ['code' => 'PC-01', 'id' => 2]);
    }

    public function test_inactive_computer_cannot_be_reported(): void
    {
        $assistant = $this->userWithRole(Role::ASISTEN);
        $lab = Lab::create(['name' => 'Lab A', 'location' => 'Gedung A', 'capacity' => 30, 'is_active' => true]);

        $computer = Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-01',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_NORMAL,
            'is_active' => false,
        ]);

        $this->expectException(ValidationException::class);

        app(TicketService::class)->report($assistant, $computer, 'PC tidak menyala sama sekali.');
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }
}
