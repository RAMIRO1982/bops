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
        ->assertDontSee('Business needs');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'active_registration_form' => 5,
        'show_registration_form' => false,
    ]);
});

it('When the "Next" button is clicked and the form is completed, then the form 6 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 5,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $businessChallenges = \App\Models\Challenge::factory()->count(2)->create([
        'type' => 'business',
    ]);

    $purchasingChallenges = \App\Models\Challenge::factory()->count(2)->create([
        'type' => 'purchasing',
    ]);

    $salesChallenges = \App\Models\Challenge::factory()->count(2)->create([
        'type' => 'sales',
    ]);

    // When the "Next" button is clicked and the form is completed, then the form 6 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration5::class)
        ->set('form5.business_challenges', [$businessChallenges[0]->id])
        ->assertSet('form5.business_challenges', [$businessChallenges[0]->id])
        ->set('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
        ->assertSet('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
        ->set('form5.sales_challenges', [$salesChallenges[0]->id])
        ->assertSet('form5.sales_challenges', [$salesChallenges[0]->id])
        ->set('form5.logo', 'logo.png')
        ->assertSet('form5.logo', 'logo.png')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'logo' => 'logo.png',
    ]);

    $this->assertDatabaseHas('challenge_company', [
        'company_id' => $company->id,
        'challenge_id' => $businessChallenges[0]->id,
    ]);

    $this->assertDatabaseHas('challenge_company', [
        'company_id' => $company->id,
        'challenge_id' => $purchasingChallenges[0]->id,
    ]);

    $this->assertDatabaseHas('challenge_company', [
        'company_id' => $company->id,
        'challenge_id' => $salesChallenges[0]->id,
    ]);
});

it('When the business_challenges field is empty, and the "Next" button is clicked, then an error message should be shown',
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

        $purchasingChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'purchasing',
        ]);

        $salesChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'sales',
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration5::class)
            ->set('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->assertSet('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->set('form5.sales_challenges', [$salesChallenges[0]->id])
            ->assertSet('form5.sales_challenges', [$salesChallenges[0]->id])
            ->set('form5.logo', 'logo.png')
            ->assertSet('form5.logo', 'logo.png')
            ->call('save')
            ->assertHasErrors('form5.business_challenges');
    });

it('When the logo field is empty, and the "Next" button is clicked, then an error message should be shown',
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

        $businessChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'business',
        ]);

        $purchasingChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'purchasing',
        ]);

        $salesChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'sales',
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration5::class)
            ->set('form5.business_challenges', [$businessChallenges[0]->id])
            ->assertSet('form5.business_challenges', [$businessChallenges[0]->id])
            ->set('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->assertSet('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->set('form5.sales_challenges', [$salesChallenges[0]->id])
            ->assertSet('form5.sales_challenges', [$salesChallenges[0]->id])
            ->set('form5.logo', null)
            ->assertSet('form5.logo', null)
            ->call('save')
            ->assertHasErrors('form5.logo');
    });

it('When the purchasing_challenges field is empty, the user is buyer and the "Next" button is clicked, then an error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 5,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'buyer',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);

        $businessChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'business',
        ]);

        $salesChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'sales',
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration5::class)
            ->set('form5.business_challenges', [$businessChallenges[0]->id])
            ->assertSet('form5.business_challenges', [$businessChallenges[0]->id])
            ->set('form5.sales_challenges', [$salesChallenges[0]->id])
            ->assertSet('form5.sales_challenges', [$salesChallenges[0]->id])
            ->set('form5.logo', 'logo.png')
            ->assertSet('form5.logo', 'logo.png')
            ->call('save')
            ->assertHasErrors('form5.purchasing_challenges');
    });

it('When the sales_challenges field is empty, the user is seller and the "Next" button is clicked, then an error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 5,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);

        $businessChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'business',
        ]);

        $purchasingChallenges = \App\Models\Challenge::factory()->count(2)->create([
            'type' => 'purchasing',
        ]);

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration5::class)
            ->set('form5.business_challenges', [$businessChallenges[0]->id])
            ->assertSet('form5.business_challenges', [$businessChallenges[0]->id])
            ->set('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->assertSet('form5.purchasing_challenges', [$purchasingChallenges[0]->id])
            ->set('form5.logo', 'logo.png')
            ->assertSet('form5.logo', 'logo.png')
            ->call('save')
            ->assertHasErrors('form5.sales_challenges');
    });
