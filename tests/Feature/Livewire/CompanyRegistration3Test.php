<?php

use App\Livewire\CompanyRegistrationReminder;
use App\Livewire\CompanyRegistration3;
use App\Models\City;
use App\Models\Company;
use App\Models\CompanyRegistrationForm;
use App\Models\Coverage;
use App\Models\User;
use Carbon\Carbon;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->company = Company::factory()->create();
    $this->coverages = Coverage::factory(3)->create();
});

it('When the "Next" button is clicked and the form is completed, then the form 4 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $user = User::factory()->for($this->company)->create();
    $locations = City::factory(2)->create();
    $this->company->locations()->attach($locations[0]->id);

    $this->company->coverages()->attach($this->coverages[1]->id);

    // When the "Next" button is clicked and the form is completed, then the form 4 should be shown
    actingAs($user);

    livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
        ->set('form3.locations', [$locations[0]->id])
        ->assertSet('form3.locations', [$locations[0]->id])
        ->set('form3.address', 'This is an address')
        ->assertSet('form3.address', 'This is an address')
        ->set('form3.coverages', [$this->coverages[1]->id])
        ->assertSet('form3.coverages', [$this->coverages[1]->id])
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $this->company->id,
        'address' => 'This is an address',
    ]);

    $this->assertDatabaseHas('city_company', [
        'company_id' => $this->company->id,
        'city_id' => $locations[0]->id,
    ]);

    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $this->company->id,
        'coverage_id' => $this->coverages[1]->id,
    ]);
});

it('When the address input is longer than 255 characters and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $user = User::factory()->for($this->company)->create();

        $locations = City::factory(2)->create();
        $this->company->locations()->attach($locations[0]->id);

        $coverages = Coverage::all();
        $this->company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed and the location is empty, then the error message should be shown
        actingAs($user);

        livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', str_repeat('a', 256))
            ->assertSet('form3.address', str_repeat('a', 256))
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->call('save')
            ->assertHasErrors('form3.address');
    });


it('When the location input is empty and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $user = User::factory()->for($this->company)->create();

        $coverages = Coverage::all();
        $this->company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed and the location is empty, then the error message should be shown
        actingAs($user);

        livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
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
        $user = User::factory()->for($this->company)->buyer()->create();

        $locations = City::factory(2)->create();
        $this->company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a buyer and the form is completed and the coverages is empty, then the form 4 should be shown
        actingAs($user);

        livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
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
            'id' => $this->company->id,
            'address' => 'This is an address',
        ]);

        $this->assertDatabaseHas('city_company', [
            'company_id' => $this->company->id,
            'city_id' => $locations[0]->id,
        ]);
    });

it('When the coverages is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $user = User::factory()->for($this->company)->seller()->create();

        $locations = City::factory(2)->create();
        $this->company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a seller and the form is completed and the coverages is empty then the error message should be shown
        actingAs($user);

        livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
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
    $user = User::factory()
        ->seller()
        ->for(Company::factory()->create())
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(CompanyRegistration3::class, ['coverages' => $this->coverages])
        ->set('reminder', true)
        ->assertSee(__('Increase your sales opportunities!'))
        ->assertSee(__('A little more information will allow you to stand out and be contacted easily.'));
});
