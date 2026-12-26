@props(['bookings'])

<x-user.dashboard.card class="p-5">
    <div class="flex items-center justify-between">
        <h2 class="flex items-center gap-2 text-lg font-bold">
            <x-user.icon name="history" class="size-5 text-[#35b8ff]" /> Recent Bookings
        </h2>
        <a href="#" class="flex items-center gap-1 text-sm font-semibold text-[#35b8ff]">
            View All <x-user.icon name="arrow-right" class="size-4" />
        </a>
    </div>

    <div class="mt-4 space-y-3">
        @forelse ($bookings as $booking)
            @php($flight = $booking->flight)
            <a href="#" class="flex items-center gap-4 rounded-xl border border-white/10 bg-[#0a2260]/50 p-3 transition hover:border-[#35b8ff]/60">
                <img src="{{ $flight->airline->logoUrl }}" alt="" class="h-10 w-14 shrink-0 object-contain">
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold">{{ $flight->origin->city }} → {{ $flight->destination->city }}</p>
                    <p class="truncate text-sm text-slate-300">{{ $flight->departure_at->format('D, M j, Y • h:i A') }}</p>
                </div>
                <x-user.dashboard.status :status="$booking->status" />
                <x-user.icon name="chevron-right" class="size-5 shrink-0 text-slate-300" />
            </a>
        @empty
            <p class="py-6 text-center text-sm text-slate-300">No bookings yet.</p>
        @endforelse
    </div>
</x-user.dashboard.card>