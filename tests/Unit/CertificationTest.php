<?php

test('a certification can be deleted', function () {
    // Given a certification related with a company
    $certification = \App\Models\Certification::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $company->certifications()->attach($certification);

    // When the certification is deleted
    $certification->delete();

    // Then the certification and the relationship with the company should be deleted
    $this->assertDatabaseMissing('certifications', [
        'id' => $certification->id,
    ]);

    $this->assertDatabaseMissing('certification_company', [
        'certification_id' => $certification->id,
    ]);
});
