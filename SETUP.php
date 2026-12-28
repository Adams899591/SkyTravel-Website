<?php

SKYTRAVEL - BOOKING + PAYSTACK SETUP
====================================

1) ROUTES  (routes/web.php)  -- put these AFTER the /flights/{flight} route
------------------------------------------------------------------------
Route::get('/booking/confirmation/{ref}', \App\Livewire\BookingConfirmation::class)->name('booking.confirmation');
Route::get('/booking/{flight}', \App\Livewire\Booking::class)->name('booking.show');
Route::get('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('payment.callback');


2) CONFIG  (config/services.php)  -- add inside the returned array
------------------------------------------------------------------------
'paystack' => [
    'secret'       => env('PAYSTACK_SECRET_KEY'),
    'public'       => env('PAYSTACK_PUBLIC_KEY'),
    'usd_ngn_rate' => env('USD_NGN_RATE', 1500),
],


3) .ENV  -- Paystack dashboard > Settings > API Keys & Webhooks (use the TEST keys first)
------------------------------------------------------------------------
PAYSTACK_PUBLIC_KEY=pk_test_xxxxxxxxxxxxxxxx
PAYSTACK_SECRET_KEY=sk_test_xxxxxxxxxxxxxxxx
USD_NGN_RATE=1500

Then run:  php artisan config:clear
(USD_NGN_RATE = how many naira are 1 dollar. Change it whenever you want.)


4) MODEL RELATIONSHIPS THESE FILES USE  (add any that are missing)
------------------------------------------------------------------------
Booking:    flight() belongsTo Flight, passengers() hasMany Passenger
Passenger:  booking() belongsTo Booking
Flight:     airline(), origin(), destination()   (already used by the Flights pages)
Models need:  protected $guarded = [];


5) DATABASE
------------------------------------------------------------------------
- bookings.status must accept the value "pending". If that column was made with
  $table->enum(...), add 'pending' to the list in the migration, then migrate:fresh --seed.
- payments.status must accept "success" (it already does in your design).
- No new columns needed.


6) TWO LINKS TO CHECK  (resources/views/livewire/booking-confirmation.blade.php, top)
------------------------------------------------------------------------
$myBookingsUrl and $ticketUrl are guesses. Change them to your real
My Bookings page and your ticket-download route.


7) TEST PAYMENT
------------------------------------------------------------------------
Card 4084 0840 8408 4081, CVV 408, any future expiry.
If Paystack asks for a PIN use 0000, for an OTP use 123456.
