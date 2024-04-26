<?php

use App\Livewire\SupplierHomeFilters;
use Livewire\Livewire;

use function Pest\Livewire\livewire;

it('if the supplier visit the home the industry filter appeared', function () {
    // Given a supplier and 3 industries
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $industries = \App\Models\Industry::factory()->count(3)->create();

    // When the user is in the home, then the industry filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Industry'))
        ->assertSee($industries[0]->name)
        ->assertSee($industries[1]->name)
        ->assertSee($industries[2]->name);
});

it('if the supplier visit the home the segment filter appeared', function () {
    // Given a supplier and 3 segments
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);
    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);
    $segments = \App\Models\Segment::factory()->count(3)->create();

    // When the user is in the home, then the segment filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Segment'))
        ->assertSee($segments[0]->name)
        ->assertSee($segments[1]->name)
        ->assertSee($segments[2]->name);
});

it('if the supplier visit the home the location filter appeared', function () {
    // Given a supplier and 3 locations
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $locations = \App\Models\City::factory()->count(3)->create();

    // When the user is in the home, then the location filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Location'))
        ->assertSee($locations[0]->name)
        ->assertSee($locations[1]->name)
        ->assertSee($locations[2]->name);
});

it('if the supplier visit the home the coverage filter appeared', function () {
    // Given a supplier and 3 coverages
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $coverages = \App\Models\Coverage::factory()->count(3)->create();

    // When the user is in the home, then the coverage filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Coverage'));
});

it('if the supplier visit the home the activity filter appeared', function () {
    // Given a supplier and 3 activities
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $activities = \App\Models\Activity::factory()->count(3)->create();

    // When the user is in the home, then the activity filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Activity'))
        ->assertSee($activities[0]->description)
        ->assertSee($activities[1]->description)
        ->assertSee($activities[2]->description);
});

it('if the supplier visit the home the date range filter appeared', function () {
    // Given a supplier
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    // When the user is in the home, then the date range filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee('picker');
});

it('if the supplier visit the home the request type filter appeared', function () {
    // Given a supplier
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    // When the user is in the home, then the request type filter appeared
    \Pest\Laravel\actingAs($supplier);

    livewire(SupplierHomeFilters::class)
        ->assertSee(__('Request Type'));
});

it('if the user has selected an industry, will appear the segments related to that industry', function () {

    // Given 3 industries and 9 segments
    $industries = \App\Models\Industry::factory()->count(3)->create();
    $industries->each(function ($service) {
        $service->segments()->saveMany(\App\Models\Segment::factory()->count(3)->create());
    });

    // When the user select an industry, then will appear the segments related to that industry
    Livewire::test(\App\Livewire\SupplierHomeFilters::class)
        ->call('addFilter', $industries[0]->id, 'industries', 'Industry')
        ->assertDispatched('segments-updated');
});
