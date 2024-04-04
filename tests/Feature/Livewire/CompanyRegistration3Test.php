<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);


it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user that has completed the user registration form and the company registration form 2
    $company = \App\Models\Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    $user = \App\Models\User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
    ]);

    // Then the company registration form 3 should be shown
    actingAs($user);
    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 3)
        ->assertSee('Location and Contact')
        ->dispatch('remind-me-later')
        ->assertDontSee('Location and Contact');
});

it('When the "Next" button is clicked and the form is completed, then the form 4 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 3,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $locations = \App\Models\City::factory()->count(2)->create();
    $company->locations()->attach($locations[0]->id);

    $coverages = \App\Models\Coverage::all();
    $company->coverages()->attach($coverages[1]->id);

    // When the "Next" button is clicked and the form is completed, then the form 4 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration3::class)
        ->set('form3.locations', [$locations[0]->id])
        ->assertSet('form3.locations', [$locations[0]->id])
        ->set('form3.address', 'This is an address')
        ->assertSet('form3.address', 'This is an address')
        ->set('form3.coverages', [$coverages[1]->id])
        ->assertSet('form3.coverages', [$coverages[1]->id])
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'address' => 'This is an address',
    ]);

    $this->assertDatabaseHas('city_company', [
        'company_id' => $company->id,
        'city_id' => $locations[0]->id,
    ]);

    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverages[1]->id,
    ]);
});

it('When the location input is empty and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed and the location is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [])
            ->assertSet('form3.locations', [])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->call('save')
            ->assertHasErrors('form3.locations');
    });

it('When the coverages is empty, the user is buyer and the "Next" button is clicked, then the form 4 should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a buyer and the form is completed and the coverages is empty, then the form 4 should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [])
            ->assertSet('form3.coverages', [])
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('next-registration-form');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'address' => 'This is an address',
        ]);

        $this->assertDatabaseHas('city_company', [
            'company_id' => $company->id,
            'city_id' => $locations[0]->id,
        ]);
    });

it('When the coverages is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a seller and the form is completed and the coverages is empty then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [])
            ->assertSet('form3.coverages', [])
            ->call('save')
            ->assertHasErrors('form3.coverages');
    });
