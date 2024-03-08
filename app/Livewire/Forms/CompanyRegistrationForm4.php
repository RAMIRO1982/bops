<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm4 extends Form
{
    public Company $company;

    #[Validate(['nullable'])]
    public $differential;

    #[Validate(['nullable', 'url'])]
    public $video_link;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->differential = $company->differential;
        $this->video_link = $company->video_link;
    }

    #[On('save-company-registration-form-4')]
    public function saveCompany(): void
    {
        $this->company->update([
            'differential' => $this->differential,
            'video_link' => $this->video_link,
        ]);
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }
}
