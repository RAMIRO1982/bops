<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForBuyerRule;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Rules\RequiredForSellerRule;

class CompanyRegistrationForm3 extends Form
{
    public Company $company;

    public $locations = [];
    public $address;
    public $coverages = [];

    public function rules(): array
    {
        return [
            'address' => 'max:255',
            'locations' => 'required',
            'coverages' => new RequiredForSellerRule(),
        ];
    }

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->locations = $company->locations->pluck('id')->toArray();
        $this->address = $company->address;
        $this->coverages = $company->coverages->pluck('id')->toArray();
    }

    #[On('save-company-registration-form-3')]
    public function saveCompany(): void
    {
        $this->company->update([
            'address' => $this->address,
        ]);

        foreach ($this->locations as $cityId) {
            if (!$this->company->locations()->where('city_id', $cityId)->exists()) {
                $this->company->locations()->attach($cityId);
            }
        }

        foreach ($this->coverages as $coverageId) {
            if (!$this->company->coverages()->where('coverage_id', $coverageId)->exists()) {
                $this->company->coverages()->attach($coverageId);
            }
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function addLocation($id): void
    {
        if (!$this->company->locations()->where('city_id', $id)->exists()) {
            $this->company->locations()->attach($id);
            $this->locations = $this->company->locations->pluck('id')->toArray();
        }
    }

    public function removeLocations(): void
    {
        $this->locations = [];
        $this->company->locations()->detach();
    }

    public function addCoverage($id): void
    {
        if (!$this->company->coverages()->where('coverage_id', $id)->exists()) {
            $this->company->coverages()->attach($id);
            $this->coverages = $this->company->coverages->pluck('id')->toArray();
        }
    }

    public function removeCoverages(): void
    {
        $this->coverages = [];
        $this->company->coverages()->detach();
    }

}
