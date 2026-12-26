<div class="relative overflow-hidden rounded-3xl border border-[#1e5bff]/50 bg-[linear-gradient(90deg,rgba(11,79,201,.45),rgba(5,21,61,.7))] shadow-[0_0_30px_rgba(30,91,255,.15)]">
    <div class="flex flex-col items-center gap-4 p-6 lg:flex-row lg:gap-6 lg:p-0 lg:pr-8">

        <img src="{{ asset('images/globe-plane.webp') }}" alt=""
             class="w-full max-w-sm shrink-0 object-contain lg:w-[420px] lg:max-w-none
                    max-lg:[-webkit-mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)]
                    max-lg:[mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)]">

        <div class="flex-1 text-center lg:text-left">
            <h2 class="text-2xl font-bold">Our <span class="text-[#35b8ff]">Commitment</span></h2>
            <p class="mt-2 text-white/85">
                At SkyTravel, we are committed to delivering an exceptional travel experience, with unmatched
                convenience, security, and customer care. Your journey is our priority.
            </p>
        </div>

        <a href="/flights" wire:navigate
           class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] px-7 py-3.5 font-semibold shadow-[0_8px_30px_rgba(30,91,255,.45)] transition hover:brightness-110 lg:py-3">
            Book Your Next Flight <x-icon name="arrow-right" class="size-5" />
        </a>
    </div>
</div>