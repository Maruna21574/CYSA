<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\User;
use App\Notifications\AccountInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmployeeImportTest extends TestCase
{
    use RefreshDatabase;

    private User $organizationAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->organizationAdmin = User::factory()->organizationAdmin()->create();
    }

    public function test_employees_are_imported_into_department_and_invited(): void
    {
        $department = Department::factory()->for($this->organizationAdmin->organization)->create();
        $csv = "\xEF\xBB\xBFmeno;priezvisko;email\nJana;Kováčová;JANA@example.com\nMarek;Horváth;marek@example.com\n";

        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.employees.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('ziaci.csv', $csv),
                'department_id' => $department->id,
                'send_invitation' => '1',
            ])
            ->assertRedirect(route('users.index', ['role' => 'employee']))
            ->assertSessionHas('success');

        $jana = User::where('email', 'jana@example.com')->firstOrFail();

        $this->assertSame('Kováčová', $jana->last_name);
        $this->assertSame(UserRole::Employee, $jana->role);
        $this->assertSame($this->organizationAdmin->organization_id, $jana->organization_id);
        $this->assertSame(2, $department->employees()->count());
        Notification::assertSentTo($jana, AccountInvitation::class);
        $this->assertDatabaseHas(AuditLog::class, ['action' => AuditAction::UsersImported->value]);
    }

    public function test_nothing_is_imported_when_any_row_is_invalid(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $csv = "meno,priezvisko,email\nOk,Employee,ok@example.com\nZly,,zly-email\nDuplicitny,Ucet,taken@example.com\n";

        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.employees.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('ziaci.csv', $csv),
            ])
            ->assertSessionHas('import_errors', fn (array $errors): bool => array_keys($errors) === [3, 4]);

        $this->assertDatabaseMissing(User::class, ['email' => 'ok@example.com']);
        Notification::assertNothingSent();
    }

    public function test_file_without_required_columns_is_rejected(): void
    {
        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.employees.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('ziaci.csv', "name;mail\nJana;jana@example.com\n"),
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_department_of_another_organization_cannot_be_used(): void
    {
        $foreignDepartment = Department::factory()->create();

        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.employees.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('ziaci.csv', "meno;priezvisko;email\nJana;K;j@example.com\n"),
                'department_id' => $foreignDepartment->id,
            ])
            ->assertSessionHasErrors('department_id');

        $this->assertDatabaseMissing(User::class, ['email' => 'j@example.com']);
    }

    public function test_non_csv_upload_is_rejected(): void
    {
        $this->actingAs($this->organizationAdmin)
            ->post(route('organization.employees.import.store'), [
                'file' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_trainer_cannot_import_employees(): void
    {
        $trainer = User::factory()->trainer()->create();

        $this->actingAs($trainer)->get(route('organization.employees.import'))->assertForbidden();
    }
}
