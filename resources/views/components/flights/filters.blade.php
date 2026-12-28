@props(['airlines', 'priceMin', 'priceMax', 'currentMax', 'activeCount' => 0])

@php
    $stopOptions = ['any' => 'Any', '0' => 'Direct Only', '1' => '1 Stop', '2' => '2+ Stops'];
@endphp

<aside x-data="{ open: false }" class="min-w-0 self-start lg:sticky lg:top-24">
    <button type="button" x-on:click="open = ! open"
            class="flex w-full items-center justify-between rounded-2xl border border-[#2f7bff]/50 bg-[#08266b]/60 px-5 py-3 font-semibold md:hidden">
        <span class="flex items-center gap-2"><x-flights.icon name="filter" class="size-5" /> Filters @if ($activeCount) <span class="rounded-full bg-[#1e5bff] px-2 text-xs">{{ $activeCount }}</span> @endif</span>
        <x-flights.icon name="chevron-down" class="size-5 transition" x-bind:class="open ? 'rotate-180' : ''" />
    </button>

    <div x-bind:class="open ? 'block' : 'hidden'"
         class="mt-3 rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-5 backdrop-blur md:mt-0 md:block">

        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold">Filters</h2>
            @if ($activeCount)
                <button type="button" wire:click="resetFilters" class="text-sm font-semibold text-[#35b8ff] transition hover:text-white">Clear all</button>
            @endif
        </div>

        <div class="md:grid md:grid-cols-3 md:gap-8 lg:block">
        <div class="mt-4 border-t border-white/10 pt-4">
            <h3 class="font-semibold">Airlines</h3>
            <div class="mt-3 space-y-2.5">
                @forelse ($airlines as $airline)
                    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-100">
                        <input type="checkbox" wire:model.live="airlines" value="{{ $airline->id }}"
                               class="size-4 rounded border-white/40 bg-transparent accent-[#1e90ff]">
                        {{ $airline->name }}
                    </label>
                @empty
                    <p class="text-sm text-slate-400">No airlines for this search.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-5 border-t border-white/10 pt-4 md:mt-4 lg:mt-5">
            <h3 class="font-semibold">Stops</h3>
            <div class="mt-3 space-y-2.5">
                @foreach ($stopOptions as $value => $text)
                    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-100">
                        <input type="radio" wire:model.live="stops" value="{{ $value }}" class="size-4 accent-[#1e90ff]">
                        {{ $text }}
                    </label>
                @endforeach
            </div>
        </div>

        @if ($priceMax > $priceMin)
            <div class="mt-5 border-t border-white/10 pt-4 md:mt-4 lg:mt-5">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Price Range</h3>
                    <span class="text-sm font-semibold text-[#35b8ff]">Up to ${{ number_format($currentMax) }}</span>
                </div>
                <input type="range" min="{{ $priceMin }}" max="{{ $priceMax }}" step="5" value="{{ $currentMax }}"
                       wire:model.live.debounce.250ms="maxPrice" aria-label="Maximum price"
                       class="mt-4 w-full cursor-pointer accent-[#1e90ff]">
                <div class="mt-1 flex justify-between text-sm font-semibold">
                    <span>${{ number_format($priceMin) }}</span><span>${{ number_format($priceMax) }}</span>
                </div>
            </div>
        @endif
        </div>
    </div>
</aside>