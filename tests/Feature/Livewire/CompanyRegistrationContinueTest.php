<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('show modal to continue completing company information when active_registration_form is not null and has registration_reminder in the last 24 hours',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should be shown
        $this->actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');
    });

it('hide modal to continue completing company information when active_registration_form is null', function () {
    // Given a user and an incomplete company with a registration reminder
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => null,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    // When visiting the home page, then the modal should not be shown
    $this->actingAs($user)
        ->get(route('home'))
        ->assertDontSee('Complete your company information');
});

it('hide modal to continue completing company information when has registration_reminder in the last 24 hours',
    function () {
        // Given a user and an incomplete company with a registration reminder
        $company = \App\Models\Company::factory()->create([
            'registration_reminder' => now()->subHours(23)->format('Y-m-d H:i:s'),
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should not be shown
        $this->actingAs($user)
            ->get(route('home'))
            ->assertDontSee('Complete your company information');
    });

it('when click remind me later on modal to continue completing company information, modal should not be shown for the next 24 hours',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should be shown
        $this->actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');

        Livewire::test(\App\Livewire\CompanyRegistrationContinue::class)
            ->call('remindMeLater')
            ->assertDontSee('Complete your company information');
    });
