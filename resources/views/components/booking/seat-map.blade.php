@props(['map', 'travellers', 'active', 'multi' => false])

@php
    $owners = array_column($travellers, 'seat');
    $columns = $map['columns'];
    $aisleAfter = $map['aisleAfter'];
@endphp

<div class="mx-auto w-fit max-w-full rounded-2xl border border-white/10 bg-[#071a4d]/75 p-3 backdrop-blur-sm sm:p-4">
    {{-- plane nose --}}
    <div class="mx-auto mb-3 flex w-fit items-center gap-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
        <x-booking.icon name="plane" class="size-4 -rotate-45" /> Front of aircraft
    </div>

    <div class="max-h-[30rem] overflow-auto px-4">
        <div class="mx-auto w-fit space-y-1.5 pb-1 sm:space-y-2">

            {{-- column letters --}}
            <div class="sticky top-0 z-10 flex items-center justify-center gap-1.5 bg-[#0a2262] py-1.5 sm:gap-2">
                <span class="w-6 shrink-0"></span>
                @foreach ($columns as $i => $letter)
                    @if ($i === $aisleAfter) <span class="w-4 shrink-0 sm:w-8"></span> @endif
                    <span class="grid size-9 place-items-center text-sm font-bold text-[#35b8ff] sm:size-10">{{ $letter }}</span>
                @endforeach
                <span class="w-6 shrink-0"></span>
            </div>

            @foreach ($map['rows'] as $row)
                <div class="flex items-center justify-center gap-1.5 sm:gap-2" wire:key="row-{{ $row }}">
                    <span class="w-6 shrink-0 text-right text-xs font-semibold text-slate-400">{{ $row }}</span>

                    @foreach ($columns as $i => $letter)
                        @php
                            $seat = $row . $letter;
                            $taken = in_array($seat, $map['taken'], true);
                            $owner = array_search($seat, $owners, true);
                            $mine = $owner !== false && $owner === $active;
                            $other = $owner !== false && ! $mine;
                        @endphp

                        @if ($i === $aisleAfter) <span class="w-4 shrink-0 sm:w-8"></span> @endif

                        <button type="button"
                                @if ($taken) disabled @else wire:click="pickSeat('{{ $seat }}')" @endif
                                title="{{ $seat }} · {{ $map['kinds'][$letter] }}{{ $taken ? ' · taken' : '' }}"
                                aria-label="Seat {{ $seat }}, {{ $map['kinds'][$letter] }}{{ $taken ? ', taken' : ($owner !== false ? ', selected' : '') }}"
                                @class([
                                    'grid size-9 shrink-0 place-items-center rounded-lg border text-xs font-bold transition sm:size-10',
                                    'cursor-not-allowed border-white/10 bg-white/10 text-slate-500' => $taken,
                                    'border-[#35b8ff] bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] text-white shadow-[0_0_14px_rgba(30,144,255,.7)]' => $mine,
                                    'border-[#35b8ff]/60 bg-[#35b8ff]/20 text-[#bfe6ff]' => $other,
                                    'border-[#35b8ff]/50 bg-[#0c2a78]/70 text-transparent hover:bg-[#1e5bff]/50 hover:text-white' => ! $taken && $owner === false,
                                ])>
                            @if ($taken)
                                <x-booking.icon name="x" class="size-4" />
                            @elseif ($owner !== false)
                                @if ($multi) {{ $owner + 1 }} @else <x-booking.icon name="check" class="size-4" /> @endif
                            @else
                                {{ $letter }}
                            @endif
                        </button>
                    @endforeach

                    <span class="w-6 shrink-0"></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- legend --}}
    <div class="mt-4 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-white/10 pt-3 text-xs text-slate-300">
        <span class="flex items-center gap-2"><span class="size-4 rounded border border-[#35b8ff]/50 bg-[#0c2a78]/70"></span> Available</span>
        <span class="flex items-center gap-2"><span class="grid size-4 place-items-center rounded border border-white/10 bg-white/10 text-slate-500"><x-booking.icon name="x" class="size-3" /></span> Booked</span>
        <span class="flex items-center gap-2"><span class="size-4 rounded border border-[#35b8ff] bg-[linear-gradient(135deg,#1e5bff,#1e90ff)]"></span> Selected</span>
    </div>
</div>
