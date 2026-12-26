 {{-- Image: tall one for phones and portrait tablets, wide one for landscape --}}
    <div class="absolute inset-x-0 top-0 aspect-[1080/1100] landscape:md:left-auto landscape:md:right-0 landscape:md:w-[72%] landscape:md:aspect-[4/1]">
        <picture>
            <source media="(min-width: 768px) and (orientation: landscape)" srcset="{{ asset('images/banners/banner-desktop.jpg') }}">
            <img src="{{ asset('images/banners/banner-mobile.jpg') }}" alt="" 
                class="h-full w-full object-cover object-top" />
        </picture>
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(5,21,61,.55)_0%,transparent_25%)]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(0deg,#05153d_0%,transparent_25%)]"></div>
    </div>