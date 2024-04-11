<?php

namespace App\Livewire;

use App\Models\CompanyRegistrationForm;
use Livewire\Component;
use Livewire\WithFileUploads;

class CompanyRegistration6 extends Component
{
    use WithFileUploads;

    public $showModal = true;
    public $company;
    public $logo;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = true;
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

        CompanyRegistrationForm::where('company_id', $this->company->id)->where('form', 6)->update(['completed' => true]);
        $this->dispatch('next-registration-form');
        $this->dispatch('notify', content: __('You have successfully completed the registration.'), type: 'success');
    }

    public function render()
    {
        return view('livewire.company-registration-6');
    }
}
