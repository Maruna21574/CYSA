<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
    <button type="button" @click="open = ! open" :aria-expanded="open" aria-haspopup="true"
            class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-brand-600">
        <x-icon name="bell" class="size-6" />
        <span class="sr-only">{{ trans_choice('{0} Notifikácie|{1} Notifikácie, :count neprečítaná|[2,4] Notifikácie, :count neprečítané|[5,*] Notifikácie, :count neprečítaných', $unread, ['count' => $unread]) }}</span>
        @if ($unread > 0)
            <span class="absolute top-1 right-1 flex min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] leading-4 font-bold text-white" aria-hidden="true">{{ $unread > 9 ? '9+' : $unread }}</span>
        @endif
    </button>

    <div x-show="open" x-transition.origin.top.right x-cloak class="fixed inset-x-3 top-18 z-30 sm:absolute sm:inset-x-auto sm:top-auto sm:right-0 sm:mt-2 sm:w-80 rounded-2xl border border-brand-100 bg-white shadow-lg">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-2">
            <span class="text-sm font-semibold text-slate-900">{{ __('Notifikácie') }}</span>
            @if ($unread > 0)
                <button type="button" wire:click="markAllRead" class="text-xs font-medium text-brand-700 hover:underline">{{ __('Označiť všetko ako prečítané') }}</button>
            @endif
        </div>

        <ul class="max-h-[55svh] overflow-y-auto sm:max-h-96">
            @forelse ($latest as $notification)
                <li wire:key="notification-{{ $notification->id }}">
                    <button type="button" wire:click="open('{{ $notification->id }}')"
                            @class(['flex w-full gap-3 px-4 py-3 text-left hover:bg-slate-50', 'bg-brand-50/60' => $notification->read_at === null])>
                        <span class="mt-0.5 text-brand-600"><x-icon :name="$notification->data['icon'] ?? 'bell'" class="size-5" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-slate-900">{{ $notification->data['title'] ?? '' }}</span>
                            <span class="block text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($notification->data['body'] ?? '', 120) }}</span>
                            <span class="mt-1 block text-[11px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                        </span>
                    </button>
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-slate-500">{{ __('Žiadne notifikácie.') }}</li>
            @endforelse
        </ul>

        <a href="{{ route('notifications.index') }}" class="block border-t border-slate-100 px-4 py-2 text-center text-sm font-medium text-brand-700 hover:bg-slate-50">{{ __('Zobraziť všetky') }}</a>
    </div>
</div>
