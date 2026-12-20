<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\DepartmentRole;
use App\Livewire\Departments\DepartmentMembers;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $organizationAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizationAdmin = User::factory()->organizationAdmin()->create();
    }

    public function test_organization_admin_can_create_department(): void
    {
        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.departments.store'), ['name' => '4.A'])
            ->assertRedirect();

        $this->assertDatabaseHas(Department::class, ['name' => '4.A', 'organization_id' => $this->organizationAdmin->organization_id]);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::DepartmentCreated->value]);
    }

    public function test_department_name_is_unique_within_organization(): void
    {
        Department::factory()->for($this->organizationAdmin->organization)->create(['name' => '4.A']);

        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.departments.store'), ['name' => '4.A'])
            ->assertSessionHasErrors('name');
    }

    public function test_organization_admin_cannot_open_department_of_another_organization(): void
    {
        $foreign = Department::factory()->create();

        $this->actingAs($this->organizationAdmin)->get(route('organization.departments.show', $foreign))->assertForbidden();
        $this->actingAs($this->organizationAdmin)->put(route('organization.departments.update', $foreign), ['name' => 'X'])->assertForbidden();
        $this->actingAs($this->organizationAdmin)->delete(route('organization.departments.destroy', $foreign))->assertForbidden();
    }

    public function test_department_list_shows_only_own_organization(): void
    {
        Department::factory()->for($this->organizationAdmin->organization)->create(['name' => 'Moja trieda']);
        Department::factory()->create(['name' => 'Cudzia trieda']);

        $this->actingAs($this->organizationAdmin)
            ->get(route('organization.departments.index'))
            ->assertOk()
            ->assertSee('Moja trieda')
            ->assertDontSee('Cudzia trieda');
    }

    public function test_members_can_be_added_and_removed(): void
    {
        $department = Department::factory()->for($this->organizationAdmin->organization)->create();
        $employee = User::factory()->employee()->for($this->organizationAdmin->organization)->create();
        $trainer = User::factory()->trainer()->for($this->organizationAdmin->organization)->create();

        $component = Livewire::actingAs($this->organizationAdmin)
            ->test(DepartmentMembers::class, ['department' => $department])
            ->call('add', $employee->id)
            ->set('addRole', 'trainer')
            ->call('add', $trainer->id);

        $this->assertSame(DepartmentRole::Employee->value, $department->members()->find($employee->id)->pivot->role);
        $this->assertSame(DepartmentRole::Trainer->value, $department->members()->find($trainer->id)->pivot->role);

        $component->call('remove', $employee->id);

        $this->assertFalse($department->members()->whereKey($employee->id)->exists());
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::DepartmentMemberRemoved->value]);
    }

    public function test_employee_of_another_organization_cannot_be_added(): void
    {
        $department = Department::factory()->for($this->organizationAdmin->organization)->create();
        $foreignEmployee = User::factory()->employee()->create();

        Livewire::actingAs($this->organizationAdmin)
            ->test(DepartmentMembers::class, ['department' => $department])
            ->call('add', $foreignEmployee->id)
            ->assertNotFound();

        $this->assertSame(0, $department->members()->count());
    }

    public function test_trainer_can_view_but_not_manage_own_department(): void
    {
        $department = Department::factory()->for($this->organizationAdmin->organization)->create();
        $trainer = User::factory()->trainer()->for($this->organizationAdmin->organization)->create();
        $employee = User::factory()->employee()->for($this->organizationAdmin->organization)->create();
        $department->members()->attach($trainer->id, ['role' => DepartmentRole::Trainer->value]);

        Livewire::actingAs($trainer)
            ->test(DepartmentMembers::class, ['department' => $department])
            ->assertOk()
            ->call('add', $employee->id)
            ->assertForbidden();
    }
}
