<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 7,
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
        ->assertDontSee('Logo');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'active_registration_form' => 7,
        'show_registration_form' => false,
    ]);
});

it('When the logo field is empty, and the "Finish" button is clicked, then an error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 7,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration7::class)
            ->set('logo', null)
            ->call('save')
            ->assertHasErrors('logo');
    });
