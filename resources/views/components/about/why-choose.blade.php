@php
    $cards = [
        ['icon' => 'plane',   'title' => 'Best Prices',     'text' => 'Get the best deals on flights.'],
        ['icon' => 'shield',  'title' => 'Secure Booking',  'text' => 'Book with confidence.'],
        ['icon' => 'headset', 'title' => '24/7 Support',    'text' => 'We’re here to help anytime.'],
        ['icon' => 'globe',   'title' => 'Global Coverage', 'text' => 'Fly to anywhere in the world.'],
        ['icon' => 'zap',     'title' => 'Easy Booking',    'text' => 'Book in just a few clicks.'],
    ];
@endphp

<div class="grid items-center gap-6 py-4 lg:grid-cols-[300px_1fr] lg:gap-10">
    <div>
        <span class="mb-3 block h-0.5 w-12 bg-[#1e90ff]"></span>
        <h2 class="text-3xl font-bold">Why Choose <span class="text-[#1e90ff]">SkyTravel?</span></h2>
        <p class="mt-2 text-white/80">We go the extra mile to give you the best travel experience, every time.</p>
        <a href="/flights" wire:navigate
           class="mt-5 inline-flex items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] px-6 py-2.5 text-sm font-semibold transition hover:brightness-110">
            Learn More <x-icon name="arrow-right" class="size-4" />
        </a>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">
        @foreach ($cards as $card)
            <div class="flex flex-col items-center rounded-2xl border border-[#1e5bff]/50 bg-[#0b2a6b]/40 p-4 text-center backdrop-blur-md transition hover:-translate-y-1 hover:border-[#35b8ff]">
                <x-icon :name="$card['icon']" class="size-9 text-[#1e90ff]" />
                <h3 class="mt-3 font-semibold">{{ $card['title'] }}</h3>
                <p class="mt-1 text-sm text-white/75">{{ $card['text'] }}</p>
            </div>
        @endforeach
    </div>
</div>