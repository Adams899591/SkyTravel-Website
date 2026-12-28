@php
    $booking = $this->booking;
    $flight = $booking->flight;
    $row = $this->row;
    $payment = $this->payment;
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);

    // change these two links to your own pages if the paths differ
    $myBookingsUrl = route('bookings');
    $ticketUrl = url('/booking/' . $booking->id . '/ticket');
@endphp

<div>
    <x-page-banner badge="Booking Confirmed" title="You're all" highlight="set!" text="Your payment was successful and your flight is booked.">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2 text-sm font-semibold transition hover:bg-white/10" wire:navigate >
            <x-booking.icon name="home" class="size-4" /> Back to Home
        </a>
    </x-page-banner>

    <section class="relative px-4 pb-16 pt-2 sm:px-6">
        <div class="mx-auto max-w-3xl space-y-6">

            <div class="rounded-3xl border border-emerald-400/40 bg-[linear-gradient(160deg,rgba(6,95,70,.4),rgba(6,26,78,.85))] p-6 text-center shadow-[0_0_30px_rgba(16,185,129,.15)] backdrop-blur sm:p-8">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-500 shadow-[0_0_30px_rgba(16,185,129,.5)]">
                    <x-booking.icon name="check" class="size-9" />
                </span>
                <h2 class="mt-4 text-2xl font-extrabold">Booking Confirmed</h2>
                <p class="mt-1 text-sm text-slate-200">Your booking reference</p>

                <div x-data="{ copied: false }" class="mt-2 inline-flex items-center gap-3 rounded-2xl border border-white/20 bg-[#071a4d]/60 px-5 py-3">
                    <span class="text-3xl font-extrabold tracking-widest text-[#35b8ff]">{{ $booking->booking_ref }}</span>
                    <button type="button" aria-label="Copy reference"
                            x-on:click="navigator.clipboard?.writeText('{{ $booking->booking_ref }}').then(() => { copied = true; setTimeout(() => copied = false, 1500) }).catch(() => {})"
                            class="grid size-9 place-items-center rounded-full border border-white/20 transition hover:bg-white/10">
                        <x-booking.icon name="copy" x-show="!copied" class="size-4" />
                        <x-booking.icon name="check" x-show="copied" x-cloak class="size-4 text-emerald-400" />
                    </button>
                </div>
            </div>

            <x-booking.step icon="plane" title="Flight">
                <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-4">
                    <div>
                        <p class="text-3xl font-extrabold sm:text-4xl">{{ $flight->origin?->code }}</p>
                        <p class="text-sm text-slate-300">{{ $flight->origin?->city }}</p>
                        <p class="mt-1 font-semibold">{{ $row['dep']->format('h:i A') }}</p>
                    </div>
                    <div class="flex items-center text-[#35b8ff]">
                        <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
                        <x-booking.icon name="plane" class="mx-2 size-6 rotate-45" />
                        <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-extrabold sm:text-4xl">{{ $flight->destination?->code }}</p>
                        <p class="text-sm text-slate-300">{{ $flight->destination?->city }}</p>
                        <p class="mt-1 font-semibold">{{ $row['arr']->format('h:i A') }}</p>
                    </div>
                </div>

                <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-2 border-t border-white/10 pt-4 text-sm sm:grid-cols-4">
                    <div><dt class="text-slate-300">Date</dt><dd class="font-semibold">{{ $row['dep']->format('D, M j, Y') }}</dd></div>
                    <div><dt class="text-slate-300">Flight</dt><dd class="font-semibold">{{ $flight->airline?->name }} {{ $flight->flight_number }}</dd></div>
                    <div><dt class="text-slate-300">Duration</dt><dd class="font-semibold">{{ $row['duration'] }} · {{ $row['stops'] }}</dd></div>
                    <div><dt class="text-slate-300">Cabin</dt><dd class="font-semibold">{{ ucfirst($booking->cabin_class) }}</dd></div>
                </dl>
            </x-booking.step>

            <x-booking.step icon="users" title="{{ $booking->passengers->count() > 1 ? 'Passengers' : 'Passenger' }}">
                <div class="divide-y divide-white/10 rounded-2xl border border-white/10 bg-[#071a4d]/40">
                    @foreach ($booking->passengers as $p)
                        <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                            <div class="min-w-0">
                                <p class="font-semibold">{{ $p->first_name }} {{ $p->last_name }}</p>
                                <p class="text-xs text-slate-300">Ticket {{ $p->ticket_number }}</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#35b8ff]/50 bg-[#35b8ff]/15 px-3 py-1 text-sm font-semibold text-[#bfe6ff]">
                                <x-booking.icon name="seat" class="size-4" /> Seat {{ $p->seat_number }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </x-booking.step>

            <x-booking.step icon="receipt" title="Payment">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-300">Total paid</dt><dd class="text-lg font-extrabold text-[#35b8ff]">{{ $money($booking->total_amount) }}</dd></div>
                    @if ($payment)
                        <div class="flex justify-between gap-3"><dt class="text-slate-300">Charged in naira</dt><dd class="font-semibold">₦{{ number_format($payment->charged_amount, 2) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-300">Method</dt><dd class="font-semibold capitalize">{{ $payment->channel }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-300">Payment reference</dt><dd class="break-all text-right font-semibold">{{ $payment->reference }}</dd></div>
                    @endif
                </dl>
            </x-booking.step>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ $ticketUrl }}" class="flex flex-1 items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.5)] transition hover:brightness-110">
                    <x-booking.icon name="download" class="size-5" /> Download Ticket
                </a>
                <a href="{{ $myBookingsUrl }}" class="flex flex-1 items-center justify-center gap-2 rounded-full border border-white/30 py-3.5 font-semibold transition hover:bg-white/10" wire:navigate >
                    <x-booking.icon name="list" class="size-5" /> View My Bookings
                </a>
            </div>
        </div>
    </section>
</div>
