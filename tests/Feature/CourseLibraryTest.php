<?php

namespace Tests\Feature;

use App\Enums\DepartmentRole;
use App\Models\Chapter;
use App\Models\ChapterProgress;
use App\Models\Course;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use App\Services\Quiz\AttemptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_administrator_installs_the_library_once(): void
    {
        $admin = User::factory()->organizationAdmin()->for(Organization::factory())->create();

        $this->actingAs($admin)->get(route('trainer.courses.index'))->assertSee('Nahrať hotové kurzy');
        $this->actingAs($admin)->post(route('trainer.library.store'))->assertRedirect(route('trainer.courses.index'));
        $this->actingAs($admin)->post(route('trainer.library.store'));

        $this->assertSame(9, Course::where('organization_id', $admin->organization_id)->count());
        $this->assertSame(10, Quiz::where('organization_id', $admin->organization_id)->count());
        $this->assertSame(80, Question::where('organization_id', $admin->organization_id)->count());
        $this->actingAs($admin)->get(route('trainer.courses.index'))->assertDontSee('Nahrať hotové kurzy');
    }

    public function test_installed_courses_have_long_lessons_and_a_cover(): void
    {
        Storage::fake(config('cysa.materials.disk'));
        $admin = User::factory()->organizationAdmin()->for(Organization::factory())->create();

        $this->actingAs($admin)->post(route('trainer.library.store'));

        $this->assertSame(26, Chapter::count());
        Chapter::all()->each(fn (Chapter $chapter) => $this->assertGreaterThan(900, mb_strlen(strip_tags($chapter->content)), $chapter->title));
        Course::all()->each(fn (Course $course) => Storage::disk(config('cysa.materials.disk'))->assertExists((string) $course->cover_path));
    }

    public function test_final_test_opens_only_after_all_lessons_and_the_course_page_says_so(): void
    {
        $admin = User::factory()->organizationAdmin()->for(Organization::factory())->create();
        $this->actingAs($admin)->post(route('trainer.library.store'));
        $course = Course::where('slug', 'kniznica-hesla')->firstOrFail();
        $quiz = $course->quizzes()->firstOrFail();
        $employee = User::factory()->employee()->for($admin->organization)->create();
        $department = Department::factory()->for($admin->organization)->create();
        $department->members()->attach($employee->id, ['role' => DepartmentRole::Employee->value]);
        $course->assignments()->create(['department_id' => $department->id]);
        $attempts = app(AttemptService::class);

        $this->actingAs($employee)->get(route('courses.show', $course))
            ->assertSee('Spustiť kurz')
            ->assertSee('Test sa odomkne po dokončení všetkých lekcií kurzu.');
        $this->assertFalse($attempts->availability($quiz, $employee)->canStart);

        $course->update(['sequential_chapters' => false]);
        $this->assertFalse($attempts->availability($quiz, $employee)->canStart);

        foreach ($course->orderedChapters(publishedOnly: true) as $chapter) {
            $this->post(route('employee.chapters.complete', [$course, $chapter]));
        }

        $this->assertTrue($attempts->availability($quiz, $employee)->canStart);
        $attempt = $attempts->start($quiz, $employee);

        // A lesson that is no longer done closes even the attempt already open.
        ChapterProgress::where('user_id', $employee->id)->delete();
        $this->assertNull($attempts->availability($quiz, $employee)->inProgress);
        $this->get(route('employee.attempts.play', $attempt))->assertRedirect(route('courses.show', $course));

        foreach ($course->orderedChapters(publishedOnly: true) as $chapter) {
            $this->post(route('employee.chapters.complete', [$course, $chapter]));
        }
        $this->get(route('courses.show', $course))->assertSee('Pokračovať v teste');
    }

    public function test_every_library_question_has_a_correct_and_a_wrong_answer(): void
    {
        $admin = User::factory()->organizationAdmin()->for(Organization::factory())->create();
        $this->actingAs($admin)->post(route('trainer.library.store'));

        foreach (Question::with('options')->get() as $question) {
            $correct = $question->options->where('is_correct', true)->count();

            $this->assertGreaterThan(0, $correct, $question->body);
            $this->assertLessThan($question->options->count(), $correct, $question->body);
        }
    }

    public function test_trainers_and_employees_cannot_install_the_library(): void
    {
        foreach (['trainer', 'employee'] as $role) {
            $user = User::factory()->{$role}()->for(Organization::factory())->create();

            $this->actingAs($user)->post(route('trainer.library.store'))->assertForbidden();
        }

        $this->assertSame(0, Course::count());
    }
}
