@php
    $booking = $this->booking;
    $flight = $booking->flight;
    $row = $this->row;
    $payment = $this->payment;
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);

    // change these two links to your own pages if the paths differ
    $myBookingsUrl = route('bookings');
    $ticketUrl = route('tickets.download', $booking->booking_ref);

    $card = 'rounded-[2rem] border border-[#2f7bff]/45 bg-[linear-gradient(160deg,rgba(16,58,140,.5),rgba(6,26,78,.85))] shadow-[0_0_40px_rgba(30,91,255,.18)] backdrop-blur';
@endphp

<div>
    <x-page-banner badge="Booking Confirmed" title="You're all" highlight="set!" text="Your payment was successful and your flight is booked.">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2 text-sm font-semibold transition hover:bg-white/10" wire:navigate >
            <x-booking.icon name="home" class="size-4" /> Back to Home
        </a>
    </x-page-banner>

    <section class="relative px-4 pb-16 pt-2 sm:px-6">
        <div class="mx-auto max-w-7xl space-y-8">

            <div class="grid grid-cols-[minmax(0,1fr)] items-center gap-8 lg:grid-cols-2 lg:gap-10">

                {{-- the lady on the airport photo: on top on phones, right on desktop --}}
                <div class="relative order-1 mx-auto aspect-[778/650] w-full max-w-xl overflow-hidden rounded-[2rem] lg:order-2 lg:max-w-none">
                    <img src="{{ asset('images/booking/confirm-bg.webp') }}" alt=""
                         class="absolute inset-0 size-full select-none object-cover [-webkit-mask-image:radial-gradient(ellipse_120%_110%_at_75%_75%,black_60%,transparent_100%)] [mask-image:radial-gradient(ellipse_120%_110%_at_75%_75%,black_60%,transparent_100%)]">
                    <img src="{{ asset('images/booking/confirm-lady.webp') }}" alt="Happy traveller with her passport, tickets and suitcase"
                         class="absolute inset-0 size-full select-none object-cover">
                </div>

                {{-- confirmation card --}}
                <div class="{{ $card }} order-2 p-6 text-center sm:p-8 lg:order-1">
                    <span class="mx-auto grid size-20 place-items-center rounded-full bg-[linear-gradient(135deg,#17e0a8,#0fb58a)] shadow-[0_0_0_8px_rgba(23,224,168,.14),0_0_35px_rgba(23,224,168,.5)]">
                        <x-booking.icon name="check" class="size-11" />
                    </span>

                    <h2 class="mt-5 text-3xl font-extrabold sm:text-4xl">Booking Confirmed</h2>
                    <p class="mt-1 text-lg text-slate-200">Your booking reference</p>

                    <div x-data="{ copied: false }" class="mt-4 inline-flex max-w-full items-center gap-3 rounded-full border border-[#1e90ff]/70 bg-[#06184a]/80 py-3 pl-6 pr-4 shadow-[0_0_25px_rgba(30,144,255,.25)]">
                        <span class="truncate text-2xl font-extrabold tracking-[0.12em] sm:text-3xl">{{ $booking->booking_ref }}</span>
                        <button type="button" aria-label="Copy reference"
                                x-on:click="navigator.clipboard?.writeText('{{ $booking->booking_ref }}').then(() => { copied = true; setTimeout(() => copied = false, 1500) }).catch(() => {})"
                                class="grid size-9 shrink-0 place-items-center rounded-full text-[#35b8ff] transition hover:bg-white/10">
                            <x-booking.icon name="copy" x-show="!copied" class="size-5" />
                            <x-booking.icon name="check" x-show="copied" x-cloak class="size-5 text-emerald-400" />
                        </button>
                    </div>

                    <div class="mt-7 grid grid-cols-3 divide-x divide-white/15 border-t border-white/15 pt-6 text-sm">
                        <div class="flex flex-col items-center gap-2 px-2">
                            <x-booking.icon name="plane" class="size-7 text-white" /> <span class="text-slate-200">Flight Booked</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 px-2">
                            <x-booking.icon name="receipt" class="size-7 text-white" /> <span class="text-slate-200">Ticket Ready</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 px-2">
                            <x-booking.icon name="shield" class="size-7 text-white" /> <span class="text-slate-200">Payment Successful</span>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ $myBookingsUrl }}" wire:navigate
                           x-data="{ loading: false }" x-on:click="loading = true" x-bind:class="loading && 'pointer-events-none opacity-80'"
                           class="flex flex-1 items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.5)] transition hover:brightness-110">
                            <span x-text="loading ? 'Loading...' : 'View My Bookings'">View My Bookings</span>
                            <x-booking.icon name="arrow-right" x-show="!loading" class="size-5" />
                            <svg x-show="loading" x-cloak class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </a>

                        <a href="{{ $ticketUrl }}"
                           x-data="{ loading: false }" x-on:click="loading = true; setTimeout(() => loading = false, 3000)" x-bind:class="loading && 'pointer-events-none opacity-80'"
                           class="flex flex-1 items-center justify-center gap-2 rounded-full border border-white/35 py-3.5 font-semibold transition hover:bg-white/10">
                            <x-booking.icon name="download" x-show="!loading" class="size-5" />
                            <svg x-show="loading" x-cloak class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                            <span x-text="loading ? 'Preparing...' : 'Download Ticket'">Download Ticket</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- all the details in one wide card --}}
            <div class="{{ $card }} p-6 sm:p-8">
                <div class="grid grid-cols-[minmax(0,1fr)] divide-y divide-white/10 lg:grid-cols-3 lg:divide-x lg:divide-y-0">

                    {{-- flight --}}
                    <div class="min-w-0 pb-6 lg:px-8 lg:pb-0 lg:pl-0">
                        <div class="mb-5 flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-lg bg-[#1e5bff]"><x-booking.icon name="plane" class="size-5" /></span>
                            <h3 class="text-lg font-bold">Flight</h3>
                        </div>

                        <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3">
                            <div>
                                <p class="text-3xl font-extrabold">{{ $flight->origin?->code }}</p>
                                <p class="text-xs text-slate-300">{{ $flight->origin?->city }}</p>
                                <p class="mt-1 text-sm font-semibold">{{ $row['dep']->format('h:i A') }}</p>
                            </div>
                            <div class="flex items-center text-[#35b8ff]">
                                <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
                                <x-booking.icon name="plane" class="mx-1 size-5 rotate-45" />
                                <span class="h-px flex-1 bg-[#1e5bff]/70"></span>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-extrabold">{{ $flight->destination?->code }}</p>
                                <p class="text-xs text-slate-300">{{ $flight->destination?->city }}</p>
                                <p class="mt-1 text-sm font-semibold">{{ $row['arr']->format('h:i A') }}</p>
                            </div>
                        </div>

                        <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                            <div><dt class="text-slate-300">Date</dt><dd class="font-semibold">{{ $row['dep']->format('D, M j, Y') }}</dd></div>
                            <div><dt class="text-slate-300">Flight</dt><dd class="font-semibold">{{ $flight->airline?->name }} {{ $flight->flight_number }}</dd></div>
                            <div><dt class="text-slate-300">Duration</dt><dd class="font-semibold">{{ $row['duration'] }} · {{ $row['stops'] }}</dd></div>
                            <div><dt class="text-slate-300">Cabin</dt><dd class="font-semibold">{{ ucfirst($booking->cabin_class) }}</dd></div>
                        </dl>
                    </div>

                    {{-- passengers --}}
                    <div class="min-w-0 py-6 lg:px-8 lg:py-0">
                        <div class="mb-5 flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-lg bg-[#1e5bff]"><x-booking.icon name="users" class="size-5" /></span>
                            <h3 class="text-lg font-bold">{{ $booking->passengers->count() > 1 ? 'Passengers' : 'Passenger' }}</h3>
                        </div>

                        <div class="space-y-3">
                            @foreach ($booking->passengers as $p)
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-white/10 bg-[#071a4d]/40 p-3.5">
                                    <div class="min-w-0">
                                        <p class="font-semibold">{{ $p->first_name }} {{ $p->last_name }}</p>
                                        <p class="break-all text-xs text-slate-300">Ticket {{ $p->ticket_number }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#35b8ff]/50 bg-[#35b8ff]/15 px-3 py-1 text-sm font-semibold text-[#bfe6ff]">
                                        <x-booking.icon name="seat" class="size-4" /> Seat {{ $p->seat_number }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- payment --}}
                    <div class="min-w-0 pt-6 lg:px-8 lg:pb-0 lg:pr-0 lg:pt-0">
                        <div class="mb-5 flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-lg bg-[#1e5bff]"><x-booking.icon name="receipt" class="size-5" /></span>
                            <h3 class="text-lg font-bold">Payment</h3>
                        </div>

                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between gap-3"><dt class="text-slate-300">Total paid</dt><dd class="text-xl font-extrabold text-[#35b8ff]">{{ $money($booking->total_amount) }}</dd></div>
                            @if ($payment)
                                <div class="flex justify-between gap-3"><dt class="text-slate-300">Charged in naira</dt><dd class="font-semibold">₦{{ number_format($payment->charged_amount, 2) }}</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-300">Method</dt><dd class="font-semibold capitalize">{{ $payment->channel }}</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-300">Payment reference</dt><dd class="break-all text-right font-semibold">{{ $payment->reference }}</dd></div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>