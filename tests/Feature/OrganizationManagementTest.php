<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Livewire\Admin\SchoolTable;
use App\Livewire\Users\UserTable;
use App\Models\AuditLog;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrganizationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_an_organization(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.organizations.store'), [
                'name' => 'Cyber firma',
                'city' => 'Bratislava',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->assertDatabaseHas(School::class, [
            'name' => 'Cyber firma',
            'slug' => 'cyber-firma',
        ]);

        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::SchoolCreated->value, 'user_id' => $admin->id]);
    }

    public function test_organization_admin_can_create_employee_from_the_form(): void
    {
        $organization = School::factory()->create();
        $admin = User::factory()->schoolAdmin()->for($organization)->create();

        // The form must not send the organization - a school admin is bound to their own on the server.
        $this->actingAs($admin)->get(route('users.create'))->assertOk()->assertDontSee('name="school_id"', false);

        $this->post(route('users.store'), [
            'first_name' => 'Eva', 'last_name' => 'Nová', 'email' => 'eva@firma.sk',
            'role' => UserRole::Student->value, 'password' => 'heslo12345',
        ])->assertSessionHasNoErrors()->assertRedirect(route('users.index'));

        $this->assertSame($organization->id, User::where('email', 'eva@firma.sk')->value('school_id'));
    }

    public function test_organization_dashboard_counts_only_its_own_trainers(): void
    {
        $organization = School::factory()->create();
        $admin = User::factory()->schoolAdmin()->for($organization)->create();
        User::factory()->teacher()->for($organization)->create();
        User::factory()->teacher()->count(3)->create();

        $this->actingAs($admin)
            ->get(route('school.dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Školitelia', '1', '+ 1 administrátor firmy'])
            ->assertSee(route('users.index', ['role' => 'teacher']), false);
    }

    public function test_organization_employee_list_is_scoped_to_the_selected_organization(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $organization = School::factory()->create();
        $otherOrganization = School::factory()->create();
        $employee = User::factory()->student()->for($organization)->create(['first_name' => 'Anna', 'last_name' => 'Firma']);
        $otherEmployee = User::factory()->student()->for($otherOrganization)->create(['first_name' => 'Peter', 'last_name' => 'InáFirma']);

        $this->actingAs($admin)
            ->get(route('users.index', ['school' => $organization->id]))
            ->assertOk()
            ->assertSee($employee->email)
            ->assertDontSee($otherEmployee->email);

        Livewire::actingAs($admin)
            ->test(UserTable::class)
            ->set('schoolId', (string) $organization->id)
            ->assertSee($employee->email)
            ->assertDontSee($otherEmployee->email);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'first_name' => 'Nový',
                'last_name' => 'Zamestnanec',
                'email' => 'novy@firma.test',
                'role' => UserRole::Student->value,
                'school_id' => $organization->id,
                'password' => 'bezpecne123',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas(User::class, ['email' => 'novy@firma.test', 'school_id' => $organization->id]);

    }

    public function test_super_admin_can_deactivate_organization(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $school = School::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.organizations.update', $school), [
                'name' => $school->name,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->assertFalse($school->fresh()->is_active);
    }

    public function test_organization_with_users_cannot_be_deleted(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $school = School::factory()->create();
        User::factory()->for($school)->create();

        $this->actingAs($admin)
            ->delete(route('admin.organizations.destroy', $school))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted($school);
    }

    public function test_organization_admin_cannot_manage_organizations(): void
    {
        $schoolAdmin = User::factory()->schoolAdmin()->create();

        $this->actingAs($schoolAdmin)->get(route('admin.organizations.index'))->assertForbidden();
        $this->actingAs($schoolAdmin)->post(route('admin.organizations.store'), ['name' => 'X'])->assertForbidden();
        $this->actingAs($schoolAdmin)->get(route('admin.organizations.edit', $schoolAdmin->school))->assertForbidden();
    }

    public function test_organization_list_can_be_searched(): void
    {
        $admin = User::factory()->superAdmin()->create();
        School::factory()->create(['name' => 'Firma Martin']);
        School::factory()->create(['name' => 'Firma Nitra']);

        Livewire::actingAs($admin)
            ->test(SchoolTable::class)
            ->set('search', 'Martin')
            ->assertSee('Firma Martin')
            ->assertDontSee('Firma Nitra');
    }
}
