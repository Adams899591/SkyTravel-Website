<?php

namespace App\Livewire;

use App\Models\Booking as BookingModel;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.app')]
#[Title('Booking Confirmed | SkyTravel')]
class BookingConfirmation extends Component
{
    public BookingModel $booking;

    public function mount(string $ref)
    {
        if (! auth()->check()) {
            session(['url.intended' => request()->fullUrl()]);
            $this->redirect(url('/auth/login'));

            return;
        }

        $booking = BookingModel::with(['flight.airline', 'flight.origin', 'flight.destination', 'passengers'])
            ->where('booking_ref', $ref)
            ->where('user_id', auth()->id())
            ->first();

        abort_unless($booking, 404);

        $this->booking = $booking;

        if (! in_array($booking->status, ['confirmed', 'completed'], true)) {
            $this->redirect(url('/flights/' . $booking->flight_id));
        }
    }

    #[Computed]
    public function row(): array
    {
        $f = $this->booking->flight;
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
    public function payment(): ?Payment
    {
        return Payment::where('booking_id', $this->booking->id)->latest('id')->first();
    }

    public function render()
    {
        return view('livewire.booking-confirmation');
    }
}
