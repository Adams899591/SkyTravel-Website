@props(['badge' => null, 'title', 'highlight' => null, 'text' => null])

<section class="relative overflow-hidden bg-[#05153d]">

    {{-- Image: tall one for phones and portrait tablets, wide one for landscape --}}
    <div class="absolute inset-x-0 top-0 aspect-[1080/1100] landscape:md:left-auto landscape:md:right-0 landscape:md:w-[72%] landscape:md:aspect-[4/1]">
        <picture>
            <source media="(min-width: 768px) and (orientation: landscape)" srcset="{{ asset('images/banners/banner-desktop.jpg') }}">
            <img src="{{ asset('images/banners/banner-mobile.jpg') }}" alt="" 
                class="h-full w-full object-cover object-top" />
        </picture>
        {{-- <div class="absolute inset-0 hidden landscape:md:block bg-[linear-gradient(90deg,rgba(5,21,61,.9)_0%,rgba(5,21,61,.4)_40%,transparent_65%)]"></div> --}}
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(5,21,61,.55)_0%,transparent_25%)]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(0deg,#05153d_0%,transparent_25%)]"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-5 pb-14 pt-[52vw] landscape:md:pb-12 landscape:md:pt-24 lg:px-8">
        @if ($badge)
            <span class="inline-flex items-center gap-2 rounded-full border border-[#35b8ff]/40 bg-[#0b4fc9]/30 px-4 py-1.5 text-sm text-[#35b8ff] backdrop-blur">
                <x-icon name="play" class="size-3" /> {{ $badge }}
            </span>
        @endif

        <h1 class="mt-3 text-5xl font-extrabold tracking-tight sm:text-6xl">
            {{ $title }} @if ($highlight)<span class="text-[#1e90ff]">{{ $highlight }}</span>@endif
        </h1>

        @if ($text)
            <p class="mt-4 max-w-xl text-base text-white/85 sm:text-lg">{{ $text }}</p>
        @endif

        @if (isset($slot) && ! $slot->isEmpty())
            <div class="mt-6">{{ $slot }}</div>
            {{-- <div class="mt-3">{{ $slot }}</div> --}}
        @endif
    </div>
</section>