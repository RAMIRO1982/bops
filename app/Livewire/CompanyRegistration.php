<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Service;
use Livewire\Component;

class CompanyRegistration extends Component
{
    public $companyId = '';
    public $companyName = '';
    public $companies = [];
    public $showServiceAndSegment = true;

    public function search()
    {
        $this->companyId = '';
        $this->showServiceAndSegment = true;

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
        $this->companyId = $id;
        $this->companies = [];
        $this->showServiceAndSegment = false;
    }

    public function render()
    {
        $services = Service::orderBy('name')->get();
        
        return view('livewire.company-registration', compact('services'));
    }
}
