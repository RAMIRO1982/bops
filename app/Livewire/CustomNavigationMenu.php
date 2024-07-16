<?php

namespace App\Livewire;

use Livewire\Component;

class CustomNavigationMenu extends Component
{
    public $coverages;
    public $segments;
    public $currentPage = '';

    public function mount(): void
    {
        $this->currentPage = request()->route()->getName();
    }

    public function render()
    {
        return view('livewire.custom-navigation-menu');
    }
}
