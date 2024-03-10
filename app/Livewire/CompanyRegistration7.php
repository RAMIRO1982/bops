<?php

namespace App\Livewire;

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
            'logo' => 'required|image|max:1024',
        ]);
        $this->logo->store(path: 'logos', disk: 'bopslogos');
        $this->company->update([
            'logo' => $this->logo->hashName(),
        ]);
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-7');
    }
}
