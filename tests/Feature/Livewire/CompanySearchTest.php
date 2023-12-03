<?php

use App\Livewire\CompanySearch;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Service;
use Livewire\Livewire;

use function Pest\Livewire\livewire;


it('renders successfully', function () {
    Livewire::test(CompanySearch::class)
        ->assertStatus(200);
});

it('has the component on the page', function () {
    // When I visit the home page, I should see the search component
    \Pest\Laravel\get('/')
        ->assertSeeLivewire(CompanySearch::class);

});

it('see companies on the list', function () {
    // Given 3 companies
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    // When I visit the home page, I should see the search component
    Livewire::test(CompanySearch::class)
        ->assertSee($companies[0]->name)
        ->assertSee($companies[1]->name)
        ->assertSee($companies[2]->name);
});

it('see the company I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    // When I search for the company, I should see the company details in the search results
    Livewire::withQueryParams(['search', $companies[0]->name])
        ->test(CompanySearch::class)
        ->set('search', $companies[0]->name)
        ->assertSet('search', $companies[0]->name)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has the keyword I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    $keyword = \App\Models\Keyword::factory()->count(3)->create();

    $companies[0]->keywords()->attach($keyword[0]);

    // When I search a keyword, I should see the company that has that keyword in the search results
    Livewire::withQueryParams(['search', $keyword[0]->name])
        ->test(CompanySearch::class)
        ->set('search', $keyword[0]->name)
        ->assertSet('search', $keyword[0]->name)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});


it('see the company that has the service I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();
    Service::factory()->count(3)->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\Segment::factory()->count(3))
        ->create();

    // When I search a service, I should see the company details that has the service in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedServices', [$fakeBops->segments[0]->service_id])
        ->assertSet('selectedServices', [$fakeBops->segments[0]->service_id])
        ->assertSee($fakeBops->name);
});

it('see the company that has the segment I chose in the dropdown it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();
    Service::factory()->count(3)->create();

    $companies = \App\Models\Company::factory()
        ->count(2)
        ->has(\App\Models\Segment::factory()->count(3))
        ->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\Segment::factory()->count(3))
        ->create();

    // When I chose a segment, I should see the company details that has the segment in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedSegments', [$fakeBops->segments[0]->id])
        ->assertSet('selectedSegments', [$fakeBops->segments[0]->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($companies[0]->name)
        ->assertDontSee($companies[1]->name);
});

it('see the company that has the segment I searched', function () {
    // Given 3 company
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->has(\App\Models\Segment::factory()->count(3))
        ->create();

    // When I search a segment, I should see the company details that has the segment in the search results
    Livewire::test(CompanySearch::class)
        ->set('search', $companies[0]->segments->first()->name)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has the location I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(2)
        ->create();

    Continent::factory()->count(4)->create();
    Country::factory()->count(6)->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\City::factory()->count(3), 'locations')
        ->create();

    // When I search a city, I should see the company details that has the city in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedLocations', [$fakeBops->locations[0]->id])
        ->assertSet('selectedLocations', [$fakeBops->locations[0]->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($companies[0]->name)
        ->assertDontSee($companies[1]->name);
});

it('see the company that has the coverage I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\Continent::factory()->count(3), 'continents')
        ->create();

    $coverageable = \App\Models\Coverageable::where('coverageable_id', $fakeBops->continents[0]->id)
        ->where('coverageable_type', Continent::class)
        ->first();

    // When I search a coverage, I should see the company details that has the coverage in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedCoverages', [$coverageable->id])
        ->assertSet('selectedCoverages', [$coverageable->id])
        ->assertSee($fakeBops->name);
});

it('see the company that has the experience range I searched it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $fakeBops = \App\Models\Company::factory()->create();

    // When I search a experience range, I should see the company details that has the experience range in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedExperiences', [$fakeBops->experience->id])
        ->assertSet('selectedExperiences', [$fakeBops->experience->id])
        ->assertSee($fakeBops->name);
});

it('set no filter after click Clean filters button', function () {
    // Given set search input, services, segments, locations, coverages and experiences, after click Clean filters button, all filters should be empty
    Livewire::test(CompanySearch::class)
        ->set('search', 'fake')
        ->set('selectedServices', [1])
        ->set('selectedSegments', [1])
        ->set('selectedLocations', [1])
        ->set('selectedCoverages', [1])
        ->set('selectedExperiences', [1])
        ->assertSet('search', 'fake')
        ->assertSet('selectedServices', [1])
        ->assertSet('selectedSegments', [1])
        ->assertSet('selectedLocations', [1])
        ->assertSet('selectedCoverages', [1])
        ->assertSet('selectedExperiences', [1])
        ->dispatch('clear-filters')
        ->assertNotSet('search', 'fake')
        ->assertNotSet('selectedServices', [1])
        ->assertNotSet('selectedSegments', [1])
        ->assertNotSet('selectedLocations', [1])
        ->assertNotSet('selectedCoverages', [1])
        ->assertNotSet('selectedExperiences', [1]);
});

it('see the company that has the payment method I chose it', function () {
    // Given 3 company
    Experience::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $fakeBops = \App\Models\Company::factory()->create();
    $anotherCompany = \App\Models\Company::factory()->create();

    $payments = Payment::factory()->count(3)->create();

    $fakeBops->payments()->attach($payments[1]);
    $anotherCompany->payments()->attach($payments[2]);

    // When I search an experience range, I should see the company details that has the experience range in the search results
    Livewire::test(CompanySearch::class)
        ->set('selectedPayments', [$fakeBops->payments->first()->id])
        ->assertSet('selectedPayments', [$fakeBops->payments->first()->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($anotherCompany->name);
});

