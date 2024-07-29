<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Butschster\Head\Facades\Meta;

class CompanyController extends Controller
{
    public function __invoke(Company $company)
    {
        Meta::prependTitle($company->name);

        $company->load('activities', 'locations', 'coverages', 'sellerPaymentTerms', 'buyerPaymentTerms', 'coverages.coverageable', 'segments', 'products', 'clients');

        $companySegments = $company->segments->pluck('segments.id')->toArray();
        $companyLocations = $company->locations->pluck('cities.id')->toArray();

        $similarCompanies = Company::whereHas('segments', function ($query) use ($companySegments) {
                $query->whereIn('segment_id', $companySegments);
            })
            ->whereHas('locations', function ($query) use ($companyLocations) {
                $query->whereIn('country_id', $companyLocations);
            })
            ->where('id', '!=', $company->id)
            ->limit(5)
            ->get();

        return view('company.show', compact('company', 'similarCompanies'));
    }
}
