<?php

use App\Models\Company;
use App\Models\Keyword;
use App\Livewire\DashboardSearches;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('if the user searched a company, we can see it under the filters', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory()->count(3)->create();

    // When I search a company, I should see it under the filters
    Livewire::test(\App\Livewire\DashboardSearches::class)
        ->call('addFilter', $companies[0]->id, 'companies', 'Company')
        ->assertSee($companies[0]->name)
        ->assertSee("Remove companies");
});

it('when we click to remove a searched company, we will not see the remove company button', function () {
    // Given 3 companies
    $companies = \App\Models\Company::factory()->count(3)->create();

    // When I click to remove the company, I should not see the remove company button
    Livewire::test(\App\Livewire\DashboardSearches::class)
        ->call('addFilter', $companies[0]->id, 'companies', 'Company')
        ->dispatch('remove-filter', $companies[0]->id, 'companies', 'Company')
        ->assertSet('companies', []);
});

it('when a keyword is searched, it appeared on the filters', function () {

    // Given 3 companies and 1 keyword
//    $companies = Company::factory()->count(3)->create();
    $keyword = Keyword::factory()->create();
//    $companies[0]->segments()->attach($keyword->segment);

    // When a keyword is searched, it appeared on the filters
    livewire(DashboardSearches::class)
        ->set('keywords', [$keyword])
        ->assertSee($keyword->name)
        ->assertSee('Remove keyword');
});

it('when the user click to remove a selected keyword, the remove keyword button disappeared', function () {
    // Given 3 companies and 1 keyword
//    $companies = Company::factory()->count(3)->create();
    $keyword = Keyword::factory()->create();
//    $companies[0]->segments()->attach($keyword->segment);

    // When the user click to remove a selected keyword, the remove keyword button disappeared
    livewire(DashboardSearches::class)
        ->call('addFilter', $keyword->id, 'keywords', 'Keyword')
        ->dispatch('remove-filter', $keyword->id, 'keywords', 'Keyword')
        ->assertSet('keywords', []);
});

