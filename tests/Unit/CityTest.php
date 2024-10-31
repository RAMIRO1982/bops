<?php

namespace Tests\Unit;

use App\Models\City;
use App\Models\Company;
use App\Models\Coverage;
use App\Models\User;

it('A city can be deleted', function () {

    // Given a city related to a company, a coverage, a user and a country
    $city = City::factory()->create();

    $company = Company::factory()->create();
    $city->companies()->attach($company->id);

    $this->assertDatabaseHas('coverages', [
        'coverageable_id' => $city->id,
        'coverageable_type' => City::class,
    ]);
    $coverage = Coverage::where('coverageable_id', $city->id)
        ->city()
        ->first();
    $company->coverages()->attach($coverage->id);

    $user = User::factory()->create();
    $city->users()->save($user);

    // When the city is deleted
    $city->delete();

    // Then the city is not a coverage, is not related with a company, and the company is not related with the coverage, and users are not related with the city
    $this->assertDatabaseMissing('coverages', [
        'coverageable_id' => $city->id,
        'coverageable_type' => City::class,
    ]);

    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverage->id,
    ]);

    $this->assertDatabaseMissing('users', [
        'city_id' => $city->id,
    ]);

    $this->assertDatabaseMissing('city_company', [
        'city_id' => $city->id,
    ]);
});
