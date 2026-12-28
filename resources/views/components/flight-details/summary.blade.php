@props(['flight', 'passengers', 'cabin', 'unit', 'fare', 'taxes', 'total', 'bookable', 'hasBusiness'])

@php
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);
@endphp
 
<section class="rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.5),rgba(6,26,78,.85))] p-5 shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur sm:p-6">
    <h2 class="flex items-center gap-3 text-xl font-bold">
        <span class="grid size-9 place-items-center rounded-lg bg-[#1e5bff]"><x-flight-details.icon name="receipt" class="size-5" /></span>
        Price Summary
    </h2>

    @if ($hasBusiness)
        <div class="mt-4 grid grid-cols-2 gap-1 rounded-full border border-white/15 bg-[#071a4d]/60 p-1 text-sm font-semibold">
            @foreach (['economy' => 'Economy', 'business' => 'Business'] as $key => $label)
                <button type="button" wire:click="$set('cabin', '{{ $key }}')"
                        class="rounded-full py-2 transition {{ $cabin === $key ? 'bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] shadow-[0_0_15px_rgba(30,91,255,.5)]' : 'text-slate-300 hover:text-white' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    @endif

    <p class="mt-4 text-5xl font-extrabold">{{ $money($unit) }}</p>
    <p class="text-slate-300">per passenger</p>

    <div class="mt-5 space-y-3 border-t border-white/15 pt-4 text-sm">
        <div class="flex items-center justify-between gap-3">
            <span class="flex items-center gap-3">
                <x-flight-details.icon name="user" class="size-5" />
                <span>{{ $passengers }} {{ $passengers === 1 ? 'Passenger' : 'Passengers' }}</span>
                <span class="ml-1 inline-flex items-center overflow-hidden rounded-full border border-white/20">
                    <button type="button" wire:click="decrement" @disabled($passengers <= 1) aria-label="Fewer passengers"
                            class="grid size-7 place-items-center transition hover:bg-white/10 disabled:opacity-30"><x-flight-details.icon name="minus" class="size-3.5" /></button>
                    <button type="button" wire:click="increment" @disabled($passengers >= 9) aria-label="More passengers"
                            class="grid size-7 place-items-center transition hover:bg-white/10 disabled:opacity-30"><x-flight-details.icon name="plus" class="size-3.5" /></button>
                </span>
            </span>
            <span class="font-semibold">{{ $money($fare) }}</span>
        </div>
        <div class="flex items-center justify-between gap-3">
            <span class="flex items-center gap-3"><x-flight-details.icon name="receipt" class="size-5" /> Taxes &amp; Fees</span>
            <span class="font-semibold">{{ $money($taxes) }}</span>
        </div>
    </div> 

    <div class="mt-4 flex items-center justify-between border-t border-white/15 pt-4">
        <span class="text-lg font-bold">Total Amount</span>
        <span class="text-3xl font-extrabold text-[#35b8ff]">{{ $money($total) }}</span>
    </div>

    @if ($bookable)
        <button type="button" wire:click="continueBooking" wire:loading.attr="disabled" wire:target="continueBooking"
                class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.5)] transition hover:brightness-110 disabled:opacity-70">
            <x-flight-details.icon name="plane" class="size-5" /> Continue to Booking <x-flight-details.icon name="arrow-right" class="size-5" />
        </button>
    @else
        <p class="mt-5 rounded-2xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-center text-sm text-red-200">
            This flight can no longer be booked. Please go back and choose another flight.
        </p>
    @endif
</section>
