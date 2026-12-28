@props(['label', 'name'])

@php($has = $errors->has($name))

<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-200">{{ $label }}</label>
    <select {{ $attributes->class([
                'w-full rounded-xl border bg-[#071a4d]/70 px-4 py-3 text-sm text-white outline-none transition [color-scheme:dark] focus:border-[#35b8ff] focus:ring-2 focus:ring-[#1e5bff]/40',
                'border-white/15' => ! $has,
                'border-red-400/70' => $has,
            ]) }}>
        {{ $slot }}
    </select>
    @error($name) <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
</div>
