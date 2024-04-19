<?php

test('a coverage can be deleted', function () {
    // Given we have a coverage related to a company
    $coverage = \App\Models\Coverage::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $company->coverages()->attach($coverage);

    // When we delete the coverage
    $coverage->delete();

    // Then the coverage should be deleted from the database
    $this->assertDatabaseMissing('coverages', ['id' => $coverage->id]);
    $this->assertDatabaseMissing('company_coverage', ['coverage_id' => $coverage->id]);
});
