<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverageable;
use Livewire\Component;

class CoverageFilter extends Component
{
    public function render()
    {
        $countries = Coverageable::where('coverageable_type', Country::class)->get()->unique('coverageable_id');
        $continents = Coverageable::where('coverageable_type', Continent::class)->get()->unique('coverageable_id');
        $cities = Coverageable::where('coverageable_type', City::class)->get()->unique('coverageable_id');

        $coverageables = $countries
            ->merge($continents)
            ->merge($cities)
            ->sortBy(function($coverageable) {
                return $coverageable->coverageable->name;
            });

        return view('livewire.coverage-filter', [
            'coverageables' => $coverageables,
        ]);
    }
}
