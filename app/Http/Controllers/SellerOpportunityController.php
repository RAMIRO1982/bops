<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SellerOpportunityController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $segments = Segment::orderBy('name')->get();
        $coverages = $this->orderCoverage();
        $supplierRequests = SupplierRequest::with('user', 'coverages', 'activities', 'segments')->orderBy('created_at', 'desc')->get();

        return view('seller_opportunity.index', compact('supplierRequests', 'segments', 'coverages'));
    }

    private function orderCoverage(): Collection
    {
        $countries = Coverage::with('coverageable')
            ->where('coverageable_type', Country::class)
            ->get()
            ->sortBy('coverageable.name');

        $cities = Coverage::with('coverageable')
            ->where('coverageable_type', City::class)
            ->get()
            ->sortBy('coverageable.name');

        $coverages = [];
        Coverage::with('coverageable')
            ->where('coverageable_type', Continent::class)
            ->get()
            ->sortBy('coverageable.name')
            ->each(function ($continent) use ($countries, $cities, &$coverages) {
                $coverages[] = $continent;
                $countries->where('coverageable.continent_id', $continent->coverageable_id)
                    ->each(function ($country) use ($cities, &$coverages) {
                        $coverages[] = $country;
                        $coverages[] = $cities->where('coverageable.country_id', $country->coverageable_id);
                    });
            });

        return collect($coverages)->flatten(1);
    }
    public function create()
    {
    }

    public function store(Request $request)
    {
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
    }

    public function update(Request $request, $id)
    {
    }

    public function destroy($id)
    {
    }
}
