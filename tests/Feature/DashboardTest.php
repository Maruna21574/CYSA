<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_dashboard_counts_only_its_employees_who_finished_a_course(): void
    {
        $organization = Organization::factory()->create();
        $admin = User::factory()->organizationAdmin()->for($organization)->create();
        [$finished] = User::factory()->employee()->for($organization)->count(3)->create();
        $course = Course::factory()->published()->by($admin)->create();
        $stranger = User::factory()->employee()->for(Organization::factory())->create();

        foreach ([$finished, $stranger] as $user) {
            CourseProgress::create(['user_id' => $user->id, 'course_id' => $course->id, 'percentage' => 100, 'started_at' => now(), 'completed_at' => now(), 'last_activity_at' => now()]);
        }

        $this->actingAs($admin)->get(route('organization.dashboard'))
            ->assertOk()
            ->assertViewHas('completed', 1)
            ->assertViewHas('employees', 3);
    }

    public function test_admin_dashboard_says_when_there_is_no_activity(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Za posledných 14 dní nikto neodovzdal test.')
            ->assertSee('Nová organizácia');
    }
}
