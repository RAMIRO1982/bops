<?php

namespace App\Livewire;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration extends Component
{
    public $company_id = '';
    public $company_name = '';
    public $companies = [];

    public function clearCompanies(): void
    {
        $this->companies = [];
    }

    public function search(): void
    {
        $this->setCompanyId();
        $this->setCompanies();
    }

    #[On('set-company-id')]
    public function setCompany($id, $name): void
    {
        $this->company_name = $name;
        $this->setCompanyId($id);
        $this->clearCompanies();
    }

    public function setCompanyId($id = ''): void
    {
        $this->company_id = $id;

        if ($id == '') {
            $this->dispatch('show-component')->to(IndustrySegmentsRegistration::class);
            return;
        }
        $this->dispatch('hide-component')->to(IndustrySegmentsRegistration::class);
    }

    /**
     * @return void
     */
    public function setCompanies(): void
    {
        if ($this->company_name == '') {
            $this->clearCompanies();

            return;
        }

        $this->companies = Company::where('name', 'like', "%{$this->company_name}%")
            ->where('confirmed', 1)
            ->limit(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.company-registration');
    }
}
