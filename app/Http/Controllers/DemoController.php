<?php

namespace App\Http\Controllers;

use App\Enums\AuditAction;
use App\Services\Audit\AuditLogger;
use App\Services\Demo\DemoWorkspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * One-click entry into the public demo. It can only ever sign in accounts of the sample company.
 */
class DemoController extends Controller
{
    public function start(Request $request, string $role, DemoWorkspace $demo, AuditLogger $audit): RedirectResponse
    {
        abort_unless(config('cysa.demo'), 404);

        $current = $request->user();

        if ($current && ! $current->isDemo()) {
            return redirect()->route('site.demo')
                ->with('error', __('Ste prihlásený vo svojom účte. Na vyskúšanie ukážky sa najprv odhláste.'));
        }

        // A visitor switching between the two views keeps the same employee account.
        $visitorId = $current?->canTeach() === false ? $current->id : $request->session()->get('demo_visitor');

        $user = $role === 'admin'
            ? $demo->admin()
            : ($demo->ensure()->users()->whereKey($visitorId)->first() ?? $demo->createVisitor());

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        if ($role === 'zamestnanec') {
            $request->session()->put('demo_visitor', $user->id);
        }

        $audit->log(AuditAction::DemoStarted, $user, metadata: ['role' => $role]);

        return redirect()->route('dashboard');
    }

    public function leave(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isDemo(), 403);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site.demo');
    }
}
