<?php

use App\Models\Continent;
use App\Models\Company;

it('When a continent is deleted also needs to be deleted the continent from company coverage', function () {

    // Given a company and continent, and the city is covered by the company
    $continent = Continent::factory()->create();
    $company = Company::factory()->create();

    $this->assertDatabaseHas('coverages', [
        'coverageable_id' => $continent->id,
        'coverageable_type' => Continent::class
    ]);

    $coverage = \App\Models\Coverage::where('coverageable_id', $continent->id)
        ->where('coverageable_type', Continent::class)
        ->first();

    $company->coverages()->attach($coverage->id);
    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);

    // When the continent is deleted
    $continent->delete();

    // Then the continent is not covered by the company
    $this->assertDatabaseMissing('coverages', [
        'coverageable_id' => $continent->id,
        'coverageable_type' => Continent::class
    ]);

    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id
    ]);

});
