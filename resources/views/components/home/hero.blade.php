@props(['airports'])

<section class="relative flex min-h-screen flex-col overflow-hidden bg-[#05153d]">

    {{-- Background: tall image for phones and portrait tablets, wide image for landscape --}}
    <div class="absolute inset-x-0 top-0 aspect-[1080/1600] landscape:md:inset-0 landscape:md:aspect-auto landscape:md:h-full">
        <picture>
            <source media="(min-width: 768px) and (orientation: landscape)" srcset="{{ asset('images/home/home-desktop.jpg') }}">
            <img src="{{ asset('images/home/home-mobile.jpg') }}" alt=""
                 class="h-full w-full object-cover object-top landscape:md:object-[75%_center]" fetchpriority="high">
        </picture>
        {{-- left darkening for text (landscape) --}}
        <div class="absolute inset-0 hidden landscape:md:block bg-[linear-gradient(90deg,rgba(5,21,61,.88)_0%,rgba(5,21,61,.5)_35%,transparent_62%)]"></div>
        {{-- bottom darkening --}}
        <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(5,21,61,.85)_0%,transparent_30%)]"></div>
        {{-- top darkening so the header and menu button stay visible --}}
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(5,21,61,.55)_0%,transparent_22%)]"></div>
    </div>

    {{-- Content --}}
    <div class="relative mx-auto flex w-full max-w-7xl flex-1 flex-col px-5 pt-[88vw] landscape:md:pt-36 lg:px-8">

        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-sm backdrop-blur">
                <x-icon name="plane" class="size-4 text-[#35b8ff]" />
                Your Next Journey Awaits
            </span>

            <h1 class="mt-5 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-7xl">
                Explore the World<br>with <span class="text-[#35b8ff]">SkyTravel</span>
            </h1>

            <p class="mt-5 max-w-md text-base text-white/80 sm:text-lg">
                Book flights, discover new destinations, and travel in comfort.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-4">
                <a href="/flights" wire:navigate
                   class="inline-flex items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e9bff,#0a5cff)] px-7 py-3.5 font-semibold shadow-[0_8px_30px_rgba(30,91,255,.45)] transition hover:brightness-110">
                    Book a Flight <x-icon name="arrow-right" class="size-5" />
                </a>
                <button type="button" class="inline-flex items-center gap-3 font-medium text-white/90">
                    <span class="grid size-12 place-items-center rounded-full border border-white/40 backdrop-blur">
                        <x-icon name="play" class="ml-0.5 size-4" />
                    </span>
                    Watch Demo
                </button>
            </div>
        </div>

        {{-- Search card: under the text, or bottom-right on landscape large screens --}}
        <div class="mt-8 sm:max-w-md landscape:lg:absolute landscape:lg:bottom-10 landscape:lg:right-8 landscape:lg:mt-0 landscape:lg:w-[340px]">
            <x-home.search-card :airports="$airports" />
        </div>

        <div class="mt-auto pb-10 pt-10 landscape:lg:pb-8">
            <x-home.stats />
        </div>
    </div>
</section>