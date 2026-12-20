<?php

namespace Tests\Feature;

use App\Enums\DepartmentRole;
use App\Livewire\Trainer\CourseAssignments;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Who can see a course: assignment through a department or directly, publication, availability date.
 */
class CourseAccessTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Chapter $chapter;

    private User $trainer;

    private User $employee;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->course = Course::factory()->published()->create();
        $this->trainer = $this->course->author;
        $this->chapter = Chapter::factory()->forCourse($this->course)->create(['title' => 'Bezpečné heslá']);
        $this->department = Department::factory()->for($this->course->organization)->create();
        $this->employee = User::factory()->employee()->for($this->course->organization)->create();
        $this->department->members()->attach($this->employee->id, ['role' => DepartmentRole::Employee->value]);
    }

    public function test_employee_sees_course_assigned_to_their_department(): void
    {
        Livewire::actingAs($this->trainer)
            ->test(CourseAssignments::class, ['course' => $this->course])
            ->set('departmentId', (string) $this->department->id)
            ->call('assignDepartment')
            ->assertHasNoErrors();

        $this->actingAs($this->employee)->get(route('employee.courses.index'))->assertSee($this->course->title);
        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertOk();
        $this->actingAs($this->employee)->get(route('chapters.show', [$this->course, $this->chapter]))->assertOk()->assertSee('Bezpečné heslá');
    }

    public function test_unassigned_employee_cannot_open_course(): void
    {
        $this->actingAs($this->employee)->get(route('employee.courses.index'))->assertDontSee($this->course->title);
        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertForbidden();
        $this->actingAs($this->employee)->get(route('chapters.show', [$this->course, $this->chapter]))->assertForbidden();
    }

    public function test_draft_course_is_hidden_even_when_assigned(): void
    {
        $this->course->assignments()->create(['user_id' => $this->employee->id]);
        $this->course->forceFill(['status' => 'draft'])->save();

        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertForbidden();
    }

    public function test_course_is_hidden_until_available_from(): void
    {
        $this->course->assignments()->create(['user_id' => $this->employee->id, 'available_from' => now()->addDay()]);

        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertForbidden();

        $this->travel(2)->days();

        $this->actingAs($this->employee)->get(route('courses.show', $this->course))->assertOk();
    }

    public function test_hidden_chapter_is_not_visible_to_employee(): void
    {
        $this->course->assignments()->create(['user_id' => $this->employee->id]);
        $hidden = Chapter::factory()->forCourse($this->course)->hidden()->create();

        $this->actingAs($this->employee)->get(route('chapters.show', [$this->course, $hidden]))->assertForbidden();
        $this->actingAs($this->trainer)->get(route('chapters.show', [$this->course, $hidden]))->assertOk();
    }

    public function test_department_of_another_organization_cannot_be_assigned(): void
    {
        $foreignDepartment = Department::factory()->create();

        Livewire::actingAs($this->trainer)
            ->test(CourseAssignments::class, ['course' => $this->course])
            ->set('departmentId', (string) $foreignDepartment->id)
            ->call('assignDepartment')
            ->assertNotFound();

        $this->assertSame(0, $this->course->assignments()->count());
    }

    public function test_employee_of_another_organization_cannot_be_assigned(): void
    {
        $foreignEmployee = User::factory()->employee()->create();

        Livewire::actingAs($this->trainer)
            ->test(CourseAssignments::class, ['course' => $this->course])
            ->call('assignEmployee', $foreignEmployee->id)
            ->assertNotFound();
    }

    public function test_chapter_of_another_course_is_not_reachable_through_this_course(): void
    {
        $this->course->assignments()->create(['user_id' => $this->employee->id]);
        $foreignChapter = Chapter::factory()->create();

        $this->actingAs($this->employee)->get(route('chapters.show', [$this->course, $foreignChapter]))->assertNotFound();
    }
}
