<?php

use App\Livewire\CommunityFilters;
use App\Models\Coverage;
use App\Models\Segment;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->segments = Segment::factory(3)->create();
    $this->coverages = Coverage::factory(3)->create();
});
it('should have Segments filter', function () {
    // Given 3 segments, then component should have the segments filter
    livewire(CommunityFilters::class, ['segments' => $this->segments, 'coverages' => $this->coverages])
        ->assertSee($this->segments[0]->name)
        ->assertSee($this->segments[1]->name)
        ->assertSee($this->segments[2]->name);
});

it('should have Date Range filter', function () {

    livewire(CommunityFilters::class, ['segments' => $this->segments, 'coverages' => $this->coverages])
        ->assertSee('picker');
});

it('should have Remove filters', function () {

    livewire(CommunityFilters::class, ['segments' => $this->segments, 'coverages' => $this->coverages])
        ->assertSee(__('Remove filter'));
});

