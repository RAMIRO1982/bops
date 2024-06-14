<?php

use App\Livewire\BuyerHomeTable;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Keyword;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Industry;
use Livewire\Livewire;

use function Pest\Livewire\livewire;

it('renders successfully', function () {
    Livewire::test(BuyerHomeTable::class)
        ->assertStatus(200);
});

it('has the component on the page', function () {
    // Given a logged user
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
        'email_verified_at' => now()
    ]);

    // When the user visit the home page, he should see the search component
    \Pest\Laravel\actingAs($user);

    \Pest\Laravel\get(route('dashboard'))->assertSeeLivewire(BuyerHomeTable::class);
});

it('see companies on the list', function () {
    // Given 3 companies
    \App\Models\Foundation::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create([
            'confirmed' => 1
        ]);

    // When I visit the home page, I should see the search component
    Livewire::test(BuyerHomeTable::class)
        ->assertSee($companies[0]->name)
        ->assertSee($companies[1]->name)
        ->assertSee($companies[2]->name);
});

it('see the company that has the industry I searched it', function () {
    // Given 3 company
    \App\Models\Foundation::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();
    \App\Models\Industry::factory()->count(3)->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\Segment::factory()->count(3))
        ->create([
            'confirmed' => 1
        ]);

    // When I search an industry, I should see the company details that has the industry in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $fakeBops->segments[0]->industry_id, 'industries')
        ->assertSet('industries', [$fakeBops->segments[0]->industry_id])
        ->assertSee($fakeBops->name);
});

