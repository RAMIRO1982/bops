<?php

use App\Livewire\SupplierRequestFilters;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;
use Carbon\Carbon;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->user = User::factory()->buyer()->create();

    $this->supplierRequest = SupplierRequest::factory(3)->recycle($this->user)->create();

    actingAs($this->user);
});

it('should have Date Range filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(Carbon::now()->subMonth()->format('d/m/Y'))
        ->assertSee(Carbon::now()->format('d/m/Y'));
});

it('should have Segments filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee($this->segments[0]->name)
        ->assertSee($this->segments[1]->name)
        ->assertSee($this->segments[2]->name);
});

it('should have Coverages filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee($this->coverages[0]->getCustomName())
        ->assertSee($this->coverages[1]->getCustomName())
        ->assertSee($this->coverages[2]->getCustomName());
});

it('should have Product/Service filter', function () {
    livewire(SupplierRequestFilters::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee($this->supplierRequest[0]->required_product)
        ->assertSee($this->supplierRequest[1]->required_product)
        ->assertSee($this->supplierRequest[2]->required_product);
});
