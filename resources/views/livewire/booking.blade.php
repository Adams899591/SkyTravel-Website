@php
    $row = $this->row;
    $pricing = $this->pricing;
    $map = $this->seatMap;
    $multi = $count > 1;
    $activeSeat = $travellers[$active]['seat'] ?? '';
    $kind = $activeSeat ? ($map['kinds'][substr($activeSeat, -1)] ?? '') : '';
    $money = fn ($v) => '$' . number_format($v, floor($v) == $v ? 0 : 2);
@endphp

@assets
<script src="https://js.paystack.co/v2/inline.js"></script>
@endassets

<div x-data="{
        pay(d) {
            if (typeof PaystackPop === 'undefined') {
                if (d.authUrl) window.location.href = d.authUrl;
                return;
            }
            const go = (ref) => { window.location.href = d.callback + '?reference=' + encodeURIComponent(ref || d.reference); };
            new PaystackPop().resumeTransaction(d.accessCode, {
                onSuccess: (t) => go(t && t.reference),
                onCancel: () => this.$wire.paymentCancelled(),
            });
        }
    }"
    x-on:open-paystack.window="pay($event.detail)">

    <x-page-banner badge="Secure Booking" title="Complete Your" highlight="Booking" text="Fill in your details, choose your seats and pay securely.">
        <a href="{{ url('/flights/' . $flight->id) . '?' . http_build_query(['passengers' => $count, 'cabin' => $cabin]) }}"
           class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2 text-sm font-semibold transition hover:bg-white/10">
            <x-booking.icon name="arrow-left" class="size-4" /> Back to Details
        </a>
    </x-page-banner>

    <section class="relative px-4 pb-16 pt-2 sm:px-6">
        <div class="mx-auto max-w-7xl">

            @if (session('error'))
                <p class="mb-6 flex items-start gap-3 rounded-2xl border border-red-400/40 bg-red-500/10 px-5 py-4 text-sm text-red-200">
                    <x-booking.icon name="alert" class="mt-0.5 size-5 shrink-0" /> {{ session('error') }}
                </p>
            @endif
            @if ($notice)
                <p class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-400/40 bg-amber-500/10 px-5 py-4 text-sm text-amber-100">
                    <x-booking.icon name="clock" class="mt-0.5 size-5 shrink-0" /> {{ $notice }}
                </p>
            @endif

            <div class="grid grid-cols-[minmax(0,1fr)] gap-6 xl:grid-cols-[minmax(0,1fr)_24rem]">

                <div class="min-w-0 space-y-6">

                    {{-- 1. passengers --}}
                    <x-booking.step icon="user" title="Passenger Information" hint="Enter names exactly as they appear on the passport or ID.">
                        <div class="space-y-5">
                            @foreach ($travellers as $i => $t)
                                <div wire:key="traveller-{{ $i }}" class="rounded-2xl border border-white/10 bg-[#071a4d]/40 p-4 sm:p-5">
                                    <div class="mb-4 flex items-center justify-between gap-3">
                                        <p class="font-semibold">Passenger {{ $i + 1 }}</p>
                                        @if ($t['seat'])
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#35b8ff]/50 bg-[#35b8ff]/15 px-3 py-1 text-xs font-semibold text-[#bfe6ff]">
                                                <x-booking.icon name="seat" class="size-3.5" /> Seat {{ $t['seat'] }}
                                            </span>
                                        @endif
                                    </div>
 
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <x-booking.field label="First Name" icon="user" name="travellers.{{ $i }}.first_name" wire:model="travellers.{{ $i }}.first_name" placeholder="e.g. Usman" autocomplete="off" />
                                        <x-booking.field label="Last Name" icon="user" name="travellers.{{ $i }}.last_name" wire:model="travellers.{{ $i }}.last_name" placeholder="e.g. Adams" autocomplete="off" />

                                        <x-booking.select label="Gender" name="travellers.{{ $i }}.gender" wire:model="travellers.{{ $i }}.gender">
                                            <option value="">Select gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </x-booking.select>
                                        <x-booking.field label="Date of Birth" type="date" icon="calendar" name="travellers.{{ $i }}.date_of_birth" wire:model="travellers.{{ $i }}.date_of_birth" max="{{ now()->toDateString() }}" />

                                        @if ($this->international)
                                            <div class="sm:col-span-2">
                                                <x-booking.field label="Passport Number" icon="passport" name="travellers.{{ $i }}.passport_number" wire:model="travellers.{{ $i }}.passport_number" placeholder="e.g. A12345678" autocomplete="off" />
                                            </div>
                                        @endif
                                    </div>

                                    @if ($i === 0)
                                        <div class="mt-5 border-t border-white/10 pt-5">
                                            <p class="mb-3 text-sm font-semibold">Booking contact <span class="font-normal text-slate-300">· your ticket and updates are sent here</span></p>
                                            <div class="grid gap-4 sm:grid-cols-2">
                                                <x-booking.field label="Email Address" type="email" icon="mail" name="contactEmail" wire:model="contactEmail" placeholder="you@example.com" />
                                                <x-booking.field label="Phone Number" type="tel" icon="phone" name="contactPhone" wire:model="contactPhone" placeholder="+234 801 234 5678" />
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </x-booking.step>

                    {{-- 2. seats --}}
                    <x-booking.step icon="seat" title="Select Your {{ $multi ? 'Seats' : 'Seat' }}"
                                    :hint="ucfirst($cabin) . ' cabin · tap a seat to choose it'"
                                    class="relative isolate overflow-hidden">

                        {{-- cabin photo behind the seat map (phone and desktop versions) --}}
                        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                            <picture>
                                <source media="(min-width: 640px)" srcset="{{ asset('images/booking/seat-bg-desktop.webp') }}">
                                <img src="{{ asset('images/booking/seat-bg-mobile.webp') }}" alt="" loading="lazy" class="size-full object-cover object-center">
                            </picture>
                            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(6,24,74,.85),rgba(6,24,74,.4)_30%,rgba(6,24,74,.35)_70%,rgba(6,24,74,.8))]"></div>
                        </div>

                        <div x-data="{ open: true }">
                            <div class="mb-4 flex justify-end">
                                <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open"
                                        class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-[#06184a]/60 px-4 py-2 text-xs font-semibold backdrop-blur transition hover:bg-white/15">
                                    <span x-text="open ? 'Hide seat map' : 'Show seat map'"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                         class="size-4 transition-transform duration-300" x-bind:class="open ? 'rotate-180' : ''"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </div>

                        @if ($multi)
                            <div class="mb-4 flex flex-wrap gap-2">
                                @foreach ($travellers as $i => $t)
                                    <button type="button" wire:click="setActive({{ $i }})" wire:key="pill-{{ $i }}"
                                            @class([
                                                'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition',
                                                'border-[#35b8ff] bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] shadow-[0_0_14px_rgba(30,91,255,.5)]' => $active === $i,
                                                'border-white/20 text-slate-200 hover:bg-white/10' => $active !== $i,
                                            ])>
                                        {{ $t['first_name'] ?: 'Passenger ' . ($i + 1) }}
                                        <span class="rounded-full bg-black/25 px-2 py-0.5 text-xs">{{ $t['seat'] ?: 'no seat' }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                            <div class="transition-opacity duration-300" x-bind:class="open ? 'opacity-100' : 'pointer-events-none opacity-0'" x-bind:inert="! open">
                                <x-booking.seat-map :map="$map" :travellers="$travellers" :active="$active" :multi="$multi" />
                            </div>
                        </div>

                        @foreach ($travellers as $i => $t)
                            @error("travellers.$i.seat")
                                <p class="mt-3 flex items-center gap-2 text-sm text-red-300"><x-booking.icon name="alert" class="size-4 shrink-0" /> {{ $multi ? 'Passenger ' . ($i + 1) . ': ' : '' }}{{ $message }}</p>
                            @enderror
                        @endforeach

                        <div class="mt-4 flex items-center gap-4 rounded-2xl border border-white/10 bg-[#071a4d]/70 p-4 backdrop-blur-sm">
                            <span class="grid size-14 shrink-0 place-items-center rounded-xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] text-2xl font-extrabold shadow-[0_0_18px_rgba(30,91,255,.5)]">
                                {{ $activeSeat ?: '—' }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-300">Selected Seat{{ $multi ? ' · Passenger ' . ($active + 1) : '' }}</p>
                                <p class="font-semibold">{{ $activeSeat ? $kind . ' Seat · ' . ucfirst($cabin) : 'No seat selected yet' }}</p>
                            </div>
                            @if ($activeSeat)
                                <button type="button" wire:click="clearSeat({{ $active }})" class="rounded-full border border-white/25 px-4 py-1.5 text-xs font-semibold transition hover:bg-white/10">Clear</button>
                            @endif
                        </div>
                    </x-booking.step>

                    {{-- 3. extras --}}
                    <x-booking.step icon="briefcase" title="Additional Options" hint="Optional extras for your trip.">
                        <div class="space-y-5">
                            @foreach ($travellers as $i => $t)
                                <div wire:key="extras-{{ $i }}">
                                    @if ($multi)
                                        <p class="mb-2 text-sm font-semibold">Passenger {{ $i + 1 }}{{ $t['first_name'] ? ' · ' . $t['first_name'] . ' ' . $t['last_name'] : '' }}</p>
                                    @endif

                                    <div class="divide-y divide-white/10 rounded-2xl border border-white/10 bg-[#071a4d]/40">
                                        <div class="flex items-center gap-4 p-4">
                                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#1e5bff]/25 text-[#35b8ff]"><x-booking.icon name="briefcase" class="size-5" /></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="font-semibold">Extra Baggage</p>
                                                <p class="text-sm text-slate-300">Add one more {{ \App\Livewire\Booking::BAG_KG }} kg bag</p>
                                            </div>
                                            <span class="font-bold text-[#35b8ff]">+{{ $money(\App\Livewire\Booking::BAG_FEE) }}</span>
                                            <x-booking.toggle wire:model.live="travellers.{{ $i }}.bag" aria-label="Extra baggage" />
                                        </div>
                                        <div class="flex items-center gap-4 p-4">
                                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#1e5bff]/25 text-[#35b8ff]"><x-booking.icon name="assist" class="size-5" /></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="font-semibold">Special Assistance</p>
                                                <p class="text-sm text-slate-300">Wheelchair or help at the airport</p>
                                            </div>
                                            <span class="font-bold text-emerald-400">Free</span>
                                            <x-booking.toggle wire:model="travellers.{{ $i }}.assist" aria-label="Special assistance" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-booking.step>
                </div>

                {{-- summary --}}
                <div class="min-w-0 space-y-6 xl:sticky xl:top-24 xl:self-start">
                    <x-booking.summary :flight="$flight" :row="$row" :pricing="$pricing" :travellers="$travellers"
                                       :count="$count" :cabin="$cabin" :hold-until="$holdUntil" />
                </div>
            </div>
        </div>
    </section>
</div>
