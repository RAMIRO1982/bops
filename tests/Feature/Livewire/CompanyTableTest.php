<?php

use App\Livewire\CompanyTable;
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
    Livewire::test(CompanyTable::class)
        ->assertStatus(200);
});

it('has the component on the page', function () {
    // When I visit the home page, I should see the search component
    \Pest\Laravel\get('/')
        ->assertSeeLivewire(CompanyTable::class);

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
    Livewire::test(CompanyTable::class)
        ->assertSee($companies[0]->name)
        ->assertSee($companies[1]->name)
        ->assertSee($companies[2]->name);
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
    Livewire::test(CompanyTable::class)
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
    Livewire::test(CompanyTable::class)
        ->set('selectedSegments', [$fakeBops->segments[0]->id])
        ->assertSet('selectedSegments', [$fakeBops->segments[0]->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($companies[0]->name)
        ->assertDontSee($companies[1]->name);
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
    Livewire::test(CompanyTable::class)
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
    Livewire::test(CompanyTable::class)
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
    Livewire::test(CompanyTable::class)
        ->set('selectedExperiences', [$fakeBops->experience->id])
        ->assertSet('selectedExperiences', [$fakeBops->experience->id])
        ->assertSee($fakeBops->name);
});

it('set no filter after click Clean filters button', function () {
    // Given set search input, services, segments, locations, coverages and experiences, after click Clean filters button, all filters should be empty
    $segment = \App\Models\Segment::factory()->create();
    Livewire::test(CompanyTable::class)
        ->set('selectedServices', [1])
        ->call('selectSegment', $segment->id)
        ->set('selectedLocations', [1])
        ->set('selectedCoverages', [1])
        ->set('selectedExperiences', [1])
        ->assertSet('selectedServices', [1])
        ->assertSet('selectedLocations', [1])
        ->assertSet('selectedCoverages', [1])
        ->assertSet('selectedExperiences', [1])
        ->dispatch('clear-filters')
        ->assertNotSet('selectedServices', [1])
        ->assertSet('selectedSegments', [])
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
    Livewire::test(CompanyTable::class)
        ->set('selectedPayments', [$fakeBops->payments->first()->id])
        ->assertSet('selectedPayments', [$fakeBops->payments->first()->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($anotherCompany->name);
});

it('see the company selected by id', function () {
    // Given 3 company
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    // When I set a company, I should see the company details in the search results
    Livewire::test(CompanyTable::class)
        ->call('selectCompany', $companies[0]->id)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has a keyword which was selected by id', function () {
    // Given 3 company and 1 keyword
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    $keyword = \App\Models\Keyword::factory()->create();
    $companies[0]->keywords()->attach($keyword);

    // When I set a keyword, I should see the company that has that keyword in the search results
    Livewire::test(CompanyTable::class)
        ->call('selectKeyword', $keyword->id)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has a segment which was selected by id', function () {
    // Given 3 company and 1 segment
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    $segment = \App\Models\Segment::factory()->create();
    $companies[0]->segments()->attach($segment);

    // When I set a keyword, I should see the company that has that keyword in the search results
    Livewire::test(CompanyTable::class)
        ->call('selectSegment', $segment->id)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('if the user searched a company, we can see it under the filters', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory()->count(3)->create();

    // When I search a company, I should see it under the filters
    Livewire::test(CompanyTable::class)
        ->set('company', $companies[0])
        ->assertSee($companies[0]->name)
        ->assertSee('Remove company');
});

it('when we click to remove a searched company, we will not see the remove company button', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory()->count(3)->create();

    // When I click to remove the company, I should not see the remove company button
    Livewire::test(CompanyTable::class)
        ->set('company', $companies[0])
        ->call('removeCompany')
        ->assertDontSee('Remove company');
});

it('if the user searched a keyword, we can see it under the filters', function () {

    // Given 3 companies and 1 keyword
    $companies = \App\Models\Company::factory()->count(3)->create();
    $keyword = \App\Models\Keyword::factory()->create();
    $companies[0]->keywords()->attach($keyword);

    // When I search a keyword, I should see it under the filters
    Livewire::test(CompanyTable::class)
        ->set('keywords', [$keyword])
        ->assertSee($keyword->name)
        ->assertSee('Remove keyword');
});

it('when we click to remove a selected keyword, we wont see the remove keyword button', function () {
    // Given 3 companies and 1 keyword
    $companies = \App\Models\Company::factory()->count(3)->create();
    $keyword = \App\Models\Keyword::factory()->create();
    $companies[0]->keywords()->attach($keyword);

    // When I click to remove the keyword, I should not see the remove keyword button
    Livewire::test(CompanyTable::class)
        ->set('company', $companies[0])
        ->call('removeKeyword', $keyword->id)
        ->assertDontSee('Remove keyword');
});

it('if the user searched a segment, we can see it under the filters', function () {

    // Given 3 companies and 1 segment
    $companies = \App\Models\Company::factory()->count(3)->create();
    $segment = \App\Models\Segment::factory()->create();
    $companies[0]->segments()->attach($segment);

    // When I search a segment, I should see it under the filters
    Livewire::test(CompanyTable::class)
        ->call('selectSegment', $segment->id)
        ->assertSee($segment->name)
        ->assertDispatched('segment-selected', $segment->id);
});
