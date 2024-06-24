<?php

namespace App\Livewire;

use App\Models\CompanyRegistrationForm;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CompanyRegistration6 extends Component
{
    use WithFileUploads;

    public $showModal = true;
    public $company;

    #[Validate('image|max:1024')]
    public $logo;
    public $reminder = false;

    public function mount($reminder = false): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = true;
        $this->reminder = $reminder;
    }

    public function save(): void
    {
        if (isset($this->logo)) {
            if (in_array($this->logo->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
                $logoName = $this->logo->store('logos');

                $this->company->update([
                    'logo' => $logoName,
                ]);
            }
        }

        CompanyRegistrationForm::where('company_id', $this->company->id)->where('form', 6)->update(['completed' => true]);
        $this->dispatch('next-registration-form');
    }

    public function render()
    {
        return view('livewire.company-registration-6');
    }
}
