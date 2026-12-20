<?php

namespace App\Http\Controllers\Employee;

use App\Gamification\GamificationService;
use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\XpTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function __invoke(Request $request, GamificationService $gamification): View
    {
        $user = $request->user();
        abort_unless($gamification->enabledFor($user), 404);

        $earned = DB::table('user_badges')->where('user_id', $user->id)->pluck('awarded_at', 'badge_id');

        $stats = $gamification->stats($user);

        // The last seven days, oldest first: was there any learning that day?
        $activeDays = XpTransaction::where('user_id', $user->id)
            ->where('reason', '!=', 'badge')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->map(fn (XpTransaction $transaction): string => $transaction->created_at->toDateString());

        return view('employee.achievements', [
            'stats' => $stats,
            'week' => collect(range(6, 0))->map(fn (int $ago): array => [
                'date' => now()->subDays($ago),
                'active' => $activeDays->contains(now()->subDays($ago)->toDateString()),
            ]),
            // Badges that are counted: [reached, needed].
            'goals' => [
                'five_courses' => [DB::table('course_progress')->where('user_id', $user->id)->whereNotNull('completed_at')->count(), 5],
                'streak_7' => [(int) $stats->longest_streak, 7],
            ],
            'badges' => Badge::orderBy('id')->get(),
            'earned' => $earned,
            'history' => XpTransaction::where('user_id', $user->id)->latest('id')->limit(20)->get(),
        ]);
    }
}
