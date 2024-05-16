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

it('a company can be deleted', function () {
    // Given a company with activities, locations, coverages, segments, certifications, payments, users, registration forms, challenges, products, clients and ratings
    $company = \App\Models\Company::factory()->create();
    $company->activities()->attach(\App\Models\Activity::factory()->create());
    $company->locations()->attach(\App\Models\City::factory()->create());
    $company->coverages()->attach(\App\Models\Coverage::factory()->create());
    $company->segments()->attach(\App\Models\Segment::factory()->create());
    $company->certifications()->attach(\App\Models\Certification::factory()->create());
    $company->payments()->attach(\App\Models\Payment::factory()->create());
    $company->user()->associate(\App\Models\User::factory()->create());
    $company->challenges()->attach(\App\Models\Challenge::factory()->create());
    $company->products()->attach(\App\Models\Product::factory()->create());
    $company->clients()->attach(\App\Models\Client::factory()->create());
    \App\Models\Rating::factory()->create([
        'company_id' => $company->id
    ]);
    \App\Models\User::factory()->create([
        'company_id' => $company->id
    ]);

    // When the company is deleted
    $company->delete();

    // Then the company should be deleted and also it relationships
    $this->assertDatabaseMissing('companies', [
        'id' => $company->id
    ]);
    $this->assertDatabaseMissing('activity_company', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('city_company', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('company_segment', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('certification_company', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('company_payment', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('challenge_company', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('company_product', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('client_company', [
        'company_id' => $company->id
    ]);
    $this->assertDatabaseMissing('ratings', [
        'company_id' => $company->id
    ]);
});

test('a company has a unique slug', function () {
    // Given company
    $company = \App\Models\Company::factory()->create();

    // When a company then it should have a slug
    $this->assertEquals($company->slug, \Illuminate\Support\Str::slug($company->name));

    // When a company with the same name is created
    $company2 = \App\Models\Company::factory()->create([
        'name' => $company->name
    ]);

    // Then the company should have a different slug
    $this->assertNotEquals($company->slug, $company2->slug);
});
