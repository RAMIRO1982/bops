<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistrationReminder extends Component
{
    public $user;
    public $showReminder;
    public $activeForm;
    public $company;

    public function mount(): void
    {
        $this->user = auth()->user();
        $this->company = $this->user->company;
        $this->showReminder = $this->getReminderState();
        $this->activeForm = false;
    }

    public function getReminderState(): bool
    {
        if($this->user->registration_reminder->diffInHours(now()) < 24) {
            return false;
        }


        if(!$this->user->completed_registration_form) {
            return true;
        }

        return ($this->company->getActiveRegistrationForm() !== null);
    }

    #[On('next-registration-form')]
    public function showRegistrationForm(): void
    {
        $this->showReminder = false;

        if(!$this->user->completed_registration_form) {
            $this->activeForm = 1;
            return;
        }

        $this->activeForm = $this->company->getActiveRegistrationForm();
        if ($this->activeForm === null) {
            $this->dispatch('notify', content: __('You have successfully completed the registration.'), type: 'success');
        }
    }
    #[On('remind-me-later')]
    public function remindMeLater(): void
    {
        $this->user->update([
            'registration_reminder' => now(),
        ]);

        $this->showReminder = false;
        $this->activeForm = false;
    }

    public function render()
    {
        return view('livewire.company-registration-reminder');
    }
}
