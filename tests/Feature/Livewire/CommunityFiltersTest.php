<?php

use function Pest\Livewire\livewire;

it('should have Segments filter', function () {

    // Given 3 segments
    $segments = \App\Models\Segment::factory()->count(3)->create();

    // Then component should have the segments filter
    livewire(\App\Livewire\CommunityFilters::class)
        ->assertSee($segments[0]->name)
        ->assertSee($segments[1]->name)
        ->assertSee($segments[2]->name);
});

it('should have Coverage filter', function () {

    // Given 3 coverages
    $coverages = \App\Models\Coverage::factory()->count(3)->create();

    // Then component should have the coverages filter
    livewire(\App\Livewire\CommunityFilters::class)
        ->assertSee($coverages[0]->id)
        ->assertSee($coverages[1]->id)
        ->assertSee($coverages[2]->id);
});

it('should have Date Range filter', function () {

    livewire(\App\Livewire\CommunityFilters::class)
        ->assertSee('picker');
});

it('should have Remove filters', function () {

    livewire(\App\Livewire\CommunityFilters::class)
        ->assertSee(__('Remove filter'));
});

