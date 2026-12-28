@props(['flight', 'row', 'pricing', 'travellers', 'count', 'cabin', 'holdUntil'])

@php
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);
    $airline = $flight->airline;
    $logo = $airline?->logo ? (str_starts_with($airline->logo, 'http') ? $airline->logo : asset($airline->logo)) : null;
    $seats = collect($travellers)->pluck('seat')->filter()->implode(', ');
@endphp

<section class="rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.5),rgba(6,26,78,.85))] p-5 shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur sm:p-6">
    <h2 class="flex items-center gap-3 text-xl font-bold">
        <span class="grid size-9 place-items-center rounded-lg bg-[#1e5bff]"><x-booking.icon name="receipt" class="size-5" /></span>
        Booking Summary
    </h2>

    {{-- airline --}}
    <div class="mt-4 flex items-center gap-3">
        @if ($logo) <img src="{{ $logo }}" alt="{{ $airline?->name }}" class="h-10 w-auto max-w-[6rem] object-contain"> @endif
        <div class="min-w-0">
            <p class="truncate font-semibold">{{ $airline?->name }}</p>
            <p class="text-xs text-slate-300">{{ $flight->flight_number }} · {{ ucfirst($cabin) }}</p>
        </div>
    </div>

    {{-- route --}}
    <div class="mt-4 grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3 rounded-2xl border border-white/10 bg-[#071a4d]/50 p-4">
        <div>
            <p class="text-2xl font-extrabold">{{ $flight->origin?->code }}</p>
            <p class="text-xs text-slate-300">{{ $row['dep']->format('h:i A') }}</p>
        </div>
        <div class="flex items-center text-[#35b8ff]">
            <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
            <x-booking.icon name="plane" class="mx-1 size-5 rotate-45" />
            <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
        </div>
        <div class="text-right">
            <p class="text-2xl font-extrabold">{{ $flight->destination?->code }}</p>
            <p class="text-xs text-slate-300">{{ $row['arr']->format('h:i A') }}</p>
        </div>
    </div>

    <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
        <dt class="text-slate-300">Date</dt><dd class="text-right font-semibold">{{ $row['dep']->format('D, M j, Y') }}</dd>
        <dt class="text-slate-300">Duration</dt><dd class="text-right font-semibold">{{ $row['duration'] }}</dd>
        <dt class="text-slate-300">Stops</dt><dd class="text-right font-semibold">{{ $row['stops'] }}</dd>
        <dt class="text-slate-300">{{ $count === 1 ? 'Seat' : 'Seats' }}</dt>
        <dd class="text-right font-semibold">{{ $seats ?: 'Not chosen yet' }}</dd>
    </dl>

    {{-- prices --}}
    <div class="mt-4 space-y-2.5 border-t border-white/15 pt-4 text-sm">
        <div class="flex justify-between gap-3"><span>Base Fare <span class="text-slate-300">({{ $count }} × {{ $money($pricing['unit']) }})</span></span><span class="font-semibold">{{ $money($pricing['fare']) }}</span></div>
        <div class="flex justify-between gap-3"><span>Taxes &amp; Fees</span><span class="font-semibold">{{ $money($pricing['taxes']) }}</span></div>
        @if ($pricing['bags'] > 0)
            <div class="flex justify-between gap-3"><span>Extra Baggage <span class="text-slate-300">({{ $pricing['bags'] }} × {{ \App\Livewire\Booking::BAG_KG }} kg)</span></span><span class="font-semibold">{{ $money($pricing['extras']) }}</span></div>
        @endif
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-white/15 pt-4">
        <span class="text-lg font-bold">Total Amount</span>
        <span class="text-3xl font-extrabold text-[#35b8ff]">{{ $money($pricing['total']) }}</span>
    </div>
    <p class="mt-1 text-right text-xs text-slate-300">Charged by Paystack in naira, about ₦{{ number_format($pricing['naira']) }} (₦{{ number_format($pricing['rate']) }} per $1)</p>

    {{-- seat hold countdown --}}
    @if ($holdUntil)
        <div x-data="{ end: new Date(@js($holdUntil)).getTime(), left: '', tick() { const s = Math.max(0, Math.floor((this.end - Date.now()) / 1000)); this.left = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); } }"
             x-init="tick(); setInterval(() => tick(), 1000)"
             class="mt-4 flex items-center gap-3 rounded-2xl border border-amber-400/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-100">
            <x-booking.icon name="clock" class="size-5 shrink-0" />
            <span>Your seats are held for <b x-text="left" class="tabular-nums"></b></span>
        </div>
    @endif

    {{-- terms --}}
    <label class="mt-5 flex cursor-pointer items-start gap-3 text-sm text-slate-200">
        <input type="checkbox" wire:model="terms" class="mt-0.5 size-5 shrink-0 cursor-pointer rounded border-white/30 bg-[#071a4d] accent-[#1e5bff]">
        <span>I agree to the <b class="text-white underline decoration-white/40">Terms &amp; Conditions</b> and the cancellation policy.</span>
    </label>
    @error('terms') <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror

    @if ($errors->any() && ! $errors->has('payment'))
        <p class="mt-4 flex items-start gap-2 rounded-2xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <x-booking.icon name="alert" class="mt-0.5 size-4 shrink-0" /> Please fix the highlighted fields above, then try again.
        </p>
    @endif
    @error('payment')
        <p class="mt-4 flex items-start gap-2 rounded-2xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <x-booking.icon name="alert" class="mt-0.5 size-4 shrink-0" /> {{ $message }}
        </p>
    @enderror

    <button type="button" wire:click="proceed" wire:loading.attr="disabled" wire:target="proceed"
            class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.5)] transition hover:brightness-110 disabled:opacity-70">
        <span wire:loading.remove wire:target="proceed" class="flex items-center gap-2">
            <x-booking.icon name="lock" class="size-5" /> {{ $holdUntil ? 'Pay Now' : 'Proceed to Payment' }} <x-booking.icon name="arrow-right" class="size-5" />
        </span>
        <span wire:loading wire:target="proceed">Preparing payment…</span>
    </button>

    <p class="mt-3 flex items-center justify-center gap-2 text-xs text-slate-300">
        <x-booking.icon name="shield" class="size-4 text-emerald-400" /> Secure payment powered by Paystack
    </p>
</section>
