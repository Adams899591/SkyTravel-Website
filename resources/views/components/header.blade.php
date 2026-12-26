@php
    $links = [
        ['label' => 'Home',         'href' => '/',             'active' => request()->is('/')],
        ['label' => 'Destinations', 'href' => '/destinations', 'active' => request()->is('destinations*')],
        ['label' => 'About',        'href' => '/about',        'active' => request()->is('about*')],
        ['label' => 'Services',     'href' => '/services',     'active' => request()->is('services*')],
        ['label' => 'Contact',      'href' => '/contact',      'active' => request()->is('contact*')],
    ];
    $flightLinks = [
        ['label' => 'Search Flights', 'href' => '/flights'],
        ['label' => 'My Bookings',    'href' => '/bookings'],
    ];
    $flightsActive = request()->is('flights*') || request()->is('bookings*');

    $base = 'relative rounded-full px-4 py-2 text-[15px] font-medium transition';
    $on   = 'bg-[#1e5bff] text-white shadow-[0_0_20px_rgba(30,91,255,.5)]';
    $off  = 'text-white/90 hover:text-white hover:bg-white/10';
@endphp

     {{-- <header class="absolute inset-x-0 top-0 z-50"> --}}
    <header class="fixed inset-x-0 top-0 z-50"
        x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 20"
        @scroll.window.passive="scrolled = window.scrollY > 20">

    {{-- background layer: appears after scrolling --}}
    <div class="pointer-events-none absolute inset-0 -z-10 transition duration-300"
         :class="scrolled ? 'bg-[#05153d]/80 opacity-100 shadow-[0_8px_30px_rgba(0,0,0,.35)] backdrop-blur-md' : 'opacity-0'"></div>

    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 lg:px-8">

 
        {{-- Logo --}}
        <a href="/" wire:navigate class="flex shrink-0 items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="SkyTravel logo" class="h-7 w-auto sm:h-10">
            <span class="leading-none">
                <span class="block text-xl font-bold tracking-tight sm:text-2xl">SkyTravel</span>
                <span class="block text-[10px] text-[#35b8ff] sm:text-[11px]">Fly Beyond Limits</span>
            </span>
        </a>
        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-1 lg:flex">
            <a href="/" wire:navigate class="{{ $base }} {{ $links[0]['active'] ? $on : $off }}" wire:navigate >Home</a>

            {{-- Flights dropdown --}}
            <div class="relative" x-data="{ open: false }" @mouseleave="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" @mouseenter="open = true"
                        class="{{ $base }} flex items-center gap-1 {{ $flightsActive ? $on : $off }}">
                    Flights
                    <x-icon name="chevron" class="size-4 transition" ::class="open && 'rotate-180'" />
                </button>
                <div x-show="open" x-cloak x-transition.opacity.duration.150ms @click.outside="open = false"
                     class="absolute left-0 top-full w-48 pt-2">
                    <div class="overflow-hidden rounded-2xl border border-white/10  bg-[#08266b]/95 p-1.5 shadow-xl backdrop-blur-md">
                        @foreach ($flightLinks as $item)
                            <a href="{{ $item['href'] }}" wire:navigate
                               class="block rounded-xl px-4 py-2.5 text-sm text-white/90 transition hover:bg-white/10">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach (array_slice($links, 1) as $link)
                <a href="{{ $link['href'] }}" wire:navigate class="{{ $base }} {{ $link['active'] ? $on : $off }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>


        {{-- Sign in + mobile menu button --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="/auth/login" wire:navigate
               class="flex items-center gap-1.5 whitespace-nowrap rounded-full border border-white/30 bg-transparent px-3 py-1.5 text-sm font-medium transition hover:bg-white/10 sm:gap-2 sm:px-5 sm:py-2 sm:text-[15px]">
                <x-icon name="user" class="size-4" />
                Sign In
            </a>
            <x-mobile-menu :links="$links" :flight-links="$flightLinks" />
        </div>

    </div>
</header>