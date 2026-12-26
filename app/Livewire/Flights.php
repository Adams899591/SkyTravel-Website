<?php

namespace App\Livewire;

use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layout.app')]
#[Title('Flight Search Results | SkyTravel')]
class Flights extends Component
{
    use WithPagination;

    private const PER_PAGE = 5;

    // Names of the relationships on the Flight model. Change them here if yours are named differently.
    private const REL_AIRLINE = 'airline';
    private const REL_ORIGIN = 'origin';
    private const REL_DESTINATION = 'destination';

    // Search
    #[Url] public string $from = '';
    #[Url] public string $to = '';
    #[Url] public string $date = '';
    #[Url] public int $passengers = 1;

    // Filters and sorting
    #[Url] public array $airlines = [];
    #[Url] public string $stops = 'any';
    #[Url(as: 'max')] public ?int $maxPrice = null;
    #[Url] public string $sort = 'price';

    public function mount(): void
    {
        // Accept other names the Home search might send
        $q = request();
        $this->from = $this->toCode($this->from ?: (string) ($q->query('origin') ?? ''));
        $this->to = $this->toCode($this->to ?: (string) ($q->query('destination') ?? ''));
        $this->date = $this->date ?: (string) ($q->query('departure') ?? $q->query('departure_date') ?? '');
        $adults = (int) ($q->query('adults') ?? 0);
        if ($adults > 0 && ! $q->has('passengers')) {
            $this->passengers = $adults;
        }
        $this->passengers = max(1, min(9, $this->passengers));
    }

    /* ------------------------------------------------------------ data */

    #[Computed]
    public function airports(): Collection
    {
        return Airport::orderBy('city')->get();
    }

    public function airportFor(string $code): ?Airport
    {
        return $code === '' ? null : $this->airports->firstWhere('code', $code);
    }

    /** Every flight that matches the route and date, before the sidebar filters. */
    #[Computed]
    public function matching(): Collection
    {
        $origin = $this->airportFor($this->from);
        $destination = $this->airportFor($this->to);

        if (($this->from !== '' && ! $origin) || ($this->to !== '' && ! $destination)) {
            return collect();
        }

        $query = Flight::query()
            ->with([self::REL_AIRLINE, self::REL_ORIGIN, self::REL_DESTINATION])
            ->where('is_active', true)
            ->where('departure_at', '>', now());

        if ($origin) {
            $query->where('origin_airport_id', $origin->id);
        }
        if ($destination) {
            $query->where('destination_airport_id', $destination->id);
        }

        if ($range = $this->dateRange($origin)) {
            $query->whereBetween('departure_at', $range);
        }

        return $query->get()->map(fn (Flight $f) => $this->rowFor($f));
    }

    #[Computed]
    public function meta(): array
    {
        $rows = $this->matching;
        $prices = $rows->map(fn ($r) => (float) $r['flight']->economy_price);

        return [
            'airlines' => $rows->map(fn ($r) => $r['flight']->{self::REL_AIRLINE})->filter()->unique('id')->sortBy('name')->values(),
            'priceMin' => $prices->isEmpty() ? 0 : (int) floor($prices->min()),
            'priceMax' => $prices->isEmpty() ? 0 : (int) ceil($prices->max()),
        ];
    }

    #[Computed]
    public function activeFilters(): int
    {
        $count = count($this->airlines) + ($this->stops !== 'any' ? 1 : 0);

        if ($this->maxPrice !== null && $this->maxPrice < $this->meta['priceMax']) {
            $count++;
        }

        return $count;
    }

    #[Computed]
    public function flights(): LengthAwarePaginator
    {
        $airlineIds = array_map('strval', $this->airlines);

        $rows = $this->matching
            ->filter(function ($r) use ($airlineIds) {
                $f = $r['flight'];

                if ($airlineIds && ! in_array((string) $f->airline_id, $airlineIds, true)) {
                    return false;
                }
                if ($this->stops === '0' && (int) $f->stops !== 0) {
                    return false;
                }
                if ($this->stops === '1' && (int) $f->stops !== 1) {
                    return false;
                }
                if ($this->stops === '2' && (int) $f->stops < 2) {
                    return false;
                }
                if ($this->maxPrice !== null && (float) $f->economy_price > $this->maxPrice) {
                    return false;
                }

                return true;
            });

        $rows = match ($this->sort) {
            'duration'  => $rows->sortBy('minutes'),
            'departure' => $rows->sortBy(fn ($r) => $r['dep']->getTimestamp()),
            default     => $rows->sortBy(fn ($r) => (float) $r['flight']->economy_price),
        };

        $page = max(1, $this->getPage());

        return new LengthAwarePaginator(
            $rows->forPage($page, self::PER_PAGE)->values(),
            $rows->count(),
            self::PER_PAGE,
            $page,
        );
    }

    /* ------------------------------------------------------------ actions */

    public function search(): void
    {
        $this->from = $this->toCode($this->from);
        $this->to = $this->toCode($this->to);

        if ($this->from !== '' && $this->from === $this->to) {
            $this->addError('to', 'Please choose two different airports.');
            return;
        }

        $this->resetErrorBag();
        $this->passengers = max(1, min(9, $this->passengers));
        $this->resetFilters();
    }

    public function swap(): void
    {
        [$this->from, $this->to] = [$this->to, $this->from];
    }

    public function anyDate(): void
    {
        $this->date = '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->airlines = [];
        $this->stops = 'any';
        $this->maxPrice = null;
        $this->resetPage();
    }

    public function updated($name): void
    {
        if (! str_starts_with($name, 'paginators')) {
            $this->resetPage();
        }
    }

    /* ------------------------------------------------------------ helpers */

    /** Accepts "LOS", "Lagos (LOS)" or an airport id and returns the airport code. */
    private function toCode(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }
        if (preg_match('/\(([A-Za-z]{3})\)/', $value, $m)) {
            return strtoupper($m[1]);
        }
        if (ctype_digit($value) && ($airport = $this->airports->firstWhere('id', (int) $value))) {
            return $airport->code;
        }

        return strtoupper($value);
    }

    /** The chosen day, converted from the origin airport's local time to UTC. */
    private function dateRange(?Airport $origin): ?array
    {
        if ($this->date === '' || ! strtotime($this->date)) {
            return null;
        }

        $tz = $origin?->timezone ?: 'UTC';
        $day = Carbon::parse($this->date, $tz);

        return [
            $day->copy()->startOfDay()->setTimezone('UTC'),
            $day->copy()->endOfDay()->setTimezone('UTC'),
        ];
    }

    private function rowFor(Flight $flight): array
    {
        $dep = Carbon::parse($flight->departure_at)->setTimezone('UTC');
        $arr = Carbon::parse($flight->arrival_at)->setTimezone('UTC');

        $depLocal = $dep->copy()->setTimezone($flight->{self::REL_ORIGIN}?->timezone ?: 'UTC');
        $arrLocal = $arr->copy()->setTimezone($flight->{self::REL_DESTINATION}?->timezone ?: 'UTC');

        $minutes = (int) $dep->diffInMinutes($arr, false);
        $plus = (int) $depLocal->copy()->startOfDay()->diffInDays($arrLocal->copy()->startOfDay(), false);

        return [
            'flight'   => $flight,
            'dep'      => $depLocal,
            'arr'      => $arrLocal,
            'minutes'  => $minutes,
            'duration' => intdiv($minutes, 60) . 'h ' . str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT) . 'm',
            'plus'     => max(0, $plus),
        ];
    }

    public function render()
    {
        return view('livewire.flights');
    }
}
