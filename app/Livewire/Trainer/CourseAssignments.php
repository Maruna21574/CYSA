<?php

namespace App\Livewire\Trainer;

use App\Enums\AuditAction;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\Department;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Services\Notifications\CourseNotifier;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Assigns a course to departments or individual employees of the course's organization.
 */
class CourseAssignments extends Component
{
    public Course $course;

    public string $departmentId = '';

    public string $employeeSearch = '';

    public ?string $availableFrom = null;

    public ?string $dueAt = null;

    public function mount(Course $course): void
    {
        $this->authorize('assign', $course);
        $this->course = $course;
    }

    public function assignDepartment(AuditLogger $audit): void
    {
        $this->authorize('assign', $this->course);
        $this->validate([
            'departmentId' => ['required', 'integer'],
            ...$this->dateRules(),
        ], attributes: ['departmentId' => __('oddelenie')]);

        $department = Department::where('organization_id', $this->course->organization_id)->findOrFail((int) $this->departmentId);

        $this->assign(['department_id' => $department->id], $audit);
        $this->reset('departmentId');
    }

    public function assignEmployee(int $employeeId, AuditLogger $audit): void
    {
        $this->authorize('assign', $this->course);
        $this->validate($this->dateRules());

        $employee = $this->employeeQuery()->findOrFail($employeeId);

        $this->assign(['user_id' => $employee->id], $audit);
    }

    public function unassign(int $assignmentId, AuditLogger $audit): void
    {
        $this->authorize('assign', $this->course);

        $assignment = $this->course->assignments()->findOrFail($assignmentId);
        $assignment->delete();

        $audit->log(AuditAction::CourseUnassigned, $this->course, $assignment->only(['department_id', 'user_id']));
        $this->dispatch('toast', message: __('Priradenie bolo zrušené.'));
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function employeeResults(): Collection
    {
        if (mb_strlen(trim($this->employeeSearch)) < 2) {
            return new Collection;
        }

        return $this->employeeQuery()
            ->search($this->employeeSearch)
            ->whereNotIn('id', $this->course->assignments()->whereNotNull('user_id')->select('user_id'))
            ->orderBy('last_name')
            ->limit(8)
            ->get();
    }

    /**
     * @param  array{department_id?: int, user_id?: int}  $target
     */
    private function assign(array $target, AuditLogger $audit): void
    {
        $assignment = $this->course->assignments()->updateOrCreate($target, [
            'assigned_by' => auth()->id(),
            'available_from' => $this->availableFrom ?: null,
            'due_at' => $this->dueAt ?: null,
        ]);

        $audit->log(AuditAction::CourseAssigned, $this->course, newValues: $assignment->only(['department_id', 'user_id', 'available_from', 'due_at']));

        if ($assignment->wasRecentlyCreated) {
            app(CourseNotifier::class)->courseAvailable($this->course, $assignment);
        }

        unset($this->employeeResults);
        $this->dispatch('toast', message: __('Kurz bol priradený.'));
    }

    /**
     * @return Builder<User>
     */
    private function employeeQuery(): Builder
    {
        return User::query()
            ->where('organization_id', $this->course->organization_id)
            ->where('role', UserRole::Employee)
            ->active();
    }

    /**
     * @return array<string, list<string>>
     */
    private function dateRules(): array
    {
        return [
            'availableFrom' => ['nullable', 'date'],
            'dueAt' => ['nullable', 'date', 'after_or_equal:availableFrom'],
        ];
    }

    public function render(): View
    {
        return view('livewire.trainer.course-assignments', [
            'assignments' => $this->course->assignments()
                ->with(['department' => fn ($query) => $query->withCount('employees'), 'user:id,first_name,last_name,email'])
                ->get()
                ->sortBy(fn (CourseAssignment $assignment): string => $assignment->department_id ? '0'.$assignment->department?->name : '1'.$assignment->user?->last_name),
            'departments' => Department::where('organization_id', $this->course->organization_id)
                ->whereNotIn('id', $this->course->assignments()->whereNotNull('department_id')->select('department_id'))
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }
}
