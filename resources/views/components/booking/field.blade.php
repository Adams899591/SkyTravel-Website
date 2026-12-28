@props(['label', 'name', 'icon' => null, 'type' => 'text'])

@php($has = $errors->has($name))

<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-200">{{ $label }}</label>
    <div class="relative">
        @if ($icon)
            <x-booking.icon :name="$icon" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
        @endif
        <input type="{{ $type }}"
               {{ $attributes->class([
                   'w-full rounded-xl border bg-[#071a4d]/70 py-3 pr-4 text-sm text-white outline-none transition [color-scheme:dark] placeholder:text-slate-400 focus:border-[#35b8ff] focus:ring-2 focus:ring-[#1e5bff]/40',
                   'pl-10' => $icon,
                   'pl-4' => ! $icon,
                   'border-white/15' => ! $has, 
                   'border-red-400/70' => $has,
               ]) }}>
    </div>
    @error($name) <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
</div>
