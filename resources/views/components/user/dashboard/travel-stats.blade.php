@props(['stats'])
@php
    $total = array_sum($stats);
    $a = $total ? round($stats['completed'] / $total * 100, 2) : 0;
    $b = $total ? round($a + $stats['upcoming'] / $total * 100, 2) : 0;
    $ring = $total
        ? "conic-gradient(#1e90ff 0 {$a}%, #22d3a0 {$a}% {$b}%, #94a3b8 {$b}% 100%)"
        : 'conic-gradient(#1e3a8a 0 100%)';
    $rows = [['Completed', 'completed', 'bg-[#1e90ff]'], ['Upcoming', 'upcoming', 'bg-[#22d3a0]'], ['Cancelled', 'cancelled', 'bg-slate-400']];
@endphp

<x-user.dashboard.card class="p-5">
    <div class="flex items-center justify-between">
        <h2 class="flex items-center gap-2 text-lg font-bold">
            <x-user.icon name="chart" class="size-5 text-[#35b8ff]" /> Travel Stats
        </h2>
        <span class="text-sm text-slate-300">This Year</span>
    </div>

    <div class="mt-4 flex items-center gap-6">
        <div class="relative size-32 shrink-0 rounded-full" style="background: {{ $ring }}">
            <div class="absolute inset-3 grid place-items-center rounded-full bg-[#071c52] text-center">
                <div>
                    <x-user.icon name="plane" class="mx-auto size-5" />
                    <p class="text-2xl font-extrabold leading-none">{{ $total }}</p>
                    <p class="text-[10px] text-slate-300">Flights</p>
                </div>
            </div>
        </div>

        <ul class="flex-1 space-y-3 text-sm">
            @foreach ($rows as [$label, $key, $dot])
                <li class="flex items-center justify-between">
                    <span class="flex items-center gap-2"><span class="size-2.5 rounded-full {{ $dot }}"></span> {{ $label }}</span>
                    <span class="font-bold">{{ $stats[$key] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</x-user.dashboard.card>