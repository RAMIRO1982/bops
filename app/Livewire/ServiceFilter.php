<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Component;

class ServiceFilter extends Component
{
    public $services;

    public function render()
    {
        return view('livewire.service-filter');
    }
}
