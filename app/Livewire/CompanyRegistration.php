<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverageable;
use Livewire\Component;

class CompanyRegistration extends Component
{
    public $companyId = '';
    public $companyName = '';
    public $companies = [];

    public function search()
    {
        if ($this->companyName == '') {
            $this->companies = [];
            return;
        }

        $this->companies = Company::where('name', 'like', "%{$this->companyName}%")
            ->limit(10)
            ->get();
    }

    public function selectCompany($id, $name)
    {
        $this->companyId = $id;
        $this->companyName = $name;
        $this->companies = [];
    }

    public function render()
    {
        return view('livewire.company-registration');
    }
}
