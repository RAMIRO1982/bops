<?php

namespace App\Livewire;

use Livewire\Component;

class RegistrationReminder extends Component
{
    public $showModal = false;
    public $company;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationReminder();
    }

    public function remindMeLater(): void
    {
        $this->company->update(['registration_reminder' => now()]);
        $this->showModal = false;
    }

    public function showRegistrationForm(): void
    {
        $this->company->update(['registration_reminder' => null]);
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.registration-reminder');
    }
}
