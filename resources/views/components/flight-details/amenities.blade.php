@props(['items'])

@if (count($items))
    <section class="rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] p-5 backdrop-blur sm:p-6">
        <h2 class="flex items-center gap-3 text-xl font-bold">
            <x-flight-details.icon name="star" class="size-6 fill-[#1e90ff] text-[#1e90ff]" /> Flight Amenities
        </h2>

        <div class="mt-5 grid grid-cols-[repeat(auto-fit,minmax(10.5rem,1fr))] gap-x-4 gap-y-5">
            @foreach ($items as $item)
                <div class="flex items-center gap-3">
                    <span class="grid size-14 shrink-0 place-items-center rounded-full border border-[#2f7bff]/50 bg-[#0a2a73]/70">
                        <x-flight-details.icon :name="$item['icon']" class="size-6 text-white" />
                    </span>
                    <p class="text-sm font-medium leading-snug">{{ $item['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif
