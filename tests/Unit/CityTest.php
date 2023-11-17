<?php

namespace Tests\Unit;

use App\Models\City;
use App\Models\Company;

it('When a city is deleted also needs to be deleted the city from company coverage', function () {

    // Given a company and city, and the city is covered by the company
    $city = City::factory()->create();
    $company = Company::factory()->create();
    $company->cities()->attach($city->id);

    // When the city is deleted
    $city->delete();

    // Then the city is not covered by the company
    $this->assertDatabaseMissing('coverageables', [
        'company_id' => $company->id,
        'coverageable_id' => $city->id,
        'coverageable_type' => City::class
    ]);

});
