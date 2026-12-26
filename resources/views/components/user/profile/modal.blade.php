@props(['title', 'icon' => 'user', 'submit', 'saveLabel' => 'Save Changes'])

<div x-data="{
        init() { document.body.classList.add('overflow-hidden') },
        destroy() { document.body.classList.remove('overflow-hidden') }
     }"
     x-on:keydown.escape.window="$wire.close()"
     class="fixed inset-0 z-[100] flex items-end justify-center sm:items-center sm:p-4"
     role="dialog" aria-modal="true" aria-label="{{ $title }}">

    <div class="absolute inset-0 bg-[#020b24]/80 backdrop-blur-sm" wire:click="close"></div>

    <form wire:submit="{{ $submit }}" novalidate
          class="relative flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,#0b2566,#06184a)] shadow-[0_0_50px_rgba(30,91,255,.35)] sm:rounded-3xl">

        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
            <h2 class="flex items-center gap-3 text-lg font-bold">
                <span class="grid size-10 place-items-center rounded-xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)]">
                    <x-user.profile.icon :name="$icon" class="size-5" />
                </span>
                {{ $title }}
            </h2>
            <button type="button" wire:click="close" aria-label="Close"
                    class="grid size-9 place-items-center rounded-full border border-white/20 transition hover:bg-white/10">
                <x-user.profile.icon name="x" class="size-4" />
            </button>
        </div>

        <div class="space-y-4 overflow-y-auto px-5 py-5">
            {{ $slot }}
        </div>

        <div class="flex gap-3 border-t border-white/10 px-5 py-4">
            <button type="button" wire:click="close"
                    class="flex-1 rounded-full border border-white/30 py-3 text-sm font-semibold transition hover:bg-white/10">
                Cancel
            </button>
            <button type="submit" wire:loading.attr="disabled" wire:target="{{ $submit }}"
                    class="flex flex-1 items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3 text-sm font-semibold shadow-[0_0_20px_rgba(30,91,255,.45)] transition hover:brightness-110 disabled:opacity-70">
                <span wire:loading.remove wire:target="{{ $submit }}">{{ $saveLabel }}</span>
                <span wire:loading.flex wire:target="{{ $submit }}" class="items-center gap-2">
                    <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" />
                        <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                    </svg>
                    Saving...
                </span>
            </button>
        </div>
    </form>
</div>
