<?php

use function Pest\Livewire\livewire;

it('should have Request Number filter', function () {

    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    livewire(\App\Livewire\SupplierRequestFilters::class)
        ->assertSee('request_number');
});

it('should have Date Range filter', function () {

    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    livewire(\App\Livewire\SupplierRequestFilters::class)
        ->assertSee('picker');
});

it('should have Segments filter', function () {

    // Given 3 segments
    $segments = \App\Models\Segment::factory()->count(3)->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // Then component should have the segments filter
    livewire(\App\Livewire\SupplierRequestFilters::class)
        ->assertSee($segments[0]->name)
        ->assertSee($segments[1]->name)
        ->assertSee($segments[2]->name);
});

it('should have Coverage filter', function () {

    // Given 3 coverages
    $coverages = \App\Models\Coverage::factory()->count(3)->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // Then component should have the coverages filter
    livewire(\App\Livewire\SupplierRequestFilters::class)
        ->assertSee($coverages[0]->id)
        ->assertSee($coverages[1]->id)
        ->assertSee($coverages[2]->id);
});

it('should have Product/Service filter', function () {

    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    livewire(\App\Livewire\SupplierRequestFilters::class)
        ->assertSee('required_product');
});

