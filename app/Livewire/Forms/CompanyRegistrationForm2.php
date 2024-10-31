<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\FoundationYearRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm2 extends Form
{
    public Company $company;

    #[Rule(['nullable', 'max:255'])]
    public $website = '';

    public $tax_id;

    #[Validate(['required'])]
    public $industry;

    #[Validate(['required'])]
    public $segments;

    #[Validate('required')]
    public $activities;

    #[Validate(['required'])]
    public $type_clients;

    #[Validate(['nullable', 'integer', 'min:1500', 'max:2050', new FoundationYearRule])]
    public $foundation_year;

    #[Rule(['required', 'max:1000'])]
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
            'foundation_year' => $this->foundation_year,
        ]);

        foreach ($this->segments as $segmentId) {
            if (! $this->company->segments()->where('segment_id', $segmentId)->exists()) {
                $this->company->segments()->attach($segmentId);
            }
        }

        foreach ($this->activities as $activityId) {
            if (! $this->company->activities()->where('activity_id', $activityId)->exists()) {
                $this->company->activities()->attach($activityId);
            }
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function addSegment($id): void
    {
        if (! $this->company->segments()->where('segment_id', $id)->exists()) {
            $this->company->segments()->attach($id);
            $this->segments = $this->company->segments->pluck('id')->toArray();
        }
    }

    public function addActivity($id): void
    {
        if (! $this->company->activities()->where('activity_id', $id)->exists()) {
            $this->company->activities()->attach($id);
            $this->activities = $this->company->activities->pluck('id')->toArray();
        }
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
