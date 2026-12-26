<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class TicketController extends Controller
{
    public function download(string $reference)
    {
        $booking = Booking::with(['user', 'flight.airline', 'flight.origin', 'flight.destination', 'passengers', 'payments'])
            ->where('booking_ref', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $payment = $booking->payments->firstWhere('status', 'success');

        abort_if($booking->status === 'cancelled' || ! $payment, 404);

        $tickets = $booking->passengers
            ->filter(fn ($p) => $p->ticket_number)
            ->map(fn ($p) => [
                'passenger' => $p,
                'qr' => Builder::create()
                    ->writer(new PngWriter())
                    ->data($p->ticket_number)
                    ->size(300)
                    ->margin(0)
                    ->validateResult(false)
                    ->build()
                    ->getDataUri(),
            ])
            ->values();

        abort_if($tickets->isEmpty(), 404);

        return Pdf::loadView('pdf.ticket', compact('booking', 'payment', 'tickets'))
            ->setPaper('a4')
            ->download("SkyTravel-Ticket-{$booking->booking_ref}.pdf");
    }
}