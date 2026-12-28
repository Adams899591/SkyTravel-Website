<?php

use App\Http\Controllers\User\TicketController;
use App\Livewire\About;
use App\Livewire\Auth\Login;
use App\Livewire\Booking;
use App\Livewire\Contact;
use App\Livewire\FlightDetails;
use App\Livewire\Flights;
use App\Livewire\Home;
use App\Livewire\Services;
use App\Livewire\User\Bookings;
use App\Livewire\User\Dashboard;
use App\Livewire\User\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/about', About::class)->name('about');
Route::get('/services', Services::class)->name('services');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/profile', Profile::class)->name('profile');
Route::get('/flights', Flights::class)->name('flights');
Route::get('/flights/{flight}', FlightDetails::class)->name('flights.show');
Route::get('/booking/confirmation/{ref}', \App\Livewire\BookingConfirmation::class)->name('booking.confirmation');
Route::get('/booking/{flight}', \App\Livewire\Booking::class)->name('booking.show');
Route::get('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('payment.callback');

 

Route::prefix("/auth")->group(function(){
     Route::get('/login', Login::class)->middleware('guest')->name('login');
     Route::post('/logout', function (Request $request) {
          Auth::logout();
          $request->session()->invalidate();
          $request->session()->regenerateToken();
          return redirect('/');
     })->middleware('auth')->name('logout');
});


Route::prefix("/user")->group(function(){
     Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
     Route::get('/bookings', Bookings::class)->name('bookings');
});


Route::get('/bookings/{reference}/ticket', [TicketController::class, 'download'])->name('tickets.download');