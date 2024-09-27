<?php

namespace App\Livewire;

use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SupplierHomeTable extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public array $companies = [];
    public array $industries = [];
    public array $keywords = [];
    public array $segments = [];
    public array $locations = [];
    public array $coverages = [];
    public array $activities = [];
    public array $date_ranges = [];
    public array $request_types = [];

    public $perPage = 10;

    public function getListeners(): array
    {
        return [
            'update-supplier-request-table' => '$refresh',
        ];
    }

    #[On('add-filter')]
    public function addFilter($id, $filter): void
    {
        $this->resetPage();
        $key = collect($this->$filter)->search($id);

        if ($key === false) {
            $this->$filter[] = $id;
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter): void
    {
        $this->resetPage();
        $key = collect($this->$filter)->search($id);

        if ($key !== false) {
            unset($this->{$filter}[$key]);
        }
    }

    #[On('add-selected-segment')]
    public function addSelectedSegment($id, $notifyCombobox = false): void
    {
        if (!in_array($id, $this->segments)) {
            $this->segments[] = $id;
        }

        if ($notifyCombobox) {
            $this->dispatch('segment-selected', $id);
        }
    }

    #[On('remove-selected-segments')]
    public function removeSelectedSegments(): void
    {
        $this->segments = [];
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->companies = [];
        $this->keywords = [];
        $this->industries = [];
        $this->segments = [];
        $this->locations = [];
        $this->coverages = [];
        $this->activities = [];
        $this->date_ranges = [];
        $this->request_types = [];
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.supplier-home-table', [
            'supplierRequests' => \App\Models\SupplierRequest::with(
                [
                    'user' => ['company', 'department', 'position'],
                    'segments', 'coverages.coverageable', 'activities'
                ])
                ->when($this->companies, function ($query) {
                    $query->whereHas('user', function ($query) {
                        $query->whereIn('company_id', $this->companies);
                    });
                })
                ->when($this->keywords, function ($query) {
                    $query->whereHas('segments.keywords', function ($query) {
                        $query->whereIn('keywords.id', $this->keywords);
                    });
                })
                ->when($this->industries, function ($query) {
                    $query->whereHas('segments.industry', fn($query) => $query->whereIn('id', $this->industries));
                })
                ->when($this->segments, function ($query) {
                    $query->whereHas('segments', function ($query) {
                        $query->whereIn('segments.id', $this->segments);
                    });
                })
                ->when($this->locations, function ($query) {
                    $query->whereHas('user.company.locations',function($query) {
                        $query->whereIn('city_id', $this->locations);
                    });
                })
                ->when($this->coverages, function ($query) {
                    $query->whereHas('coverages', function ($query) {
                        $query->whereIn('coverages.id', Coverage::getCoveragesWithRelatedCoverages($this->coverages));
                    });
                })
                ->when($this->activities, function ($query) {
                    $query->whereHas('activities',function($query) {
                        $query->whereIn('activities.id', $this->activities);
                    });
                })
                ->when($this->date_ranges, function ($query) {
                    $query->where(function ($query) {
                        collect($this->date_ranges)->each(function ($dateRange, $i) use ($query) {
                            $dates = explode(' - ', $dateRange);
                            $dateRanges = [
                                \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay(),
                                \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()
                            ];
                            if($i === 0) {
                                $query->whereBetween('created_at', $dateRanges);
                            } else {
                                $query->orWhereBetween('created_at', $dateRanges);
                            }
                        });
                    });
                })
                ->when($this->request_types, fn($query) => $query->whereIn('request_type', $this->request_types))
                ->where('related_suppliers', 1)
                ->orderBy('created_at', 'desc')
                ->cursorPaginate($this->perPage)
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }
}
