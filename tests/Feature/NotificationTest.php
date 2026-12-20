<?php

namespace Tests\Feature;

use App\Enums\DepartmentRole;
use App\Enums\ResultVisibility;
use App\Livewire\NotificationBell;
use App\Livewire\Trainer\ChapterMaterials;
use App\Livewire\Trainer\CourseAssignments;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use App\Notifications\AnnouncementNotification;
use App\Notifications\CourseAssignedNotification;
use App\Notifications\DeadlineApproachingNotification;
use App\Notifications\MaterialAddedNotification;
use App\Notifications\QuizPublishedNotification;
use App\Notifications\QuizResultNotification;
use App\Services\Quiz\AttemptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private User $trainer;

    private User $employee;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->course = Course::factory()->published()->create();
        $this->trainer = $this->course->author;
        Chapter::factory()->forCourse($this->course)->create();
        $this->department = Department::factory()->for($this->course->organization)->create();
        $this->employee = User::factory()->employee()->for($this->course->organization)->create();
        $this->department->members()->attach($this->employee->id, ['role' => DepartmentRole::Employee->value]);
    }

    private function assignDepartment(): void
    {
        $this->course->assignments()->create(['department_id' => $this->department->id]);
    }

    private function publishedQuiz(array $attributes = []): Quiz
    {
        $quiz = Quiz::factory()->forCourse($this->course)->published()->create($attributes);
        $question = Question::factory()->by($this->trainer)->create();
        $quiz->questions()->attach($question->id, ['position' => 0]);

        return $quiz;
    }

    public function test_employees_are_notified_when_published_course_is_assigned(): void
    {
        Notification::fake();
        $inactive = User::factory()->employee()->inactive()->for($this->course->organization)->create();
        $this->department->members()->attach($inactive->id, ['role' => DepartmentRole::Employee->value]);

        Livewire::actingAs($this->trainer)
            ->test(CourseAssignments::class, ['course' => $this->course])
            ->set('departmentId', (string) $this->department->id)
            ->call('assignDepartment');

        Notification::assertSentTo($this->employee, CourseAssignedNotification::class);
        Notification::assertNotSentTo($inactive, CourseAssignedNotification::class);
        Notification::assertNotSentTo($this->trainer, CourseAssignedNotification::class);
    }

    public function test_nothing_is_sent_for_draft_course(): void
    {
        Notification::fake();
        $this->course->forceFill(['status' => 'draft'])->save();

        Livewire::actingAs($this->trainer)
            ->test(CourseAssignments::class, ['course' => $this->course])
            ->set('departmentId', (string) $this->department->id)
            ->call('assignDepartment');

        Notification::assertNothingSent();
    }

    public function test_quiz_publication_is_announced_only_once(): void
    {
        $this->assignDepartment();
        $quiz = Quiz::factory()->forCourse($this->course)->create();
        $quiz->questions()->attach(Question::factory()->by($this->trainer)->create()->id, ['position' => 0]);
        Notification::fake();

        $this->actingAs($this->trainer)->patch(route('trainer.quizzes.status', $quiz), ['status' => 'published']);
        $this->actingAs($this->trainer)->patch(route('trainer.quizzes.status', $quiz), ['status' => 'draft']);
        $this->actingAs($this->trainer)->patch(route('trainer.quizzes.status', $quiz), ['status' => 'published']);

        Notification::assertSentToTimes($this->employee, QuizPublishedNotification::class, 1);
    }

    public function test_new_material_is_announced(): void
    {
        $this->assignDepartment();
        Notification::fake();

        Livewire::actingAs($this->trainer)
            ->test(ChapterMaterials::class, ['chapter' => $this->course->chapters()->first()])
            ->set('linkUrl', 'https://example.com/navod')
            ->call('saveLink');

        Notification::assertSentTo($this->employee, MaterialAddedNotification::class);
    }

    public function test_result_notification_respects_quiz_visibility(): void
    {
        $this->assignDepartment();
        $service = app(AttemptService::class);

        $visible = $this->publishedQuiz();
        $hidden = $this->publishedQuiz(['show_result' => ResultVisibility::Never]);
        Notification::fake();

        $service->submit($service->start($visible, $this->employee));
        $service->submit($service->start($hidden, $this->employee));

        Notification::assertSentToTimes($this->employee, QuizResultNotification::class, 1);
    }

    public function test_deadline_reminder_is_sent_once_and_not_to_finished_employees(): void
    {
        $this->assignDepartment();
        $quiz = $this->publishedQuiz(['due_at' => now()->addHours(10)]);
        $finished = User::factory()->employee()->for($this->course->organization)->create();
        $this->department->members()->attach($finished->id, ['role' => DepartmentRole::Employee->value]);
        $service = app(AttemptService::class);
        $service->submit($service->start($quiz, $finished));
        Notification::fake();

        $this->artisan('notifications:deadlines')->assertSuccessful();
        $this->artisan('notifications:deadlines')->assertSuccessful();

        Notification::assertSentToTimes($this->employee, DeadlineApproachingNotification::class, 1);
        Notification::assertNotSentTo($finished, DeadlineApproachingNotification::class);
    }

    public function test_trainer_announcement_reaches_employees(): void
    {
        $this->assignDepartment();
        Notification::fake();

        $this->actingAs($this->trainer)
            ->post(route('trainer.courses.announcements.store', $this->course), ['title' => 'Test v piatok', 'body' => 'Nezabudnite sa pripraviť.'])
            ->assertSessionHas('success');

        Notification::assertSentTo($this->employee, AnnouncementNotification::class);

        $colleague = User::factory()->trainer()->for($this->course->organization)->create();
        $this->actingAs($colleague)
            ->post(route('trainer.courses.announcements.store', $this->course), ['title' => 'x', 'body' => 'y'])
            ->assertForbidden();

        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertSee('Test v piatok');
    }

    public function test_email_channel_only_when_enabled(): void
    {
        $notification = new CourseAssignedNotification($this->course);

        $this->assertSame(['database'], $notification->via($this->employee));

        $this->employee->forceFill(['email_notifications' => true])->save();
        $this->assertSame(['database', 'mail'], $notification->via($this->employee));
    }

    public function test_bell_marks_as_read_and_only_opens_own_notifications(): void
    {
        $this->employee->notify(new CourseAssignedNotification($this->course));
        $notification = $this->employee->notifications()->first();

        Livewire::actingAs($this->employee)
            ->test(NotificationBell::class)
            ->assertSee(__('Nový kurz'))
            ->call('open', $notification->id)
            ->assertRedirect(route('courses.show', $this->course));

        $this->assertNotNull($notification->fresh()->read_at);

        Livewire::actingAs(User::factory()->employee()->create())
            ->test(NotificationBell::class)
            ->call('open', $notification->id)
            ->assertNotFound();
    }

    public function test_notification_links_cannot_redirect_outside(): void
    {
        $this->assertSame(route('dashboard'), NotificationBell::safeUrl('https://evil.example/phish'));
        $this->assertSame(route('dashboard'), NotificationBell::safeUrl('//evil.example'));
        $this->assertSame('/courses/1', NotificationBell::safeUrl('/courses/1'));
    }

    public function test_profile_password_change_requires_current_password(): void
    {
        $this->actingAs($this->employee)
            ->put(route('profile.password'), ['current_password' => 'wrong', 'password' => 'noveHeslo123', 'password_confirmation' => 'noveHeslo123'])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($this->employee)
            ->put(route('profile.password'), ['current_password' => 'password', 'password' => 'noveHeslo123', 'password_confirmation' => 'noveHeslo123'])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('noveHeslo123', $this->employee->fresh()->password));

        $this->actingAs($this->employee)->put(route('profile.preferences'), ['email_notifications' => '1']);
        $this->assertTrue($this->employee->fresh()->email_notifications);
    }

    public function test_pages_render(): void
    {
        $this->employee->notify(new CourseAssignedNotification($this->course));

        $this->actingAs($this->employee)->get(route('notifications.index'))->assertOk()->assertSee(__('Nový kurz'));
        $this->actingAs($this->employee)->get(route('profile.edit'))->assertOk();
        $this->actingAs($this->trainer)->get(route('trainer.courses.announcements.index', $this->course))->assertOk();
    }
}
