<?php

use function Pest\Laravel\get, Pest\Laravel\actingAs;

beforeEach(function () {
    $this->company = \App\Models\Company::factory()->confirmed()->create([
        'user_id' => \App\Models\User::factory()->create()->id
    ]);
    $this->buyer = \App\Models\User::factory()->buyer()->create();
    $this->seller = \App\Models\User::factory()->seller()->create();
});

it('a user can see a company details', function () {
    // Given a user and a company, when the user visits the company details page
    \Pest\Laravel\actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee($this->company->name);
});

test('When a user visit the company profile, should see the company rating', function () {
    // Given a company and a user, when the user visit the company profile, should see the company rating
    \Pest\Laravel\actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertSee($this->company->getRating())
        ->assertSee($this->company->reviews()->count())
        ->assertSee(__('reviews'));
});

test('Sellers cannot see the contact button', function () {
    // Given a company and a seller, when the seller visit the company profile, should not see the contact button
    \Pest\Laravel\actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertDontSee(route('chat.open', [$this->company->user_id]));
});

test('a user cannot see the Contact button if he is the responsible of the company', function () {
    // Given a user and company
    $user = $this->company->user;

    // When a user visit the company profile, should not see a contact button
    $this->actingAs($user)
        ->get(route('company.show', $this->company))
        ->assertDontSee(route('chat.open', [$user->id]));
});

test('Sellers cannot rate companies', function () {
    // Given a company and a seller, when a seller visit the company profile, should not see the rate button
    \Pest\Laravel\actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertDontSee(__('Enter a rating!'));
});

test('Only buyers can rate companies', function () {
    // Given a company and a buyer, when a seller visit the company profile, should not see the rate button
    \Pest\Laravel\actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee(__('Enter a rating!'));
});

test('a user only can contact a company if the company has a seller', function () {
    // Given a company and a buyer, when the buyer visit the company profile, should not see the contact button
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertDontSee('show-contact-company');

    $this->seller->update(['company_id' => $this->company->id]);

    // When the buyer visit the company profile, should see the contact button
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee('show-contact-company');
});
