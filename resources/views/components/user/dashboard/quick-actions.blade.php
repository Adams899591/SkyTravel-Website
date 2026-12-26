@php
    $actions = [
        ['Search Flights', 'Find your next trip', 'plane', '/flights'],
        ['Manage Booking', 'View or modify', 'briefcase', '#'],
        ['My Profile', 'Update your info', 'user', '#'],
        ['Contact Support', 'Get help anytime', 'headset', '/contact'],
    ];
@endphp

<div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($actions as [$title, $text, $icon, $href])
        <a href="{{ $href }}" class="group flex items-center gap-4 rounded-2xl border border-[#2f7bff]/50 bg-[linear-gradient(160deg,rgba(20,70,170,.55),rgba(7,30,90,.8))] p-4 backdrop-blur transition hover:border-[#35b8ff]">
            <x-user.icon :name="$icon" class="size-9 shrink-0 text-[#35b8ff]" />
            <span class="min-w-0 flex-1">
                <span class="block font-bold">{{ $title }}</span>
                <span class="block text-sm text-slate-300">{{ $text }}</span>
            </span>
            <x-user.icon name="arrow-right" class="size-5 transition group-hover:translate-x-1" />
        </a>
    @endforeach
</div>