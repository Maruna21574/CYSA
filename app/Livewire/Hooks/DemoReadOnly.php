<?php

namespace App\Livewire\Hooks;

use App\Livewire\Employee\QuizPlayer;
use App\Livewire\NotificationBell;
use Livewire\ComponentHook;

/**
 * In a public demo account only taking a test, reading notifications and paging through lists
 * may call component actions; everything else (save, delete, reorder, AI...) is refused.
 */
class DemoReadOnly extends ComponentHook
{
    private const ALLOWED_COMPONENTS = [QuizPlayer::class, NotificationBell::class];

    private const ALLOWED_METHODS = ['gotoPage', 'nextPage', 'previousPage', 'setPage', 'resetPage'];

    /**
     * @param  array<int, mixed>  $params
     */
    public function call(string $method, array $params, callable $returnEarly): void
    {
        if (! auth()->user()?->isDemo()
            || in_array($this->component::class, self::ALLOWED_COMPONENTS, true)
            || in_array($method, self::ALLOWED_METHODS, true)) {
            return;
        }

        $this->component->dispatch('toast', type: 'error', message: __('V ukážke je táto akcia vypnutá. Vo vlastnom účte firmy funguje.'));
        $returnEarly();
    }
}
