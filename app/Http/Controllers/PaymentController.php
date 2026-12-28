<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\Paystack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /** Paystack sends the customer back here (popup success or redirect). */
    public function callback(Request $request, Paystack $paystack)
    {
        if (! auth()->check()) {
            session(['url.intended' => $request->fullUrl()]);

            return redirect(url('/auth/login'));
        }

        $reference = (string) ($request->query('reference') ?: $request->query('trxref'));
        $bookingRef = explode('-', $reference)[0] ?? '';

        $booking = Booking::where('booking_ref', $bookingRef)
            ->where('user_id', auth()->id())
            ->first();

        abort_unless($booking && $reference !== '', 404);

        $confirmed = fn () => redirect(url('/booking/confirmation/' . $booking->booking_ref));

        if (in_array($booking->status, ['confirmed', 'completed'], true)) {
            return $confirmed();
        }

        $retry = fn (string $message) => redirect(
            url('/booking/' . $booking->flight_id) . '?' . http_build_query(['passengers' => $booking->passengers()->count(), 'cabin' => $booking->cabin_class])
        )->with('error', $message);

        try {
            $data = $paystack->verify($reference);
        } catch (\Throwable $e) {
            report($e);

            return $retry('We could not confirm your payment yet. If you were charged, please contact support with reference ' . $reference . '.');
        }

        $meta = (array) ($data['metadata'] ?? []);
        $usdTotal = (float) ($meta['usd_total'] ?? 0);
        $rate = (float) ($meta['rate'] ?? 0);
        $expectedKobo = (int) round($usdTotal * $rate * 100);

        $valid = ($data['status'] ?? '') === 'success'
            && ($data['reference'] ?? '') === $reference
            && ($data['currency'] ?? '') === 'NGN'
            && abs($usdTotal - (float) $booking->total_amount) < 0.01
            && (int) ($data['amount'] ?? 0) >= $expectedKobo
            && $expectedKobo > 0;

        if (! $valid) {
            return $retry(($data['status'] ?? '') === 'success'
                ? 'The payment amount did not match your booking. Please contact support with reference ' . $reference . '.'
                : 'Your payment was not completed. Your seats are still held for a short time, so you can try again.');
        }

        DB::transaction(function () use ($booking, $data, $reference, $rate) {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if ($booking->status !== 'pending') {
                return;
            }

            $booking->update(['status' => 'confirmed', 'expires_at' => null]);

            Payment::create([
                'booking_id'       => $booking->id,
                'reference'        => $reference,
                'channel'          => $data['channel'] ?? 'card',
                'amount'           => $booking->total_amount,
                'currency'         => 'USD',
                'charged_amount'   => ((int) $data['amount']) / 100,
                'charged_currency' => 'NGN',
                'exchange_rate'    => $rate,
                'status'           => 'success',
                'paid_at'          => now(),
                'gateway_response' => $data['gateway_response'] ?? 'Successful',
            ]);
        });

        return $confirmed();
    }
}
