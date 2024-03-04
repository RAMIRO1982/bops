<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyForm;
use App\Models\City;
use App\Models\Foundation;
use App\Models\Industry;
use App\Models\Segment;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistrationContinue extends Component
{
    public CompanyForm $form;
    public $showModal = false;
    public $industries;
    public $segments = [];
    public $foundations;
    public $cities;

    public function mount(): void
    {
        $this->form->setCompany(auth()->user()->company);
        $this->showModal = $this->form->company->showRegistrationReminder();
    }

    public function remindMeLater(): void
    {
        $this->form->company->update(['registration_reminder' => now()]);
        $this->showModal = false;
    }

    public function showRegistrationForm(): void
    {
        $this->showModal = $this->form->company->active_registration_form;
        if ($this->showModal == 2) {
            $this->industries = Industry::orderBy('name')->get();
            $this->segments = Segment::query()->industry($this->form->industry)->orderBy('name')->get();
        } elseif ($this->showModal == 3) {
            $this->cities = City::orderBy('name')->get();
        }
    }

    #[NoReturn]
    public function updateSegments(): void
    {
        $this->form->removeSegments();
        $this->segments = Segment::query()->industry($this->form->industry)->orderBy('name')->get();
        $this->dispatch('update-segments', $this->segments);
    }

    #[NoReturn] #[On('remove-company-segments')]
    public function removeCompanySegments(): void
    {
        $this->form->removeSegments();
    }

    #[NoReturn] #[On('add-company-segments')]
    public function addCompanySegments($id): void
    {
        $this->form->addSegment($id);
    }

    public function saveCompany(): void
    {
        $this->form->saveCompany();
    }

    public function nextRegistrationForm(): void
    {
        $this->form->saveForm();
        $this->form->setNextActiveRegistrationForm();
        $this->showRegistrationForm();
    }

    public function render()
    {
        return view('livewire.company-registration-continue');
    }
}
