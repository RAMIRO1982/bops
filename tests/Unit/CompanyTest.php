<?php

beforeEach(function () {
    $this->company = \App\Models\Company::factory()
        ->create([
            'user_id' => \App\Models\User::factory()->create()->id,
        ]);
});

test('when a company is created, it is also created the forms to be completed', function () {
    // Given a company, then the company should have the registration forms 1 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 1,
        'user_type' => 'any',
        'completed' => 1,
    ]);

    // the company should have the registration forms 2 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 2,
        'user_type' => 'any',
        'completed' => 0,
    ]);

    // the company should have the registration forms 3 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 3,
        'user_type' => 'any',
        'completed' => 0,
    ]);

    // the company should have the registration forms 4 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 4,
        'user_type' => 'seller',
        'completed' => 0,
    ]);

    // the company should have the registration forms 5 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 5,
        'user_type' => 'any',
        'completed' => 0,
    ]);

    // the company should have the registration forms 5 to be completed
    $this->assertDatabaseHas('company_registration_forms', [
        'company_id' => $this->company->id,
        'form' => 6,
        'user_type' => 'any',
        'completed' => 0,
    ]);
});

it('a company can be deleted', function () {
    // Given a company with activities, locations, coverages, segments, certifications, payments, users, registration forms, challenges, products, clients and ratings
    $this->company->activities()->attach(\App\Models\Activity::factory()->create());
    $this->company->locations()->attach(\App\Models\City::factory()->create());
    $this->company->coverages()->attach(\App\Models\Coverage::factory()->create());
    $this->company->segments()->attach(\App\Models\Segment::factory()->create());
    $this->company->certifications()->attach(\App\Models\Certification::factory()->create());
    $this->company->buyerPaymentTerms()->attach(\App\Models\Payment::factory()->create());
    $this->company->sellerPaymentTerms()->attach(\App\Models\Payment::factory()->create());
    $this->company->user()->associate(\App\Models\User::factory()->create());
    $this->company->challenges()->attach(\App\Models\Challenge::factory()->create());
    $this->company->products()->attach(\App\Models\Product::factory()->create());
    $this->company->clients()->attach(\App\Models\Client::factory()->create());
    \App\Models\Review::factory()->create([
        'company_id' => $this->company->id,
    ]);
    \App\Models\User::factory()->create([
        'company_id' => $this->company->id,
    ]);

    // When the company is deleted
    $this->company->delete();

    // Then the company should be deleted and also it relationships
    $this->assertDatabaseMissing('companies', [
        'id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('activity_company', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('city_company', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('company_coverage', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('company_segment', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('certification_company', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('company_buyer_payment', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('company_seller_payment', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('challenge_company', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('company_product', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('client_company', [
        'company_id' => $this->company->id,
    ]);
    $this->assertDatabaseMissing('reviews', [
        'company_id' => $this->company->id,
    ]);
});

test('a company has a unique slug', function () {
    // Given company, when a company then it should have a slug
    $this->assertEquals($this->company->slug, \Illuminate\Support\Str::slug($this->company->name));

    // When a company with the same name is created
    $company2 = \App\Models\Company::factory()->create([
        'name' => $this->company->name,
    ]);

    // Then the company should have a different slug
    $this->assertNotEquals($this->company->slug, $company2->slug);
});

test('getRating product_service method should return an average of a company product_service_rating', function () {
    // Given a company with reviews
    $reviews = \App\Models\Review::factory(5)->create(['company_id' => $this->company->id]);

    // When we call getRating product_service method
    $rating = $this->company->getRating('product_service');

    // Then it should return an average of product_service_rating
    $this->assertEquals(number_format($reviews->avg('product_service_rating'), 1, '.', ''), $rating);
});

test('getPunctualityRating method should return an average of a company punctuality rating', function () {
    // Given a company with reviews
    $reviews = \App\Models\Review::factory(5)->create([
        'company_id' => $this->company->id,
    ]);

    // When we call getPunctualityRating method
    $rating = $this->company->getRating('punctuality');

    // Then it should return an average of punctuality rating
    $this->assertEquals(number_format($reviews->avg('punctuality'), 1, '.', ''), $rating);
});

test('getCommunicationRating method should return an average of a company communication rating', function () {
    // Given a company with reviews
    $reviews = \App\Models\Review::factory(5)->create([
        'company_id' => $this->company->id,
    ]);

    // When we call getCommunicationRating method
    $rating = $this->company->getRating('communication');

    // Then it should return an average of communication rating
    $this->assertEquals(number_format($reviews->avg('communication'), 1, '.', ''), $rating);
});

test('getValueForMoneyRating method should return an average of a company value for money rating', function () {
    // Given a company with reviews
    $reviews = \App\Models\Review::factory(5)->create([
        'company_id' => $this->company->id,
    ]);

    // When we call getValueForMoneyRating method
    $rating = $this->company->getRating('value_for_money');

    // Then it should return an average of value for money rating
    $this->assertEquals(number_format($reviews->avg('value_for_money'), 1, '.', ''), $rating);
});

test('getCustomerSupportRating method should return an average of a company customer support rating', function () {
    // Given a company with reviews
    $reviews = \App\Models\Review::factory(5)->create([
        'company_id' => $this->company->id,
    ]);

    // When we call getCustomerSupportRating method
    $rating = $this->company->getRating('customer_support');

    // Then it should return an average of customer support rating
    $this->assertEquals(number_format($reviews->avg('customer_support'), 1, '.', ''), $rating);
});

test('getRating method should return an average of all company ratings', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();
    $reviews = \App\Models\Review::factory(5)->create([
        'company_id' => $company->id,
    ]);

    // When we call getRating method
    $rating = $company->getRating();

    // Then it should return an average of all ratings
    $reviewsAverage = ($reviews->avg('product_service_rating') + $reviews->avg('punctuality') + $reviews->avg('communication') + $reviews->avg('value_for_money') + $reviews->avg('customer_support')) / 5;
    $this->assertEquals(number_format($reviewsAverage, 1, '.', ''), $rating);
});

test('a company can contact another company', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory(3)->confirmed()->create();

    // When a company contacts another company
    $companies[0]->contactedCompanies()->attach($companies[2], ['contacted_at' => \Carbon\Carbon::now()]);
    $companies[1]->contactedCompanies()->attach($companies[2], ['contacted_at' => \Carbon\Carbon::now()]);

    // Then the company should be in the contacts list
    $this->assertDatabaseHas('company_contacts', [
        'contacting_company_id' => $companies[0]->id,
        'contacted_company_id' => $companies[2]->id,
    ]);

    $this->assertEquals(2, $companies[2]->contactingCompanies()->count());
    $this->assertEquals(1, $companies[0]->contactedCompanies()->count());
});
