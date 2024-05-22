<?php

test('a guest see yellow stars', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create();

    // When the user did not rate the company
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company])
        ->assertSee($company->getRating())
        ->assertDontSee('#38BDF8')
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'));
});

test('a user that did not rate a company, see yellow stars', function () {
    // Given a company and a user
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When the user did not rate the company
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company])
        ->assertSee($company->getRating())
        ->assertDontSee('#38BDF8')
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'));
});

test('when the state is static, do not change color on hover and not rate on click', function () {
    // Given a company and a user
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // Users cannot rate a company
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'static' => true])
        ->assertSet('static', true)
        ->call('rate', 5);

    $this->assertDatabaseMissing('reviews', [
        'company_id' => $company->id,
        'user_id' => $user->id,
    ]);
});

test('widget big or small', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create();

    // When the component is rendered with the widget big, the widget should be big
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'widget' => 'big'])
        ->assertSet('widget', 'big');

    // When the component is rendered with the widget small, the widget should be small
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company])
        ->assertSet('widget', 'small');
});

test('set rating type "product_service"', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "product_service", the rating should be the product_service_rating
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'type' => 'product_service'])
        ->assertSet('type', 'product_service')
        ->assertSee($company->getRating('product_service'));
});

test('set rating type "punctuality"', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "punctuality", the rating should be the punctuality
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'type' => 'punctuality'])
        ->assertSet('type', 'punctuality')
        ->assertSee($company->getRating('punctuality'));
});

test('set rating type "communication"', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "communication", the rating should be the communication
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'type' => 'communication'])
        ->assertSet('type', 'communication')
        ->assertSee($company->getRating('communication'));
});

test('set rating type "value_for_money"', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "value_for_money", the rating should be the value_for_money
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'type' => 'value_for_money'])
        ->assertSet('type', 'value_for_money')
        ->assertSee($company->getRating('value_for_money'));
});

test('set rating type "customer_support"', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "customer_support", the rating should be the customer_support
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'type' => 'customer_support'])
        ->assertSet('type', 'customer_support')
        ->assertSee($company->getRating('customer_support'));
});

test('when review=false, then the review is hidden', function () {
    // Given a company with a review
    $company = \App\Models\Company::factory()->create();
    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id
        ]);

    // When the component is rendered with the rating type "customer_support", the rating should be the customer_support
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'review' => false])
        ->assertSet('review', false)
        ->assertDontSee(__('reviews'));
});

test('see a particular user rating for a company', function () {
    // Given a user, a company with reviews
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \App\Models\Review::factory()
        ->create([
            'company_id' => $company->id,
            'user_id' => $user->id
        ]);

    \App\Models\Review::factory()
        ->count(3)
        ->create([
            'company_id' => $company->id,
        ]);

    // When the component is rendered with the rating type "customer_support", the rating should be the customer_support
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'user' => $user])
        ->assertSee($user->getRating($company->id));
});

test('when showUserRating = true, blue stars should appeared if the user rated the company', function () {
    // Given a company, a user and a review
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \App\Models\Review::factory()->create([
        'company_id' => $company->id,
        'user_id' => $user->id,
    ]);

    \Pest\Laravel\actingAs($user);

    // When showUserRating = false, the stars should be yellow
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company])
        ->assertDontSee('#38BDF8');

    // When showUserRating = true, the stars should be blue
    \Pest\Livewire\livewire(\App\Livewire\CompanyRating::class, ['company' => $company, 'showUserRating' => true])
        ->assertSee('#38BDF8');
});
