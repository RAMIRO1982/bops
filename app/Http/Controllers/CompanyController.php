<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Butschster\Head\Facades\Meta;
use Butschster\Head\Packages\Entities\OpenGraphPackage;
use Butschster\Head\Packages\Entities\TwitterCardPackage;

class CompanyController extends Controller
{
    public function __invoke(Company $company)
    {
        $company->load('activities', 'locations', 'coverages', 'sellerPaymentTerms', 'buyerPaymentTerms', 'coverages.coverageable', 'segments', 'products', 'clients');

        if ($company->name !== config('app.name')) {
            Meta::prependTitle(\Str::title(strtolower($company->name)));
        }

        $segments = $company->segments;
        $industry = is_null($segments->first()) ? [] : [$segments->first()->industry->name];
        $segmentsArray = $segments->pluck('name')->toArray();
        $activities = $company->activities->pluck('description')->toArray();
        $image = $company->logo ? \Storage::disk('s3')->url($company->logo) : config('app.url').'/logo.png';

        $keywords = array_merge([\Str::title(strtolower($company->name))], $industry, $segmentsArray, $activities);

        Meta::setDescription($company->description)
            ->setKeywords($keywords)
            ->setCanonical(config('app.url').'/companies/'.$company->slug)
            ->setFavicon(config('app.url').'/favicon.ico');

        $og = new OpenGraphPackage($company->name);
        $og->setTitle($company->name !== config('app.name') ? \Str::title(strtolower($company->name)).' - '.config('app.name') : config('app.name'))
            ->setSiteName(config('app.name'))
            ->setUrl(config('app.url').'/companies/'.$company->slug)
            ->setType('website')
            ->addImage($image, ['secure_url' => $image, 'type' => 'image/png', 'width' => 236, 'height' => 170])
            ->setLocale('es_LA')
            ->addAlternateLocale('en_US');

        if ($company->description) {
            $og->setDescription($company->description);
        }

        Meta::registerPackage($og);

        //        $card = new TwitterCardPackage($company->name);
        //        $card->setType('summary')
        //            ->setTitle($company->name !== config('app.name') ? $company->name . ' - ' . config('app.name') : config('app.name'))
        //            ->setDescription($company->description)
        //            ->setSite('@bops')
        //            ->setImage(config('app.url') . '/logo.png');
        //        Meta::registerPackage($card);

        $companySegments = $segments->pluck('segments.id')->toArray();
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

        if (auth()->check() && auth()->user()->company_id !== $company->id && auth()->user()->company->name !== config('app.name')) {
            if ($company->visitors()->where('user_id', auth()->user()->id)->doesntExist()) {
                $company->visitors()->attach(auth()->user()->id);
            } else {
                $company->visitors()->updateExistingPivot(auth()->user()->id, ['updated_at' => now()]);
            }
        }

        return view('company.show', compact('company', 'similarCompanies'));
    }
}
