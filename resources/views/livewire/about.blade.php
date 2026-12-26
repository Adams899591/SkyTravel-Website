<div>
    <x-page-banner  title="About" highlight="Us"
        text="We're more than just a flight booking platform — we're your trusted travel partner, connecting you to the world.">
        <a href="/flights" wire:navigate
           class="inline-flex items-center gap-1.5 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] px-5 py-2 text-sm font-semibold shadow-[0_6px_20px_rgba(30,91,255,.4)] transition hover:brightness-110">
            Explore Flights <x-icon name="arrow-right" class="size-4" />
        </a>
    </x-page-banner>

    <div class="mx-auto max-w-7xl space-y-6 px-5 pb-28 lg:px-8 lg:pb-16">
        <x-about.mission-vision />
        <x-about.why-choose />
        <x-about.commitment />
    </div> 
</div>
