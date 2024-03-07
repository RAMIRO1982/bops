<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Rules\FoundationYearRule;

class CompanyRegistrationForm2 extends Form
{
    public Company $company;

    #[Validate(['nullable', 'url'])]
    public $website = '';

    #[Validate(['required'])]
    public $industry;

    #[Validate(['required'])]
    public $segments;

    #[Validate('required')]
    public $activities;

    #[Validate(['required'])]
    public $type_clients;

    #[Validate(['required'])]
    public $tax_id;

    #[Validate(['nullable', 'integer', 'max:2050', new FoundationYearRule()])]
    public $foundation_year;

    #[Validate(['required'])]
    public $description;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->website = $company->website;
        $this->industry = $company->segments->first()->industry_id ?? null;
        $this->segments = $this->company->segments->pluck('id')->toArray();
        $this->activities = $company->activities->pluck('id')->toArray();
        $this->type_clients = $company->type_clients;
        $this->tax_id = $company->tax_id;
        $this->foundation_year = $company->foundation_year;
        $this->description = $company->description;


    }

    #[On('save-company-registration-form-2')]
    public function saveCompany(): void
    {
        $this->company->update([
            'website' => $this->website,
            'description' => $this->description,
            'type_clients' => $this->type_clients,
            'tax_id' => $this->tax_id,
            'foundation_year' => $this->foundation_year
        ]);

        foreach ($this->segments as $segment) {
            $this->company->segments()->attach($segment);
        }

        foreach ($this->activities as $activity) {
            $this->company->activities()->attach($activity);
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function addSegment($id): void
    {
        $this->company->segments()->attach($id);
        $this->segments = $this->company->segments->pluck('id')->toArray();
    }

    public function addActivity($id): void
    {
        $this->company->activities()->attach($id);
        $this->activities = $this->company->activities->pluck('id')->toArray();
    }

    public function removeSegments(): void
    {
        $this->segments = [];
        $this->company->segments()->detach();
    }

    public function removeActivities(): void
    {
        $this->activities = [];
        $this->company->activities()->detach();
    }
}
