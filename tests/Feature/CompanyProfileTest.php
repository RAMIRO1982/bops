<?php

it('a logged user can see a company details', function () {
    // Given a logged user
    $user = \App\Models\User::factory()->create();

    // And a company
    $company = \App\Models\Company::factory()->create();

    // When the user visits the company details page
    $this->actingAs($user);

    $this->get(route('company.show', $company))
        ->assertSee($company->name);
});

test('When a guest visit the company profile, should see the company rating', function () {
    // Given a company and a logged user
    $company = \App\Models\Company::factory()->create(['confirmed' => 1]);
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);
    // When a guest visit the company profile, should see the company rating
    \Pest\Laravel\get(route('company.show', $company))
        ->assertSee($company->getRating())
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'));
});

test('only logged user, should see a contact button', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1,
        'user_id' => \App\Models\User::factory()->create()->id
    ]);

    // When a guest visit the company profile, should not see the contact button
    $this->get(route('company.show', $company))
        ->assertDontSee(route('chat.open', [$company->user_id]));

    // When a user visit the company profile, should see a contact button
    $user = \App\Models\User::factory()->create();

    $this->actingAs($user)
        ->get(route('company.show', $company))
        ->assertSee(route('chat.open', [$company->user_id]));
});

test('a user cannot see the Contact button if he is the responsible of the company', function () {

    // Given a user and company, and the user is the responsible for the company
    $user = \App\Models\User::factory()->create();

    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1,
        'user_id' => $user->id
    ]);

    // When a user visit the company profile, should not see a contact button

    $this->actingAs($user)
        ->get(route('company.show', $company))
        ->assertDontSee(route('chat.open', [$company->user_id]));
});

test('Sellers cannot rate companies', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1
    ]);

    // And a seller
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);

    // When a seller visit the company profile, should not see the rate button
    \Pest\Laravel\actingAs($user)
        ->get(route('company.show', $company))
        ->assertDontSee(__('Enter a rating!'));
});

test('Only buyers can rate companies', function () {
    // Given a company and a logged user
    $company = \App\Models\Company::factory()->create(['confirmed' => 1]);

    // And a buyer
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);

    // When a seller visit the company profile, should not see the rate button
    \Pest\Laravel\actingAs($user)
        ->get(route('company.show', $company))
        ->assertSee(__('Enter a rating!'));
});
