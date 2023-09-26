<?php

namespace App\Livewire;

use Livewire\Component;

class ExperienceFilter extends Component
{
    public function render()
    {
        return view('livewire.experience-filter', [
            'experiences' => \App\Models\Experience::all()
                ->sortBy('detail'),
        ]);
    }
}
