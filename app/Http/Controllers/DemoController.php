<?php

namespace App\Http\Controllers;

use App\Enums\AuditAction;
use App\Services\Audit\AuditLogger;
use App\Services\Demo\DemoWorkspace;
use Closure;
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

        $this->keepingFormToken($request, function () use ($request, $user): void {
            Auth::guard('web')->login($user);
            $request->session()->regenerate();
        });

        if ($role === 'zamestnanec') {
            $request->session()->put('demo_visitor', $user->id);
        }

        $audit->log(AuditAction::DemoStarted, $user, metadata: ['role' => $role]);

        return redirect()->route('dashboard');
    }

    public function leave(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isDemo(), 403);

        $this->keepingFormToken($request, function () use ($request): void {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
        });

        return redirect()->route('site.demo');
    }

    /**
     * The demo opens in a new tab while the public page stays open in the old one. Its buttons
     * must keep working, so the form token survives the new session ID. Demo accounts only.
     */
    private function keepingFormToken(Request $request, Closure $change): void
    {
        $token = $request->session()->token();
        $change();
        $request->session()->put('_token', $token);
    }
}
