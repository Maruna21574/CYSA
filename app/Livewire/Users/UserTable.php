<?php

namespace App\Livewire\Users;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use App\Services\Users\UserManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    #[Url(as: 'organization', except: '')]
    public string $organizationId = '';

    #[Url(except: '')]
    public string $status = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'role', 'organizationId', 'status'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Activation toggle. The target is loaded through the same scope as the listing and
     * authorized again, so a forged ID from the browser cannot reach another organization.
     */
    public function toggleActive(int $userId, UserManager $users): void
    {
        $user = User::manageableBy(auth()->user())->findOrFail($userId);
        $this->authorize('update', $user);

        if ($user->is(auth()->user())) {
            $this->dispatch('toast', type: 'error', message: __('Vlastný účet nemôžete deaktivovať.'));

            return;
        }

        $users->setActive($user, ! $user->is_active);

        $this->dispatch('toast', message: $user->is_active
            ? __('Účet :name bol aktivovaný.', ['name' => $user->name])
            : __('Účet :name bol deaktivovaný.', ['name' => $user->name]));
    }

    /**
     * @return array<string, string>
     */
    #[Computed]
    public function roleOptions(): array
    {
        return collect(UserRole::assignableBy(auth()->user()->role))
            ->mapWithKeys(fn (UserRole $role): array => [
                $role->value => $role->label(),
            ])
            ->all();
    }

    public function organization(): ?Organization
    {
        if (! auth()->user()->isSuperAdmin() || $this->organizationId === '') {
            return auth()->user()->organization;
        }

        return Organization::find((int) $this->organizationId);
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function organizationOptions(): array
    {
        return auth()->user()->isSuperAdmin() ? Organization::orderBy('name')->pluck('name', 'id')->all() : [];
    }

    public function render(): View
    {
        $organization = $this->organization();

        $users = User::query()
            ->manageableBy(auth()->user())
            ->search($this->search)
            ->when(UserRole::tryFrom($this->role), fn ($query, UserRole $role) => $query->where('role', $role))
            ->when($this->organizationId !== '' && auth()->user()->isSuperAdmin(), fn ($query) => $query->where('organization_id', (int) $this->organizationId))
            ->when($this->status !== '', fn ($query) => $query->where('is_active', $this->status === 'active'))
            ->with('organization:id,name')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(25);

        return view('livewire.users.user-table', ['users' => $users, 'organization' => $organization]);
    }
}
