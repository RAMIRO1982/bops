<?php

use App\Models\Activity;
use App\Models\City;
use App\Models\Coverage;
use App\Models\Industry;
use App\Models\Segment;
use App\Models\User;
use App\Livewire\SupplierHomeFilters;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->supplier = User::factory()->seller()->create();
    actingAs($this->supplier);
});

it('if the supplier visit the home the industry filter appeared', function () {
    // Given a supplier and 3 industries
    $industries = Industry::factory(3)->create();

    // When the user is in the home, then the industry filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Industry'))
        ->assertSee($industries[0]->name)
        ->assertSee($industries[1]->name)
        ->assertSee($industries[2]->name);
});

it('if the supplier visit the home the segment filter appeared', function () {
    // Given a supplier and 3 segments, when the user is in the home, then the segment filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Segment'))
        ->assertSee($this->segments[0]->name)
        ->assertSee($this->segments[1]->name)
        ->assertSee($this->segments[2]->name);
});

it('if the supplier visit the home the location filter appeared', function () {
    // Given a supplier and 3 locations
    $locations = City::factory(3)->create();

    // When the user is in the home, then the location filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Location'))
        ->assertSee($locations[0]->name)
        ->assertSee($locations[1]->name)
        ->assertSee($locations[2]->name);
});

it('if the supplier visit the home the coverage filter appeared', function () {
    // Given a supplier and 3 coverages, when the user is in the home, then the coverage filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Coverage'));
});

it('if the supplier visit the home the activity filter appeared', function () {
    // Given a supplier and 3 activities
    $activities = Activity::factory(3)->create();

    // When the user is in the home, then the activity filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Activity'))
        ->assertSee($activities[0]->description)
        ->assertSee($activities[1]->description)
        ->assertSee($activities[2]->description);
});

it('if the supplier visit the home the date range filter appeared', function () {
    // Given a supplier, when the user is in the home, then the date range filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee('picker');
});

it('if the supplier visit the home the request type filter appeared', function () {
    // Given a supplier, when the user is in the home, then the request type filter appeared
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Request Type'));
});

it('if the user has selected an industry, will appear the segments related to that industry', function () {
    // Given 3 industries and 9 segments
    $industries = Industry::factory(3)->create();
    $industries->each(function ($service) {
        $service->segments()->saveMany(Segment::factory(3)->create());
    });

    // When the user select an industry, then will appear the segments related to that industry
    livewire(SupplierHomeFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('addFilter', $industries[0]->id, 'industries', 'Industry')
        ->assertDispatched('segments-updated');
});
