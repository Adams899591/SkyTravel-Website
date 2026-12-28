@php
    $list = $this->flights;
    $meta = $this->meta;
    $originAirport = $this->airportFor($from);
    $destinationAirport = $this->airportFor($to);
    $heading = ($originAirport && $destinationAirport)
        ? "for {$originAirport->city} → {$destinationAirport->city}"
        : (($originAirport || $destinationAirport) ? 'for ' . ($originAirport ? "flights from {$originAirport->city}" : "flights to {$destinationAirport->city}") : '');
@endphp

<div>
    <x-page-banner badge="Find Flights" title="Flight Search" highlight="Results" text="Find the best flights for your journey.">
        <a href="/" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2 text-sm font-semibold transition hover:bg-white/10" wire:navigate>
            <x-flights.icon name="arrow-left" class="size-4" /> Back to Home
        </a>
    </x-page-banner>

    <section class="relative px-4 pb-16 pt-2 sm:px-6">
        <div class="mx-auto max-w-7xl space-y-6">

            <x-flights.search-bar :airports="$this->airports" />

            <div class="grid grid-cols-[minmax(0,1fr)] gap-6 lg:grid-cols-[16.5rem_minmax(0,1fr)]">

                <x-flights.filters :airlines="$meta['airlines']" :price-min="$meta['priceMin']" :price-max="$meta['priceMax']"
                                   :current-max="$this->maxPrice ?? $meta['priceMax']" :active-count="$this->activeFilters" />

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-lg text-slate-100">
                            Showing <span class="font-bold">{{ $list->total() }}</span> {{ $list->total() === 1 ? 'result' : 'results' }} {{ $heading }}
                        </p>

                        <label class="flex items-center gap-3 text-sm text-slate-200">
                            Sort by:
                            <span class="relative">
                                <select wire:model.live="sort"
                                        class="appearance-none rounded-full border border-white/25 bg-[#071a4d]/70 py-2 pl-4 pr-10 text-sm font-semibold text-white focus:border-[#35b8ff] focus:outline-none">
                                    <option value="price">Lowest Price</option>
                                    <option value="duration">Shortest Duration</option>
                                    <option value="departure">Earliest Departure</option>
                                </select>
                                <x-flights.icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2" />
                            </span>
                        </label>
                    </div>

                    <div class="mt-4 space-y-4" wire:loading.class="opacity-60" wire:target="sort,stops,airlines,maxPrice,search,gotoPage,previousPage,nextPage,resetFilters">
                        @forelse ($list as $row)
                            <x-flights.card :row="$row" :passengers="$passengers" wire:key="flight-{{ $row['flight']->id }}" />
                        @empty
                            <div class="rounded-3xl border border-[#2f7bff]/40 bg-[#08266b]/40 p-10 text-center">
                                <x-flights.icon name="plane" class="mx-auto size-10 text-[#35b8ff]" />
                                <p class="mt-4 text-xl font-bold">No flights found</p>
                                <p class="mx-auto mt-1 max-w-md text-sm text-slate-300">
                                    We could not find flights for these filters. Try another date, a different route or clear the filters.
                                </p>
                                <div class="mt-5 flex flex-wrap justify-center gap-3">
                                    @if ($this->activeFilters)
                                        <button type="button" wire:click="resetFilters" class="rounded-full bg-[#1e5bff] px-6 py-2.5 text-sm font-semibold transition hover:bg-[#1e90ff]">Clear filters</button>
                                    @endif
                                    @if ($date !== '')
                                        <button type="button" wire:click="anyDate" class="rounded-full border border-white/30 px-6 py-2.5 text-sm font-semibold transition hover:bg-white/10">Show all dates</button>
                                    @endif
                                </div>
                            </div>
                        @endforelse
                    </div>

                    @if ($list->hasPages())
                        @php
                            $last = $list->lastPage();
                            $current = $list->currentPage();
                            $pages = collect([1, $last, $current - 1, $current, $current + 1])
                                ->filter(fn ($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
                            $previous = 0;
                        @endphp

                        <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                            <button type="button" wire:click="previousPage" @disabled($list->onFirstPage()) aria-label="Previous page"
                                    class="grid size-10 place-items-center rounded-lg border border-white/20 transition hover:bg-white/10 disabled:opacity-40">
                                <x-flights.icon name="chevron-right" class="size-4 rotate-180" />
                            </button>

                            @foreach ($pages as $p)
                                @if ($p - $previous > 1)
                                    <span class="px-1 text-slate-400">...</span>
                                @endif
                                <button type="button" wire:click="gotoPage({{ $p }})" wire:key="page-{{ $p }}"
                                        class="grid h-10 min-w-10 place-items-center rounded-lg border px-2 font-semibold transition {{ $p === $current ? 'border-[#35b8ff] bg-[#1e5bff]' : 'border-white/20 hover:bg-white/10' }}">
                                    {{ $p }}
                                </button>
                                @php $previous = $p; @endphp
                            @endforeach

                            <button type="button" wire:click="nextPage" @disabled(! $list->hasMorePages()) aria-label="Next page"
                                    class="grid size-10 place-items-center rounded-lg border border-white/20 transition hover:bg-white/10 disabled:opacity-40">
                                <x-flights.icon name="chevron-right" class="size-4" />
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>