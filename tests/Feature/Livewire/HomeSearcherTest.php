<?php

use Livewire\Volt\Volt;
use App\Models\Company;

it('Searcher renders successfully', function () {
    Volt::test('SearcherConfirmedCompany')->assertStatus(200);
});

it('see the searched company', function () {
    // Given 3 company
    $companies = Company::factory()->count(3)->create([
        'confirmed' => 1,
    ]);

    // When the company is searched, it appears in the search list
    Volt::test('SearcherConfirmedCompany')
        ->set('search', $companies[0]->name)
        ->assertSet('search', $companies[0]->name)
        ->assertSee($companies[0]->name)
        ->assertDontSee($companies[1]->name)
        ->assertDontSee($companies[2]->name);
});
