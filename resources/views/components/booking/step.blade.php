@props(['icon', 'title', 'hint' => null])

<section {{ $attributes->merge(['class' => 'rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-5 shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur sm:p-6']) }}>
    <div class="mb-5 flex items-center gap-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] shadow-[0_0_18px_rgba(30,91,255,.45)]">
            <x-booking.icon :name="$icon" class="size-5" />
        </span>
        <div class="min-w-0">
            <h2 class="text-xl font-bold leading-tight">{{ $title }}</h2>
            @if ($hint) <p class="text-sm text-slate-300">{{ $hint }}</p> @endif
        </div>
    </div>

    {{ $slot }}
</section>
