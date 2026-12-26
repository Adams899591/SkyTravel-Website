@props(['upcoming', 'spent'])

<x-user.dashboard.card class="p-5">
    <h2 class="flex items-center gap-2 text-lg font-bold">
        <x-user.icon name="chart" class="size-5 text-[#35b8ff]" /> Account Overview
    </h2>
    <div class="mt-4 grid grid-cols-2 divide-x divide-white/10">
        <div class="flex items-center gap-3 pr-3">
            <x-user.icon name="calendar" class="size-8 text-[#35b8ff]" />
            <div>
                <p class="text-3xl font-extrabold leading-none">{{ $upcoming }}</p>
                <p class="mt-1 text-xs text-slate-300">Upcoming Bookings</p>
            </div>
        </div>
        <div class="flex items-center gap-3 pl-4">
            <x-user.icon name="wallet" class="size-8 text-[#35b8ff]" />
            <div class="min-w-0">
                <p class="truncate text-2xl font-extrabold leading-none">${{ number_format($spent, 2) }}</p>
                <p class="mt-1 text-xs text-slate-300">Total Spent</p>
            </div>
        </div>
    </div>
</x-user.dashboard.card>