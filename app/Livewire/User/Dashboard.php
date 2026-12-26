<?php

namespace App\Livewire\User;

use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.user.app')]
#[Title('Dashboard | SkyTravel')]
class Dashboard extends Component
{
    public function render()
    {
        $user =  auth()->user();

        $bookings = $user->bookings()
            ->with(['flight.airline', 'flight.origin', 'flight.destination', 'passengers'])
            ->get();


        $upcoming = $bookings
            ->where('status', 'confirmed')
            ->filter(fn ($b) => $b->flight->departure_at->isFuture())
            ->sortBy('flight.departure_at');

        $thisYear = $bookings->filter(fn ($b) => $b->flight->departure_at->isCurrentYear());

        $stats = [
            'completed' => $thisYear->where('display_status', 'completed')->count(),
            'upcoming'  => $thisYear->where('display_status', 'upcoming')->count(),
            'cancelled' => $thisYear->where('display_status', 'cancelled')->count(),
        ];

        $totalSpent = Payment::whereHas('booking', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'success')
            ->sum('amount');

        return view('livewire.user.dashboard', [
            'user'            => $user,
            'upcomingBooking' => $upcoming->first(),
            'upcomingCount'   => $upcoming->count(),
            'recentBookings'  => $bookings->sortByDesc('created_at')->take(3),
            'stats'           => $stats,
            'totalSpent'      => $totalSpent,
        ]);
    }
}