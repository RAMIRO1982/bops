<?php

use App\Livewire\CompanyRegistrationReminder;
use App\Models\{Company, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use function Pest\Livewire\livewire;
use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('when the user has an incomplete registration form and the user registration_reminder is more than 24 hours then the reminder modal should be shown',
    function () {
        // Given a user and with an incomplete registration form
        $user = User::factory()->create([
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s')
        ]);

        // Then the reminder modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee(__('Complete your company information'))
            ->assertDontSee(__('Buyer Information'))
            ->assertDontSee(__('Seller Information'))
            ->assertDontSee(__('Company Details'))
            ->assertDontSee(__('Location and Contact'))
            ->assertDontSee(__('Supply of products and services to suppliers'))
            ->assertDontSee(__('Documentation and administrative information'))
            ->assertDontSee(__('Company Logo'));
    });

test('if the user has completed all the registration forms, then the reminder should be hidden', function () {
    // Given a user that has completed the user registration form and the company registration form 5
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 5)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 6)
        ->update(['completed' => 1]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the reminder modal should be hidden
    actingAs($user)
        ->get(route('home'))
        ->assertDontSee(__('Complete your company information'))
        ->assertDontSee(__('Buyer Information'))
        ->assertDontSee(__('Seller Information'))
        ->assertDontSee(__('Company Details'))
        ->assertDontSee(__('Location and Contact'))
        ->assertDontSee(__('Supply of products and services to suppliers'))
        ->assertDontSee(__('Documentation and administrative information'))
        ->assertDontSee(__('Company Logo'));
});

it('when the "Yes, sure!" button is clicked, then the reminder modal should be hidden',
    function () {
        // Given a user and with an incomplete registration form
        $user = User::factory()->create([
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s')
        ]);

        // Then the reminder modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee(__('Complete your company information'));

        // Then the reminder modal should be hidden
        livewire(CompanyRegistrationReminder::class)
            ->call('showRegistrationForm')
            ->assertDontSee(__('Complete your company information'));
    });

it('when registration_reminder is less than 24 hours, then the reminder modal should be hidden',
    function () {
        $user = User::factory()->create([
            'registration_reminder' => now()->subHours(23)->format('Y-m-d H:i:s'),
        ]);

        // Then the reminder modal should be hidden
        actingAs($user)
            ->get(route('home'))
            ->assertDontSee(__('Complete your company information'));
    });

it('when the "Remind me Later" button is clicked, the modal should be hidden for the next 24 hours',
    function () {
        $user = User::factory()->create([
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        // When visiting the home page
        actingAs($user)
            ->get(route('home'))
            ->assertSee(__('Complete your company information'));

        // Then the modal should be hidden for the next 24 hours
        livewire(CompanyRegistrationReminder::class)
            ->call('remindMeLater')
            ->assertDontSee(__('Complete your company information'));
    });

it('when the "Yes, sure!" button is clicked, the user registration form should be shown',
    function () {
        // Given a user and an incomplete registration form
        $needs = \App\Models\Need::factory()->create([
            'type' => 'buyer',
        ]);

        $user = User::factory()->create([
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'need_id' => $needs->id,
        ]);

        // When visiting the home page
        actingAs($user)
            ->get(route('home'))
            ->assertSee(__('Complete your company information'));

        // Then the active_registration_form should be shown
        livewire(CompanyRegistrationReminder::class)
            ->call('showRegistrationForm')
            ->assertSet('activeForm', 1)
            ->assertSee(__('Buyer Information'));
    });

test('if the user registration form needs to be completed, then it should appeared', function () {
    // Given a user that needs to complete the user registration form
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);

    $user = User::factory()->create([
        'need_id' => $needs->id,
        'completed_registration_form' => 0,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
    ]);

    // When visiting the home page
    actingAs($user)
        ->get(route('home'))
        ->assertSee(__('Complete your company information'));

    // Then the user registration form should be shown
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 1)
        ->assertSee(__('Seller Information'));
});

test('if the user registration form is completed and the company registration form 2 is not completed, then the company registration form 2 should appeared', function () {
    // Given a user that has completed the user registration form and has not completed the company registration form 2
    $company = Company::factory()->create();

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 2 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 2)
        ->assertSee(__('Company Details'));
});

test('if the user has completed the registration form and the company registration form 2, then the company registration form 3 should appeared', function () {
    // Given a user that has completed the user registration form and the company registration form 2
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 3 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 3)
        ->assertSee(__('Location and Contact'));
});

test('if a seller user has completed the registration form and the company registration form 3, then the company registration form 4 should appeared', function () {
    // Given a user that has completed the user registration form and the company registration form 3
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
        'need_id' => $needs->id,
    ]);

    // Then the company registration form 4 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 4)
        ->assertSee(__('Supply of products and services to suppliers'));
});

test('if a buyer user has completed the registration form and the company registration form 3, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the user registration form and the company registration form 3
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
        'need_id' => $needs->id,
    ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the registration form and the company registration form 4, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the user registration form and the company registration form 4
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the registration form and the company registration form 5, then the company registration form 6 should appeared', function () {
    // Given a user that has completed the user registration form and the company registration form 5
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 5)
        ->update(['completed' => 1]);

    $user = User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 6 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 6)
        ->assertSee(__('Company Logo'));
});

