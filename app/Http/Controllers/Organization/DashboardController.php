<?php

namespace App\Http\Controllers\Organization;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Course;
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

        return view('organization.dashboard', [
            'organization' => $organization,
            'trainers' => User::where('organization_id', $organization->id)->where('role', UserRole::Trainer)->count(),
            'admins' => User::where('organization_id', $organization->id)->where('role', UserRole::OrganizationAdmin)->count(),
            'employees' => User::where('organization_id', $organization->id)->where('role', UserRole::Employee)->count(),
            'activeEmployees' => User::where('organization_id', $organization->id)->where('role', UserRole::Employee)->where('last_login_at', '>=', now()->subDays(30))->count(),
            'departments' => Department::where('organization_id', $organization->id)->withCount('employees')->orderBy('name')->limit(10)->get(),
            'courses' => Course::where('organization_id', $organization->id)->count(),
            'publishedCourses' => Course::where('organization_id', $organization->id)->where('status', 'published')->count(),
            'summary' => $analytics->summary($filter),
            'topics' => $analytics->topicStats(new AnalyticsFilter($user)),
        ]);
    }
}
