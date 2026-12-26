@props(['booking'])

<x-user.dashboard.card class="p-5">
    <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3">
        <h2 class="flex items-center gap-2 text-lg font-bold">
            <x-user.icon name="plane" class="size-5 text-[#35b8ff]" /> Your Upcoming Flight
        </h2>
        <a href="#" class="flex items-center gap-1 text-sm font-semibold text-[#35b8ff]">
            View All Bookings <x-user.icon name="arrow-right" class="size-4" />
        </a>
    </div>

    @if ($booking)
        @php($flight = $booking->flight)
        <div class="mt-4 flex flex-col gap-5 sm:flex-row">
            <img src="{{ $flight->destination->imageUrl ?? asset('images/banners/banner-mobile.jpg') }}" alt=""
                 class="h-44 w-full rounded-xl border border-[#2f7bff]/50 object-cover sm:h-auto sm:w-48 sm:shrink-0">
             
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <img src="{{ $flight->airline->logoUrl }}" alt="" class="h-9 w-auto">
                        <span class="truncate font-semibold">{{ $flight->airline->name }}</span>
                    </div>
                    <x-user.dashboard.status :status="$booking->status" />
                </div>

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

                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-200">
                    <span class="flex items-center gap-2"><x-user.icon name="calendar" class="size-4 text-[#35b8ff]" /> {{ $flight->departure_at->format('D, M j, Y') }}</span>
                    <span class="flex items-center gap-2"><x-user.icon name="clock" class="size-4 text-[#35b8ff]" /> {{ $flight->departure_at->format('h:i A') }} – {{ $flight->arrival_at->format('h:i A') }}</span>
                    @if ($seat = $booking->passengers->first()?->seat_number)
                        <span class="flex items-center gap-2"><x-user.icon name="seat" class="size-4 text-[#35b8ff]" /> Seat: {{ $seat }}</span>
                    @endif
                </div>

                <a href="#" class="mt-5 flex items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3 font-semibold shadow-[0_0_25px_rgba(30,91,255,.45)] transition hover:brightness-110">
                    <x-user.icon name="ticket" class="size-5" /> View Ticket <x-user.icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    @else
        <div class="py-10 text-center">
            <p class="text-slate-300">You have no upcoming flights.</p>
            <a href="/flights" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#1e5bff] px-6 py-2.5 text-sm font-semibold transition hover:bg-[#1e90ff]">
                Search Flights <x-user.icon name="arrow-right" class="size-4" />
            </a>
        </div>
    @endif
</x-user.dashboard.card>