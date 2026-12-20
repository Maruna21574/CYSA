<?php

namespace App\Http\Controllers\Organization;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Department;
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
        $organization = $user->organization;
        $filter = new AnalyticsFilter($user, from: now()->subDays(30));

        // Employees who have finished at least one course.
        $completedIds = CourseProgress::query()
            ->whereNotNull('completed_at')
            ->whereIn('user_id', User::where('organization_id', $organization->id)->where('role', UserRole::Employee)->select('id'))
            ->distinct()
            ->pluck('user_id');

        $departments = Department::where('organization_id', $organization->id)->with('employees:id')->orderBy('name')->limit(10)->get()
            ->map(fn (Department $department): array => [
                'department' => $department,
                'employees' => $department->employees->count(),
                'completed' => $department->employees->pluck('id')->intersect($completedIds)->count(),
                'average' => $analytics->summary(new AnalyticsFilter($user, departmentId: $department->id))['average'],
            ]);

        return view('organization.dashboard', [
            'organization' => $organization,
            'trainers' => User::where('organization_id', $organization->id)->where('role', UserRole::Trainer)->count(),
            'admins' => User::where('organization_id', $organization->id)->where('role', UserRole::OrganizationAdmin)->count(),
            'employees' => User::where('organization_id', $organization->id)->where('role', UserRole::Employee)->count(),
            'activeEmployees' => User::where('organization_id', $organization->id)->where('role', UserRole::Employee)->where('last_login_at', '>=', now()->subDays(30))->count(),
            'departments' => $departments,
            'completed' => $completedIds->count(),
            'courses' => Course::where('organization_id', $organization->id)->count(),
            'publishedCourses' => Course::where('organization_id', $organization->id)->where('status', 'published')->count(),
            'summary' => $analytics->summary($filter),
            'topics' => $analytics->topicStats(new AnalyticsFilter($user)),
        ]);
    }
}
