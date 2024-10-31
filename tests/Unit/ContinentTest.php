<?php

use App\Models\Continent;

it('A continent can be deleted', function () {

    // Given a continent related to a country and a coverage
    $continent = Continent::factory()->create();
    $country = \App\Models\Country::factory()->create();
    $continent->countries()->save($country);

    $this->assertDatabaseHas('coverages', [
        'coverageable_id' => $continent->id,
        'coverageable_type' => Continent::class,
    ]);

    // When the continent is deleted
    $continent->delete();

    // Then the continent is not a coverage and no countries are not related with the continent
    $this->assertDatabaseMissing('coverages', [
        'coverageable_id' => $continent->id,
        'coverageable_type' => Continent::class,
    ]);

    $this->assertDatabaseMissing('countries', [
        'continent_id' => $continent->id,
    ]);
});
