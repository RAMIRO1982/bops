<?php

use App\Models\CompanyRegistrationForm;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use Carbon\Carbon;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('When sellers are logged, they should see buttons to see request details and apply to the request', function () {

    // Given we have a logged seller user and a supplier request
    $user = User::factory()->seller()->create();
    SupplierRequest::factory()->active()->create([
        'related_suppliers' => 1,
    ]);

    // When the user visit the homepage, then the user should see the request details and apply buttons
    actingAs($user)
        ->get(route('dashboard'))
        ->assertSee(__('Apply'));
});

test('users can see the messages icon', function () {

    $this->get(route('dashboard'))
        ->assertDontSee(route('chat.index'));

    // Given we have a logged user
    $user = User::factory()->create();

    // When the user visit the homepage
    actingAs($user)
        ->get(route('dashboard'))
        ->assertSee(route('chat.index'));
});

it('when the user has an incomplete registration form and the user registration_reminder is more than 24 hours then the active registration form should be shown',
    function () {
        // Given a user and with an incomplete registration form
        $user = User::factory()
            ->buyer()
            ->create([
                'registration_reminder' => Carbon::now()->subHours(25),
            ]);

        // Then the reminder modal should be shown
        actingAs($user)
            ->get(route('dashboard'))
            ->assertSee(__('Make your searches more efficient!'))
            ->assertSee(__('A little more information will allow us to provide more relevant data and connections.'));
    });

test('if the user has completed all the registration forms, then the reminder should be hidden', function () {
    // Given a user that has completed the user registration form and the company registration form 5
    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25),
    ]);

    CompanyRegistrationForm::where('company_id', $user->company_id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $user->company_id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $user->company_id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $user->company_id)
        ->where('form', 5)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $user->company_id)
        ->where('form', 6)
        ->update(['completed' => 1]);

    // Then the reminder modal should be hidden
    actingAs($user)
        ->get(route('dashboard'))
        ->assertDontSee(__('Increase your sales opportunities!'))
        ->assertDontSee(__('Make your searches more efficient!'))
        ->assertDontSee(__('Buyer Information'))
        ->assertDontSee(__('Seller Information'))
        ->assertDontSee(__('Company Details'))
        ->assertDontSee(__('Location and Coverage'))
        ->assertDontSee(__('Supply of products and services to suppliers'))
        ->assertDontSee(__('Documentation and administrative information'))
        ->assertDontSee(__('Company Logo'));
});

test('a seller only can apply to a supplier request once', function () {
    // Given we have a logged seller user and a supplier request
    $seller = User::factory()->seller()->create();
    $supplierRequest = SupplierRequest::factory()->active()->create([
        'related_suppliers' => 1,
    ]);

    // When the seller apply to the supplier request
    RequestSuggestion::factory()
        ->recycle($seller)
        ->recycle($supplierRequest)
        ->create();

    // Then the user should not be able to apply again
    actingAs($seller)
        ->get(route('dashboard'))
        ->assertSee(__('Applied'));
});

test('if the logged user is a buyer, then the user should see the community section', function () {
    // Given we have a logged buyer user
    $user = User::factory()->buyer()->create();

    // When the user visit the homepage
    actingAs($user)
        ->get(route('dashboard'))
        ->assertSee(__('Community'));
});

it('Searcher is on the page', function () {
    // Given an authenticated user
    $user = User::factory()->buyer()->create();
    actingAs($user);

    // When the user visits the dashboard
    get(route('dashboard'))
        ->assertSeeVolt('SearcherConfirmedCompany');
});


