<?php

namespace App\Livewire;

use Illuminate\Support\Facades\App;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierRequestSearches extends Component
{
    public $request_numbers = [];
    public $date_ranges = [];
    public $segments = [];
    public $coverages = [];
    public $required_products = [];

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
        $this->request_numbers = [];
        $this->coverages = [];
        $this->segments = [];
        $this->date_ranges = [];
        $this->required_products = [];
    }

    public function render()
    {
        return view('livewire.supplier-request-searches');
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
