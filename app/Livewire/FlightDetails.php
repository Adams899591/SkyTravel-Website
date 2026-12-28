<?php

namespace App\Livewire;

use App\Models\Flight;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layout.app')]
#[Title('Flight Details | SkyTravel')]
class FlightDetails extends Component
{
    // Relationship names on the Flight model (same as the Flights page)
    private const REL_AIRLINE = 'airline';
    private const REL_ORIGIN = 'origin';
    private const REL_DESTINATION = 'destination';
 
    public Flight $flight;

    #[Url] public int $passengers = 1;
    #[Url] public string $cabin = 'economy';

    #[Locked] public string $back = '';

    public bool $loginPrompt = false;

    public function mount(Flight $flight): void
    {
        abort_unless($flight->is_active, 404);

        $this->flight = $flight->load([self::REL_AIRLINE, self::REL_ORIGIN, self::REL_DESTINATION]);
        $this->passengers = max(1, min(9, $this->passengers));
        $this->cabin = $this->cabin === 'business' && $this->hasBusiness ? 'business' : 'economy';

        // "Back to Results" returns to the same search, only when the visitor came from our own results page
        $previous = url()->previous();
        $fromResults = str_starts_with($previous, url('/flights'))
            && ! preg_match('#/flights/\d+#', $previous);

        $this->back = $fromResults ? $previous : url('/flights');
    }

    /* ------------------------------------------------------------ data */

    #[Computed]
    public function hasBusiness(): bool
    {
        return (float) $this->flight->business_price > 0;
    }

    #[Computed]
    public function bookable(): bool
    {
        $status = strtolower((string) $this->flight->status);

        return ! str_contains($status, 'cancel')
            && Carbon::parse($this->flight->departure_at)->isFuture();
    }

    #[Computed]
    public function prices(): array
    {
        $unit = $this->cabin === 'business' && $this->hasBusiness
            ? (float) $this->flight->business_price
            : (float) $this->flight->economy_price;

        $taxesEach = (float) $this->flight->taxes_fees;

        return [
            'unit'  => $unit,
            'fare'  => $unit * $this->passengers,
            'taxes' => $taxesEach * $this->passengers,
            'total' => ($unit + $taxesEach) * $this->passengers,
        ];
    }

    #[Computed]
    public function row(): array
    {
        $f = $this->flight;
        $dep = Carbon::parse($f->departure_at)->setTimezone('UTC');
        $arr = Carbon::parse($f->arrival_at)->setTimezone('UTC');

        $depLocal = $dep->copy()->setTimezone($f->{self::REL_ORIGIN}?->timezone ?: 'UTC');
        $arrLocal = $arr->copy()->setTimezone($f->{self::REL_DESTINATION}?->timezone ?: 'UTC');

        $minutes = (int) $dep->diffInMinutes($arr, false);
        $plus = (int) $depLocal->copy()->startOfDay()->diffInDays($arrLocal->copy()->startOfDay(), false);

        return [
            'dep'      => $depLocal,
            'arr'      => $arrLocal,
            'duration' => intdiv($minutes, 60) . 'h ' . str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT) . 'm',
            'plus'     => max(0, $plus),
        ];
    }

    #[Computed]
    public function status(): array
    {
        $status = strtolower((string) $this->flight->status);
        $delay = (int) $this->flight->delay_minutes;

        return match (true) {
            str_contains($status, 'cancel') => [
                'label' => 'Cancelled',
                'classes' => 'border-red-400/50 bg-red-500/15 text-red-200',
                'dot' => 'bg-red-400',
            ],
            str_contains($status, 'delay') || $delay > 0 => [
                'label' => $delay > 0 ? "Delayed {$delay} min" : 'Delayed',
                'classes' => 'border-amber-400/50 bg-amber-500/15 text-amber-200',
                'dot' => 'bg-amber-400',
            ],
            str_contains($status, 'board') => [
                'label' => 'Boarding',
                'classes' => 'border-sky-400/50 bg-sky-500/15 text-sky-200',
                'dot' => 'bg-sky-400',
            ],
            default => [
                'label' => 'On Time',
                'classes' => 'border-emerald-400/40 bg-emerald-600/25 text-white',
                'dot' => 'bg-emerald-400',
            ],
        };
    }

    /** Turns the amenities column (list or key => true/false) into labelled icons. */
    #[Computed]
    public function amenityList(): array
    {
        $raw = $this->flight->amenities;

        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }
        if (! is_array($raw)) {
            return [];
        }

        $labels = [];
        foreach ($raw as $key => $value) {
            if (is_string($key) && ! is_array($value)) {
                if ($value) {
                    $labels[] = $key;
                }
            } elseif (is_string($value)) {
                $labels[] = $value;
            }
        }

        return collect($labels)->unique()->map(function (string $name) {
            $label = ucwords(trim(str_replace(['_', '-'], ' ', $name)));
            $key = strtolower($name);

            $icon = match (true) {
                str_contains($key, 'wifi') || str_contains($key, 'wi-fi') || str_contains($key, 'internet') => 'wifi',
                str_contains($key, 'meal') || str_contains($key, 'food') || str_contains($key, 'dining') => 'meal',
                str_contains($key, 'seat') || str_contains($key, 'legroom') => 'seat',
                str_contains($key, 'entertain') || str_contains($key, 'screen') || str_contains($key, 'movie') => 'screen',
                str_contains($key, 'bag') || str_contains($key, 'luggage') => 'briefcase',
                str_contains($key, 'power') || str_contains($key, 'usb') || str_contains($key, 'charg') => 'plug',
                default => 'star',
            };

            return ['label' => $label, 'icon' => $icon];
        })->values()->all();
    }

    /* ------------------------------------------------------------ actions */

    public function increment(): void
    {
        $this->passengers = min(9, $this->passengers + 1);
    }

    public function decrement(): void
    {
        $this->passengers = max(1, $this->passengers - 1);
    }

    public function updatedCabin(): void
    {
        if ($this->cabin !== 'business' || ! $this->hasBusiness) {
            $this->cabin = 'economy';
        }
    }

    public function continueBooking()
    {
        if (! $this->bookable) {
            return;
        }

        $target = url('/booking/' . $this->flight->id) . '?' . http_build_query([
            'passengers' => $this->passengers,
            'cabin'      => $this->cabin,
        ]);

        if (! auth()->check()) {
            session(['url.intended' => $target]);
            $this->loginPrompt = true;

            return;
        }

        return $this->redirect($target, navigate: true);
    }

    public function closePrompt(): void
    {
        $this->loginPrompt = false;
    }

    public function render()
    {
        return view('livewire.flight-details');
    }
}
