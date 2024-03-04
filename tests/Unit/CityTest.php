<?php

namespace Tests\Unit;

use App\Models\City;
use App\Models\Company;
use App\Models\Coverage;

it('When a city is deleted also needs to be deleted the city from company coverage', function () {

    // Given a company and city, and the city is covered by the company
    $city = City::factory()->create();
    $company = Company::factory()->create();

    $this->assertDatabaseHas('coverages', [
        'coverageable_id' => $city->id,
        'coverageable_type' => City::class
    ]);

    $coverage = Coverage::where('coverageable_id', $city->id)
        ->where('coverageable_type', City::class)
        ->first();

    $company->coverages()->attach($coverage->id);
    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);

    // When the city is deleted
    $city->delete();

    // Then the city is not covered by the company
    $this->assertDatabaseMissing('coverages', [
        'coverageable_id' => $city->id,
        'coverageable_type' => City::class
    ]);

    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);
});
