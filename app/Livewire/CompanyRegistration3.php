<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm3;
use App\Models\City;
use App\Models\CompanyRegistrationForm;
use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration3 extends Component
{
    public CompanyRegistrationform3 $form3;
    public $showModal;
    public $company;
    public $locations;
    public $coverages;
    public $reminder = false;

    public function mount($reminder = false): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = true;
        $this->form3->setCompany($this->company);
        $this->locations = City::with('country')
            ->orderBy('priority', 'DESC')
            ->orderBy('name')
            ->get()
            ->map(function ($city) {
                return [
                    'id' => $city->id,
                    'name' => $city->getNameWithCountry(),
                ];
            });

        $this->coverages = Coverage::getAllSortedForFilter()
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => $coverage->getCustomName(),
                ];
            });

        $this->reminder = $reminder;
    }

    #[On('add-locations')]
    public function addLocations($id): void
    {
        $this->form3->addLocation($id);
    }

    #[On('remove-locations')]
    public function removeLocations(): void
    {
        $this->form3->removeLocations();
    }
    #[On('add-coverages')]
    public function addCoverages($id): void
    {
        $this->form3->addCoverage($id);
    }

    #[On('remove-coverages')]
    public function removeCoverages(): void
    {
        $this->form3->removeCoverages();
    }

    public function storeField(): void
    {
        $this->form3->saveCompany();
    }

    public function save(): void
    {
        $this->form3->saveForm();
        CompanyRegistrationForm::where('company_id', $this->company->id)->where('form', 3)->update(['completed' => true]);
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-3');
    }
}
