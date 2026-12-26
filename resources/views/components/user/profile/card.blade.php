@props(['title', 'icon', 'edit' => null])

<section {{ $attributes->merge(['class' => 'rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-5 shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur']) }}>
    <header class="mb-3 flex items-center justify-between gap-3">
        <h2 class="flex items-center gap-3 text-lg font-bold">
            <x-user.profile.icon :name="$icon" class="size-6 text-white" />
            {{ $title }}
        </h2>

        @if ($edit)
            <button type="button" wire:click="edit('{{ $edit }}')"
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-white/5 px-4 py-1.5 text-sm font-semibold transition hover:bg-white/15">
                <x-user.profile.icon name="pencil" class="size-4" /> Edit
            </button>
        @endif
    </header>

    {{ $slot }}
</section>
