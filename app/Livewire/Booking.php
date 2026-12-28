<?php

namespace App\Livewire;

use App\Models\Booking as BookingModel;
use App\Models\Flight;
use App\Models\Passenger;
use App\Services\Paystack;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.app')]
#[Title('Complete Your Booking | SkyTravel')]
class Booking extends Component
{
    public const BAG_FEE = 40;       // dollars, per extra bag
    public const BAG_KG = 10;        // kg, per extra bag
    public const HOLD_MINUTES = 15;  // how long seats are held while paying

    public Flight $flight;

    #[Locked] public int $count = 1;
    #[Locked] public string $cabin = 'economy';

    /** One entry per traveller. */
    public array $travellers = [];

    public string $contactEmail = '';
    public string $contactPhone = '';

    /** Which traveller the seat map is choosing for. */
    public int $active = 0;

    public bool $terms = false;

    /** Set once seats are held, so the page can show the countdown. */
    public ?string $holdUntil = null;
    public ?string $notice = null;

    public function mount(Flight $flight)
    {
        $this->flight = $flight;

        if (! auth()->check()) {
            session(['url.intended' => request()->fullUrl()]);
            $this->redirect(url('/auth/login'));

            return;
        }

        abort_unless($flight->is_active, 404);

        $status = strtolower((string) $flight->status);
        if (str_contains($status, 'cancel') || Carbon::parse($flight->departure_at)->isPast()) {
            $this->redirect(url('/flights/' . $flight->id));

            return;
        }

        $this->flight = $flight->load(['airline', 'origin', 'destination']);
        $this->count = max(1, min(9, (int) request()->query('passengers', 1)));
        $this->cabin = request()->query('cabin') === 'business' && (float) $flight->business_price > 0 ? 'business' : 'economy';

        for ($i = 0; $i < $this->count; $i++) {
            $this->travellers[] = [
                'first_name' => '', 'last_name' => '', 'gender' => '', 'date_of_birth' => '',
                'passport_number' => '', 'seat' => '', 'bag' => false, 'assist' => false,
            ];
        }

        // the first traveller is usually the account holder
        $user = auth()->user();
        $gender = strtolower((string) $user->gender);

        $this->travellers[0]['first_name'] = (string) $user->first_name;
        $this->travellers[0]['last_name'] = (string) $user->last_name;
        $this->travellers[0]['gender'] = in_array($gender, ['male', 'female'], true) ? $gender : '';
        $this->travellers[0]['date_of_birth'] = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->format('Y-m-d') : '';
        $this->travellers[0]['passport_number'] = (string) $user->passport_number;

        $this->contactEmail = (string) $user->email;
        $this->contactPhone = (string) $user->phone;
    }
 
    /* ------------------------------------------------------------ data */

    #[Computed]
    public function international(): bool
    {
        $from = $this->flight->origin?->country;
        $to = $this->flight->destination?->country;

        return $from && $to && strcasecmp($from, $to) !== 0;
    }

