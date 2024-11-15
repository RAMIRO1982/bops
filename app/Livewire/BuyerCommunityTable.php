<?php

namespace App\Livewire;

use App\Models\BuyerPost;
use App\Models\BuyerPublication;
use App\Models\Company;
use App\Models\Coverage;
use App\Models\SupplierRequest;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BuyerCommunityTable extends Component
{
    use withPagination;

    protected $listeners = [
        'post-buyer-publication' => '$refresh',
        'post-buyer-publication-response' => '$refresh',
    ];

    #[Url]
    public $request_numbers = [];

    public $date_ranges = [];

    public $segments = [];

    public $coverages = [];

    public $companies = [];

    public $perPage = 8;

    public $communityId = null;

    public function mount(): void
    {
        $this->communityId = auth()->user()->community_id;
    }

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
        $this->companies = [];
    }

    #[On('clear-communities')]
    public function clearCommunities(): void
    {
        $this->communityId = null;
    }

    #[On('show-community-requests')]
    public function showCommunityRequests($id): void
    {
        $this->communityId = $id;
    }

    #[On('show-request-in-my-interest')]
    public function addUserPurchaseSegments(): void
    {
        $this->clearSegments();
        $this->clearCompanies();

        auth()->user()->purchasingSegments->each(function ($segment) {
            $this->dispatch('add-filter', $segment->id, 'segments', 'Segment');
        });
    }

    #[On('show-companies-in-my-industry')]
    public function addUserCompanies(): void
    {
        $this->clearSegments();
        $this->clearCompanies();

        Company::whereHas('segments', function ($query) {
            $query->whereIn('segments.id', auth()->user()->company->segments->pluck('id'));
        })
            ->get()
            ->each(function ($company) {
                $this->dispatch('add-filter', $company->id, 'companies', 'Company');
            });
    }

    #[On('clear-segments')]
    public function clearSegments(): void
    {
        collect($this->segments)->each(function ($segment) {
            $this->dispatch('remove-filter', $segment, 'segments', 'Segment');
        });
    }

    #[On('clear-companies')]
    public function clearCompanies(): void
    {
        collect($this->companies)->each(function ($company) {
            $this->dispatch('remove-filter', $company, 'companies', 'Company');
        });
    }

    public function render()
    {
        $buyerPosts = BuyerPost::with('postable')
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->whereHasMorph('postable', [SupplierRequest::class], function ($query) {
                        $query->where('network_buyers', true);
                    });
                })->orWhere('postable_type', BuyerPublication::class);
            })
            ->when($this->request_numbers, function ($query) {
                $query->whereIn('postable_id', $this->request_numbers)
                    ->where('postable_type', SupplierRequest::class);
            })
            ->when($this->date_ranges, function ($query) {
                $query->where(function ($query) {
                    collect($this->date_ranges)->each(function ($dateRange, $i) use ($query) {
                        $dates = explode(' - ', $dateRange);
                        $dateRanges = [
                            \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay(),
                            \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay(),
                        ];
                        if ($i === 0) {
                            $query->whereBetween('created_at', $dateRanges);
                        } else {
                            $query->orWhereBetween('created_at', $dateRanges);
                        }
                    });
                });
            })
            ->when($this->segments, function ($query) {
                $query->whereHasMorph('postable', [SupplierRequest::class], function ($query) {
                    $query->whereHas('segments', function ($query) {
                        $query->whereIn('segments.id', $this->segments);
                    });
                });
            })
            ->when($this->coverages, function ($query) {
                $query->whereHasMorph('postable', [SupplierRequest::class], function ($query) {
                    $query->whereHas('coverages', function ($query) {
                        $query->whereIn('coverages.id', Coverage::getCoveragesWithRelatedCoverages($this->coverages));
                    });
                });
            })
            ->when($this->companies, function ($query) {
                $query->whereHasMorph('postable', [SupplierRequest::class, BuyerPublication::class], function ($query) {
                    $query->whereHas('user', function ($query) {
                        $query->whereIn('company_id', $this->companies);
                    });
                });
            })
            ->when($this->communityId, function ($query) {
                $query->whereHasMorph('postable', [SupplierRequest::class, BuyerPublication::class], function ($query) {
                    $query->whereHas('user', function ($query) {
                        $query->where('community_id', $this->communityId);
                    });
                });
            })
            ->orderBy('created_at', 'desc')
            ->cursorPaginate($this->perPage);

        return view('livewire.buyer-community-table', [
            'buyerPosts' => $buyerPosts,
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 8;
    }
}
