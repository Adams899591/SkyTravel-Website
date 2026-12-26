@php
    $user = auth()->user();
    $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name ?? '', 0, 1));
@endphp

<div class="sticky top-0 z-20"
     x-data="{ scrolled: false }"
     x-init="scrolled = window.scrollY > 20"
     @scroll.window.passive="scrolled = window.scrollY > 20">

    <div class="pointer-events-none absolute inset-0 transition duration-300"
         :class="scrolled ? 'bg-[#05153d]/80 opacity-100 shadow-[0_8px_30px_rgba(0,0,0,.35)] backdrop-blur-md' : 'opacity-0'"></div>

    <div class="relative flex items-center justify-between px-4 py-4 sm:px-6">
        <button type="button" @click="toggle()" aria-label="Toggle menu"
                class="grid size-11 place-items-center rounded-full border border-white/15 bg-[#08266b]/80 backdrop-blur transition hover:bg-[#0b3390]">
            <x-user.icon name="menu" class="size-6" />
        </button>

        <div class="flex items-center gap-3">
            <a href="#" aria-label="Notifications" wire:navigate
            class="grid size-11 place-items-center rounded-full border border-white/30 bg-transparent transition hover:bg-white/10">
                <x-user.icon name="bell" class="size-5" />
            </a>

            <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                <button type="button" @click="menu = !menu"
                class="flex items-center gap-2 rounded-full border border-white/30 bg-transparent py-1.5 pl-1.5 pr-3 transition hover:bg-white/10">
                    <span class="grid size-9 place-items-center rounded-full bg-[linear-gradient(135deg,#1e5bff,#35b8ff)] text-xs font-bold">{{ $initials }}</span>
                    <span class="hidden text-sm font-semibold sm:block">{{ $user->full_name }}</span>
                    <x-user.icon name="chevron-down" class="size-4" />
                </button>

                <div x-show="menu" x-transition style="display: none"
                     class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-white/10 bg-[#071a4d] p-1 shadow-xl">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-200 transition hover:bg-white/10">
                            <x-user.icon name="logout" class="size-4" /> Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>