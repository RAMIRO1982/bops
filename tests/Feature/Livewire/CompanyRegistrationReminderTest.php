<?php

use App\Livewire\CompanyRegistrationReminder;
use App\Models\{Company, User};
use Illuminate\Support\Carbon;
use function Pest\Livewire\livewire;
use function Pest\Laravel\actingAs;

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
        'registration_reminder' => Carbon::now()->subHours(25),
        'company_id' => $company->id,
    ]);

    // Then the reminder modal should be hidden
    actingAs($user)
        ->get(route('dashboard'))
        ->assertDontSee(__('Complete your company information'))
        ->assertDontSee(__('Buyer Information'))
        ->assertDontSee(__('Seller Information'))
        ->assertDontSee(__('Company Details'))
        ->assertDontSee(__('Location and Coverage'))
        ->assertDontSee(__('Supply of products and services to suppliers'))
        ->assertDontSee(__('Documentation and administrative information'))
        ->assertDontSee(__('Company Logo'));
});

it('when the "next-registration-form" event is triggered, then the reminder message should be hidden',
    function () {
        // Given a user and with an incomplete registration form
        $user = User::factory()
            ->seller()
            ->create([
                'registration_reminder' => Carbon::now()->subHours(25)
            ]);

        // Then the reminder modal should be shown
        actingAs($user)
            ->get(route('dashboard'))
            ->assertSee(__('Increase your sales opportunities!'));

        // Then the reminder modal should be hidden
        livewire(CompanyRegistrationReminder::class)
            ->dispatch('next-registration-form')
            ->assertDontSee(__('Increase your sales opportunities!'));
    });

it('when registration_reminder is less than 24 hours, then the reminder modal should be hidden',
    function () {
        $user = User::factory()->create([
            'registration_reminder' => now()->subHours(23),
        ]);

        // Then the reminder modal should be hidden
        actingAs($user)
            ->get(route('dashboard'))
            ->assertDontSee(__('Complete your company information'));
    });

it('when the "remind-me-later" event is triggered, the component should be hidden for the next 24 hours',
    function () {
        $user = User::factory()
            ->buyer()
            ->create([
                'registration_reminder' => Carbon::now()->subHours(25),
            ]);

        // When visiting the dashboard page
        actingAs($user)
            ->get(route('dashboard'))
            ->assertSee(__('Make your searches more efficient!'));

        // Then the modal should be hidden for the next 24 hours
        livewire(CompanyRegistrationReminder::class)
            ->dispatch('remind-me-later')
            ->assertDontSee(__('Make your searches more efficient!'));
    });

test('if the user registration form needs to be completed, then it should appeared', function () {
    // Given a seller that needs to complete the user registration form
    $user = User::factory()
        ->seller()
        ->create([
            'completed_registration_form' => 0,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // When visiting the dashboard page
    actingAs($user);

    livewire(CompanyRegistrationReminder::class)
        ->assertSee(__('Increase your sales opportunities!'))
        ->assertSet('activeForm', 1)
        ->assertSee(__('Seller Information'));
});

test('if the active registration form 2 is not completed, then the company registration form 2 should appeared', function () {
    // Given a user that has not completed the company registration form 2
    $user = User::factory()
        ->for(Company::factory()->create())
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 2 should be shown
    actingAs($user);

    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 2)
        ->assertSee(__('Company Details'));
});

test('if the active company registration form 3 is not completed, then it should appeared', function () {
    // Given a user that has completed the company registration form 2
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 3 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 3)
        ->assertSee(__('Location and Coverage'));
});

test('if a seller has completed the company registration form 3, then the company registration form 4 should appeared', function () {
    // Given a user that has completed the company registration form 3
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->seller()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 4 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 4)
        ->assertSee(__('Supply of products and services to suppliers'));
});

test('if a buyer has completed the company registration form 3, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the company registration form 3
    $company = Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->buyer()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the company registration form 4, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the company registration form 4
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

    $user = User::factory()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the company registration form 5, then the company registration form 6 should appeared', function () {
    // Given a user that has completed the company registration form 5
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

    $user = User::factory()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 6 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 6)
        ->assertSee(__('Company Logo'));
});

