<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrganizationRequest;
use App\Models\Organization;
use App\Models\SystemSetting;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Companies and organizations using the platform.
 */
class OrganizationController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Organization::class);

        return view('admin.organizations.index');
    }

    public function create(): View
    {
        Gate::authorize('create', Organization::class);

        return view('admin.organizations.create', ['organization' => new Organization(['is_active' => true])]);
    }

    public function store(OrganizationRequest $request): RedirectResponse
    {
        $organization = Organization::create([
            ...$request->validated(),
            'settings' => ['gamification' => (bool) SystemSetting::get('default_gamification', true)],
        ]);

        $this->audit->log(AuditAction::OrganizationCreated, $organization, newValues: $request->validated());

        return redirect()->route('admin.organizations.index')
            ->with('success', __('Organizácia bola vytvorená.'));
    }

    public function edit(Organization $organization): View
    {
        Gate::authorize('update', $organization);

        return view('admin.organizations.edit', ['organization' => $organization]);
    }

    public function update(OrganizationRequest $request, Organization $organization): RedirectResponse
    {

        $organization->fill($request->validated());
        $changes = $organization->getDirty();
        $old = Arr::only($organization->getRawOriginal(), array_keys($changes));
        $organization->save();

        if ($changes !== []) {
            $this->audit->log(AuditAction::OrganizationUpdated, $organization, $old, $changes);
        }

        return redirect()->route('admin.organizations.index')
            ->with('success', __('Organizácia bola uložená.'));
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        Gate::authorize('delete', $organization);

        if ($organization->users()->withTrashed()->exists() || $organization->departments()->withTrashed()->exists()) {
            return back()->with('error', __('Organizáciu so zamestnancami alebo oddeleniami nemožno odstrániť. Namiesto toho ju deaktivujte.'));
        }

        $organization->delete();
        $this->audit->log(AuditAction::OrganizationDeleted, $organization);

        return redirect()->route('admin.organizations.index')
            ->with('success', __('Organizácia bola odstránená.'));
    }
}
