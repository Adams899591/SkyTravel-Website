@php
    $links = [
        ['Dashboard', 'home', 'dashboard'],
        ['My Bookings', 'ticket', 'bookings'],
        ['Flight History', 'history', 'history'],
        ['My Profile', 'user', 'profile'],
        ['Saved Passengers', 'users', 'passengers'],
        ['Settings', 'settings', 'settings'],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col overflow-y-auto border-r border-[#1e5bff]/30 bg-[#041033] px-4 py-6 transition-transform duration-300"
       :class="open ? 'translate-x-0' : '-translate-x-full'">

    <a href="/" class="flex flex-col items-center text-center" wire:navigate>
        <img src="{{ asset('images/logo.png') }}" alt="SkyTravel" class="h-14 w-auto">
        <span class="mt-1 text-2xl font-extrabold">SkyTravel</span>
        <span class="text-xs text-[#35b8ff]">Fly Beyond Limits</span>
    </a>

    <nav class="mt-8 space-y-1">
        @foreach ($links as [$label, $icon, $route])
            @php($active = request()->routeIs($route))
            <a href="{{ Route::has($route) ? route($route) : '#' }}" wire:navigate
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ $active ? 'bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] text-white shadow-[0_0_20px_rgba(30,91,255,.5)]' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <x-user.icon :name="$icon" class="size-5" />
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="relative mt-8 overflow-hidden rounded-2xl border border-[#2f7bff]/50">
        <img src="{{ asset('images/user/sidebar-promo.webp') }}" alt="" class="block w-full">
        <div class="absolute inset-x-0 bottom-0 px-4 pb-4 text-center">
            <p class="text-sm font-bold leading-snug">Explore More<br>Destinations</p>
            <a href="/flights" class="mt-3 inline-flex items-center gap-2 rounded-full bg-[#1e5bff] px-4 py-2 text-xs font-semibold transition hover:bg-[#1e90ff]">
                Search Flights <x-user.icon name="arrow-right" class="size-3.5" />
            </a>
        </div>
    </div>

    <a href="/contact" class="mt-auto flex items-center gap-3 pt-8 text-xs text-slate-300 transition hover:text-white">
        <x-user.icon name="headset" class="size-8 text-[#35b8ff]" />
        <span>Need Help?<br><span class="text-slate-400">Contact Support</span></span>
    </a>
</aside>