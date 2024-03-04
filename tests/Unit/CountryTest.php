<?php

use App\Models\Country;
use App\Models\Company;

it('When a country is deleted also needs to be deleted the country from company coverage', function () {

    // Given a company and country, and the city is covered by the company
    $country = Country::factory()->create();
    $company = Company::factory()->create();

    $this->assertDatabaseHas('coverages', [
        'coverageable_id' => $country->id,
        'coverageable_type' => Country::class
    ]);

    $coverage = \App\Models\Coverage::where('coverageable_id', $country->id)
        ->where('coverageable_type', Country::class)
        ->first();

    $company->coverages()->attach($coverage->id);
    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);

    // When the city is deleted
    $country->delete();

    // Then the city is not covered by the company
    $this->assertDatabaseMissing('coverages', [
        'coverageable_id' => $country->id,
        'coverageable_type' => Country::class
    ]);

    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);

});
