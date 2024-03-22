<?php

use App\Models\Keyword;
use App\Livewire\DashboardSearches;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('when a supplier request number is searched, should appear above the filters', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a supplier request number is searched, should appear above the filters
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $supplierRequest->id, 'request_numbers', '')
        ->assertSee($supplierRequest->id)
        ->assertSee("Remove request_numbers");
});

it('when a supplier request number is clicked to remove, the supplier request number button should be removed', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a supplier request number is clicked to remove, the supplier request number button should be removed
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $supplierRequest->id, 'request_numbers', '')
        ->dispatch('remove-filter', $supplierRequest->id, 'request_numbers', '')
        ->assertSet('request_numbers', []);
});

it('if a date range is searched, should appear above the filters', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a date range is searched, should appear above the filters
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', '22/02/2024 - 22/03/2024', 'date_ranges', '')
        ->assertSee('22/02/2024 - 22/03/2024')
        ->assertSee("Remove date_ranges");
});

it('when a date range is clicked to remove, the date range button should be removed', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a date range is clicked to remove, the date range button should be removed
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', '22/02/2024 - 22/03/2024', 'date_ranges', '')
        ->dispatch('remove-filter', '22/02/2024 - 22/03/2024', 'date_ranges', '')
        ->assertSet('date_ranges', []);
});


it('if a segment is searched, should appear above the filters', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $segment = \App\Models\Segment::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a segment is searched, should appear above the filters
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $segment->id, 'segments', 'Segment')
        ->assertSee($segment->name)
        ->assertSee("Remove segments");
});

it('when a segment is clicked to remove, the segment button should be removed', function () {

    // Given a user and a segment
    $user = \App\Models\User::factory()->create();
    $segment = \App\Models\Segment::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a segment is clicked to remove, the segment button should be removed
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $segment->id, 'segments', 'Segment')
        ->dispatch('remove-filter', $segment->id, 'segments', 'Segment')
        ->assertSet('segments', []);
});

it('if a coverage is searched, should appear above the filters', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a coverage is searched, should appear above the filters
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $coverage->id, 'coverages', 'Coverage')
        ->assertSee($coverage->coverageable->name)
        ->assertSee("Remove coverages");
});

it('when a coverage is clicked to remove, the coverage button should be removed', function () {

    // Given a user and a coverage
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a coverage is clicked to remove, the coverage button should be removed
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $coverage->id, 'coverages', 'Coverage')
        ->dispatch('remove-filter', $coverage->id, 'coverages', 'Coverage')
        ->assertSet('coverages', []);
});

it('if a supplier request product is searched, should appear above the filters', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a supplier request product is searched, should appear above the filters
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $supplierRequest->required_product, 'required_products', '')
        ->assertSee($supplierRequest->required_product)
        ->assertSee("Remove required_products");
});

it('when a supplier request product is clicked to remove, the supplier request product button should be removed', function () {

    // Given a user and a supplier request
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When a supplier request number is clicked to remove, the supplier request number button should be removed
    Livewire::test(\App\Livewire\SupplierRequestSearches::class)
        ->call('addFilter', $supplierRequest->id, 'required_products', '')
        ->dispatch('remove-filter', $supplierRequest->id, 'required_products', '')
        ->assertSet('required_products', []);
});

