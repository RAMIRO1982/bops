<?php

use App\Livewire\HomeSearcher;
use App\Models\Company;
use App\Models\Keyword;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

it('HomeSearcher renders successfully', function () {
    livewire(HomeSearcher::class)->assertStatus(200);
});

it('HomeSearcher is on the page', function () {
    // Given an authenticated user
    $user = User::factory()->buyer()->create();
    actingAs($user);

    // When the user visits the dashboard
    get(route('dashboard'))
        ->assertSeeLivewire(HomeSearcher::class);
});

it('see the searched company', function () {
    // Given 3 company
    $companies = Company::factory()->count(3)->create([
        'confirmed' => 1,
    ]);

    // When the company is searched, it appears in the search list
    livewire(HomeSearcher::class)
        ->set('inputSearch', $companies[0]->name)
        ->assertSet('inputSearch', $companies[0]->name)
        ->call('search')
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});

it('see the searched keyword', function () {
    // Given 3 keywords
    $keyword = Keyword::factory()->count(3)->create();

    // When the keyword is searched, it appears in the search list
    livewire(HomeSearcher::class)
        ->set('inputSearch', $keyword[0]->name)
        ->assertSet('inputSearch', $keyword[0]->name)
        ->call('search')
        ->assertSee($keyword[0]->name)
        ->assertDontSee($keyword[1]->name)
        ->assertDontSee($keyword[2]->name);
});

it('companies can be selected from the list', function () {
    // Given 3 companies
    $companies = Company::factory()->count(3)->create();

    // When a company is clicked in the list, it should be dispatched to the CompanyTable component
    livewire(HomeSearcher::class)
        ->call('setSuggestion', $companies[0]->id, 'Company')
        ->assertDispatched('add-filter', $companies[0]->id, 'companies', 'Company');
});

it('keyword can be selected from the list', function () {
    // Given 3 keywords
    $keywords = Keyword::factory()->count(3)->create();

    // When a keyword is clicked in the list, it should be dispatched to the CompanyTable component
    livewire(HomeSearcher::class)
        ->call('setSuggestion', $keywords[0]->id, 'Keyword')
        ->assertDispatched('add-filter', $keywords[0]->id, 'keywords', 'Keyword');
});

it('when something is searched, then the call to action to Supplier request should appear', function () {
    // Given 10 companies
    $companies = Company::factory()->count(10)->create();

    // When something is searched, then the call to action to Supplier request should appear
    livewire(HomeSearcher::class)
        ->set('inputSearch', 'a')
        ->call('search')
        ->assertSee('setSuggestion');
});
