<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AI\AIQuizGenerationService;
use Illuminate\Support\Facades\Route;

/**
 * Sidebar items per role. Items whose route does not exist yet (modules built in later phases)
 * are skipped, so the menu grows automatically as routes are added.
 */
class Navigation
{
    /**
     * @return list<array{label: string, route: string, icon: string, active: string|list<string>, color?: string}>
     */
    public static function for(User $user): array
    {
        $items = match ($user->role) {
            UserRole::SuperAdmin => [
                ['label' => __('Prehľad'), 'route' => 'admin.dashboard', 'icon' => 'home', 'active' => 'admin.dashboard', 'color' => 'blue'],
                ['label' => __('Organizácie'), 'route' => 'admin.organizations.index', 'icon' => 'building', 'active' => 'admin.organizations.*', 'color' => 'emerald'],
                ['label' => __('Používatelia'), 'route' => 'users.index', 'icon' => 'users', 'active' => 'users.*', 'color' => 'amber'],
                ['label' => __('Audit log'), 'route' => 'admin.audit-logs.index', 'icon' => 'document', 'active' => 'admin.audit-logs.*', 'color' => 'rose'],
                ['label' => __('Nastavenia'), 'route' => 'admin.settings.edit', 'icon' => 'adjustments', 'active' => 'admin.settings.*', 'color' => 'slate'],
            ],
            UserRole::OrganizationAdmin => [
                ['label' => __('Prehľad firmy'), 'route' => 'organization.dashboard', 'icon' => 'home', 'active' => 'organization.dashboard'],
                ['label' => __('Zamestnanci'), 'route' => 'users.index', 'icon' => 'users', 'active' => ['users.*', 'organization.employees.*']],
                ['label' => __('Oddelenia'), 'route' => 'organization.departments.index', 'icon' => 'squares', 'active' => 'organization.departments.*'],
                ['label' => __('Nastavenia firmy'), 'route' => 'organization.settings.edit', 'icon' => 'adjustments', 'active' => 'organization.settings.*'],
                ...self::trainerItems(),
            ],
            UserRole::Trainer => [
                ['label' => __('Prehľad'), 'route' => 'trainer.dashboard', 'icon' => 'home', 'active' => 'trainer.dashboard'],
                ...self::trainerItems(),
            ],
            UserRole::Employee => [
                ['label' => __('Prehľad'), 'route' => 'employee.dashboard', 'icon' => 'home', 'active' => 'employee.dashboard'],
                ['label' => __('Moje kurzy'), 'route' => 'employee.courses.index', 'icon' => 'book', 'active' => 'employee.courses.*'],
                ['label' => __('Moje výsledky'), 'route' => 'employee.results.index', 'icon' => 'chart', 'active' => 'employee.results.*'],
                ['label' => __('Certifikáty'), 'route' => 'employee.certificates.index', 'icon' => 'badge', 'active' => 'employee.certificates.*'],
                ...($user->organization?->gamificationEnabled() ? [
                    ['label' => __('Moje úspechy'), 'route' => 'employee.achievements', 'icon' => 'trophy', 'active' => 'employee.achievements'],
                ] : []),
            ],
        };

        return array_values(array_filter($items, fn (array $item): bool => Route::has($item['route'])));
    }

    /**
     * @return list<array{label: string, route: string, icon: string, active: string|list<string>}>
     */
    private static function trainerItems(): array
    {
        return [
            ['label' => __('Kurzy'), 'route' => 'trainer.courses.index', 'icon' => 'book', 'active' => 'trainer.courses.*'],
            ['label' => __('Banka otázok'), 'route' => 'trainer.questions.index', 'icon' => 'question', 'active' => 'trainer.questions.*'],
            ['label' => __('Testy'), 'route' => 'trainer.quizzes.index', 'icon' => 'shield', 'active' => 'trainer.quizzes.*'],
            ['label' => __('Analytika'), 'route' => 'trainer.analytics.index', 'icon' => 'chart', 'active' => ['trainer.analytics.*', 'trainer.research.*']],
            ...(AIQuizGenerationService::isAvailable() ? [
                ['label' => __('AI návrhy'), 'route' => 'trainer.ai.index', 'icon' => 'sparkles', 'active' => 'trainer.ai.*'],
            ] : []),
        ];
    }
}