it('see the company that has the segment I chose in the dropdown it', function () {
    // Given 3 company
    Foundation::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();
    Industry::factory()->count(3)->create();

    $companies = \App\Models\Company::factory()
        ->count(2)
        ->has(\App\Models\Segment::factory()->count(3))
        ->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\Segment::factory()->count(3))
        ->create([
            'confirmed' => 1
        ]);

    // When I chose a segment, I should see the company details that has the segment in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $fakeBops->segments[0]->id, 'segments')
        ->assertSet('segments', [$fakeBops->segments[0]->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($companies[0]->name)
        ->assertDontSee($companies[1]->name);
});

it('see the company that has the location I searched it', function () {
    // Given 3 company
    Foundation::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $companies = \App\Models\Company::factory()
        ->count(2)
        ->create();

    Continent::factory()->count(4)->create();
    Country::factory()->count(6)->create();

    $fakeBops = \App\Models\Company::factory()
        ->has(\App\Models\City::factory()->count(3), 'locations')
        ->create([
            'confirmed' => 1
        ]);

    // When I search a city, I should see the company details that has the city in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $fakeBops->locations[0]->id, 'locations')
        ->assertSet('locations', [$fakeBops->locations[0]->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($companies[0]->name)
        ->assertDontSee($companies[1]->name);
});

it('should see the company that has the searched coverage', function () {
    // Given 3 company
    $companies = \App\Models\Company::factory()->count(3)->create([
        'confirmed' => 1
    ]);
    $continents = \App\Models\Continent::factory()->count(3)->create();

    $this->assertDatabaseCount('coverages', 3);

    $coverage = \App\Models\Coverage::where('coverageable_id', $continents[0]->id)
        ->continent()
        ->first();

    $companies[0]->coverages()->attach($coverage->id);

    // When a coverage is searched, the companies details that has that coverage should appear in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSet('coverages', [$coverage->id])
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has the foundations range selected', function () {
    // Given 3 foundations ranges and 2 companies
    $foundations = Foundation::factory()->count(3)->create();

    $foundations[0]->searchConditions()->create([
        'condition' => '>= 10',
    ]);

    $fakeBops = \App\Models\Company::factory()->create([
        'foundation_year' => 2000,
        'confirmed' => 1
    ]);

    $fakeCompany2 = \App\Models\Company::factory()->create([
        'foundation_year' => 2020,
    ]);

    // When a foundations range is selected, the company details that is in that foundations range is shown in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $foundations[0]->id, 'foundations')
        ->assertSee($fakeBops->name)
        ->assertDontSee($fakeCompany2->name);
});

it('see the company that has the sales range selected', function () {
    // Given 3 sales ranges and 2 companies
    $sales = Sale::factory()->count(3)->create();

    $sales[0]->searchConditions()->create([
        'condition' => '<= 2000',
    ]);

    $fakeBops = \App\Models\Company::factory()->create([
        'sales' => 2000,
        'confirmed' => 1
    ]);

    $fakeCompany2 = \App\Models\Company::factory()->create([
        'sales' => 2020,
    ]);

    // When a sales range is selected, the company details that is in that sales range is shown in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $sales[0]->id, 'sales')
        ->assertSee($fakeBops->name)
        ->assertDontSee($fakeCompany2->name);
});

it('see the company that has the employees range selected', function () {
    // Given 3 employees ranges and 2 companies
    $employees = Employee::factory()->count(3)->create();

    $employees[0]->searchConditions()->create([
        'condition' => '> 50',
    ]);

    $employees[0]->searchConditions()->create([
        'condition' => '<= 100',
    ]);

    $fakeBops = \App\Models\Company::factory()->create([
        'employees' => 88,
        'confirmed' => 1
    ]);

    $fakeCompany2 = \App\Models\Company::factory()->create([
        'employees' => 2020,
    ]);

    // When an employee range is selected, the company details that is in that employee range is shown in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $employees[0]->id, 'employees')
        ->assertSee($fakeBops->name)
        ->assertDontSee($fakeCompany2->name);
});

it('set no filter after click Clean filters button', function () {
    // Given set search input, industries, segments, locations, coverages and experiences, after click Clean filters button, all filters should be empty
    $segment = \App\Models\Segment::factory()->create();
    Continent::factory()->create();

    Livewire::test(BuyerHomeTable::class)
        ->set('industries', [1])
        ->call('addSelectedSegment', $segment->id)
        ->set('locations', [1])
        ->set('coverages', [1])
        ->set('foundations', [1])
        ->assertSet('industries', [1])
        ->assertSet('locations', [1])
        ->assertSet('coverages', [1])
        ->assertSet('foundations', [1])
        ->dispatch('clear-filters')
        ->assertNotSet('industries', [1])
        ->assertSet('segments', [])
        ->assertNotSet('locations', [1])
        ->assertNotSet('coverages', [1])
        ->assertNotSet('Foundations', [1]);
});

it('see the company that has the payment method I chose it', function () {
    // Given 3 company
    Foundation::factory()->count(3)->create();
    Sale::factory()->count(6)->create();
    Employee::factory()->count(7)->create();

    $fakeBops = \App\Models\Company::factory()->create([
        'confirmed' => 1
    ]);
    $anotherCompany = \App\Models\Company::factory()->create();

    $payments = Payment::factory()->count(3)->create();

    $fakeBops->payments()->attach($payments[1]);
    $anotherCompany->payments()->attach($payments[2]);

    // When I search a foundation range, I should see the company details that has the foundation range in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $fakeBops->payments->first()->id, 'payments')
        ->assertSet('payments', [$fakeBops->payments->first()->id])
        ->assertSee($fakeBops->name)
        ->assertDontSee($anotherCompany->name);
});

it('see the company selected by id', function () {
    // Given 3 company
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create([
            'confirmed' => 1
        ]);

    // When I set a company, I should see the company details in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $companies[0]->id, 'companies')
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has a keyword which was selected by id', function () {
    // Given 3 company and 1 keyword
    $companies = Company::factory()->count(3)->create([
        'confirmed' => 1
    ]);

    $keyword = Keyword::factory()->create();
    $segment = \App\Models\Segment::factory()->create();
    $keyword->segments()->attach($segment);

    $companies[0]->segments()->attach($segment);

    // When a keyword is selected in the searcher, the company that has a segment with that keyword should appear in the search results
    livewire(BuyerHomeTable::class)
        ->call('addFilter', $keyword->id, 'keywords')
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the company that has a segment which was selected by id', function () {
    // Given 3 company and 1 segment
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create([
            'confirmed' => 1
        ]);

    $segment = \App\Models\Segment::factory()->create();
    $companies[0]->segments()->attach($segment);

    // When I set a keyword, I should see the company that has that keyword in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addSelectedSegment', $segment->id)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('if the user searched a segment, we can see it under the filters', function () {

    // Given 3 companies and 1 segment
    $companies = \App\Models\Company::factory()->count(3)->create([
        'confirmed' => 1
    ]);
    $segment = \App\Models\Segment::factory()->create();
    $companies[0]->segments()->attach($segment);

    // When I search a segment, I should see it under the filters
    Livewire::test(BuyerHomeTable::class)
        ->call('addSelectedSegment', $segment->id, true)
        ->assertSet('segments', [$segment->id])
        ->assertDispatched('segment-selected', $segment->id);
});

it('see the company that has the activities selected', function () {
    // Given 3 activities ranges and 2 companies
    $activities = \App\Models\Activity::factory()->count(3)->create();

    $fakeBops = \App\Models\Company::factory()->create([
        'confirmed' => 1
    ]);

    $fakeBops->activities()->attach($activities[0]);

    $fakeCompany2 = \App\Models\Company::factory()->create();

    // When an activity is selected, the company details that has that activity is shown in the search results
    Livewire::test(BuyerHomeTable::class)
        ->call('addFilter', $activities[0]->id, 'activities')
        ->assertSee($fakeBops->name)
        ->assertDontSee($fakeCompany2->name);
});

test('a user should see, under each company, a contact button', function () {
    // Given a company
    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1,
        'user_id' => \App\Models\User::factory()->create()->id
    ]);

    // When the guest visit the home page, should not see a contact button under each company
    livewire(BuyerHomeTable::class)
        ->assertDontSee(__('Contact'))
        ->assertDontSee(route('chat.open', [$company->user_id]));

    // Given a logged buyer
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);

    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    \Pest\Laravel\actingAs($buyer);

    // When the buyer visit the home page, should see a contact button under each company
    livewire(BuyerHomeTable::class)
        ->assertSee(__('Contact'))
        ->assertSee(route('chat.open', [$company->user_id]));
});

test('a user should not see, under it own company, a contact button', function () {
    // Given a user and company and the user is the responsible for the company
    // Given a logged buyer
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);

    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $company = \App\Models\Company::factory()->create([
        'confirmed' => 1,
        'user_id' => $buyer->id
    ]);

    \Pest\Laravel\actingAs($buyer);

    // When the user visit the home page, should not see a contact button under the company
    livewire(BuyerHomeTable::class)
        ->assertDontSee(__('Contact'))
        ->assertDontSee(route('chat.open', [$company->user_id]));
});
