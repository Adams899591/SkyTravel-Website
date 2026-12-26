<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Airport; 

#[Layout('layout.app')]
#[Title('SkyTravel | Fly Beyond Limits')]
class Home extends Component
{
    public string $from = '';
    public string $to = '';
    public string $date = '';

    public function search()
    {
        $this->validate([
            'from' => 'required|different:to',
            'to'   => 'required',
            'date' => 'required|date|after_or_equal:today',
        ], [
            'from.required'      => 'Choose where you are flying from.',
            'from.different'     => 'From and To cannot be the same.',
            'to.required'        => 'Choose where you are going.',
            'date.required'      => 'Pick a departure date.',
            'date.after_or_equal' => 'The date cannot be in the past.',
        ]);

        return $this->redirect('/flights?' . http_build_query([
            'from' => $this->from,
            'to'   => $this->to,
            'date' => $this->date,
        ]), navigate: true);
    }

    public function render()
    {

        $airports = Airport::orderBy('city')->get(['code', 'city', 'country']);

        return view('livewire.home', compact('airports'));
    }
}
