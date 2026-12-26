@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'hint' => null, 'required' => false])

@php
    $control = 'w-full rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-[#35b8ff] focus:outline-none focus:ring-2 focus:ring-[#35b8ff]/30 [color-scheme:dark] [&>option]:bg-[#071a4d]';
@endphp

<div>
    <label for="f-{{ $name }}" class="mb-1.5 block text-sm font-semibold">
        {{ $label }} @if ($required)<span class="text-red-400">*</span>@endif
    </label>

    @if ($type === 'select')
        <select id="f-{{ $name }}" wire:model="{{ $name }}" {{ $attributes->merge(['class' => $control]) }}>{{ $slot }}</select>
    @else
        <input id="f-{{ $name }}" type="{{ $type }}" wire:model="{{ $name }}" placeholder="{{ $placeholder }}"
               {{ $attributes->merge(['class' => $control]) }}>
    @endif

    @if ($hint)
        <p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
    @enderror
</div>
