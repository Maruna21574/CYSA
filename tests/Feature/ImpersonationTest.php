<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\DepartmentRole;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\User;
use App\Services\Users\Impersonation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpersonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_switches_to_trainer_and_back(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $trainer = User::factory()->trainer()->create();

        $this->actingAs($superAdmin)
            ->post(route('impersonation.start', $trainer))
            ->assertRedirect(route('trainer.dashboard'));

        $this->assertAuthenticatedAs($trainer);
        $this->assertSame($superAdmin->id, session(Impersonation::SESSION_KEY));
        $this->get(route('trainer.dashboard'))->assertOk()->assertSee('Vrátiť sa na môj účet');

        $this->post(route('impersonation.stop'))->assertRedirect(route('impersonation.index'));

        $this->assertAuthenticatedAs($superAdmin);
        $this->assertFalse(session()->has(Impersonation::SESSION_KEY));
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::ImpersonationStarted->value, 'user_id' => $superAdmin->id, 'auditable_id' => $trainer->id]);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::ImpersonationStopped->value, 'user_id' => $superAdmin->id]);
        $this->assertNull($trainer->fresh()->last_login_at);
    }

    public function test_switching_again_keeps_the_original_account_for_returning(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $organizationAdmin = User::factory()->organizationAdmin()->create();
        $employee = User::factory()->employee()->for($organizationAdmin->organization)->create();

        $this->actingAs($superAdmin)->post(route('impersonation.start', $organizationAdmin));
        $this->post(route('impersonation.start', $employee))->assertRedirect(route('employee.dashboard'));
        $this->assertAuthenticatedAs($employee);

        $this->post(route('impersonation.stop'));
        $this->assertAuthenticatedAs($superAdmin);
    }

    public function test_employee_can_never_switch_to_a_higher_role(): void
    {
        $employee = User::factory()->employee()->create();
        $trainer = User::factory()->trainer()->for($employee->organization)->create();

        $this->actingAs($employee)->get(route('impersonation.index'))->assertForbidden();
        $this->actingAs($employee)->post(route('impersonation.start', $trainer))->assertForbidden();

        $this->assertAuthenticatedAs($employee);
    }

    public function test_while_switched_to_a_employee_only_the_original_rights_apply(): void
    {
        $organizationAdmin = User::factory()->organizationAdmin()->create();
        $employee = User::factory()->employee()->for($organizationAdmin->organization)->create();
        $otherOrganizationTrainer = User::factory()->trainer()->create();
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($organizationAdmin)->post(route('impersonation.start', $employee));

        // Rights of the organization admin still apply, never more.
        $this->post(route('impersonation.start', $otherOrganizationTrainer))->assertForbidden();
        $this->post(route('impersonation.start', $superAdmin))->assertForbidden();
        $this->assertAuthenticatedAs($employee);
    }

    public function test_organization_admin_switches_only_within_own_organization(): void
    {
        $organizationAdmin = User::factory()->organizationAdmin()->create();
        $ownTrainer = User::factory()->trainer()->for($organizationAdmin->organization)->create();
        $colleagueAdmin = User::factory()->organizationAdmin()->for($organizationAdmin->organization)->create();
        $foreignEmployee = User::factory()->employee()->create();

        $this->actingAs($organizationAdmin)->get(route('impersonation.index'))
            ->assertOk()
            ->assertSee($ownTrainer->email)
            ->assertDontSee($colleagueAdmin->email)
            ->assertDontSee($foreignEmployee->email);

        $this->post(route('impersonation.start', $colleagueAdmin))->assertForbidden();
        $this->post(route('impersonation.start', $foreignEmployee))->assertForbidden();
        $this->post(route('impersonation.start', $ownTrainer))->assertRedirect(route('trainer.dashboard'));
    }

    public function test_trainer_switches_only_to_employees_of_own_departments(): void
    {
        $trainer = User::factory()->trainer()->create();
        $department = Department::factory()->for($trainer->organization)->create();
        $ownEmployee = User::factory()->employee()->for($trainer->organization)->create();
        $otherEmployee = User::factory()->employee()->for($trainer->organization)->create();
        $department->members()->attach([
            $trainer->id => ['role' => DepartmentRole::Trainer->value],
            $ownEmployee->id => ['role' => DepartmentRole::Employee->value],
        ]);

        $this->actingAs($trainer)->post(route('impersonation.start', $otherEmployee))->assertForbidden();
        $this->actingAs($trainer)->post(route('impersonation.start', $ownEmployee))->assertRedirect(route('employee.dashboard'));
    }

    public function test_inactive_accounts_cannot_be_switched_to(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $inactive = User::factory()->trainer()->inactive()->create();

        $this->actingAs($superAdmin)->post(route('impersonation.start', $inactive))->assertForbidden();
    }

    public function test_password_change_and_data_export_are_blocked_while_switched(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $employee = User::factory()->employee()->create();

        $this->actingAs($superAdmin)->post(route('impersonation.start', $employee));

        $this->get(route('profile.export'))->assertForbidden();
        $this->put(route('profile.password'), [
            'current_password' => 'password', 'password' => 'noveHeslo123', 'password_confirmation' => 'noveHeslo123',
        ])->assertForbidden();
    }

    public function test_actions_done_while_switched_record_the_real_person(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $organizationAdmin = User::factory()->organizationAdmin()->create();
        $employee = User::factory()->employee()->for($organizationAdmin->organization)->create();

        $this->actingAs($superAdmin)->post(route('impersonation.start', $organizationAdmin));
        $this->put(route('users.update', $employee), [
            'first_name' => 'Nové', 'last_name' => $employee->last_name, 'email' => $employee->email, 'role' => 'employee',
        ]);

        $log = AuditLog::where('action', AuditAction::UserUpdated->value)->firstOrFail();
        $this->assertSame($organizationAdmin->id, $log->user_id);
        $this->assertSame($superAdmin->id, $log->metadata['impersonated_by']);
    }
}
