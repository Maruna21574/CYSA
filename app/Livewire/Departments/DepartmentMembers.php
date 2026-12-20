<?php

namespace App\Livewire\Departments;

use App\Enums\AuditAction;
use App\Enums\DepartmentRole;
use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Adds and removes trainers and employees of a department. Candidates always come from
 * the department's own organization and every action is authorized on the server.
 */
class DepartmentMembers extends Component
{
    public Department $department;

    /** Which kind of member is being added: "employee" or "trainer". */
    public string $addRole = 'employee';

    public string $search = '';

    public function mount(Department $department): void
    {
        $this->authorize('view', $department);
        $this->department = $department;
    }

    public function updatedAddRole(): void
    {
        $this->addRole = DepartmentRole::tryFrom($this->addRole)?->value ?? DepartmentRole::Employee->value;
        $this->reset('search');
    }

    public function add(int $userId, AuditLogger $audit): void
    {
        $this->authorize('update', $this->department);

        $user = $this->candidatesQuery()->findOrFail($userId);
        $role = DepartmentRole::forUser($user->role);

        $this->department->members()->syncWithoutDetaching([$user->id => ['role' => $role->value]]);
        $audit->log(AuditAction::DepartmentMemberAdded, $this->department, newValues: ['user_id' => $user->id, 'role' => $role->value]);

        unset($this->candidates);
        $this->dispatch('toast', message: __(':name bol(a) pridaný(á) do oddelenia.', ['name' => $user->name]));
    }

    public function remove(int $userId, AuditLogger $audit): void
    {
        $this->authorize('update', $this->department);

        $member = $this->department->members()->whereKey($userId)->firstOrFail();

        $this->department->members()->detach($member->id);
        $audit->log(AuditAction::DepartmentMemberRemoved, $this->department, oldValues: ['user_id' => $member->id, 'role' => $member->pivot->role]);

        $this->dispatch('toast', message: __(':name bol(a) odobratý(á) z oddelenia.', ['name' => $member->name]));
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function candidates(): Collection
    {
        if (! auth()->user()->can('update', $this->department)) {
            return new Collection;
        }

        return $this->candidatesQuery()
            ->search($this->search)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->limit(10)
            ->get();
    }

    /**
     * Active users of the same organization with the requested role who are not members yet.
     *
     * @return Builder<User>
     */
    private function candidatesQuery(): Builder
    {
        $roles = $this->addRole === DepartmentRole::Trainer->value
            ? [UserRole::Trainer, UserRole::OrganizationAdmin]
            : [UserRole::Employee];

        return User::query()
            ->where('organization_id', $this->department->organization_id)
            ->whereIn('role', $roles)
            ->active()
            ->whereDoesntHave('departments', fn ($query) => $query->whereKey($this->department->id));
    }

    public function render(): View
    {
        return view('livewire.departments.department-members', [
            'trainers' => $this->department->trainers()->orderBy('last_name')->get(),
            'employees' => $this->department->employees()->orderBy('last_name')->orderBy('first_name')->get(),
            'canManage' => auth()->user()->can('update', $this->department),
        ]);
    }
}
