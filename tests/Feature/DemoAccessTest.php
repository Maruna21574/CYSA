<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Trainer\CourseAssignments;
use App\Models\Course;
use App\Models\Department;
use App\Models\Organization;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\Demo\DemoWorkspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use Tests\TestCase;

class DemoAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('cysa.materials.disk'));
    }

    public function test_visitor_enters_the_sample_company_as_an_employee_with_own_account(): void
    {
        $this->post(route('demo.start', 'zamestnanec'))->assertRedirect(route('dashboard'));

        $visitor = auth()->user();
        $this->assertSame(UserRole::Employee, $visitor->role);
        $this->assertTrue($visitor->isDemo());
        $this->assertGreaterThan(0, QuizAttempt::where('user_id', $visitor->id)->count());

        $this->get(route('employee.dashboard'))->assertOk()->assertSee('Ukážka');
        $this->get(route('employee.certificates.index'))->assertOk();
    }

    public function test_visitor_keeps_the_account_when_switching_views(): void
    {
        $this->post(route('demo.start', 'zamestnanec'));
        $visitor = auth()->id();

        $this->post(route('demo.start', 'admin'))->assertRedirect(route('dashboard'));
        $this->assertSame(UserRole::OrganizationAdmin, auth()->user()->role);

        $this->post(route('demo.start', 'zamestnanec'));
        $this->assertSame($visitor, auth()->id());
    }

    public function test_buttons_on_the_public_page_keep_working_after_the_demo_opened_in_a_new_tab(): void
    {
        $this->get(route('site.demo'))->assertSee('target="_blank"', false);
        $token = session()->token();

        $this->post(route('demo.start', 'zamestnanec'));
        $this->assertSame($token, session()->token());

        $this->post(route('demo.leave'));
        $this->assertSame($token, session()->token());
        $this->assertGuest();
    }

    public function test_signed_in_customer_is_not_moved_into_the_demo(): void
    {
        $user = User::factory()->employee()->create();

        $this->actingAs($user)->post(route('demo.start', 'admin'))->assertRedirect(route('site.demo'));

        $this->assertAuthenticatedAs($user);
        $this->actingAs($user)->post(route('demo.leave'))->assertForbidden();
    }

    public function test_demo_accounts_cannot_change_anything_but_their_studies(): void
    {
        $this->post(route('demo.start', 'admin'));
        $admin = auth()->user();
        $course = Course::where('organization_id', $admin->organization_id)->firstOrFail();
        $employee = User::where('organization_id', $admin->organization_id)->where('role', UserRole::Employee)->firstOrFail();
        $users = User::count();

        $this->from(route('users.index'))->post(route('users.store'), ['email' => 'novy@example.com'])->assertSessionHas('error');
        $this->delete(route('trainer.courses.destroy', $course))->assertSessionHas('error');
        $this->delete(route('users.destroy', $employee))->assertSessionHas('error');
        $this->put(route('profile.password'), ['password' => 'Nove-heslo-123'])->assertSessionHas('error');
        $this->put(route('organization.settings.update'), ['name' => 'Iné'])->assertSessionHas('error');
        $this->post(route('trainer.ai.store'))->assertSessionHas('error');
        $this->get(route('impersonation.index'))->assertForbidden();

        $this->assertSame($users, User::count());
        $this->assertModelExists($course);
    }

    /** Runs alone: a hook registered too late only works when an earlier test has left it behind. */
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function test_demo_accounts_cannot_run_livewire_actions_that_write(): void
    {
        $this->post(route('demo.start', 'admin'));
        $course = Course::where('organization_id', auth()->user()->organization_id)->firstOrFail();
        $assignment = $course->assignments()->firstOrFail();

        Livewire::test(CourseAssignments::class, ['course' => $course])->call('unassign', $assignment->id)->assertDispatched('toast');

        $this->assertModelExists($assignment);
    }

    public function test_demo_administrator_sees_nothing_of_other_companies(): void
    {
        $other = Organization::factory()->create(['name' => 'Cudzia firma XQ']);
        User::factory()->for($other)->employee()->create(['first_name' => 'Cudzinec', 'last_name' => 'Xqzw']);
        $department = new Department(['name' => 'Cudzie oddelenie XQ']);
        $department->organization_id = $other->id;
        $department->save();

        $this->post(route('demo.start', 'admin'));

        $pages = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route): bool => in_array('GET', $route->methods(), true) && $route->parameterNames() === []
                && in_array('auth', $route->gatherMiddleware(), true))
            ->map(fn ($route): string => '/'.ltrim($route->uri(), '/'))
            ->push('/search?q=Xqzw', '/search?q=XQ');

        foreach ($pages as $page) {
            $content = (string) $this->get($page)->baseResponse->getContent();

            // The search page repeats the searched word itself.
            $this->assertStringNotContainsString('Cudzinec', $content, $page);
            $this->assertStringNotContainsString('Cudzia firma XQ', $content, $page);
            $this->assertStringNotContainsString('Cudzie oddelenie XQ', $content, $page);
        }
    }

    public function test_nothing_is_ever_e_mailed_to_demo_accounts(): void
    {
        config(['mail.default' => 'array']);

        Mail::raw('Ahoj', fn ($message) => $message->to('niekto@'.DemoWorkspace::EMAIL_DOMAIN)->subject('Test'));

        $this->assertCount(0, app('mailer')->getSymfonyTransport()->messages());
    }

    public function test_old_visitor_accounts_are_removed_with_their_history(): void
    {
        $this->post(route('demo.start', 'zamestnanec'));
        $visitor = auth()->id();
        $sample = QuizAttempt::where('user_id', '!=', $visitor)->count();

        $this->travel(7)->hours();
        $this->artisan('app:demo')->assertSuccessful();

        $this->assertDatabaseMissing('users', ['id' => $visitor]);
        $this->assertSame($sample, QuizAttempt::count());
        $this->assertSame(1, Organization::where('is_demo', true)->count());
    }

    public function test_demo_can_be_switched_off(): void
    {
        config(['cysa.demo' => false]);

        $this->post(route('demo.start', 'admin'))->assertNotFound();
        $this->assertGuest();
    }
}
