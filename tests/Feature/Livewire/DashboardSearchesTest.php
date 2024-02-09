<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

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

it('if the user searched a keyword, we can see it under the filters', function () {

    // Given 3 companies and 1 keyword
    $companies = \App\Models\Company::factory()->count(3)->create();
    $keyword = \App\Models\Keyword::factory()->create();
    $companies[0]->keywords()->attach($keyword);

    // When I search a keyword, I should see it under the filters
    Livewire::test(\App\Livewire\DashboardSearches::class)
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
    Livewire::test(\App\Livewire\DashboardSearches::class)
        ->call('addFilter', $companies[0]->id, 'companies', 'Company')
        ->dispatch('remove-filter', $keyword->id, 'keywords', 'Keyword')
        ->assertSet('keywords', []);
});

