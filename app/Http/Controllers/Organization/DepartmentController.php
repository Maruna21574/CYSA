<?php

namespace App\Http\Controllers\Organization;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\DepartmentRequest;
use App\Models\Department;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Department::class);

        $search = trim((string) $request->query('q'));

        $departments = Department::query()
            ->visibleTo($request->user())
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->withCount(['employees', 'trainers'])
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('organization.departments.index', ['departments' => $departments, 'search' => $search]);
    }

    public function create(): View
    {
        Gate::authorize('create', Department::class);

        return view('organization.departments.create', ['department' => new Department]);
    }

    public function store(DepartmentRequest $request): RedirectResponse
    {
        $department = $request->user()->organization->departments()->create($request->validated());

        $this->audit->log(AuditAction::DepartmentCreated, $department, newValues: $request->validated());

        return redirect()->route('organization.departments.show', $department)->with('success', __('Oddelenie bolo vytvorené. Teraz doň pridajte školiteľov a zamestnancov.'));
    }

    public function show(Department $department): View
    {
        Gate::authorize('view', $department);

        return view('organization.departments.show', ['department' => $department]);
    }

    public function edit(Department $department): View
    {
        Gate::authorize('update', $department);

        return view('organization.departments.edit', ['department' => $department]);
    }

    public function update(DepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->fill($request->validated());
        $changes = $department->getDirty();
        $old = Arr::only($department->getRawOriginal(), array_keys($changes));
        $department->save();

        if ($changes !== []) {
            $this->audit->log(AuditAction::DepartmentUpdated, $department, $old, $changes);
        }

        return redirect()->route('organization.departments.show', $department)->with('success', __('Oddelenie bolo uložené.'));
    }

    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('delete', $department);

        $department->delete();
        $this->audit->log(AuditAction::DepartmentDeleted, $department);

        return redirect()->route('organization.departments.index')->with('success', __('Oddelenie bolo odstránené.'));
    }
}
