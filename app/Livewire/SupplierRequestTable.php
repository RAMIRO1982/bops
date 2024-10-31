<?php

namespace App\Livewire;

use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierRequestTable extends Component
{
    use WithPagination;

    #[Url]
    public $request_numbers = [];

    public $date_ranges = [];

    public $segments = [];

    public $coverages = [];

    public $required_products = [];

    public $arrayCoverages;

    public $arraySegments;

    #[On('add-filter')]
    public function addFilter($id, $filter): void
    {
        $key = collect($this->$filter)->search($id);

        if ($key === false) {
            $this->$filter[] = $id;
        }
    }

    protected $listeners = ['update-supplier-request-table' => '$refresh'];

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
        $this->request_numbers = [];
        $this->date_ranges = [];
        $this->segments = [];
        $this->coverages = [];
        $this->required_products = [];
    }

    public function render()
    {
        return view('livewire.supplier_request.table', [
            'supplierRequests' => \App\Models\SupplierRequest::with('segments', 'coverages.coverageable', 'activities')
                ->withCount('suggestions')
                ->where('user_id', auth()->id())
                ->when($this->request_numbers, function ($query) {
                    $query->whereIn('id', $this->request_numbers);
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
                    $query->whereHas('segments', function ($query) {
                        $query->whereIn('segments.id', $this->segments);
                    });
                })
                ->when($this->coverages, function ($query) {
                    $query->whereHas('coverages', function ($query) {
                        $query->whereIn('coverages.id', Coverage::getCoveragesWithRelatedCoverages($this->coverages));
                    });
                })
                ->when($this->required_products, function ($query) {
                    $query->where(function ($query) {
                        collect($this->required_products)->each(function ($required_product, $i) use ($query) {
                            if ($i === 0) {
                                $query->where('required_product', 'LIKE', '%'.$required_product.'%');
                            } else {
                                $query->orWhere('required_product', 'LIKE', '%'.$required_product.'%');
                            }
                        });
                    });
                })
                ->orderByRaw('state, updated_at desc')
                ->paginate(5),
        ]);
    }
}
