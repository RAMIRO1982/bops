<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistrationContinue extends Component
{
    public $showModal = false;

    public function mount(): void
    {
        $this->showModal = auth()->user()->company->showRegistrationReminder();
    }

    public function remindMeLater(): void
    {
        auth()->user()->company->update(['registration_reminder' => now()]);
        $this->showModal = false;
    }

    public function showRegistrationForm(): void
    {
        $this->showModal = auth()->user()->company->active_registration_form;
    }

    #[On('next-registration-form')]
    public function setNextActiveRegistrationForm(): void
    {
        if (auth()->user()->company->active_registration_form < 6) {
            $nextActiveForm = auth()->user()->company->active_registration_form + 1;
        }

        auth()->user()->company->update(['active_registration_form' => $nextActiveForm ?? null]);
    }

    public function render()
    {
        return view('livewire.company-registration-continue');
    }
}
