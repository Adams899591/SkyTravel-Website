@props(['flight', 'row', 'status'])

@php
    $airline = $flight->airline;
    $origin = $flight->origin;
    $destination = $flight->destination;
    $stops = (int) $flight->stops;

    $logo = $airline?->logo ? (str_starts_with($airline->logo, 'http') ? $airline->logo : asset($airline->logo)) : null;
    $image = $destination?->image ? (str_starts_with($destination->image, 'http') ? $destination->image : asset($destination->image)) : null;
@endphp

<section class="overflow-hidden rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.5),rgba(6,26,78,.85))] shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur md:flex">

    {{-- destination picture, cut with a curved edge --}}
    <div class="relative aspect-[16/8] w-full shrink-0 overflow-hidden max-md:[clip-path:url(#fdCurveV)] md:aspect-auto md:w-[34%] md:[clip-path:url(#fdCurveH)] lg:w-[36%]">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $destination?->city }}" class="absolute inset-0 size-full object-cover object-[72%_center]">
        @else
            <div class="absolute inset-0 grid place-items-center bg-[linear-gradient(160deg,#1e5bff,#06184a)]">
                <x-flight-details.icon name="plane" class="size-16 -rotate-12 text-white/70" />
            </div>
        @endif
        <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(6,24,74,.65),transparent_45%)] md:bg-[linear-gradient(to_right,transparent_55%,rgba(6,24,74,.55))]"></div>
        <p class="absolute bottom-4 left-4 rounded-full bg-[#06184a]/70 px-3 py-1 text-xs font-semibold backdrop-blur md:bottom-3 md:left-3">{{ $destination?->city }}, {{ $destination?->country }}</p>
    </div>

    <div class="relative z-10 min-w-0 flex-1 p-5 sm:p-6 md:pl-4">

        {{-- airline + status --}}
        <div class="flex flex-wrap items-center gap-4">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ $airline?->name }}" class="h-14 w-auto max-w-[8rem] object-contain">
            @endif
            <div class="min-w-0 flex-1">
                <p class="flex items-center gap-2 text-xl font-semibold">
                    {{ $airline?->name }}
                    @if ($airline?->is_verified) <x-flight-details.icon name="verified" class="size-5 shrink-0 text-[#1e90ff]" /> @endif
                </p>
                @if ($airline?->tagline) <p class="text-sm text-slate-300">{{ $airline->tagline }}</p> @endif
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm font-semibold {{ $status['classes'] }}">
                <span class="size-2.5 rounded-full {{ $status['dot'] }}"></span> {{ $status['label'] }}
            </span>
        </div>

        {{-- route --}}
        <div class="mt-5 border-t border-white/10 pt-5">
            <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3 sm:gap-5">
                <div>
                    <p class="text-3xl font-extrabold sm:text-5xl">{{ $origin?->code }}</p>
                    <p class="mt-1 font-semibold">{{ $origin?->city }}</p>
                    <p class="max-w-[9rem] text-xs text-slate-300 sm:max-w-[12rem] sm:text-sm">({{ $origin?->name }})</p>
                </div>

                <div class="flex items-center">
                    <span class="h-px flex-1 bg-[#1e5bff]"></span>
                    <span class="mx-1 grid size-10 shrink-0 place-items-center rounded-full bg-[#1e5bff] shadow-[0_0_20px_rgba(30,91,255,.6)] sm:size-14">
                        <x-flight-details.icon name="plane" class="size-5 rotate-45 sm:size-7" />
                    </span>
                    <span class="h-px flex-1 bg-[#1e5bff]"></span>
                </div>

                <div class="text-right">
                    <p class="text-3xl font-extrabold sm:text-5xl">{{ $destination?->code }}</p>
                    <p class="mt-1 font-semibold">{{ $destination?->city }}</p>
                    <p class="ml-auto max-w-[9rem] text-xs text-slate-300 sm:max-w-[12rem] sm:text-sm">({{ $destination?->name }})</p>
                </div>
            </div>
        </div>

        {{-- times --}}
        <div class="mt-5 grid grid-cols-2 gap-5 sm:grid-cols-[1fr_auto_1fr] sm:items-center">
            <div class="flex items-center gap-3">
                <x-flight-details.icon name="plane" class="size-8 shrink-0 -rotate-12 text-[#35b8ff]" />
                <div>
                    <p class="whitespace-nowrap text-2xl font-extrabold xl:text-3xl">{{ $row['dep']->format('h:i A') }}</p>
                    <p class="text-sm text-slate-200">{{ $row['dep']->format('D, M j, Y') }}</p>
                </div>
            </div>

            <div class="order-last col-span-2 border-t border-white/10 pt-4 text-center sm:order-none sm:col-span-1 sm:border-x sm:border-t-0 sm:px-6 sm:pt-0">
                <p class="text-xl font-extrabold">{{ $row['duration'] }}</p>
                <p class="text-sm text-slate-300">Duration</p>
            </div>

            <div class="flex items-center gap-3 sm:justify-end">
                <x-flight-details.icon name="plane" class="size-8 shrink-0 rotate-[100deg] text-[#35b8ff]" />
                <div>
                    <p class="whitespace-nowrap text-2xl font-extrabold xl:text-3xl">{{ $row['arr']->format('h:i A') }}@if ($row['plus'] > 0)<sup class="ml-1 text-xs font-bold text-[#35b8ff]">+{{ $row['plus'] }}</sup>@endif</p>
                    <p class="text-sm text-slate-200">{{ $row['arr']->format('D, M j, Y') }}</p>
                </div>
            </div>
        </div>

        {{-- facts --}}
        <div class="mt-5 grid gap-4 border-t border-white/10 pt-5 sm:grid-cols-3 sm:gap-0 sm:divide-x sm:divide-white/15">
            <div class="flex items-center gap-3 sm:px-4 sm:first:pl-0">
                <x-flight-details.icon name="plane" class="size-8 shrink-0 text-[#35b8ff]" />
                <div><p class="text-xs text-slate-300">Flight No.</p><p class="font-bold">{{ $flight->flight_number }}</p></div>
            </div>
            <div class="flex items-center gap-3 sm:px-4">
                <x-flight-details.icon name="globe" class="size-8 shrink-0 text-[#35b8ff]" />
                <div><p class="text-xs text-slate-300">Stops</p><p class="font-bold">{{ $stops === 0 ? 'Non-Stop' : $stops . ($stops === 1 ? ' Stop' : ' Stops') }}</p></div>
            </div>
            <div class="flex items-center gap-3 sm:px-4">
                <x-flight-details.icon name="briefcase" class="size-8 shrink-0 text-[#35b8ff]" />
                <div><p class="text-xs text-slate-300">Baggage Allowance</p><p class="font-bold">{{ $flight->baggage_kg }} kg</p></div>
            </div>
        </div>
    </div>
</section>