@props(['links', 'flightLinks'])

<div class="lg:hidden"
     x-data="{ open: false }"
     x-effect="document.body.classList.toggle('overflow-hidden', open)"
     @keydown.escape.window="open = false"
     x-on:livewire:navigated.window="open = false">

    {{-- Button (sits in the header, top right) --}}
    <button type="button" @click="open = true" aria-label="Open menu"
            class="grid size-11 place-items-center rounded-full border border-white/30 bg-[#08266b]/80 shadow-lg backdrop-blur">
        <x-icon name="menu" class="size-6" />
    </button>

    {{-- Overlay --}}
    <div x-show="open" x-cloak x-transition.opacity @click="open = false"
         class="fixed inset-0 z-[100] bg-black/60"></div>

    {{-- Panel from the right --}}
    <aside x-show="open" x-cloak
           x-transition:enter="transition duration-300 ease-out"
           x-transition:enter-start="translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition duration-200 ease-in"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="translate-x-full"
           class="fixed inset-y-0 right-0 z-[110] flex w-72 max-w-[85vw] flex-col bg-[linear-gradient(180deg,#08266b,#05153d)] p-5 shadow-2xl">

        <div class="mb-6 flex items-center justify-between">
            <span class="flex items-center gap-2 text-xl font-bold">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-8 w-auto"> SkyTravel
            </span>
            <button type="button" @click="open = false" aria-label="Close menu"
                    class="grid size-10 place-items-center rounded-full bg-white/10">
                <x-icon name="x" class="size-5" />
            </button>
        </div>

        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto">
            <a href="/" wire:navigate
               class="rounded-xl px-4 py-3 font-medium {{ $links[0]['active'] ? 'bg-[#1e5bff]' : 'hover:bg-white/10' }}">Home</a>

            @foreach ($flightLinks as $item)
                <a href="{{ $item['href'] }}" wire:navigate class="rounded-xl px-4 py-3 font-medium hover:bg-white/10">
                    {{ $item['label'] }}
                </a>
            @endforeach

            @foreach (array_slice($links, 1) as $link)
                <a href="{{ $link['href'] }}" wire:navigate
                   class="rounded-xl px-4 py-3 font-medium {{ $link['active'] ? 'bg-[#1e5bff]' : 'hover:bg-white/10' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="/flights" wire:navigate
           class="mt-4 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] py-3 text-center font-semibold">
            Book a Flight
        </a>
    </aside>
</div>