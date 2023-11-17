<?php

use App\Models\Continent;
use App\Models\Company;

it('When a continent is deleted also needs to be deleted the continent from company coverage', function () {

    // Given a company and continent, and the city is covered by the company
    $continent = Continent::factory()->create();
    $company = Company::factory()->create();
    $company->continents()->attach($continent->id);

    // When the city is deleted
    $continent->delete();

    // Then the city is not covered by the company
    $this->assertDatabaseMissing('coverageables', [
        'company_id' => $company->id,
        'coverageable_id' => $continent->id,
        'coverageable_type' => Continent::class
    ]);

});
