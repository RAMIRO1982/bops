<?php

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user that has completed the user registration form and the company registration form 5
    $company = \App\Models\Company::factory()->create();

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

    $user = \App\Models\User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 6 should be shown
    actingAs($user);
    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 6)
        ->assertSee(__('Company Logo'))
        ->dispatch('remind-me-later')
        ->assertDontSee(__('Company Logo'));
});

it('When the logo field is empty, and the "Finish" button is clicked, then the success message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create();

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration6::class)
            ->call('save')
            ->assertSet('completed', true)
            ->assertSee(__('Your profile has been completed!'))
            ->assertSee(__('Thanks for your support.'))
            ->assertSee(__('If you want to update your information or your company\'s, you can do so by clicking your username at the top right corner and selecting "Profile".'))
            ->assertSee(__('Go to profile'));
    });

it('if it is a reminder, reminder text should be shown', function () {
    // Given a user and an incomplete company
    $user = \App\Models\User::factory()
        ->buyer()
        ->for(\App\Models\Company::factory()->create())
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration6::class)
        ->set('reminder', true)
        ->assertSee(__('Make your searches more efficient!'))
        ->assertSee(__('A little more information will allow us to provide more relevant data and connections.'));
});
