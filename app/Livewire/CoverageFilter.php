<?php

namespace App\Livewire;

use App\Models\Company;
use Livewire\Component;

class CoverageFilter extends Component
{
    public function render()
    {
        $companies = Company::with('cities', 'countries', 'continents')->get();
        $coverage = $companies->map(function ($company) {
            return $company->cities->merge($company->countries)->merge($company->continents);
        })->flatten()->unique('id')->sortBy('name');

        return view('livewire.coverage-filter', [
            'coverages' => $coverage
        ]);
    }
}
