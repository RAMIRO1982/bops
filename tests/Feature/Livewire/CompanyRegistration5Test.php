<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 5,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);


    // When the "Remind me Later" button is clicked, then the form is hidden
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->dispatch('remind-me-later')
        ->assertDontSee('Documentation and administrative information');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'active_registration_form' => 5,
        'show_registration_form' => false,
    ]);
});

it('When the "Next" button is clicked and the form is completed, then the form 7 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 5,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $certifications = \App\Models\Certification::factory()->count(2)->create();

    $payments = \App\Models\Payment::factory()->count(2)->create();

    // When the "Next" button is clicked and the form is completed, then the form 7 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration5::class)
        ->set('form5.certifications', [$certifications[0]->id])
        ->assertSet('form5.certifications', [$certifications[0]->id])
        ->set('form5.sales', 1000000)
        ->assertSet('form5.sales', 1000000)
        ->set('form5.employees', 100)
        ->assertSet('form5.employees', 100)
        ->set('form5.payments', [$payments[0]->id])
        ->assertSet('form5.payments', [$payments[0]->id])
        ->set('form5.public', false)
        ->assertSet('form5.public', false)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'sales' => 1000000,
        'employees' => 100,
        'public' => false,
    ]);

    $this->assertDatabaseHas('certification_company', [
        'company_id' => $company->id,
        'certification_id' => $certifications[0]->id,
    ]);

    $this->assertDatabaseHas('company_payment', [
        'company_id' => $company->id,
        'payment_id' => $payments[0]->id,
    ]);
});

it('When the certifications field is empty, and the "Next" button is clicked, then an error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 5,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $payments = \App\Models\Payment::factory()->count(2)->create();


        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration5::class)
            ->set('form5.sales', 1000000)
            ->assertSet('form5.sales', 1000000)
            ->set('form5.employees', 100)
            ->assertSet('form5.employees', 100)
            ->set('form5.payments', [$payments[0]->id])
            ->assertSet('form5.payments', [$payments[0]->id])
            ->set('form5.public', false)
            ->assertSet('form5.public', false)
            ->call('save')
            ->assertHasErrors('form5.certifications');
    });
