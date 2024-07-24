<?php

namespace App\Livewire;

use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BuyerCommunityTable extends Component
{
    use withPagination;

    #[Url]
    public $request_numbers = [];
    public $date_ranges = [];
    public $segments = [];
    public $coverages = [];
    public $perPage = 10;

    #[On('add-filter')]
    public function addFilter($id, $filter): void
    {
        $key = collect($this->$filter)->search($id);

        if ($key === false) {
            $this->$filter[] = $id;
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter): void
    {
        $key = collect($this->$filter)->search($id);

        if ($key !== false) {
            unset($this->{$filter}[$key]);
        }
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->date_ranges = [];
        $this->segments = [];
        $this->coverages = [];
    }

    #[On('show-companies-in-my-interest')]
    public function addUserPurchaseSegments(): void
    {
        $this->clearSegments();
        auth()->user()->purchasingSegments->each(function ($segment) {
            $this->dispatch('add-filter', $segment->id, 'segments', 'Segment');
        });
    }

    #[On('show-companies-in-my-industry')]
    public function addUserCompanySegments(): void
    {
        $this->clearSegments();
        auth()->user()->company->segments->each(function ($segment) {
            $this->dispatch('add-filter', $segment->id, 'segments', 'Segment');
        });
    }

    #[On('clear-segments')]
    public function clearSegments(): void
    {
        collect($this->segments)->each(function ($segment) {
            $this->dispatch('remove-filter', $segment, 'segments', 'Segment');
        });
    }

    public function render()
    {
        $supplierRequests = \App\Models\SupplierRequest::with([
            'segments', 'coverages.coverageable', 'activities', 'buyerCommunityShortUrl',
            'user' => ['position', 'department', 'company'],
        ])
        ->when($this->request_numbers, function ($query) {
            $query->whereIn('id', $this->request_numbers);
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
        ->when($this->segments, function ($query) {
            $query->whereHas('segments', function ($query) {
                $query->whereIn('segments.id', $this->segments);
            });
        })
        ->when($this->coverages, function ($query) {
            $query->whereHas('coverages', function ($query) {
                $query->whereIn('coverages.id', Coverage::getCoveragesWithRelatedCoverages($this->coverages));
            });
        })
        ->where('network_buyers', 1)
        ->orderBy('created_at', 'desc')
        ->cursorPaginate($this->perPage);

        return view('livewire.buyer-community-table', [
            'supplierRequests' => $supplierRequests,
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }
}