    #[Computed]
    public function row(): array
    {
        $f = $this->flight;
        $dep = Carbon::parse($f->departure_at)->setTimezone('UTC');
        $arr = Carbon::parse($f->arrival_at)->setTimezone('UTC');

        $minutes = (int) $dep->diffInMinutes($arr, false);
        $stops = (int) $f->stops;

        return [
            'dep'      => $dep->copy()->setTimezone($f->origin?->timezone ?: 'UTC'),
            'arr'      => $arr->copy()->setTimezone($f->destination?->timezone ?: 'UTC'),
            'duration' => intdiv($minutes, 60) . 'h ' . str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT) . 'm',
            'stops'    => $stops === 0 ? 'Direct' : $stops . ' ' . Str::plural('Stop', $stops),
        ];
    }

    #[Computed]
    public function pricing(): array
    {
        $unit = $this->cabin === 'business'
            ? (float) $this->flight->business_price
            : (float) $this->flight->economy_price;

        $bags = collect($this->travellers)->where('bag', true)->count();
        $fare = $unit * $this->count;
        $taxes = (float) $this->flight->taxes_fees * $this->count;
        $extras = $bags * self::BAG_FEE;
        $total = $fare + $taxes + $extras;

        return [
            'unit' => $unit, 'fare' => $fare, 'taxes' => $taxes,
            'bags' => $bags, 'extras' => $extras, 'total' => $total,
            'naira' => app(Paystack::class)->toNaira($total),
            'rate' => app(Paystack::class)->rate(),
        ];
    }

    /**
     * Seat layout for the chosen cabin, plus the seats nobody else can take.
     * Business rows come first, then economy. Columns follow the flight's data.
     */
    #[Computed]
    public function seatMap(): array
    {
        $f = $this->flight;

        $letters = $this->columnLetters();
        $total = max(1, (int) $f->seat_rows ?: 30);
        $business = max(0, (int) $f->business_rows);

        // if seat_rows only counts economy, add the business rows on top
        if ($business >= $total) {
            $total = $business + $total;
        }

        if ($this->cabin === 'business') {
            $business = max($business, 2);
            $rows = range(1, $business);
            $columns = count($letters) >= 6 ? array_values(array_intersect($letters, ['A', 'C', 'D', 'F'])) : $letters;
            if (count($columns) < 2) {
                $columns = $letters;
            }
        } else {
            $rows = range($business + 1, max($total, $business + 1));
            $columns = $letters;
        }

        $n = count($columns);
        $aisleAfter = intdiv($n, 2);

        $kinds = [];
        foreach ($columns as $i => $letter) {
            $kinds[$letter] = match (true) {
                $i === 0 || $i === $n - 1 => 'Window',
                $i === $aisleAfter - 1 || $i === $aisleAfter => 'Aisle',
                default => 'Middle',
            };
        }

        return [
            'rows'       => $rows,
            'columns'    => $columns,
            'aisleAfter' => $aisleAfter,
            'kinds'      => $kinds,
            'taken'      => $this->takenSeats(),
        ];
    }

    private function columnLetters(): array
    {
        $raw = $this->flight->seat_columns;
        $all = str_split('ABCDEFGHJK');

        if (is_array($raw)) {
            $letters = array_map(fn ($v) => strtoupper((string) $v), array_values($raw));
        } elseif (is_numeric($raw)) {
            $letters = array_slice($all, 0, max(2, min(10, (int) $raw)));
        } elseif (is_string($raw) && preg_match('/[A-Za-z]/', $raw)) {
            $letters = str_split(strtoupper(preg_replace('/[^A-Za-z]/', '', $raw)));
        } else {
            $letters = array_slice($all, 0, 6);
        }

        $letters = array_values(array_unique(array_filter($letters)));

        return count($letters) >= 2 ? $letters : array_slice($all, 0, 6);
    }

    /** Seats on this flight that are paid for, or held by someone else's unpaid booking. */
    private function takenSeats(): array
    {
        return Passenger::query()
            ->where('flight_id', $this->flight->id)
            ->whereNotNull('seat_number')
            ->whereHas('booking', function ($q) {
                $q->whereIn('status', ['confirmed', 'completed'])
                    ->orWhere(function ($q) {
                        $q->where('status', 'pending')
                            ->where('expires_at', '>', now())
                            ->where('user_id', '!=', auth()->id());
                    });
            })
            ->pluck('seat_number')
            ->map(fn ($s) => strtoupper($s))
            ->all();
    }

    /* ------------------------------------------------------------ seats */

    public function setActive(int $index): void
    {
        if (isset($this->travellers[$index])) {
            $this->active = $index;
        }
    }

    public function pickSeat(string $seat): void
    {
        $seat = strtoupper($seat);
        $map = $this->seatMap;

        if (! preg_match('/^(\d+)([A-Z])$/', $seat, $m)
            || ! in_array((int) $m[1], $map['rows'], true)
            || ! in_array($m[2], $map['columns'], true)
            || in_array($seat, $map['taken'], true)) {
            return;
        }

        $owner = array_search($seat, array_column($this->travellers, 'seat'), true);

        // tapping your own seat again clears it
        if ($owner === $this->active) {
            $this->travellers[$this->active]['seat'] = '';

            return;
        }

        // someone else on this booking already has it
        if ($owner !== false) {
            return;
        }

        $this->travellers[$this->active]['seat'] = $seat;
        $this->resetErrorBag("travellers.{$this->active}.seat");

        // move on to the next traveller without a seat
        foreach ($this->travellers as $i => $t) {
            if ($t['seat'] === '') {
                $this->active = $i;
                break;
            }
        }
    }

    public function clearSeat(int $index): void
    {
        if (isset($this->travellers[$index])) {
            $this->travellers[$index]['seat'] = '';
            $this->active = $index;
        }
    }

    /* ------------------------------------------------------------ payment */

    protected function rules(): array
    {
        $rules = [
            'travellers.*.first_name'    => ['required', 'string', 'max:60'],
            'travellers.*.last_name'     => ['required', 'string', 'max:60'],
            'travellers.*.gender'        => ['required', 'in:male,female'],
            'travellers.*.date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'travellers.*.seat'          => ['required', 'string', 'max:5'],
            'contactEmail'               => ['required', 'email', 'max:120'],
            'contactPhone'               => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'terms'                      => ['accepted'],
        ];

        if ($this->international) {
            $rules['travellers.*.passport_number'] = ['required', 'string', 'min:6', 'max:20', 'regex:/^[A-Za-z0-9]+$/'];
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'travellers.*.seat.required'            => 'Please choose a seat.',
            'travellers.*.passport_number.regex'    => 'Use letters and numbers only.',
            'travellers.*.date_of_birth.before'     => 'Date of birth must be in the past.',
            'contactPhone.regex'                    => 'Enter a valid phone number.',
            'terms.accepted'                        => 'Please accept the terms to continue.',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'travellers.*.first_name'      => 'first name',
            'travellers.*.last_name'       => 'last name',
            'travellers.*.gender'          => 'gender',
            'travellers.*.date_of_birth'   => 'date of birth',
            'travellers.*.passport_number' => 'passport number',
            'travellers.*.seat'            => 'seat',
            'contactEmail'                 => 'email',
            'contactPhone'                 => 'phone number',
        ];
    }

    public function proceed(Paystack $paystack)
    {
        $this->validate();

        $dep = Carbon::parse($this->flight->departure_at);

        if (Carbon::parse($this->travellers[0]['date_of_birth'])->diffInYears($dep, false) < 18) {
            throw ValidationException::withMessages([
                'travellers.0.date_of_birth' => 'The first passenger must be 18 or older.',
            ]);
        }

        $booking = DB::transaction(function () use ($dep) {
            // one buyer at a time per flight, so two people can never get the same seat
            Flight::whereKey($this->flight->id)->lockForUpdate()->first();

            $taken = $this->takenSeats();
            foreach ($this->travellers as $i => $t) {
                if (in_array(strtoupper($t['seat']), $taken, true)) {
                    $seat = $t['seat'];
                    $this->travellers[$i]['seat'] = '';
                    $this->active = $i;

                    throw ValidationException::withMessages([
                        "travellers.$i.seat" => "Seat {$seat} was just taken. Please choose another.",
                    ]);
                }
            }

            $pricing = $this->pricing;

            $booking = BookingModel::where('user_id', auth()->id())
                ->where('flight_id', $this->flight->id)
                ->where('status', 'pending')
                ->first();

            if (! $booking) {
                $booking = new BookingModel([
                    'booking_ref' => $this->newReference(),
                    'user_id'     => auth()->id(),
                    'flight_id'   => $this->flight->id,
                ]);
            }

            $booking->fill([
                'cabin_class'  => $this->cabin,
                'base_fare'    => $pricing['fare'],
                'taxes_fees'   => $pricing['taxes'],
                'extras_total' => $pricing['extras'],
                'total_amount' => $pricing['total'],
                'status'       => 'pending',
                'expires_at'   => now()->addMinutes(self::HOLD_MINUTES),
            ])->save();

            $booking->passengers()->delete();

            foreach ($this->travellers as $i => $t) {
                $age = (int) floor(Carbon::parse($t['date_of_birth'])->diffInYears($dep, false));

                $booking->passengers()->create([
                    'flight_id'          => $this->flight->id,
                    'first_name'         => trim($t['first_name']),
                    'last_name'          => trim($t['last_name']),
                    'email'              => $i === 0 ? $this->contactEmail : null,
                    'phone'              => $i === 0 ? $this->contactPhone : null,
                    'type'               => $age < 2 ? 'infant' : ($age < 12 ? 'child' : 'adult'),
                    'gender'             => $t['gender'],
                    'date_of_birth'      => $t['date_of_birth'],
                    'passport_number'    => $this->international ? strtoupper($t['passport_number']) : null,
                    'seat_number'        => strtoupper($t['seat']),
                    'extra_baggage'      => $t['bag'] ? self::BAG_KG : 0,
                    'extra_baggage_fee'  => $t['bag'] ? self::BAG_FEE : 0,
                    'special_assistance' => $t['assist'] ? 1 : 0,
                    'ticket_number'      => '125' . random_int(1000000000, 9999999999),
                ]);
            }

            return $booking;
        });

        $this->holdUntil = $booking->expires_at->toIso8601String();
        $this->notice = null;

        try {
            $pricing = $this->pricing;
            $rate = $paystack->rate();
            $reference = $booking->booking_ref . '-' . Str::lower(Str::random(8));

            $init = $paystack->initialize([
                'email'        => $this->contactEmail,
                'amount'       => (int) round($pricing['total'] * $rate * 100),
                'currency'     => 'NGN',
                'reference'    => $reference,
                'callback_url' => url('/payment/callback'),
                'metadata'     => [
                    'booking_ref' => $booking->booking_ref,
                    'usd_total'   => round($pricing['total'], 2),
                    'rate'        => $rate,
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->addError('payment', 'We could not start the payment. Please try again in a moment.');

            return;
        }

        $this->dispatch('open-paystack',
            accessCode: $init['access_code'],
            reference: $init['reference'] ?? $reference,
            callback: url('/payment/callback'),
            authUrl: $init['authorization_url'] ?? null,
        );
    }

    public function paymentCancelled(): void
    {
        $this->notice = 'Payment was not completed. Your seats are held for a few more minutes, press Pay Now to try again.';
    }

    private function newReference(): string
    {
        do {
            $ref = 'SKY' . strtoupper(Str::random(6));
        } while (BookingModel::where('booking_ref', $ref)->exists());

        return $ref;
    }

    public function render()
    {
        return view('livewire.booking');
    }
}
