<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Keyword;
use Livewire\Attributes\On;
use Livewire\Component;

class DashboardSearches extends Component
{
    public $companies = [];
    public $keywords = [];

    #[On('add-selected-company')]
    public function addSelectedCompany($id): void
    {
        $key = collect($this->companies)->search(function (Keyword $company) use ($id) {
            return $company->id == $id;
        });

        if ($key === false) {
            $this->companies[] = Company::find($id);
        }
    }

    #[On('remove-selected-company')]
    public function removeSelectedCompany($id): void
    {
        $key = collect($this->companies)->search(function (Company $company) use ($id) {
            return $company->id == $id;
        });

        if ($key !== false) {
            unset($this->companies[$key]);
            $this->dispatch('remove-selected-company', $id);
        }
    }

    #[On('add-selected-keyword')]
    public function addSelectedKeyword($id): void
    {
        $key = collect($this->keywords)->search(function (Keyword $keyword) use ($id) {
            return $keyword->id == $id;
        });

        if ($key === false) {
            $this->keywords[] = Keyword::find($id);
        }

    }

    #[On('remove-selected-keyword')]
    public function removeSelectedKeyword($id): void
    {
        $key = collect($this->keywords)->search(function (Keyword $keyword) use ($id) {
            return $keyword->id == $id;
        });

        if ($key !== false) {
            unset($this->keywords[$key]);
            $this->dispatch('remove-selected-keyword', $id);
        }
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->keywords = [];
        $this->companies = [];
    }

    public function render()
    {
        return view('livewire.dashboard-searches');
    }
}
