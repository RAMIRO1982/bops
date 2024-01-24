<?php

namespace App\Livewire;

use Livewire\Component;

class CompanyRegistrationContinue extends Component
{
    public $visibility = false;

    public function mount(): void
    {
        $this->visibility = auth()->check() && auth()->user()->company->showRegistrationReminder();
    }

    public function remindMeLater(): void
    {
        auth()->user()->company->update([
            'registration_reminder' => now(),
        ]);

        $this->visibility = false;
    }

    public function render()
    {
        return view('livewire.company-registration-continue');
    }
}
