@props(['airports'])

@php
    $cell = 'flex min-w-0 items-center gap-3 rounded-2xl px-3 py-2 lg:rounded-none lg:px-5';
    $label = 'block text-xs text-slate-300';
    $control = 'w-full min-w-0 cursor-pointer appearance-none truncate border-0 bg-transparent p-0 text-sm font-semibold text-white focus:outline-none focus:ring-0 [color-scheme:dark] [&>option]:bg-[#071a4d]';
@endphp

<div class="rounded-3xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,rgba(16,58,140,.5),rgba(6,26,78,.85))] p-3 shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur sm:p-4">
    <form wire:submit="search" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-center lg:gap-0">

        <label class="{{ $cell }}">
            <x-flights.icon name="plane" class="size-7 shrink-0 text-[#35b8ff] -rotate-45" />
            <span class="min-w-0 flex-1">
                <span class="{{ $label }}">From</span>
                <select wire:model="from" class="{{ $control }}">
                    <option value="">Any airport</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->code }}">{{ $airport->city }} ({{ $airport->code }})</option>
                    @endforeach
                </select>
            </span>
        </label>

        <button type="button" wire:click="swap" aria-label="Swap airports"
                class="mx-auto grid size-10 shrink-0 place-items-center rounded-full border border-white/20 transition hover:bg-white/10 sm:max-lg:hidden max-sm:rotate-90">
            <x-flights.icon name="swap" class="size-5" />
        </button>

        <label class="{{ $cell }}">
            <x-flights.icon name="plane" class="size-7 shrink-0 rotate-45 text-[#35b8ff]" />
            <span class="min-w-0 flex-1">
                <span class="{{ $label }}">To</span>
                <select wire:model="to" class="{{ $control }}">
                    <option value="">Any airport</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->code }}">{{ $airport->city }} ({{ $airport->code }})</option>
                    @endforeach
                </select>
            </span>
        </label>

        <label class="{{ $cell }} lg:border-l lg:border-white/15">
            <x-flights.icon name="calendar" class="size-7 shrink-0 text-[#8fc2ff]" />
            <span class="min-w-0 flex-1">
                <span class="{{ $label }}">Departure</span>
                <input type="date" wire:model="date" min="{{ now()->toDateString() }}" class="{{ $control }}">
            </span>
        </label>

        <label class="{{ $cell }} lg:border-l lg:border-white/15">
            <x-flights.icon name="user" class="size-7 shrink-0 text-[#8fc2ff]" />
            <span class="min-w-0 flex-1">
                <span class="{{ $label }}">Passengers</span>
                <select wire:model="passengers" class="{{ $control }}">
                    @foreach (range(1, 9) as $n)
                        <option value="{{ $n }}">{{ $n }} {{ $n === 1 ? 'Adult' : 'Adults' }}</option>
                    @endforeach
                </select>
            </span>
        </label>

        <button type="submit" wire:loading.attr="disabled" wire:target="search"
                class="flex items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] px-7 py-3.5 text-sm font-semibold shadow-[0_0_25px_rgba(30,91,255,.45)] transition hover:brightness-110 disabled:opacity-70 sm:col-span-2 lg:col-span-1 lg:ml-3">
            <x-flights.icon name="search" class="size-5" /> Modify Search
        </button>
    </form>

    @error('to') <p class="mt-3 px-3 text-sm text-red-300">{{ $message }}</p> @enderror
</div>
