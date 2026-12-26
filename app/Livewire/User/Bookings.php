<?php

namespace App\Livewire\User;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layout.user.app')]
#[Title('My Bookings | SkyTravel')]
class Bookings extends Component
{
    use WithPagination;

    public string $filter = 'all';
    public ?int $selectedId = null;

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function show(int $id): void
    {
        $this->selectedId = $id;
    }

    public function close(): void
    {
        $this->selectedId = null;
    }

    #[Computed]
    public function bookings()
    {
        return auth()->user()->bookings()
            ->with(['flight.airline', 'flight.origin', 'flight.destination', 'passengers'])
            ->when($this->filter === 'upcoming', fn ($q) => $q->where('status', 'confirmed')
                ->whereHas('flight', fn ($f) => $f->where('departure_at', '>', now())))
            // ->when($this->filter === 'completed', fn ($q) => $q->where('status', 'confirmed')
            //     ->whereHas('flight', fn ($f) => $f->where('departure_at', '<=', now())))
            ->when($this->filter === 'completed', fn ($q) => $q->whereIn('status', ['confirmed', 'completed'])
                ->whereHas('flight', fn ($f) => $f->where('departure_at', '<=', now())))
            ->when($this->filter === 'cancelled', fn ($q) => $q->where('status', 'cancelled'))
            ->latest()
            ->paginate(5);
    }

    #[Computed]
    public function selected()
    {
        if (! $this->selectedId) {
            return null;
        }

        return auth()->user()->bookings()
            ->with(['flight.airline', 'flight.origin', 'flight.destination', 'passengers', 'payments'])
            ->find($this->selectedId);
    }

    public function render()
    {
        return view('livewire.user.bookings');
    }
}
