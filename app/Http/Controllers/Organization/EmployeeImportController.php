<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\EmployeeImportRequest;
use App\Models\Department;
use App\Models\User;
use App\Services\Import\CsvImportException;
use App\Services\Import\EmployeeImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EmployeeImportController extends Controller
{
    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        $departments = Department::visibleTo($request->user())
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Department $department): array => [$department->id => $department->name])
            ->all();

        return view('organization.employees.import', ['departments' => $departments]);
    }

    public function store(EmployeeImportRequest $request, EmployeeImporter $importer): RedirectResponse
    {
        $department = $request->filled('department_id')
            ? Department::visibleTo($request->user())->findOrFail($request->integer('department_id'))
            : null;

        try {
            $result = $importer->import(
                (string) file_get_contents($request->file('file')->getRealPath()),
                $request->user()->organization,
                $department,
                $request->boolean('send_invitation'),
            );
        } catch (CsvImportException $exception) {
            return back()->withInput()->withErrors(['file' => $exception->getMessage()]);
        }

        if ($result->failed()) {
            return back()->withInput()
                ->with('import_errors', $result->errors)
                ->with('error', __('Import sa nevykonal – opravte chyby v súbore a nahrajte ho znova.'));
        }

        return redirect()->route('users.index', ['role' => 'employee'])
            ->with('success', trans_choice('{1} Bol importovaný :count zamestnanec.|[2,4] Boli importovaní :count zamestnanci.|[5,*] Bolo importovaných :count zamestnancov.', $result->created, ['count' => $result->created]));
    }
}
