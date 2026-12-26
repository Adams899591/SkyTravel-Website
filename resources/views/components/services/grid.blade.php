@php
    $services = [
        ['flight-booking', 'Flight Booking', 'Book flights to your favourite destinations worldwide.'],
        ['flight-search', 'Flight Search & Comparison', 'Find the best deals from multiple airlines.'],
        ['travel-management', 'Travel Booking Management', 'Manage your bookings with ease.'],
        ['e-ticket', 'E-Ticket Generation', 'Get your e-ticket instantly after booking.'],
        ['notifications', 'Booking Confirmation & Notifications', 'Receive instant updates on your bookings.'],
        ['customer-support', 'Customer Support', 'Get help anytime, anywhere.'],
    ];
@endphp

<section id="services" class="relative scroll-mt-24 px-4 pb-6 pt-4 sm:px-6">
    <div class="mx-auto grid max-w-7xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as [$image, $title, $text])
            <div class="relative flex items-center gap-4 rounded-2xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.75))] p-5 shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur">
                <div class="flex h-28 w-28 shrink-0 items-center justify-center">
                    <img src="{{ asset('images/services/' . $image . '.webp') }}" alt="" class="max-h-full max-w-full object-contain">
                </div>
                <div class="min-w-0 flex-1 pb-6 pr-8">
                    <h3 class="text-lg font-bold leading-snug">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-slate-300">{{ $text }}</p>
                </div>
                <span aria-hidden="true" class="absolute bottom-4 right-4 grid size-9 place-items-center rounded-full bg-[#1e5bff] shadow-[0_0_15px_rgba(30,91,255,.6)]">
                    <x-icon name="arrow-right" class="size-4" />
                </span>
            </div>
        @endforeach
    </div>
</section>