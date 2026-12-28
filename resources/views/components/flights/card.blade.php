@props(['row', 'passengers' => 1])

@php
    $flight = $row['flight'];
    $airline = $flight->airline;
    $stops = (int) $flight->stops;
    $price = (float) $flight->economy_price;
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);
    $logo = $airline?->logo ? (str_starts_with($airline->logo, 'http') ? $airline->logo : asset($airline->logo)) : null;
@endphp

<article class="overflow-hidden rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur lg:flex lg:items-stretch">

    {{-- airline --}}
    <div class="flex items-center gap-4 border-b border-white/10 bg-[#0a2a73]/40 px-5 py-4 lg:w-52 lg:shrink-0 lg:flex-col lg:justify-center lg:gap-2 lg:border-b-0 lg:border-r">
        @if ($logo)
            <img src="{{ $logo }}" alt="{{ $airline->name }}" class="h-12 w-auto max-w-[8rem] object-contain lg:h-14">
        @else
            <x-flights.icon name="plane" class="size-8 text-[#35b8ff]" />
        @endif
        <p class="text-sm font-semibold text-slate-200 lg:text-center">{{ $airline?->name }}<span class="block text-xs font-normal text-slate-400">{{ $flight->flight_number }}</span></p>
    </div>

    {{-- times --}}
    <div class="min-w-0 flex-1 px-5 py-5">
        <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3 sm:gap-5">
            <div>
                <p class="text-2xl font-extrabold sm:text-3xl">{{ $row['dep']->format('h:i A') }}</p>
                <p class="font-semibold text-slate-200">{{ $flight->origin?->code }}</p>
            </div>

            <div class="flex items-center gap-2 text-white/70">
                <span class="h-px flex-1 bg-white/50"></span>
                <x-flights.icon name="plane" class="size-6 shrink-0 rotate-45 text-white" />
                <span class="h-px flex-1 bg-white/50"></span>
            </div>

            <div class="text-right">
                <p class="text-2xl font-extrabold sm:text-3xl">{{ $row['arr']->format('h:i A') }}@if ($row['plus'] > 0)<sup class="ml-1 text-xs font-bold text-[#35b8ff]">+{{ $row['plus'] }}</sup>@endif</p>
                <p class="font-semibold text-slate-200">{{ $flight->destination?->code }}</p>
            </div>
        </div>

        <p class="mt-3 text-center text-sm text-slate-200">
            Duration: <span class="text-[#8fc2ff]">{{ $row['duration'] }}</span>
            <span class="mx-2 text-white/40">|</span>
            @if ($stops === 0)
                <span class="font-semibold text-emerald-400">Direct Flight</span>
            @else
                <span class="font-semibold text-[#35b8ff]">{{ $stops }} {{ $stops === 1 ? 'Stop' : 'Stops' }}</span>
            @endif
        </p>
        <p class="mt-1 text-center text-xs text-slate-400">{{ $row['dep']->format('D, M j') }} &middot; {{ $flight->origin?->city }} to {{ $flight->destination?->city }}</p>
    </div>

    {{-- price --}}
    <div class="flex items-center justify-between gap-4 border-t border-white/10 px-5 py-4 lg:w-80 lg:shrink-0 lg:border-l lg:border-t-0">
        <div class="lg:flex-1 lg:text-center">
            <p class="text-3xl font-extrabold">{{ $money($price) }}</p>
            <p class="text-sm text-slate-300">per passenger</p>
            @if ($passengers > 1)
                <p class="mt-1 text-xs text-[#8fc2ff]">{{ $passengers }} passengers: {{ $money($price * $passengers) }}</p>
            @endif
        </div>

        <a href="{{ url('/flights/' . $flight->id) }}?passengers={{ $passengers }}" wire:navigate
           class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] px-6 py-3 text-sm font-semibold shadow-[0_0_20px_rgba(30,91,255,.45)] transition hover:brightness-110">
            Book Now <x-flights.icon name="arrow-right" class="size-4" />
        </a>
    </div>
</article>
