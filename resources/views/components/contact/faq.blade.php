@php
    $faqs = [
        ['How do I book a flight on SkyTravel?', 'Search for your route and date on the home page, choose a flight, add the passenger details and seats, then pay. Your booking is confirmed right after payment.'],
        ['Can I change or cancel my booking?', 'Yes. Open My Bookings, pick the booking and choose what you need. Cancellation and refund rules depend on the fare, so contact our support team if you are unsure.'],
        ['How do I get my e-ticket?', 'Your e-ticket is ready as soon as your payment is confirmed. Go to My Bookings and tap Download Ticket. Each passenger gets their own ticket page.'],
        ['Do you offer 24/7 customer support?', 'Yes. Our team is available every day, all day. Send us a message here, email support@skytravel.com or call +234 901 234 5678.'],
    ];
@endphp

<div x-data="{ open: null }"
     {{ $attributes->merge(['class' => 'rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-5 shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur']) }}>

    <div class="flex items-center gap-3">
        <span class="grid size-11 shrink-0 place-items-center rounded-full border-2 border-[#35b8ff] text-[#35b8ff]">
            <x-contact.icon name="help" class="size-6" />
        </span>
        <h2 class="text-xl font-extrabold">Frequently Asked <span class="text-[#35b8ff]">Questions</span></h2>
    </div>

    <div class="mt-4 space-y-3">
        @foreach ($faqs as $i => [$question, $answer])
            <div class="rounded-xl border border-[#2f7bff]/30 bg-[#071a4d]/60">
                <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}"
                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold">
                    {{ $question }}
                    <x-contact.icon name="chevron-down" class="size-4 shrink-0 transition" x-bind:class="open === {{ $i }} ? 'rotate-180' : ''" />
                </button>
                <div x-show="open === {{ $i }}" x-transition style="display: none" class="px-4 pb-4 text-sm text-slate-300">
                    {{ $answer }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="relative mt-5 overflow-hidden rounded-2xl border border-[#2f7bff]/50 bg-[linear-gradient(135deg,#0b3fae,#1e7bff_65%,#6fb8ff)] p-5">
        <x-contact.icon name="plane" class="pointer-events-none absolute -bottom-6 -right-3 size-40 -rotate-12 text-white/25" />
        <h3 class="relative text-xl font-extrabold">Need More <span class="text-[#7fe0ff]">Help?</span></h3>
        <p class="relative mt-1 max-w-[14rem] text-sm text-white/90">Chat with our support team for instant assistance.</p>
        <a href="#message-form" class="relative mt-4 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-[#1e5bff] transition hover:bg-slate-100">
            <x-contact.icon name="chat" class="size-4" /> Message Support <x-contact.icon name="arrow-right" class="size-4" />
        </a>
    </div>
</div>
