<?php

namespace App\Livewire;

use App\Models\City;
use Livewire\Component;

class LocationFilter extends Component
{
    public function render()
    {
        return view('livewire.location-filter', [
            'cities' => City::has('companies')->get()->sortBy('name'),
        ]);
    }
}
