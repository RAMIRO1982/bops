<?php

use App\Models\Company;
use App\Models\Payment;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    $this->company = Company::factory()->confirmed()->create([
        'user_id' => User::factory()->create()->id,
    ]);

    $this->buyer = User::factory()->buyer()->create();
    $this->seller = User::factory()->seller()->create();
});

it('a user can see a company details', function () {
    // Given a user and a company, when the user visits the company details page
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee($this->company->name);
});

test('sellers cannot see the contact button', function () {
    // Given a company and a seller, when the seller visit the company profile, should not see the contact button
    actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertDontSee('contact-button');
});

test('a user cannot see the Contact button if he is the responsible of the company', function () {
    // Given a user and company
    $user = $this->company->user;
    $user->update(['company_id' => $this->company->id]);

    // When a user visit the company profile, should not see a contact button
    $this->actingAs($user)
        ->get(route('company.show', $this->company))
        ->assertDontSee('contact-button');
});

test('sellers cannot rate companies', function () {
    // Given a company and a seller, when a seller visit the company profile, should not see the rate button
    actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertDontSee(__('Enter a rating!'));
});

test('Only buyers can rate companies', function () {
    // Given a company and a buyer, when a seller visit the company profile, should not see the rate button
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee(__('Enter a rating!'));
});

test('if a company has an email and a whatsapp, users can see them', function () {
    // Given a company with email and whatsapp, when a user visit the company profile, should see the email and whatsapp
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee($this->company->email)
        ->assertSee($this->company->whatsapp);
});

test('seller should see buyer payment terms and not see sellers payment terms', function () {
    // Given a company with buyer payment terms and seller payment terms, when a seller visit the company profile, should see the buyer payment terms and not see the sellers payment terms
    $payment = Payment::factory()->create();
    $this->company->buyerPaymentTerms()->attach($payment);
    $this->company->sellerPaymentTerms()->attach($payment);

    // When a seller visit the company profile, should see the buyer payment terms and not see the sellers payment terms
    actingAs($this->seller)
        ->get(route('company.show', $this->company))
        ->assertSee(__('Payment term to suppliers'))
        ->assertDontSee(__('Payment term accepted'));
});

test('buyer should see seller payment terms and not see buyers payment terms', function () {
    // Given a company with buyer payment terms and seller payment terms, when a buyer visit the company profile, should see the seller payment terms and not see the buyers payment terms
    $payment = Payment::factory()->create();
    $this->company->buyerPaymentTerms()->attach($payment);
    $this->company->sellerPaymentTerms()->attach($payment);

    // When a buyer visit the company profile, should see the seller payment terms and not see the buyers payment terms
    actingAs($this->buyer)
        ->get(route('company.show', $this->company))
        ->assertSee(__('Payment term accepted'))
        ->assertDontSee(__('Payment term to suppliers'));
});

test('if a company has no description, then no error should have shown', function () {
    // Given a company with no description, when a user visit the company profile, should not show any error
    $this->company->update(['description' => null]);

    get(route('company.show', $this->company))
        ->assertOk();
});

// if a logged user that is not the owner of the company and is not from BOPS company visits the page, he should be stored in the visitors table
test('if a logged user that is not the owner of the company and is not from BOPS company visits the page, he should be stored in the visitors table', function () {
    // Given a company and a user that is not the owner of the company and is not from BOPS company, when the user visit the company profile, should be stored in the visitors table
    actingAs($this->buyer)
        ->get(route('company.show', $this->company));

    expect($this->company->visitors()->count())->toBe(1);
});

// if a logged user that is the owner of the company visits the page, he should not be stored in the visitors table
test('if a member of a company visits the page, he should not be stored in the visitors table', function () {
    // Given a company and a user that is the owner of the company, when the user visit the company profile, should not be stored in the visitors table
    $this->company->user->update(['company_id' => $this->company->id]);

    actingAs($this->company->user)
        ->get(route('company.show', $this->company));

    expect($this->company->visitors()->count())->toBe(0);
});

// if a logged user that is from BOPS company visits the page, he should not be stored in the visitors table
test('if a logged user that is from BOPS company visits the page, he should not be stored in the visitors table', function () {
    // Given a company and a user that is from BOPS company, when the user visit the company profile, should not be stored in the visitors table
    $bops = Company::factory()->create(['name' => 'BOPS']);
    $bopsUser = User::factory()->create(['company_id' => $bops->id]);

    actingAs($bopsUser)
        ->get(route('company.show', $this->company));

    expect($this->company->visitors()->count())->toBe(0);
});
