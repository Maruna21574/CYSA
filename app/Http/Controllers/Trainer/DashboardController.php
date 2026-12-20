<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\QuizStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\Quiz;
use App\Models\User;
use App\Services\Analytics\AnalyticsFilter;
use App\Services\Analytics\QuizAnalytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, QuizAnalytics $analytics): View
    {
        $user = $request->user();
        $filter = new AnalyticsFilter($user);
        // Administrators oversee the whole organization, trainers only the departments they teach.
        $oversees = $user->role === UserRole::OrganizationAdmin;
        $departments = Department::query()
            ->when($oversees, fn ($query) => $query->where('organization_id', $user->organization_id), fn ($query) => $query->whereHas('trainers', fn ($trainers) => $trainers->whereKey($user->id)))
            ->withCount('employees')->orderBy('name')->get();

        return view('trainer.dashboard', [
            'coursesCount' => Course::manageableBy($user)->count(),
            'publishedCourses' => Course::manageableBy($user)->where('status', 'published')->count(),
            'departments' => $departments,
            'oversees' => $oversees,
            'employeesCount' => $oversees
                ? User::where('organization_id', $user->organization_id)->where('role', UserRole::Employee)->count()
                : $departments->sum('employees_count'),
            'summary' => $analytics->summary($filter),
            'recentAttempts' => $analytics->attempts($filter)->with(['user:id,first_name,last_name', 'quiz:id,title'])->latest('finished_at')->limit(8)->get(),
            'struggling' => $analytics->employeeStats($filter)->where('struggling', true)->take(5),
            'deadlines' => Quiz::manageableBy($user)
                ->where('status', QuizStatus::Published)
                ->whereBetween('due_at', [now(), now()->addWeeks(3)])
                ->with('course:id,title')
                ->orderBy('due_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
