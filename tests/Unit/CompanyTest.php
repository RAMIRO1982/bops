<?php

test('when a company is created, it is also created the forms to be completed', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create();

    // Then the company should have the registration forms 1 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 1,
        'user_type' => 'any',
        'completed' => 1
    ]);

    // Then the company should have the registration forms 2 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 2,
        'user_type' => 'any',
        'completed' => 0
    ]);

    // Then the company should have the registration forms 3 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 3,
        'user_type' => 'any',
        'completed' => 0
    ]);

    // Then the company should have the registration forms 4 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 4,
        'user_type' => 'seller',
        'completed' => 0
    ]);

    // Then the company should have the registration forms 5 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 5,
        'user_type' => 'any',
        'completed' => 0
    ]);

    // Then the company should have the registration forms 5 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $company->id,
        'form' => 6,
        'user_type' => 'any',
        'completed' => 0
    ]);
});
