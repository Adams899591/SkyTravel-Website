@php
    $items = [
        ['icon' => 'rocket',  'word' => 'Mission', 'text' => 'To make air travel simple, affordable, and accessible for everyone, everywhere in the world.'],
        ['icon' => 'diamond', 'word' => 'Vision',  'text' => 'To be the world’s most reliable and innovative travel platform, redefining the way people explore the globe.'],
    ];
@endphp

<div class="grid gap-5 md:grid-cols-2">
    @foreach ($items as $item)
        <div class="flex items-center gap-5 rounded-3xl border border-[#1e5bff]/50 bg-[linear-gradient(135deg,rgba(11,79,201,.35),rgba(5,21,61,.6))] p-6 shadow-[0_0_30px_rgba(30,91,255,.15)] backdrop-blur-md sm:gap-6 sm:p-8">
            <span class="grid size-16 shrink-0 place-items-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#3aa0ff,#0a3fd1)] shadow-[0_0_25px_rgba(30,144,255,.6)] sm:size-20">
                <x-icon :name="$item['icon']" class="size-8 text-white sm:size-9" />
            </span>
            <div>
                <h2 class="text-2xl font-bold sm:text-3xl">Our <span class="text-[#1e90ff]">{{ $item['word'] }}</span></h2>
                <p class="mt-2 text-white/85">{{ $item['text'] }}</p>
            </div>
        </div>
    @endforeach
</div>