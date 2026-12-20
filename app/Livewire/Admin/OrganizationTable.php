<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * List of organizations.
 */
class OrganizationTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Organization::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $like = '%'.addcslashes(trim($this->search), '%_\\').'%';

        $organizations = Organization::query()
            ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', $like)
                ->orWhere('city', 'like', $like)))
            ->withCount(['users', 'departments'])
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.admin.organization-table', ['organizations' => $organizations]);
    }
}
