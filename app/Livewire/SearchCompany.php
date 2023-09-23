<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Segment;
use App\Models\Service;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class SearchCompany extends Component
{
    use WithPagination;

    public string $search = '';

    #[Url]
    public array $selectedServices = [];

    public array $selectedSegments = [];

    public array $selectedLocations = [];

    public array $selectedCoverages = [];

    public array $selectedExperiences = [];

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->search = '';
        $this->selectedServices = [];
        $this->selectedSegments = [];
        $this->selectedLocations = [];
        $this->selectedCoverages = [];
        $this->selectedExperiences = [];
    }

    #[On('update-search')]
    public function updateSearch($search): void
    {
        $this->search = $search;
    }

    public function render()
    {
        return view('livewire.search-company', [
            'companies' => Company::search($this->search)
                ->when($this->selectedServices || $this->selectedSegments, function ($query) {
                    $query->whereHas('segments.service', fn ($query) => $query->whereIn('id', $this->selectedServices))
                        ->orWhereHas('segments', fn ($query) => $query->whereIn('segments.id', $this->selectedSegments));
                })
                ->when($this->selectedLocations, fn ($query) => $query->whereHas('locations', fn ($query) => $query->whereIn('cities.id', $this->selectedLocations)))
                ->when($this->selectedCoverages, function ($query) {
                    $query->where(function($query) {
                        $query->whereHas('cities', fn ($query) => $query->whereIn('cities.id', $this->selectedCoverages))
                            ->orWhereHas('countries', fn ($query) => $query->whereIn('countries.id', $this->selectedCoverages));
                    })->orWhereHas('continents', fn ($query) => $query->whereIn('continents.id', $this->selectedCoverages));
                })
                ->when($this->selectedExperiences, fn ($query) => $query->whereIn('experience', $this->selectedExperiences))
                ->paginate(5)
        ]);
    }
}
