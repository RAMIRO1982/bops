<?php

namespace App\Livewire;

use App\Models\Company;
use Livewire\Component;

class CompanyRegistration extends Component
{
    public $companyId = '';
    public $companyName = '';
    public $companies = [];

    public function search()
    {
        $this->updateCompanyId();

        if ($this->companyName == '') {
            $this->companies = [];
            return;
        }

        $this->companies = Company::where('name', 'like', "%{$this->companyName}%")
            ->limit(10)
            ->get();
    }

    public function selectCompany($id, $name): void
    {
        $this->companyName = $name;
        $this->updateCompanyId($id);
        $this->companies = [];
    }

    public function updateCompanyId($id = ''): void
    {
        $this->companyId = $id;
        $this->dispatch('company-id-updated', value: $id);
    }

    public function render()
    {
        return view('livewire.company-registration');
    }
}
