
<section class="relative overflow-x-clip px-4 pb-28 pt-6 sm:px-6 lg:pb-16">
    <img src="{{ asset('images/services/skyline.webp') }}" alt=""
         class="pointer-events-none absolute bottom-0 right-0 h-28 w-auto max-w-none [-webkit-mask-image:radial-gradient(ellipse_at_100%_100%,#000_40%,transparent_72%)] [mask-image:radial-gradient(ellipse_at_100%_100%,#000_40%,transparent_72%)] sm:h-36 lg:h-48">

    <div class="relative mx-auto max-w-7xl">
        <div class="relative flex flex-col items-center gap-5 overflow-hidden rounded-[2rem] border border-[#2f7bff]/50 bg-[linear-gradient(90deg,rgba(7,30,90,.92),rgba(5,21,61,.92))] px-6 py-6 text-center shadow-[0_0_35px_rgba(30,91,255,.2)] sm:flex-row sm:text-left sm:pl-60 lg:w-[83%] lg:pl-80">
            <img src="{{ asset('images/services/globe-plane.webp') }}" alt=""
                 class="pointer-events-none h-28 w-auto max-sm:[-webkit-mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)] max-sm:[mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)] sm:absolute sm:left-0 sm:top-1/2 sm:h-[150%] sm:max-w-none sm:-translate-y-1/2">

            <div class="flex-1">
                <h2 class="text-2xl font-extrabold">Your Trusted <span class="text-[#1e90ff]">Travel Partner</span></h2>
                <p class="mt-1 text-sm text-slate-200">Explore the world with confidence. Fly with SkyTravel.</p>
            </div>

            <a href="/flights"
               class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] px-6 py-3 text-sm font-semibold shadow-[0_0_25px_rgba(30,91,255,.45)] transition hover:brightness-110">
                Book Your Next Flight <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </div>
</section>