@php
    $tabs = [['all', 'All Bookings', 'plane'], ['upcoming', 'Upcoming', 'calendar'], ['completed', 'Completed', 'check'], ['cancelled', 'Cancelled', 'x']];
    $list = $this->bookings;
@endphp

<div>
    <x-user.banner />

    <div class="relative z-10 px-4 pb-10 pt-[44vw] sm:px-6 landscape:md:pt-6">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">My Bookings</h1>
        <p class="mt-2 text-slate-200">Manage your flight bookings and travel plans</p>

        <div class="mt-6 flex flex-wrap gap-3">
            @foreach ($tabs as [$key, $label, $icon])
                <button type="button" wire:click="setFilter('{{ $key }}')"
                        class="flex items-center gap-2 rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $filter === $key ? 'border-[#35b8ff] bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] shadow-[0_0_20px_rgba(30,91,255,.5)]' : 'border-white/20 bg-transparent hover:bg-white/10' }}">
                    <x-user.icon :name="$icon" class="size-4" /> {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="mt-6 space-y-5">
            @forelse ($list as $booking)
                <x-user.bookings.card :booking="$booking" wire:key="booking-{{ $booking->id }}" />
            @empty
                <div class="rounded-2xl border border-[#2f7bff]/40 bg-[#08266b]/40 p-10 text-center">
                    <p class="text-slate-300">No bookings found.</p>
                    <a href="/flights" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#1e5bff] px-6 py-2.5 text-sm font-semibold transition hover:bg-[#1e90ff]">
                        Search Flights <x-user.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            @endforelse
        </div>

        @if ($list->total() > 0)
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 text-sm text-slate-300">
                <p>Showing {{ $list->firstItem() }} – {{ $list->lastItem() }} of {{ $list->total() }} bookings</p>

                @if ($list->hasPages())
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="previousPage" @disabled($list->onFirstPage())
                                class="grid size-10 place-items-center rounded-lg border border-white/20 transition hover:bg-white/10 disabled:opacity-40">
                            <x-user.icon name="chevron-right" class="size-4 rotate-180" />
                        </button>
                        @foreach (range(1, $list->lastPage()) as $p)
                            <button type="button" wire:click="gotoPage({{ $p }})"
                                    class="grid size-10 place-items-center rounded-lg border font-semibold transition {{ $p === $list->currentPage() ? 'border-[#35b8ff] bg-[#1e5bff] text-white' : 'border-white/20 hover:bg-white/10' }}">
                                {{ $p }}
                            </button>
                        @endforeach
                        <button type="button" wire:click="nextPage" @disabled(! $list->hasMorePages())
                                class="grid size-10 place-items-center rounded-lg border border-white/20 transition hover:bg-white/10 disabled:opacity-40">
                            <x-user.icon name="chevron-right" class="size-4" />
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if ($this->selected)
        <x-user.bookings.modal :booking="$this->selected" />
    @endif
</div>