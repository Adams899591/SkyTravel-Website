@php
    $row = $this->row;
    $status = $this->status;
    $prices = $this->prices;
@endphp

<div>
    {{-- shapes used to cut the picture on the flight card --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="fdCurveH" clipPathUnits="objectBoundingBox">
                <path d="M0,0 H1 C0.93,0.18 0.99,0.44 0.9,0.62 C0.82,0.78 0.8,0.9 0.64,1 H0 Z" />
            </clipPath>
            <clipPath id="fdCurveV" clipPathUnits="objectBoundingBox">
                <path d="M0,0 H1 V0.8 C0.82,0.96 0.62,0.84 0.42,0.93 C0.27,0.99 0.12,0.96 0,1 Z" />
            </clipPath>
        </defs>
    </svg>

    <x-page-banner badge="Flight Information" title="Flight" highlight="Details" text="Review your flight information before booking.">
        <a href="{{ $back }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2 text-sm font-semibold transition hover:bg-white/10" wire:navigate >
            <x-flight-details.icon name="arrow-left" class="size-4" /> Back to Results
        </a>
    </x-page-banner>

    <section class="relative px-4 pb-16 pt-2 sm:px-6">
        <div class="mx-auto grid max-w-7xl grid-cols-[minmax(0,1fr)] gap-6 xl:grid-cols-[minmax(0,1fr)_23rem]">

            <div class="min-w-0 space-y-6">
                <x-flight-details.card :flight="$flight" :row="$row" :status="$status" />
                <x-flight-details.amenities :items="$this->amenityList" />
            </div>

            <div class="min-w-0 space-y-6">
                <x-flight-details.summary :flight="$flight" :passengers="$passengers" :cabin="$cabin"
                    :unit="$prices['unit']" :fare="$prices['fare']" :taxes="$prices['taxes']" :total="$prices['total']"
                    :bookable="$this->bookable" :has-business="$this->hasBusiness" />

                <section class="relative overflow-hidden rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.4),rgba(6,26,78,.8))] p-5 backdrop-blur">
                    <x-flight-details.icon name="plane" class="pointer-events-none absolute -bottom-5 -right-3 size-28 text-white/10" />
                    <div class="relative flex items-start gap-4">
                        <x-flight-details.icon name="shield" class="size-9 shrink-0 text-emerald-400" />
                        <div>
                            <p class="font-bold">Book with Confidence</p>
                            <p class="mt-1 text-sm text-slate-200">Secure payment, flexible booking and 24/7 support.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

    {{-- sign-in prompt, only shown when a guest presses Continue to Booking --}}
    @if ($loginPrompt)
        <div x-data="{ init() { document.body.classList.add('overflow-hidden') }, destroy() { document.body.classList.remove('overflow-hidden') } }"
             x-on:keydown.escape.window="$wire.closePrompt()"
             class="fixed inset-0 z-[100] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-label="Sign in to continue">
            <div class="absolute inset-0 bg-[#020b24]/80 backdrop-blur-sm" wire:click="closePrompt"></div>

            <div class="relative w-full max-w-md rounded-t-3xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,#0b2566,#06184a)] p-6 text-center shadow-[0_0_50px_rgba(30,91,255,.35)] sm:rounded-3xl">
                <button type="button" wire:click="closePrompt" aria-label="Close"
                        class="absolute right-4 top-4 grid size-9 place-items-center rounded-full border border-white/20 transition hover:bg-white/10">
                    <x-flight-details.icon name="x" class="size-4" />
                </button>

                <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] shadow-[0_0_25px_rgba(30,91,255,.5)]">
                    <x-flight-details.icon name="lock" class="size-8" />
                </span>
                <h2 class="mt-5 text-2xl font-extrabold">Sign in to continue</h2>
                <p class="mt-2 text-sm text-slate-200">You need a SkyTravel account to book this flight. Your flight and price will be waiting for you.</p>

                <a href="{{ url('/auth/login') }}"
                   class="mt-6 flex items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.5)] transition hover:brightness-110">
                    <x-flight-details.icon name="user" class="size-5" /> Sign In
                </a>
                <button type="button" wire:click="closePrompt" class="mt-3 w-full rounded-full border border-white/30 py-3 text-sm font-semibold transition hover:bg-white/10">
                    Keep browsing
                </button>
            </div>
        </div>
    @endif
</div>