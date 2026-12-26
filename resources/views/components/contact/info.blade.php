@php
    $items = [
        ['mail', 'Email Us', 'support@skytravel.com', 'mailto:support@skytravel.com'],
        ['phone', 'Call Us', '+234 901 234 5678', 'tel:+2349012345678'],
        ['pin', 'Our Office', 'No. 12 Aviation Avenue, Central Business District, Abuja, Nigeria.', null],
        ['clock', 'Working Hours', 'Mon – Sun, 24/7', null],
    ];
    $socials = ['facebook', 'x', 'instagram', 'youtube', 'linkedin'];
@endphp

<div {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @foreach ($items as [$icon, $title, $value, $href])
        <div class="flex items-center gap-4 rounded-2xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-4 backdrop-blur">
            <span class="grid size-14 shrink-0 place-items-center rounded-xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] shadow-[0_0_18px_rgba(30,91,255,.5)]">
                <x-contact.icon :name="$icon" class="size-6" />
            </span>
            <div class="min-w-0">
                <p class="font-bold">{{ $title }}</p>
                @if ($href)
                    <a href="{{ $href }}" class="break-words text-sm text-slate-200 transition hover:text-[#35b8ff]">{{ $value }}</a>
                @else
                    <p class="text-sm text-slate-200">{{ $value }}</p>
                @endif
            </div>
        </div>
    @endforeach

    <div class="rounded-2xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-4 backdrop-blur">
        <p class="font-bold">Follow Us</p>
        {{-- <div class="mt-3 flex flex-wrap gap-3"> --}}
            <div class="mt-3 grid grid-cols-5 gap-2 sm:gap-3">
            @foreach ($socials as $social)
                <a href="#" aria-label="{{ ucfirst($social) }}"
                class="grid aspect-square w-full max-w-12 place-items-center rounded-xl border border-white/15 bg-[#0a2a73]/60 transition hover:border-[#35b8ff] hover:bg-[#1e5bff]/40">
                   {{-- class="grid size-12 place-items-center rounded-xl border border-white/15 bg-[#0a2a73]/60 transition hover:border-[#35b8ff] hover:bg-[#1e5bff]/40"> --}}
                    <x-contact.icon :name="$social" class="size-5" />
                </a>
            @endforeach
        </div>
    </div>
</div>
