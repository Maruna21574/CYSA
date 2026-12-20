<?php

namespace App\Http\Controllers\Organization;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Settings of the organization, edited by its administrator.
 */
class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('organization.settings', ['organization' => $request->user()->organization]);
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate(['gamification' => ['boolean']]);
        $organization = $request->user()->organization;
        $old = $organization->settings ?? [];

        $organization->settings = [...$old, 'gamification' => (bool) ($data['gamification'] ?? false)];
        $organization->save();

        $audit->log(AuditAction::OrganizationUpdated, $organization, ['settings' => $old], ['settings' => $organization->settings]);

        return back()->with('success', __('Nastavenia firmy boli uložené.'));
    }
}
