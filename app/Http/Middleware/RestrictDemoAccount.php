<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public demo accounts may look around, study and take tests. Every other write request is
 * refused by default, so a new form is locked for them until it is explicitly allowed here.
 * Livewire actions are limited separately by App\Livewire\Hooks\DemoReadOnly.
 */
class RestrictDemoAccount
{
    private const ALLOWED_WRITES = [
        '*livewire.update',
        'logout',
        'demo.start',
        'demo.leave',
        'contact.store',
        'employee.chapters.complete',
        'employee.quizzes.start',
        'materials.progress',
        'notifications.read',
    ];

    private const BLOCKED_PAGES = [
        'impersonation.*',
    ];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isDemo()) {
            return $next($request);
        }

        $allowed = $request->isMethodSafe()
            ? ! $request->routeIs(...self::BLOCKED_PAGES)
            : $request->routeIs(...self::ALLOWED_WRITES);

        if ($allowed) {
            return $next($request);
        }

        $message = __('V ukážke je táto akcia vypnutá. Vo vlastnom účte firmy funguje.');
        abort_if($request->expectsJson() || $request->isMethodSafe(), 403, $message);

        return back()->with('error', $message);
    }
}
