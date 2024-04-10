<?php

namespace App\Livewire;

use Illuminate\Support\Facades\App;
use Livewire\Attributes\On;
use Livewire\Component;

class HomeSearches extends Component
{
    public $companies = [];
    public $keywords = [];
    public $industries = [];
    public $locations = [];
    public $coverages = [];
    public $foundations = [];
    public $sales = [];
    public $certifications = [];
    public $payments = [];
    public $employees = [];
    public $multinationals = [];
    public $company_types = [];
    public $segments = [];
    public $activities = [];
    public array $date_ranges = [];
    public array $request_types = [];

    #[On('add-filter')]
    public function addFilter($id, $filter, $class): void
    {
        $key = $this->getElementKey($class, $filter, $id);

        if ($key === false) {
            $this->$filter[] = empty($class) ? $id : App::make("\App\Models\\$class")::find($id);
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter, $class): void
    {
        $key = $this->getElementKey($class, $filter, $id);

        if ($key !== false) {
            unset($this->{$filter}[$key]);
        }
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->companies = [];
        $this->keywords = [];
        $this->industries = [];
        $this->locations = [];
        $this->coverages = [];
        $this->foundations = [];
        $this->sales = [];
        $this->certifications = [];
        $this->payments = [];
        $this->employees = [];
        $this->multinationals = [];
        $this->segments = [];
        $this->company_types = [];
        $this->activities = [];
        $this->date_ranges = [];
        $this->request_types = [];
    }

    public function render()
    {
        return view('livewire.home-searches');
    }

    /**
     * @param $class
     * @param $filter
     * @param $id
     * @return false|int
     */
    private function getElementKey($class, $filter, $id): false|int
    {
        if (empty($class)) {
            $key = collect($this->$filter)->search($id);
        } else {
            $key = collect($this->$filter)->search(fn($collectionElement) => $collectionElement->id == $id);
        }
        return $key;
    }
}
