<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.app')]
#[Title('Our Services | SkyTravel')]
class Services extends Component
{
    public function render()
    {
        return view('livewire.services');
    }
}