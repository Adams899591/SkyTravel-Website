@props(['booking'])
@php
    $flight = $booking->flight;
    $status = $booking->display_status;
    [$label, $badgeStyle] = match ($status) {
        'upcoming'  => ['Upcoming', 'bg-emerald-600'],
        'completed' => ['Completed', 'bg-[#0b2a73] border border-white/20'],
        default     => ['Cancelled', 'bg-red-600'],
    };
    $total = (float) $booking->total_amount;
@endphp

<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-2xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,rgba(14,52,130,.6),rgba(6,26,78,.85))] shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur xl:flex-row']) }}>

    <div class="relative aspect-video shrink-0 sm:aspect-[21/9] xl:aspect-auto xl:w-64">
        <img src="{{ $flight->destination->imageUrl ?? asset('images/banners/banner-mobile.webp') }}" alt="" class="size-full object-cover object-top xl:object-center">
        <span class="absolute left-3 top-3 flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $badgeStyle }}">
            @if ($status === 'upcoming')
                <span class="size-2.5 rounded-full bg-emerald-300"></span>
            @elseif ($status === 'completed')
                <x-user.icon name="check" class="size-3.5 text-[#35b8ff]" />
            @else
                <x-user.icon name="x" class="size-3.5" />
            @endif
            {{ $label }}
        </span>
    </div>

    <div class="min-w-0 flex-1 p-5">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xl font-bold">
            <span>{{ $flight->origin->city }} ({{ $flight->origin->code }})</span>
            <x-user.icon name="plane" class="size-5 rotate-45 text-[#35b8ff]" />
            <span>{{ $flight->destination->city }} ({{ $flight->destination->code }})</span>
        </div>

        <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-200">
            <span class="flex items-center gap-2"><x-user.icon name="calendar" class="size-4 text-[#35b8ff]" /> {{ $flight->departure_at->format('D, M j, Y') }}</span>
            <span class="flex items-center gap-2"><x-user.icon name="clock" class="size-4 text-[#35b8ff]" /> {{ $flight->departure_at->format('h:i A') }}</span>
        </div>

        <div class="mt-4 flex flex-wrap divide-x divide-white/20 border-t border-white/10 pt-3 text-xs text-slate-300">
            <span class="pr-4">Flight No: {{ $flight->flight_number }}</span>
            <span class="px-4">Class: {{ ucfirst($booking->cabin_class) }}</span>
            <span class="pl-4">Passengers: {{ $booking->passengers->count() }}</span>
        </div>
    </div>

    <div class="flex flex-col gap-4 border-t border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between xl:w-[27rem] xl:border-l xl:border-t-0">
        <div>
            <p class="text-xs text-slate-300">Booking Ref</p>
            <div class="flex items-center gap-2" x-data="{ copied: false }">
                <span class="text-lg font-bold">{{ $booking->booking_ref }}</span>
                <button type="button" aria-label="Copy reference" class="text-[#35b8ff]"
                        @click="navigator.clipboard?.writeText('{{ $booking->booking_ref }}'); copied = true; setTimeout(() => copied = false, 1500)">
                    <x-user.icon name="copy" class="size-4" x-show="!copied" />
                    <x-user.icon name="check" class="size-4" x-show="copied" style="display: none" />
                </button>
            </div>
            <p class="mt-3 text-xs text-slate-300">Total Amount</p>
            <p class="text-3xl font-extrabold text-[#35b8ff]">${{ number_format($total, floor($total) == $total ? 0 : 2) }}</p>
        </div>

        <div class="flex flex-col gap-2 sm:w-52">
            <button type="button" wire:click="show({{ $booking->id }})"
                    class="flex items-center justify-center gap-2 rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $status === 'cancelled' ? 'border-white/30 hover:bg-white/10' : 'border-transparent bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] shadow-[0_0_20px_rgba(30,91,255,.4)] hover:brightness-110' }}">
                View Details <x-user.icon name="arrow-right" class="size-4" />
            </button>

            @if ($status === 'cancelled')
                <button type="button" class="flex items-center justify-center gap-2 rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                    <x-user.icon name="calendar" class="size-4" /> Reschedule Flight
                </button>
            @else
                <a href="{{ route('tickets.download', $booking->booking_ref) }}"
                    x-data="{ loading: false }"
                    @click="if (loading) { $event.preventDefault(); return }; loading = true; setTimeout(() => loading = false, 4000)"
                    :class="loading ? 'pointer-events-none opacity-70' : ''"
                    class="flex items-center justify-center gap-2 rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                        <x-user.icon name="download" class="size-4" x-show="!loading" />
                        <svg x-show="loading" style="display: none" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" />
                            <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                        </svg>
                        <span x-text="loading ? 'Preparing...' : 'Download Ticket'">Download Ticket</span>
                </a>
            @endif
        </div>
    </div>
</article>