<?php

it('renders successfully', function () {
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->assertStatus(200);
});

it('has the component on the page', function () {
    // When I visit the home page, I should see the search component
    \Pest\Laravel\get('/')
        ->assertSeeLivewire(\App\Livewire\CompanySearcher::class);
});

it('see the company I searched it', function () {
    // Given 3 company
    $companies = \App\Models\Company::factory()
        ->count(3)
        ->create();

    // When I search for the company, I should see the company in the search list
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->set('inputSearch', $companies[0]->name)
        ->assertSet('inputSearch', $companies[0]->name)
        ->call('search')
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the keyword I searched it', function () {
    // Given 3 keywords
    $keyword = \App\Models\Keyword::factory()->count(3)->create();

    // When I search a keyword, I should see the keyword in the search list
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->set('inputSearch', $keyword[0]->name)
        ->assertSet('inputSearch', $keyword[0]->name)
        ->call('search')
        ->assertSee($keyword[0]->name)
        ->assertDontSee($keyword[1]->name)
        ->assertDontSee($keyword[2]->name);
});

it('see the company that has the segment I searched', function () {
    // Given 3 segments
    $segments = \App\Models\Segment::factory()->count(3)->create();

    // When I search a segment, I should see the segment in the search list
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->set('inputSearch', $segments[0]->name)
        ->assertSet('inputSearch', $segments[0]->name)
        ->call('search')
        ->assertSee($segments[0]->name)
        ->assertDontSee($segments[1]->name)
        ->assertDontSee($segments[2]->name);
});

it('we can select a segment from the list', function () {
    // Given 3 segments
    $segments = \App\Models\Segment::factory()->count(3)->create();

    // When I click a segment from the list, then should be dispatched the segment to the CompanyTable component
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->call('setSuggestion', $segments[0]->id, 'Segment')
        ->assertDispatched('add-filter', $segments[0]->id, 'segments', 'Segment');
});

it('we can select a keyword from the list', function () {
    // Given 3 keywords
    $keywords = \App\Models\Keyword::factory()->count(3)->create();

    // When I click a segment from the list, then should be dispatched the keyword to the CompanyTable component
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->call('setSuggestion', $keywords[0]->id, 'Keyword')
        ->assertDispatched('add-filter', $keywords[0]->id, 'keywords', 'Keyword');
});

it('we can select a company from the list', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory()->count(3)->create();

    // When I click a segment from the list, then should be dispatched the company to the CompanyTable component
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->call('setSuggestion', $companies[0]->id, 'Company')
        ->assertDispatched('add-filter', $companies[0]->id, 'companies', 'Company');
});

it('when we search something, then we always see a call to action to Supplier request', function () {
    // Given 10 companies
    $companies = \App\Models\Company::factory()->count(10)->create();

    // When I search for a company, then I should see the call to action to Supplier request
    Livewire::test(\App\Livewire\CompanySearcher::class)
        ->set('inputSearch', 'a')
        ->call('search')
        ->assertSee('request-supplier-option');
    // Then

});
