<?php

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user that has completed the company registration form 2
    $company = \App\Models\Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    $user = \App\Models\User::factory()
        ->for($company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)
        ]);

    // Then the company registration form 3 should be shown
    actingAs($user);
    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 3)
        ->assertSee(__('Location and Coverage'))
        ->dispatch('remind-me-later')
        ->assertDontSee(__('Location and Coverage'));
});

it('When the "Next" button is clicked and the form is completed, then the form 4 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create();

    $user = \App\Models\User::factory()->for($company)->create();

    $locations = \App\Models\City::factory(2)->create();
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
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->for($company)->create();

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
        $company = \App\Models\Company::factory()->create();

        $user = \App\Models\User::factory()->for($company)->buyer()->create();

        $locations = \App\Models\City::factory(2)->create();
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
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->for($company)->seller()->create();

        $locations = \App\Models\City::factory(2)->create();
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

it('if it is a reminder, reminder text should be shown', function () {
    // Given a user and an incomplete company
    $user = \App\Models\User::factory()
        ->seller()
        ->for(\App\Models\Company::factory()->create())
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration3::class)
        ->set('reminder', true)
        ->assertSee(__('Increase your sales opportunities!'))
        ->assertSee(__('A little more information will allow you to stand out and be contacted easily.'));
});
