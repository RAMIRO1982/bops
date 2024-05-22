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
    // Given a company
    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1
    ]);

    // When a guest visit the company profile, should see the company rating
    $this->get(route('company.show', $company))
        ->assertSee($company->getRating())
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'));
});
