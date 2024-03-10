<?php

namespace App\Livewire;

use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CompanyRegistration7 extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $company;

    public $logo;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(7);
    }

    public function save(): void
    {
        $this->validate([
            'logo' => \Illuminate\Validation\Rule::requiredIf($this->company->logo === null)
        ]);

        if (isset($this->logo)) {
            $logoName = $this->logo->store('logos');

            $this->company->update([
                'logo' => $logoName,
            ]);
        }

        $this->company->update([
            'active_registration_form' => null,
            'show_registration_form' => false
        ]);
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.company-registration-7');
    }
}
