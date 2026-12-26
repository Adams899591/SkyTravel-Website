@props(['airports'])

@php
    $field = 'w-full appearance-none rounded-xl border-0 bg-white/10 py-3.5 pl-12 pr-10 text-white outline-none ring-1 ring-white/10 transition focus:ring-2 focus:ring-[#35b8ff] [color-scheme:dark]';
@endphp

<form wire:submit="search"
      class="rounded-3xl border border-white/15 bg-[#0b2a6b]/60 p-4 shadow-2xl backdrop-blur-xl">

    <div class="mb-3 flex items-center gap-2 px-1 text-lg font-semibold">
        <x-icon name="plane" class="size-5 text-[#35b8ff]" /> Find Your Flight
    </div>

    <div class="space-y-2.5">
        <div>
            <div class="relative">
                <x-icon name="plane" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-white/80" />
                <select wire:model="from" class="{{ $field }}">
                    <option value="" class="text-black">From</option>
                    @foreach ($airports as $a)
                        <option value="{{ $a->code }}" class="text-black">{{ $a->city }} ({{ $a->code }})</option>
                    @endforeach
                </select>
                <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-white/70" />
            </div>
            @error('from') <p class="mt-1 px-1 text-xs text-red-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="relative">
                <x-icon name="pin" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-white/80" />
                <select wire:model="to" class="{{ $field }}">
                    <option value="" class="text-black">To</option>
                    @foreach ($airports as $a)
                        <option value="{{ $a->code }}" class="text-black">{{ $a->city }} ({{ $a->code }})</option>
                    @endforeach
                </select>
                <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-white/70" />
            </div>
            @error('to') <p class="mt-1 px-1 text-xs text-red-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="relative">
                <x-icon name="calendar" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-white/80" />
                <input type="date" wire:model="date" min="{{ now()->toDateString() }}" class="{{ $field }}">
            </div>
            @error('date') <p class="mt-1 px-1 text-xs text-red-300">{{ $message }}</p> @enderror
        </div>
    </div>

    <button type="submit" wire:loading.attr="disabled"
            class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] py-3.5 font-semibold transition hover:brightness-110 disabled:opacity-60">
        <x-icon name="search" class="size-5" />
        <span wire:loading.remove wire:target="search">Search Flights</span>
        <span wire:loading wire:target="search">Searching...</span>
    </button>
</form>