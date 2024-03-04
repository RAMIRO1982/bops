<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\Segment;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyForm extends Form
{
    public Company $company;

    #[Rule(['required'])]
    public $name = '';

    #[Rule(['required'])]
    public $description = '';

    #[Rule('required', as: 'company type')]
    public $public = null;

    #[Rule(['boolean'])]
    public $multinational = '';

    #[Rule(['nullable', 'email', 'max:254'])]
    public $email = '';

    #[Rule(['nullable', 'integer'])]
    public $user_id = '';

    #[Rule(['nullable', 'integer'])]
    public $employee_id = '';

    #[Rule(['nullable', 'integer'])]
    public $sales;

    #[Rule(['nullable', 'integer'])]
    public $foundation_year = '';

    #[Rule(['nullable', 'integer'])]
    public $active_registration_form = '';

    #[Rule(['required', 'date'])]
    public $registration_reminder = '';

    #[Rule(['required'])]
    public $website = '';

    #[Rule(['required'])]
    public $type_clients = null;

    #[Rule(['required'])]
    public $industry = null;

    #[Rule(['required'])]
    public $segments = [];

    #[Rule(['required'])]
    public $coverages = [];

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->name = $company->name;
        $this->description = $company->description;
        $this->public = $company->public;
        $this->multinational = $company->multinational;
        $this->email = $company->email;
        $this->user_id = $company->user_id;
        $this->employee_id = $company->employee_id;
        $this->sales = $company->sales;
        $this->foundation_year = $company->foundation_year;
        $this->active_registration_form = $company->active_registration_form;
        $this->registration_reminder = $company->registration_reminder;
        $this->setSegments();
        $this->industry = $company->segments->first()->industry_id ?? null;
        $this->website = $company->website;
        $this->type_clients = $company->type_clients;
    }

    public function setNextActiveRegistrationForm(): void
    {
        $this->active_registration_form = $this->company->active_registration_form < 6 ? $this->company->active_registration_form + 1 : null;
        $this->saveCompany();
    }

    public function saveCompany(): void
    {
        $this->company->update([
            'name' => $this->name,
            'description' => $this->description,
            'public' => $this->public === '' ? null : $this->public,
            'multinational' => $this->multinational,
            'email' => $this->email,
            'user_id' => $this->user_id,
            'employee_id' => $this->employee_id,
            'sales' => $this->sales,
            'foundation_year' => $this->foundation_year,
            'active_registration_form' => $this->active_registration_form,
            'registration_reminder' => $this->registration_reminder,
            'website' => $this->website,
            'type_clients' => empty($this->type_clients) ? null : $this->type_clients,
        ]);
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function removeSegments(): void
    {
        $this->segments = [];
        $this->company->segments()->detach();
    }

    public function addSegment($id): void
    {
        $this->company->segments()->attach($id);
        $this->setSegments();
    }

    public function setSegments(): void
    {
        $this->segments = $this->company->segments->pluck('id')->toArray();
    }
}
