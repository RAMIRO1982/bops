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
    \App\Models\Review::factory()->create([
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
    $this->assertDatabaseMissing('reviews', [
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

test('getProductServiceRating method should return an average of a company product_service_rating', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create(['company_id' => $company->id]);

    // When we call getProductServiceRating method
    $rating = $company->getRating('product_service');

    // Then it should return an average of product_service_rating
    $this->assertEquals(number_format($reviews->avg('product_service_rating'), 1, '.', ''), $rating);
});

test('getPunctualityRating method should return an average of a company punctuality rating', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getPunctualityRating method
    $rating = $company->getRating('punctuality');

    // Then it should return an average of punctuality rating
    $this->assertEquals(number_format($reviews->avg('punctuality'), 1, '.', ''), $rating);
});

test('getCommunicationRating method should return an average of a company communication rating', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getCommunicationRating method
    $rating = $company->getRating('communication');

    // Then it should return an average of communication rating
    $this->assertEquals(number_format($reviews->avg('communication'), 1, '.', ''), $rating);
});

test('getValueForMoneyRating method should return an average of a company value for money rating', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getValueForMoneyRating method
    $rating = $company->getRating('value_for_money');

    // Then it should return an average of value for money rating
    $this->assertEquals(number_format($reviews->avg('value_for_money'), 1, '.', ''), $rating);
});

test('getCustomerSupportRating method should return an average of a company customer support rating', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getCustomerSupportRating method
    $rating = $company->getRating('customer_support');

    // Then it should return an average of customer support rating
    $this->assertEquals(number_format($reviews->avg('customer_support'), 1, '.', ''), $rating);
});

test('getRating method should return an average of all company ratings', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getRating method
    $rating = $company->getRating();

    // Then it should return an average of all ratings
    $reviewsAverage = ($reviews->avg('product_service_rating') + $reviews->avg('punctuality') + $reviews->avg('communication') + $reviews->avg('value_for_money') + $reviews->avg('customer_support')) / 5;
    $this->assertEquals(number_format($reviewsAverage, 1, '.', ''), $rating);
});
