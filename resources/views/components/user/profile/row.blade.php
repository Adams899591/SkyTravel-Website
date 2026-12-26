@props(['label', 'value' => null, 'icon' => null])

<div class="grid grid-cols-[7.5rem_minmax(0,1fr)] items-center gap-3 border-b border-white/10 py-2.5 text-sm last:border-b-0 sm:grid-cols-[9rem_minmax(0,1fr)]">
    <span class="text-slate-300">{{ $label }}</span>
    <span class="flex min-w-0 items-center gap-2.5 break-words font-medium">
        @if ($icon) 
            <x-user.profile.icon :name="$icon" class="size-4 shrink-0 text-slate-200" />
        @endif

        @if (filled($value))
            <span class="min-w-0">{{ $value }}</span>
        @elseif (! $slot->hasActualContent())
            <span class="font-normal text-slate-400">Not set</span>
        @endif

        {{ $slot }}
    </span>
</div>
