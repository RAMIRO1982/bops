<?php

use App\Models\Country;
use App\Models\Company;

it('When a country is deleted also needs to be deleted the country from company coverage', function () {

    // Given a company and country, and the city is covered by the company
    $country = Country::factory()->create();
    $company = Company::factory()->create();
    $company->countries()->attach($country->id);

    // When the city is deleted
    $country->delete();

    // Then the city is not covered by the company
    $this->assertDatabaseMissing('coverageables', [
        'company_id' => $company->id,
        'coverageable_id' => $country->id,
        'coverageable_type' => Country::class
    ]);

});
