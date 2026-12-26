@props(['booking'])
@php
    $flight = $booking->flight;
    // $payment = $booking->payments->sortByDesc('created_at')->first();
    $payment = $booking->payments->firstWhere('status', 'success');
    $amenities = $flight->amenities ?? [];
@endphp

<div class="fixed inset-0 z-[100] flex items-end justify-center sm:items-center sm:p-4" @keydown.escape.window="$wire.close()">
    <div wire:click="close" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

    <div class="relative max-h-[90vh] w-full overflow-y-auto rounded-t-3xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,#0b2a73,#051540)] p-6 shadow-2xl sm:max-w-xl sm:rounded-3xl">
        <button type="button" wire:click="close" aria-label="Close"
                class="absolute right-4 top-4 grid size-9 place-items-center rounded-full border border-white/20 transition hover:bg-white/10">
            <x-user.icon name="x" class="size-4" />
        </button>

        <p class="text-xs text-slate-300">Booking Ref</p>
        <p class="text-xl font-extrabold">{{ $booking->reference }}</p>

        <div class="mt-4 flex items-center gap-4">
            <div>
                <p class="text-3xl font-extrabold">{{ $flight->origin->code }}</p>
                <p class="text-sm text-slate-300">{{ $flight->origin->city }}</p>
            </div>
            <div class="flex flex-1 items-center gap-2 text-[#35b8ff]">
                <span class="h-px flex-1 bg-[#35b8ff]/50"></span>
                <x-user.icon name="plane" class="size-5 rotate-45" />
                <span class="h-px flex-1 bg-[#35b8ff]/50"></span>
            </div>
            <div class="text-right">
                <p class="text-3xl font-extrabold">{{ $flight->destination->code }}</p>
                <p class="text-sm text-slate-300">{{ $flight->destination->city }}</p>
            </div>
        </div>

        <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-slate-300">Airline</dt><dd class="font-semibold">{{ $flight->airline->name }}</dd></div>
            <div><dt class="text-slate-300">Flight No</dt><dd class="font-semibold">{{ $flight->flight_number }}</dd></div>
            <div><dt class="text-slate-300">Departure</dt><dd class="font-semibold">{{ $flight->departure_at->format('D, M j, Y • h:i A') }}</dd></div>
            <div><dt class="text-slate-300">Arrival</dt><dd class="font-semibold">{{ $flight->arrival_at->format('D, M j, Y • h:i A') }}</dd></div>
            @if ($flight->boarding_at)
                <div><dt class="text-slate-300">Boarding</dt><dd class="font-semibold">{{ $flight->boarding_at->format('h:i A') }}</dd></div>
            @endif
            <div><dt class="text-slate-300">Class</dt><dd class="font-semibold">{{ ucfirst($booking->cabin_class) }}</dd></div>
        </dl>

        <h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-[#35b8ff]">Passengers</h3>
        <ul class="mt-2 divide-y divide-white/10 rounded-xl border border-white/10 bg-white/5">
            @foreach ($booking->passengers as $passenger)
                <li class="flex items-center justify-between px-4 py-3 text-sm">
                    <span class="font-semibold">{{ $passenger->first_name }} {{ $passenger->last_name }}</span>
                    <span class="text-slate-300">Seat {{ $passenger->seat_number ?? '—' }}</span>
                </li>
            @endforeach
        </ul>

        <h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-[#35b8ff]">Payment</h3>
        <dl class="mt-2 grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-slate-300">Total</dt><dd class="font-semibold">${{ number_format($booking->total_amount, 2) }}</dd></div>
            <div><dt class="text-slate-300">Status</dt><dd class="font-semibold">{{ $payment ? ucfirst($payment->status) : 'Paid' }}</dd></div>
            @if ($payment)
                <div><dt class="text-slate-300">Method</dt><dd class="font-semibold">{{ ucfirst(str_replace('_', ' ', $payment->channel)) }}</dd></div>
                @if ($payment->paid_at)
                    <div><dt class="text-slate-300">Paid on</dt><dd class="font-semibold">{{ $payment->paid_at->format('M j, Y • h:i A') }}</dd></div>
                @endif
            @endif
        </dl>

        @if ($amenities)
            <h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-[#35b8ff]">On this flight</h3>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($amenities as $item)
                    <span class="rounded-full border border-white/20 px-3 py-1 text-xs">{{ $item }}</span>
                @endforeach
            </div>
        @endif
    </div>
</div>