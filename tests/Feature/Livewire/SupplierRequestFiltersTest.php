<?php

use App\Livewire\SupplierRequestFilters;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('should have Request Number filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee('request_number');
});

it('should have Date Range filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee('picker');
});

it('should have Segments filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee($this->segments[0]->name)
        ->assertSee($this->segments[1]->name)
        ->assertSee($this->segments[2]->name);
});

it('should have Product/Service filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee('required_product');
});

