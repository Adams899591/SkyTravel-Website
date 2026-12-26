<section class="relative overflow-x-clip px-4 pb-16 pt-6 sm:px-6">
    <div class="relative mx-auto max-w-7xl">
        <div class="relative flex flex-col items-center gap-5 overflow-hidden rounded-[2rem] border border-[#2f7bff]/50 bg-[linear-gradient(90deg,rgba(7,30,90,.92),rgba(5,21,61,.92))] px-6 py-6 text-center shadow-[0_0_35px_rgba(30,91,255,.2)] sm:flex-row sm:text-left sm:pl-60 lg:pl-80">
            <img src="{{ asset('images/globe-plane.webp') }}" alt=""
                 class="pointer-events-none h-28 w-auto max-sm:[-webkit-mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)] max-sm:[mask-image:radial-gradient(ellipse_closest-side,#000_62%,transparent_100%)] sm:absolute sm:left-0 sm:top-1/2 sm:h-[150%] sm:max-w-none sm:-translate-y-1/2">

            <div class="flex-1 sm:border-l-2 sm:border-[#1e90ff]/70 sm:pl-6">
                <h2 class="text-2xl font-extrabold sm:text-3xl">We're Here for You, <span class="text-[#35b8ff]">Anytime</span></h2>
                <p class="mt-1 text-sm text-slate-200 sm:text-base">Plan, book, and manage your flights with confidence on SkyTravel.</p>
            </div>

            <a href="/flights"
               class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] px-6 py-3 text-sm font-semibold shadow-[0_0_25px_rgba(30,91,255,.45)] transition hover:brightness-110">
                Book Your Next Flight <x-contact.icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </div>
</section>
