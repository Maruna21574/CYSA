<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Livewire\Admin\OrganizationTable;
use App\Livewire\Users\UserTable;
use App\Models\AuditLog;
use App\Models\Organization;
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

        $this->assertDatabaseHas(Organization::class, [
            'name' => 'Cyber firma',
            'slug' => 'cyber-firma',
        ]);

        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::OrganizationCreated->value, 'user_id' => $admin->id]);
    }

    public function test_organization_admin_can_create_employee_from_the_form(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->organizationAdmin()->for($organization)->create();

        // The form must not send the organization - an organization admin is bound to their own on the server.
        $this->actingAs($admin)->get(route('users.create'))->assertOk()->assertDontSee('name="organization_id"', false);

        $this->post(route('users.store'), [
            'first_name' => 'Eva', 'last_name' => 'Nová', 'email' => 'eva@firma.sk',
            'role' => UserRole::Employee->value, 'password' => 'heslo12345',
        ])->assertSessionHasNoErrors()->assertRedirect(route('users.index'));

        $this->assertSame($organization->id, User::where('email', 'eva@firma.sk')->value('organization_id'));
    }

    public function test_organization_dashboard_counts_only_its_own_trainers(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->organizationAdmin()->for($organization)->create();
        User::factory()->trainer()->for($organization)->create();
        User::factory()->trainer()->count(3)->create();

        $this->actingAs($admin)
            ->get(route('organization.dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Školitelia', '1', '+ 1 administrátor firmy'])
            ->assertSee(route('users.index', ['role' => 'trainer']), false);
    }

    public function test_organization_employee_list_is_scoped_to_the_selected_organization(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $organization = Organization::factory()->create();
        $otherOrganization = Organization::factory()->create();
        $employee = User::factory()->employee()->for($organization)->create(['first_name' => 'Anna', 'last_name' => 'Firma']);
        $otherEmployee = User::factory()->employee()->for($otherOrganization)->create(['first_name' => 'Peter', 'last_name' => 'InáFirma']);

        $this->actingAs($admin)
            ->get(route('users.index', ['organization' => $organization->id]))
            ->assertOk()
            ->assertSee($employee->email)
            ->assertDontSee($otherEmployee->email);

        Livewire::actingAs($admin)
            ->test(UserTable::class)
            ->set('organizationId', (string) $organization->id)
            ->assertSee($employee->email)
            ->assertDontSee($otherEmployee->email);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'first_name' => 'Nový',
                'last_name' => 'Zamestnanec',
                'email' => 'novy@firma.test',
                'role' => UserRole::Employee->value,
                'organization_id' => $organization->id,
                'password' => 'bezpecne123',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas(User::class, ['email' => 'novy@firma.test', 'organization_id' => $organization->id]);

    }

    public function test_super_admin_can_deactivate_organization(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $organization = Organization::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.organizations.update', $organization), [
                'name' => $organization->name,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->assertFalse($organization->fresh()->is_active);
    }

    public function test_organization_with_users_cannot_be_deleted(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $organization = Organization::factory()->create();
        User::factory()->for($organization)->create();

        $this->actingAs($admin)
            ->delete(route('admin.organizations.destroy', $organization))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted($organization);
    }

    public function test_organization_admin_cannot_manage_organizations(): void
    {
        $organizationAdmin = User::factory()->organizationAdmin()->create();

        $this->actingAs($organizationAdmin)->get(route('admin.organizations.index'))->assertForbidden();
        $this->actingAs($organizationAdmin)->post(route('admin.organizations.store'), ['name' => 'X'])->assertForbidden();
        $this->actingAs($organizationAdmin)->get(route('admin.organizations.edit', $organizationAdmin->organization))->assertForbidden();
    }

    public function test_organization_list_can_be_searched(): void
    {
        $admin = User::factory()->superAdmin()->create();
        Organization::factory()->create(['name' => 'Firma Martin']);
        Organization::factory()->create(['name' => 'Firma Nitra']);

        Livewire::actingAs($admin)
            ->test(OrganizationTable::class)
            ->set('search', 'Martin')
            ->assertSee('Firma Martin')
            ->assertDontSee('Firma Nitra');
    }
}
