<?php

use App\Livewire\SupplierRequestFilters;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('should have Request Number filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages])->assertSee('request_number');
});

it('should have Date Range filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages])->assertSee('picker');
});

it('should have Segments filter', function () {
    // Given 3 segments
    $segments = Segment::factory(3)->create();

    // Then component should have the segments filter
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages])
        ->assertSee($segments[0]->name)
        ->assertSee($segments[1]->name)
        ->assertSee($segments[2]->name);
});

it('should have Product/Service filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages])->assertSee('required_product');
});

