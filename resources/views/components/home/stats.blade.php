@php
    $stats = [
        ['icon' => 'globe',   'top' => '100+',   'bottom' => 'Destinations'],
        ['icon' => 'shield',  'top' => 'Secure', 'bottom' => 'Booking'],
        ['icon' => 'headset', 'top' => '24/7',   'bottom' => 'Support'],
    ];
@endphp

<div class="flex flex-wrap items-center gap-x-8 gap-y-4">
    @foreach ($stats as $stat)
        <div class="flex items-center gap-3">
            <x-icon :name="$stat['icon']" class="size-9 text-white" />
            <div class="leading-tight">
                <div class="text-lg font-semibold">{{ $stat['top'] }}</div>
                <div class="text-sm text-white/80">{{ $stat['bottom'] }}</div>
            </div>
        </div>
        @if (! $loop->last)
            <span class="hidden h-10 w-px bg-white/30 sm:block"></span>
        @endif
    @endforeach
</div>