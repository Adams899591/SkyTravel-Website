@props(['status'])
@php
    $style = match ($status) {
        'confirmed' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40',
        'cancelled' => 'bg-red-500/20 text-red-300 border-red-400/40',
        default     => 'bg-amber-500/20 text-amber-300 border-amber-400/40',
    };
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $style }}">
    @if ($status === 'confirmed') <x-user.icon name="check" class="size-3.5" /> @endif
    {{ ucfirst($status) }}
</span>