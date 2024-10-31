<?php

test('a coverage can be deleted', function () {
    // Given we have a coverage related to a company and a supplier request
    $coverage = \App\Models\Coverage::factory()->create();
    $coverage->companies()->attach(\App\Models\Company::factory()->create());
    $coverage->supplierRequests()->attach(\App\Models\SupplierRequest::factory()->create());

    // When we delete the coverage
    $coverage->delete();

    // Then the coverage should be deleted from the database
    $this->assertDatabaseMissing('coverages', ['id' => $coverage->id]);
    $this->assertDatabaseMissing('company_coverage', ['coverage_id' => $coverage->id]);
    $this->assertDatabaseMissing('coverage_supplier_request', ['coverage_id' => $coverage->id]);
});

it('method getCoveragesWithRelatedCoverages return Argentina and Sudamerica if the user choose General Pico', function () {
    // Given a city, a country and a continent
    $continent = \App\Models\Continent::factory()
        ->create(['name' => 'Sudamerica']);
    $country = \App\Models\Country::factory()
        ->create([
            'name' => 'Argentina',
            'continent_id' => $continent->id,
        ]);
    $city = \App\Models\City::factory()
        ->create([
            'name' => 'General Pico',
            'country_id' => $country->id,
        ]);

    // When the user choose General Pico, then we get Argentina and Sudamerica
    $GeneralPicoCoverage = \App\Models\Coverage::where('coverageable_id', $city->id)
        ->city()
        ->first();

    $ArgentinaCoverage = \App\Models\Coverage::where('coverageable_id', $country->id)
        ->country()
        ->first();

    $SudamericaCoverage = \App\Models\Coverage::where('coverageable_id', $continent->id)
        ->continent()
        ->first();

    $relatedCoverages = \App\Models\Coverage::getCoveragesWithRelatedCoverages([$GeneralPicoCoverage->id]);

    $this->assertEquals(3, count($relatedCoverages));
    $this->assertContains($GeneralPicoCoverage->id, $relatedCoverages);
    $this->assertContains($ArgentinaCoverage->id, $relatedCoverages);
    $this->assertContains($SudamericaCoverage->id, $relatedCoverages);
});
it('method getCoveragesWithRelatedCoverages return General Pico and Sudamerica if the user choose Argentina', function () {
    // Given a city, a country and a continent
    $continent = \App\Models\Continent::factory()
        ->create(['name' => 'Sudamerica']);
    $country = \App\Models\Country::factory()
        ->create([
            'name' => 'Argentina',
            'continent_id' => $continent->id,
        ]);
    $city = \App\Models\City::factory()
        ->create([
            'name' => 'General Pico',
            'country_id' => $country->id,
        ]);

    // When the user choose Argentina, then we get General Pico and Sudamerica
    $GeneralPicoCoverage = \App\Models\Coverage::where('coverageable_id', $city->id)
        ->city()
        ->first();

    $ArgentinaCoverage = \App\Models\Coverage::where('coverageable_id', $country->id)
        ->country()
        ->first();

    $SudamericaCoverage = \App\Models\Coverage::where('coverageable_id', $continent->id)
        ->continent()
        ->first();

    $relatedCoverages = \App\Models\Coverage::getCoveragesWithRelatedCoverages([$ArgentinaCoverage->id]);

    $this->assertEquals(3, count($relatedCoverages));
    $this->assertContains($GeneralPicoCoverage->id, $relatedCoverages);
    $this->assertContains($ArgentinaCoverage->id, $relatedCoverages);
    $this->assertContains($SudamericaCoverage->id, $relatedCoverages);
});

it('method getCoveragesWithRelatedCoverages return General Pico and Argentina if the user choose Sudamerica', function () {
    // Given a city, a country and a continent
    $continent = \App\Models\Continent::factory()
        ->create(['name' => 'Sudamerica']);
    $country = \App\Models\Country::factory()
        ->create([
            'name' => 'Argentina',
            'continent_id' => $continent->id,
        ]);
    $city = \App\Models\City::factory()
        ->create([
            'name' => 'General Pico',
            'country_id' => $country->id,
        ]);

    // When the user choose Sudamerica, then we get General Pico and Argentina
    $GeneralPicoCoverage = \App\Models\Coverage::where('coverageable_id', $city->id)
        ->city()
        ->first();

    $ArgentinaCoverage = \App\Models\Coverage::where('coverageable_id', $country->id)
        ->country()
        ->first();

    $SudamericaCoverage = \App\Models\Coverage::where('coverageable_id', $continent->id)
        ->continent()
        ->first();

    $relatedCoverages = \App\Models\Coverage::getCoveragesWithRelatedCoverages([$SudamericaCoverage->id]);

    $this->assertEquals(3, count($relatedCoverages));
    $this->assertContains($GeneralPicoCoverage->id, $relatedCoverages);
    $this->assertContains($ArgentinaCoverage->id, $relatedCoverages);
    $this->assertContains($SudamericaCoverage->id, $relatedCoverages);
});
