<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistrationReminder extends Component
{
    public $showModal = false;
    public $company;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationReminder();
    }

    #[On('remind-me-later')]
    public function remindMeLater(): void
    {
        $this->company->update([
            'registration_reminder' => now(),
            'show_registration_form' => false
        ]);
        $this->showModal = false;
    }

    public function showRegistrationForm(): void
    {
        $this->company->update(['show_registration_form' => true]);
        $this->showModal = $this->company->active_registration_form;
    }

    #[On('next-registration-form')]
    public function setNextActiveRegistrationForm(): void
    {
        if ($this->company->active_registration_form < 7) {
            $nextActiveForm = $this->company->active_registration_form + 1;
        }

        $this->company->update(['active_registration_form' => $nextActiveForm ?? null]);
        $this->showRegistrationForm();
    }
    
    public function render()
    {
        return view('livewire.company-registration-reminder');
    }
}
