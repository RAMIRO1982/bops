<?php

use App\Models\Sale;
use App\Livewire\CompanyFilters;
use Livewire\Livewire;

use function Pest\Livewire\livewire;

it('if the user did not select an industry, he see the whole list of segments', function () {

    // Given 9 segments
    $segments = \App\Models\Segment::factory()->count(3)->create();

    // Then the user can see the whole list of segments
    Livewire::test(\App\Livewire\CompanyFilters::class)
        ->assertSee($segments[0]->name)
        ->assertSee($segments[1]->name)
        ->assertSee($segments[2]->name);
});

it('if the user has selected an industry, he will see the segments related to that industry', function () {

    // Given 3 industries and 9 segments
    $services = \App\Models\Service::factory()->count(3)->create();
    $services->each(function ($service) {
        $service->segments()->saveMany(\App\Models\Segment::factory()->count(3)->create());
    });

    // When the user select an industry, then he sees the segments related to that industry
    Livewire::test(\App\Livewire\CompanyFilters::class)
        ->call('setSelectedIndustries', [$services[0]->id])
        ->assertSee($services[0]->segments[0]->name)
        ->assertSee($services[0]->segments[1]->name)
        ->assertSee($services[0]->segments[2]->name)
        ->assertDontSee($services[1]->segments[0]->name)
        ->assertDontSee($services[1]->segments[1]->name)
        ->assertDontSee($services[1]->segments[2]->name)
        ->assertDontSee($services[2]->segments[0]->name)
        ->assertDontSee($services[2]->segments[1]->name)
        ->assertDontSee($services[2]->segments[2]->name);
});

it('show sails options filters correctly', function () {
    // Given 3 sails options
    $sales = Sale::factory()->count(3)->create();

    // Then the user can see the whole list of sails options
    livewire(\App\Livewire\CompanyFilters::class)
        ->assertSee($sales[0]->detail)
        ->assertSee($sales[1]->detail)
        ->assertSee($sales[2]->detail);
});
