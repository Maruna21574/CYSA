<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Users\UserTable;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\AccountInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $organizationAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->organizationAdmin = User::factory()->organizationAdmin()->create();
    }

    public function test_organization_admin_creates_employee_in_own_organization_with_invitation(): void
    {
        $this->actingAs($this->organizationAdmin)
            ->post(route('users.store'), [
                'first_name' => 'Jana',
                'last_name' => 'Kováčová',
                'email' => 'Jana@Example.com',
                'role' => UserRole::Employee->value,
            ])
            ->assertRedirect(route('users.index'));

        $employee = User::where('email', 'jana@example.com')->firstOrFail();

        $this->assertSame($this->organizationAdmin->organization_id, $employee->organization_id);
        $this->assertSame(UserRole::Employee, $employee->role);
        Notification::assertSentTo($employee, AccountInvitation::class);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::UserCreated->value, 'auditable_id' => $employee->id]);
    }

    public function test_user_created_with_password_is_not_invited_by_default(): void
    {
        $this->actingAs($this->organizationAdmin)->post(route('users.store'), [
            'first_name' => 'Peter',
            'last_name' => 'Novák',
            'email' => 'peter@example.com',
            'role' => UserRole::Trainer->value,
            'password' => 'bezpecne123',
        ]);

        $trainer = User::where('email', 'peter@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('bezpecne123', $trainer->password));
        Notification::assertNothingSentTo($trainer);
    }

    public function test_organization_admin_cannot_assign_organization_or_privileged_roles(): void
    {
        $otherOrganization = Organization::factory()->create();

        $this->actingAs($this->organizationAdmin)
            ->post(route('users.store'), [
                'first_name' => 'X', 'last_name' => 'Y', 'email' => 'x@example.com',
                'role' => UserRole::OrganizationAdmin->value,
                'organization_id' => $otherOrganization->id,
            ])
            ->assertSessionHasErrors(['role', 'organization_id']);

        $this->assertDatabaseMissing(User::class, ['email' => 'x@example.com']);
    }

    public function test_organization_admin_cannot_touch_users_of_another_organization(): void
    {
        $foreignEmployee = User::factory()->employee()->create();

        $this->actingAs($this->organizationAdmin)->get(route('users.edit', $foreignEmployee))->assertForbidden();
        $this->actingAs($this->organizationAdmin)
            ->put(route('users.update', $foreignEmployee), [
                'first_name' => 'Hacked', 'last_name' => 'X', 'email' => $foreignEmployee->email, 'role' => 'employee',
            ])
            ->assertForbidden();
        $this->actingAs($this->organizationAdmin)->delete(route('users.destroy', $foreignEmployee))->assertForbidden();

        $this->assertNotSame('Hacked', $foreignEmployee->fresh()->first_name);
    }

    public function test_organization_admin_cannot_edit_other_organization_admin_of_same_organization(): void
    {
        $colleague = User::factory()->organizationAdmin()->for($this->organizationAdmin->organization)->create();

        $this->actingAs($this->organizationAdmin)->get(route('users.edit', $colleague))->assertForbidden();
    }

    public function test_user_list_shows_only_own_organization(): void
    {
        $own = User::factory()->employee()->for($this->organizationAdmin->organization)->create(['last_name' => 'Vlastný']);
        User::factory()->employee()->create(['last_name' => 'Cudzí']);

        Livewire::actingAs($this->organizationAdmin)
            ->test(UserTable::class)
            ->assertSee($own->email)
            ->assertDontSee('Cudzí');
    }

    public function test_super_admin_role_filter_offers_company_roles(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        Livewire::actingAs($superAdmin)
            ->test(UserTable::class)
            ->assertSee('Zamestnanec');
    }

    public function test_super_admin_create_form_offers_company_roles(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('users.create'))
            ->assertOk()
            ->assertSee('Administrátor firmy')
            ->assertSee('Školiteľ')
            ->assertSee('Zamestnanec');
    }

    public function test_deactivation_of_foreign_user_through_livewire_is_refused(): void
    {
        $foreignEmployee = User::factory()->employee()->create();

        Livewire::actingAs($this->organizationAdmin)
            ->test(UserTable::class)
            ->call('toggleActive', $foreignEmployee->id)
            ->assertNotFound();

        $this->assertTrue($foreignEmployee->fresh()->is_active);
    }

    public function test_organization_admin_can_deactivate_own_employee(): void
    {
        $employee = User::factory()->employee()->for($this->organizationAdmin->organization)->create();

        Livewire::actingAs($this->organizationAdmin)
            ->test(UserTable::class)
            ->call('toggleActive', $employee->id);

        $this->assertFalse($employee->fresh()->is_active);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::UserDeactivated->value, 'auditable_id' => $employee->id]);
    }

    public function test_super_admin_role_change_is_audited_and_own_role_is_locked(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $trainer = User::factory()->trainer()->create();

        $this->actingAs($superAdmin)
            ->put(route('users.update', $trainer), [
                'first_name' => $trainer->first_name,
                'last_name' => $trainer->last_name,
                'email' => $trainer->email,
                'role' => UserRole::OrganizationAdmin->value,
                'organization_id' => $trainer->organization_id,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertSame(UserRole::OrganizationAdmin, $trainer->fresh()->role);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::UserRoleChanged->value, 'auditable_id' => $trainer->id]);

        $this->actingAs($superAdmin)
            ->put(route('users.update', $superAdmin), [
                'first_name' => 'A', 'last_name' => 'B', 'email' => $superAdmin->email,
                'role' => UserRole::Employee->value, 'organization_id' => $trainer->organization_id,
            ])
            ->assertSessionHasErrors('role');
    }

    public function test_user_cannot_delete_own_account(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->delete(route('users.destroy', $superAdmin))->assertForbidden();

        $this->assertNotSoftDeleted($superAdmin);
    }

    public function test_trainers_and_employees_cannot_open_user_management(): void
    {
        $this->actingAs(User::factory()->trainer()->create())->get(route('users.index'))->assertForbidden();
        $this->actingAs(User::factory()->employee()->create())->get(route('users.index'))->assertForbidden();
    }

    public function test_invited_user_can_set_password_and_log_in(): void
    {
        $this->actingAs($this->organizationAdmin)->post(route('users.store'), [
            'first_name' => 'Nový', 'last_name' => 'Žiak', 'email' => 'novy@example.com', 'role' => 'employee',
        ]);
        Auth::guard('web')->logout();

        $employee = User::where('email', 'novy@example.com')->firstOrFail();
        $url = null;
        Notification::assertSentTo($employee, AccountInvitation::class, function (AccountInvitation $notification) use ($employee, &$url): bool {
            $url = $notification->toMail($employee)->actionUrl;

            return true;
        });

        $this->get($url)->assertOk()->assertSee(__('Aktivácia účtu'));

        $token = str($url)->after('/invitation/')->before('?')->toString();

        Livewire::test(ResetPassword::class, ['token' => $token, 'invitation' => true])
            ->set('email', 'novy@example.com')
            ->set('password', 'mojeHeslo42')
            ->set('password_confirmation', 'mojeHeslo42')
            ->call('resetPassword')
            ->assertHasNoErrors()
            ->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('mojeHeslo42', $employee->fresh()->password));
    }

    public function test_invitation_link_stays_valid_longer_than_password_reset(): void
    {
        $employee = User::factory()->employee()->for($this->organizationAdmin->organization)->create();
        $token = Password::broker('invitations')->createToken($employee);

        $this->travel(2)->days();

        Livewire::test(ResetPassword::class, ['token' => $token, 'invitation' => true])
            ->set('email', $employee->email)
            ->set('password', 'mojeHeslo42')
            ->set('password_confirmation', 'mojeHeslo42')
            ->call('resetPassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('mojeHeslo42', $employee->fresh()->password));
    }
}
