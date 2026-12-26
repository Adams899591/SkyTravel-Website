<div>
    <div class="pointer-events-none absolute inset-x-0 top-0 z-0 aspect-[1080/1100] landscape:md:left-auto landscape:md:w-[66%] landscape:md:aspect-[4/1]">
        <picture>
            <source media="(min-width: 768px) and (orientation: landscape)" srcset="{{ asset('images/banners/banner-desktop.jpg') }}">
            <img src="{{ asset('images/banners/banner-mobile.jpg') }}" alt="" class="size-full object-cover object-top">
        </picture>
        <div class="absolute inset-0 hidden bg-[linear-gradient(90deg,#05153d_0%,transparent_30%)] landscape:md:block"></div>
    </div>

    <div class="relative z-10 px-4 pb-10 pt-[44vw] sm:px-6 landscape:md:pt-6">
        <p class="text-2xl font-light sm:text-3xl">Welcome Back,</p>
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">{{ $user->full_name }} 👋</h1>
        <p class="mt-2 text-slate-300">Your travel journey, one click away.</p>

        <x-user.dashboard.quick-actions />
 
        <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="min-w-0 space-y-6">
                <x-user.dashboard.upcoming-flight :booking="$upcomingBooking" />
                <x-user.dashboard.recent-bookings :bookings="$recentBookings" />
            </div>
            <div class="min-w-0 space-y-6">
                <x-user.dashboard.account-overview :upcoming="$upcomingCount" :spent="$totalSpent" />
                <x-user.dashboard.travel-stats :stats="$stats" />
                <x-user.dashboard.travel-smarter />
            </div>
        </div>
    </div>
</div>