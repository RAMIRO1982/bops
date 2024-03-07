<?php

use App\Livewire\CompanyRegistrationReminder;
use App\Models\{Company, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use function Pest\Livewire\livewire;
use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('when active_registration_form is not null, registration_reminder is more than 24 hours and show_registration_form is false then the reminder modal should be shown',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => false,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // Then the reminder modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');
    });

it('when active_registration_form is not null, then the reminder modal should be hidden', function () {
    // Given a user and an incomplete company
    $company = Company::factory()->create([
        'active_registration_form' => null,
        'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => false,
    ]);

    $user = User::factory()->create([
        'company_id' => $company->id,
    ]);

    // Then the reminder modal should be hidden
    actingAs($user)
        ->get(route('home'))
        ->assertDontSee('Complete your company information');
});

it('when show_registration_form is true, then the reminder modal should be hidden',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // Then the reminder modal should be hidden
        actingAs($user)
            ->get(route('home'))
            ->assertDontSee('Complete your company information');
    });

it('when registration_reminder is less than 24 hours, then the reminder modal should be hidden',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => now()->subHours(23)->format('Y-m-d H:i:s'),
            'show_registration_form' => false,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // Then the reminder modal should be hidden
        actingAs($user)
            ->get(route('home'))
            ->assertDontSee('Complete your company information');
    });

it('when the "Remind me Later" button is clicked, the modal should be hidden for the next 24 hours',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => false,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');

        // Then the modal should be hidden for the next 24 hours
        livewire(CompanyRegistrationReminder::class)
            ->call('remindMeLater')
            ->assertDontSee('Complete your company information');
    });

it('when the "Yes, sure!" button is clicked, the active_registration_form should be shown',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => false,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');

        // Then the active_registration_form should be shown
        livewire(CompanyRegistrationReminder::class)
            ->call('showRegistrationForm')
            ->assertSet('showModal', $company->active_registration_form)
            ->assertSee('Company Details');
    });
