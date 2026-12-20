<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Smoke test: every administration page renders for the role that owns it.
 */
class AdminPagesRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_pages_render(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $organization = Organization::factory()->create();
        $user = User::factory()->for($organization)->create();

        foreach ([
            route('admin.organizations.index'),
            route('admin.organizations.create'),
            route('admin.organizations.edit', $organization),
            route('users.index'),
            route('users.create'),
            route('users.edit', $user),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_organization_admin_pages_render(): void
    {
        $organizationAdmin = User::factory()->organizationAdmin()->create();
        $department = Department::factory()->for($organizationAdmin->organization)->create();
        $employee = User::factory()->employee()->for($organizationAdmin->organization)->create();

        foreach ([
            route('users.index'),
            route('users.create'),
            route('users.edit', $employee),
            route('organization.departments.index'),
            route('organization.departments.create'),
            route('organization.departments.show', $department),
            route('organization.departments.edit', $department),
            route('organization.employees.import'),
        ] as $url) {
            $this->actingAs($organizationAdmin)->get($url)->assertOk();
        }
    }
}
